<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coil;
use App\Models\CtlPackingList;
use App\Models\Dispatch;
use App\Models\Plan;
use App\Models\PlanCrsCut;
use App\Models\PlanCtlCut;
use App\Models\Scrap;
use App\Models\UnderProductionCut;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DispatchController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:show-dispatch', ['only' => ['index']]);
        // $this->middleware('permission:show-dispatch-details', ['only' => ['show']]);
        $this->middleware('permission:add-dispatch', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-dispatch', ['only' => ['edit', 'update']]);
        $this->middleware('permission:destroy-dispatch', ['only' => ['destroy']]);
        // $this->middleware('permission:mark-ready-dispatch', ['only' => ['markReadyToDispatch']]);
        $this->middleware('permission:manage-transportation', ['only' => ['showTransportation', 'updateTransportation', 'transportation']]);
        $this->middleware('permission:view-dispatch-history', ['only' => ['history']]);
        $this->middleware('permission:ready-to-dispatch', ['only' => ['readyToDispatch']]);
        // $this->middleware('permission:download-dc', ['only' => ['downloadDC']]);
    }

    public function index()
    {
        try {
            // Fetch dispatch records with relationships, grouped by plan_id
            $dispatches = Dispatch::select('plan_id')
                ->with([


                    'plan.client',
                    'plan.coil',
                    'plan.processes.crsCuts',
                    'plan.processes.ctlCuts' => function ($query) {
                        $query->with([
                            'packingList' => function ($q) {
                                $q->select('plan_id', 'cut_id', 'complete_packet_count', 'partial_packet_count', 'complete_packet_wt', 'partial_packet_wt');
                            }
                        ]);
                    },
                    'plan.underProductionCuts',
                ])
                ->where('dispatch_option', 'dispatch')
                ->groupBy('plan_id')
                ->latest('plan_id')
                ->paginate(10);

            // Log the fetched dispatches for debugging
            Log::debug('Dispatches fetched', [
                'plan_ids' => $dispatches->pluck('plan_id')->toArray(),
                'total_plans' => $dispatches->count(),
            ]);

            // Process dispatches to include status, weight, and packet calculations
            $dispatches->getCollection()->transform(function ($dispatch) {
                $plan = $dispatch->plan;
                $coil = $plan->coil;

                $totalWeight = 0;
                $dispatchedWeight = 0;
                $balanceWeight = 0;
                $dispatchedPackets = 0;
                $isFullyDispatched = true;
                $cutsCount = 0;
                $coilBalance = 0;

                // Track weights for debugging
                $weightContributions = [];

                // Check if coil is dispatched
                $coilDispatched = Dispatch::where('plan_id', $plan->id)
                    ->where('type', 'coil')
                    ->where('dispatch_option', 'dispatch')
                    ->exists();

                // Set coil balance
                if ($coilDispatched) {
                    $coilDispatch = Dispatch::where('plan_id', $plan->id)
                        ->where('type', 'coil')
                        ->where('dispatch_option', 'dispatch')
                        ->first();
                    $coilDispatchedWt = $coilDispatch->dispatched_wt ?? 0;
                    if (($coil->balance_coil ?? 0) == 0) {
                        $coilBalance = $coilDispatchedWt;
                    } else {
                        $coilBalance = 0;
                    }
                } else {
                    $coilBalance = $coil->balance_coil ?? 0;
                }

                $weightContributions[] = [
                    'type' => $coilDispatched ? 'coil_dispatched' : 'coil_not_dispatched',
                    'coil_balance' => $coilBalance,
                    'balance_coil' => $coil->balance_coil ?? 0,
                    'dispatched_wt' => $coilDispatched ? ($coilDispatch->dispatched_wt ?? 0) : 0,
                ];

                // Calculate total weight from under_production_cuts
                $underProductionCuts = $plan->underProductionCuts ?? collect([]);
                $dispatchedCutIds = []; // Track dispatched cut IDs

                // Calculate weights
                foreach ($underProductionCuts as $cut) {
                    $cutsCount++;
                    $prodWeight = 0;

                    if ($cut->cut_type == 'crs') {
                        // Check for dependent CTL cuts
                        $dependentCtlCuts = PlanCtlCut::where('crs_id', $cut->cut_id)->get();
                        $ctlProdWeightSum = 0;

                        if ($dependentCtlCuts->isNotEmpty()) {
                            foreach ($dependentCtlCuts as $ctlCut) {
                                $ctlUnderProduction = $underProductionCuts
                                    ->where('cut_type', 'ctl')
                                    ->where('cut_id', $ctlCut->ctl_cut_id)
                                    ->first();
                                if ($ctlUnderProduction) {
                                    $ctlProdWeightSum += $ctlUnderProduction->prod_weight ?? 0;
                                }
                            }
                            $prodWeight = max(0, ($cut->prod_weight ?? 0) - $ctlProdWeightSum);
                        } else {
                            $prodWeight = $cut->prod_weight ?? 0;
                        }
                    } elseif ($cut->cut_type == 'ctl') {
                        // Include CTL cut weight
                        $prodWeight = $cut->prod_weight ?? 0;
                    }

                    $totalWeight += $prodWeight;

                    $weightContributions[] = [
                        'type' => 'under_production_cut',
                        'cut_id' => $cut->cut_id,
                        'cut_type' => $cut->cut_type,
                        'prod_weight' => $prodWeight,
                        'has_crs_dependency' => $cut->cut_type == 'ctl' ? (PlanCtlCut::where('ctl_cut_id', $cut->cut_id)->first()->crs_id ?? false) : false,
                        'dependent_ctl_weight_sum' => $cut->cut_type == 'crs' ? $ctlProdWeightSum : 0,
                    ];

                    // Check if this cut is dispatched
                    $dispatchedCuts = Dispatch::where('plan_id', $plan->id)
                        ->where('cut_id', $cut->cut_id)
                        ->where('type', $cut->cut_type)
                        ->where('dispatch_option', 'dispatch')
                        ->get();

                    if ($dispatchedCuts->isNotEmpty() && !in_array($cut->cut_id . '-' . $cut->cut_type, $dispatchedCutIds)) {
                        $totalDispatchedWt = $dispatchedCuts->sum('dispatched_wt');
                        $totalDispatchedPackets = $dispatchedCuts->sum('packets');
                        $dispatchedWeight += $totalDispatchedWt;
                        $dispatchedPackets += $totalDispatchedPackets;
                        $dispatchedCutIds[] = $cut->cut_id . '-' . $cut->cut_type;

                        $weightContributions[] = [
                            'type' => 'dispatched_cut',
                            'cut_id' => $cut->cut_id,
                            'cut_type' => $cut->cut_type,
                            'dispatched_wt' => $totalDispatchedWt,
                            'dispatched_packets' => $totalDispatchedPackets,
                            'dispatch_count' => $dispatchedCuts->count(),
                        ];
                    } else {
                        $isFullyDispatched = false;
                    }
                }

                // Add dispatched coil weight to dispatched_weight
                if ($coilDispatched) {
                    $coilDispatch = Dispatch::where('plan_id', $plan->id)
                        ->where('type', 'coil')
                        ->where('dispatch_option', 'dispatch')
                        ->first();
                    $coilDispatchedWt = $coilDispatch->dispatched_wt ?? 0;
                    $dispatchedWeight += $coilDispatchedWt;

                    $weightContributions[] = [
                        'type' => 'coil_dispatched_weight',
                        'dispatched_wt' => $coilDispatchedWt,
                    ];
                }

                // Calculate balance weight
                $balanceWeight = $totalWeight - $dispatchedWeight;

                // Determine status
                $status = $plan->status === 'dispatched' ? 'Dispatched' :
                    ($plan->status === 'production_completed' ? 'Production Completed' :
                        ($plan->status === 'Dispatched' ? 'Partially Dispatched' : ''));

                $crr_no = $dispatch->crr_no ?? $dispatch->plan->coil->crr_no ?? 'N/A';
                // Log calculations
                Log::debug('Dispatch cuts processed', [
                    'plan_id' => $plan->id,
                    'cuts_count' => $cutsCount,
                    'total_weight' => $totalWeight,
                    'dispatched_weight' => $dispatchedWeight,
                    'balance_weight' => $balanceWeight,
                    'dispatched_packets' => $dispatchedPackets,
                    'coil_balance' => $coilBalance,
                    'coil_dispatched' => $coilDispatched,
                    'plan_status' => $plan->status,
                    'status' => $plan->status,
                    'crr_no' => $plan->crr_no,
                    'weight_contributions' => $weightContributions,
                ]);

                $dispatch->crr_no = $crr_no;

                // Attach calculated fields
                $dispatch->plan_id = $plan->id;
                $dispatch->client_name = $plan->client->client_name ?? 'N/A';
                $dispatch->dispatch_status = $status;
                $dispatch->total_weight = $totalWeight;
                $dispatch->dispatched_weight = $dispatchedWeight;
                $balanceWeight = $balanceWeight < 0 ? 0 : $balanceWeight;
                $dispatch->balance_weight = $balanceWeight;
                $dispatch->coil_balance = $coilBalance;
                $dispatch->dispatched_packets = $dispatchedPackets;
                $dispatch->coil_dispatched = $coilDispatched;

                return $dispatch;
            });

            return view('admin.dispatch.index', ['dispatches' => $dispatches]);
        } catch (\Exception $e) {
            Log::error('Error in DispatchController::index', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->with('error', 'Failed to load dispatch records: ' . $e->getMessage());
        }
    }



    public function show($id)
    {
        try {
            // Fetch the single dispatch to get its plan_id
            $dispatch = Dispatch::with(['plan.client', 'plan.coil', 'user', 'ctlCut', 'crsCut'])
                ->where('plan_id', $id)
                ->firstOrFail();

            // Fetch all dispatches for the same plan_id
            $plan = $dispatch->plan;
            $dispatches = Dispatch::with(['user'])
                ->where('plan_id', $plan->id)
                ->orderBy('dispatched_at', 'desc')
                ->get();

            return view('admin.dispatch.show', compact('plan', 'dispatches'));
        } catch (\Exception $e) {
            Log::error('Error in DispatchController@show', [
                'dispatch_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('dispatches.index')
                ->with('error', 'Failed to load dispatch details: ' . $e->getMessage());
        }
    }
    public function markReadyToDispatch($id)
    {
        try {
            $plan = Plan::findOrFail($id);

            if (strtolower($plan->status) !== 'completed') {
                Log::warning('Plan not eligible for ready to dispatch', [
                    'plan_id' => $id,
                    'status' => $plan->status,
                ]);
                return redirect()->route('plans.show', $id)
                    ->with('error', 'Plan must be in Completed status to mark as Ready To Dispatch.');
            }

            if (in_array(strtolower($plan->dispatch_status), ['ready to dispatch', 'dispatched', 'partial dispatched'])) {
                Log::warning('Plan already marked as ready or dispatched', [
                    'plan_id' => $id,
                    'dispatch_status' => $plan->dispatch_status,
                ]);
                if ($plan->dispatch_status == "Ready To Dispatch") {
                    return redirect()->route('plans.readyToDispatch', $id)
                        ->with('error', 'Plan is already marked as ' . ucfirst($plan->dispatch_status) . '.');
                } else {
                    return redirect()->route('plans.show', $id)
                        ->with('error', 'Plan is already marked as ' . ucfirst($plan->dispatch_status) . '.');
                }

            }

            $plan->dispatch_status = 'Ready To Dispatch';
            $plan->save();

            Log::info('Plan marked as Ready To Dispatch', ['plan_id' => $id]);

            return redirect()->route('plans.readyToDispatch', $id)
                ->with('success', 'Plan marked as Ready To Dispatch.');
        } catch (\Exception $e) {
            Log::error('Error in DispatchController@markReadyToDispatch', [
                'plan_id' => $id,
                'error' => $e->getMessage(),
            ]);
            return redirect()->route('plans.show', $id)
                ->with('error', 'Failed to mark plan as Ready To Dispatch: ' . $e->getMessage());
        }
    }


    //mam code :

    // public function store(Request $request, $planId)
    // {
    //     try {
    //         // Validate request
    //         $validated = $request->validate([
    //             'plan_id' => 'required|exists:plans,id',
    //             'coil_id' => 'required|exists:coils,coil_id',
    //             'inward_id' => 'required|exists:inwards,inward_id',
    //             'crr_no' => 'required|string|min:1|max:255|not_in:N/A',
    //             'total_prod_weight' => 'required|numeric|gt:0',
    //             'rem_coil_wt' => 'required|numeric|gte:0',
    //             'coil_dispatch_option' => 'required_if:rem_coil_wt,>,0|in:dispatch,scrap,keep_balance',
    //             'selected_cuts' => 'nullable|array',
    //             'selected_cuts.*' => 'required|array',
    //             'selected_cuts.*.cut_id' => 'required|integer|gt:0',
    //             'selected_cuts.*.process_id' => 'required|integer|gt:0',
    //             'selected_cuts.*.process_type' => 'required|in:crs,ctl',
    //             'cut_balance_options' => 'required_if:selected_cuts,!=,null|array',
    //             'cut_balance_options.*.*' => 'required|in:dispatch,scrap,keep_balance',
    //             'gross_weights' => 'required_if:selected_cuts,!=,null|array',
    //             'gross_weights.*.*' => 'required|numeric|gt:0',
    //             'cut_remarks' => 'required_if:selected_cuts,!=,null|array',
    //             'cut_remarks.*.*' => 'nullable|string|max:1000',
    //             'complete_packet_qty' => 'required_if:selected_cuts.*.process_type,ctl|array',
    //             'complete_packet_qty.*.*' => 'nullable|integer|min:0',
    //             'partial_packet_qty' => 'required_if:selected_cuts.*.process_type,ctl|array',
    //             'partial_packet_qty.*.*' => 'nullable|integer|min:0',
    //             'vehicle_no' => 'required|string|min:1|max:255',
    //             'driver_name' => 'required|string|min:1|max:255',
    //             'driver_mobile' => 'required|string|regex:/^\d{10}$/',
    //             'transport_date' => 'required|date',
    //             'destination' => 'required|string|min:1|max:500',
    //             'location' => 'nullable|string|max:255',
    //             'remark' => 'nullable|string|max:1000',
    //             '*' => [
    //                 function ($attribute, $value, $fail) use ($request) {
    //                     if (empty($request->selected_cuts) && $request->rem_coil_wt == 0) {
    //                         $fail('At least one cut or coil balance must be dispatched.');
    //                     }
    //                 },
    //             ],
    //         ]);

    //         // Custom validation for CTL cut remarks and packet quantities
    //         if (!empty($request->selected_cuts)) {
    //             foreach ($request->selected_cuts as $index => $cut) {
    //                 $processId = $cut['process_id'];
    //                 $cutId = $cut['cut_id'];
    //                 $processType = $cut['process_type'];
    //                 $remark = $request->cut_remarks[$processId][$cutId] ?? '';

    //                 if ($processType === 'ctl') {
    //                     if (trim($remark) === '') {
    //                         return response()->json([
    //                             'success' => false,
    //                             'message' => "Remark is required for CTL cut ID {$cutId} in process {$processId}",
    //                         ], 422);
    //                     }

    //                     $packingList = CtlPackingList::where('plan_id', $planId)
    //                         ->where('cut_id', $cutId)
    //                         ->first();

    //                     if (!$packingList) {
    //                         return response()->json([
    //                             'success' => false,
    //                             'message' => "No packing list found for CTL cut ID {$cutId}",
    //                         ], 422);
    //                     }

    //                     $completeQty = $request->complete_packet_qty[$processId][$cutId] ?? 0;
    //                     $partialQty = $request->partial_packet_qty[$processId][$cutId] ?? 0;
    //                     $remainingComplete = $packingList->complete_packet_count ?? 0;
    //                     $remainingPartial = $packingList->partial_packet_count ?? 0;

    //                     if ($completeQty > $remainingComplete) {
    //                         return response()->json([
    //                             'success' => false,
    //                             'message' => "Complete packet quantity ({$completeQty}) exceeds remaining complete packets ({$remainingComplete}) for CTL cut ID {$cutId}",
    //                         ], 422);
    //                     }

    //                     if ($partialQty > $remainingPartial) {
    //                         return response()->json([
    //                             'success' => false,
    //                             'message' => "Partial packet quantity ({$partialQty}) exceeds remaining partial packets ({$remainingPartial}) for CTL cut ID {$cutId}",
    //                         ], 422);
    //                     }

    //                     if ($completeQty === 0 && $partialQty === 0 && ($request->cut_balance_options[$processId][$cutId] ?? 'dispatch') !== 'scrap') {
    //                         return response()->json([
    //                             'success' => false,
    //                             'message' => "At least one packet must be dispatched or balance must be scrapped for CTL cut ID {$cutId}",
    //                         ], 422);
    //                     }
    //                 }
    //             }
    //         }

    //         DB::beginTransaction();

    //         $plan = Plan::findOrFail($planId);
    //         $grossWeights = $validated['gross_weights'] ?? [];
    //         $cutRemarks = $validated['cut_remarks'] ?? [];
    //         $completePacketQtys = $request->complete_packet_qty ?? [];
    //         $partialPacketQtys = $request->partial_packet_qty ?? [];

    //         // Handle coil dispatch
    //         if ($validated['rem_coil_wt'] > 0) {
    //             if ($validated['coil_dispatch_option'] === 'dispatch') {
    //                 Dispatch::create([
    //                     'plan_id' => $validated['plan_id'],
    //                     'coil_id' => $validated['coil_id'],
    //                     'user_id' => auth()->id(),
    //                     'type' => 'coil',
    //                     'cut_id' => $validated['coil_id'],
    //                     'dispatch_option' => 'dispatch',
    //                     'gross_weight' => $validated['rem_coil_wt'],
    //                     'dispatched_wt' => $validated['rem_coil_wt'],
    //                     'vehicle_no' => $validated['vehicle_no'],
    //                     'driver_name' => $validated['driver_name'],
    //                     'driver_mobile' => $validated['driver_mobile'],
    //                     'transport_date' => $validated['transport_date'],
    //                     'destination' => $validated['destination'],
    //                     'location' => $validated['location'],
    //                     'remark' => $validated['remark'],
    //                     'cut_remark' => '',
    //                 ]);
    //                 Coil::where('coil_id', $validated['coil_id'])->update(['balance_coil' => 0]);
    //             } elseif ($validated['coil_dispatch_option'] === 'scrap') {
    //                 Scrap::create([
    //                     'plan_id' => $validated['plan_id'],
    //                     'process_id' => null,
    //                     'process_type' => 'coil',
    //                     'cut_id' => $validated['coil_id'],
    //                     'scrap_weight' => $validated['rem_coil_wt'],
    //                 ]);
    //                 Coil::where('coil_id', $validated['coil_id'])->update(['balance_coil' => 0]);
    //             } elseif ($validated['coil_dispatch_option'] === 'keep_balance') {
    //                 Coil::where('coil_id', $validated['coil_id'])->update(['balance_coil' => $validated['rem_coil_wt']]);
    //             }
    //         }

    //         // Handle selected cuts if provided
    //         if (!empty($validated['selected_cuts'])) {
    //             foreach ($validated['selected_cuts'] as $cut) {
    //                 $cutId = $cut['cut_id'];
    //                 $processId = $cut['process_id'];
    //                 $processType = $cut['process_type'];
    //                 $grossWeight = $grossWeights[$processId][$cutId] ?? null;
    //                 $cutRemark = trim($cutRemarks[$processId][$cutId] ?? '');
    //                 $balanceOption = $validated['cut_balance_options'][$processId][$cutId] ?? 'dispatch';

    //                 if (!$grossWeight) {
    //                     throw new \Exception("Gross weight missing for cut {$cutId}");
    //                 }

    //                 // Load cut model
    //                 $cutModel = $processType === 'crs'
    //                     ? PlanCrsCut::where('crs_cut_id', $cutId)->first()
    //                     : PlanCtlCut::where('ctl_cut_id', $cutId)->first();

    //                 if (!$cutModel) {
    //                     throw new \Exception("Cut ID {$cutId} not found");
    //                 }

    //                 // Load UnderProductionCut
    //                 $underProduction = UnderProductionCut::where('plan_id', $plan->id)
    //                     ->where('process_id', $processId)
    //                     ->where('cut_id', $cutId)
    //                     ->where('cut_type', $processType)
    //                     ->where('dispatch_status', 'Pending')
    //                     ->first();

    //                 if (!$underProduction) {
    //                     throw new \Exception("No pending UnderProductionCut found for cut ID {$cutId} in process {$processId}");
    //                 }

    //                 // Get prod_weight and balance_weight
    //                 $prodWeight = $underProduction->prod_weight ?? 0;
    //                 $balanceWeight = $processType === 'crs' ? ($cutModel->crs_bal_weight ?? 0) : ($cutModel->ctl_bal_weight ?? 0);

    //                 if ($prodWeight <= 0) {
    //                     throw new \Exception("Production weight is zero or invalid for cut ID {$cutId}");
    //                 }

    //                 // Check if CRS cut has dependent CTL cuts
    //                 $hasDependentCtl = $processType === 'crs'
    //                     ? PlanCtlCut::where('crs_id', $cutId)->exists()
    //                     : false;

    //                 // Update cut table with balance weight and declare_status for CRS
    //                 if ($processType === 'crs') {
    //                     PlanCrsCut::where('crs_cut_id', $cutId)->update([
    //                         'crs_bal_weight' => $balanceOption === 'keep_balance' ? $balanceWeight : 0,
    //                         'declare_status' => $balanceOption,
    //                     ]);
    //                 }

    //                 if ($processType === 'ctl') {
    //                     // Handle packet-wise dispatching
    //                     $completeQty = $completePacketQtys[$processId][$cutId] ?? 0;
    //                     $partialQty = $partialPacketQtys[$processId][$cutId] ?? 0;
    //                     $packingList = CtlPackingList::where('plan_id', $planId)
    //                         ->where('cut_id', $cutId)
    //                         ->first();

    //                     if (!$packingList) {
    //                         throw new \Exception("No packing list found for CTL cut ID {$cutId}");
    //                     }

    //                     // // Enforce that only one packet type is processed at a time
    //                     // if ($completeQty > 0 && $partialQty > 0) {
    //                     //     return response()->json([
    //                     //         'success' => false,
    //                     //         'message' => "Cannot dispatch both complete and partial packets simultaneously for CTL cut ID {$cutId}",
    //                     //     ], 422);
    //                     // }

    //                     // Use complete_packet_wt and partial_packet_wt directly as per-packet weights
    //                     $completeWtPerPacket = $packingList->complete_packet_wt ?? 0;
    //                     $partialWtPerPacket = $packingList->partial_packet_wt ?? 0;

    //                     $dispatchedWeight = 0;
    //                     $dispatchedPackets = 0;

    //                     // Calculate dispatched weight based on the provided packet type
    //                     if ($completeQty > 0) {
    //                         $dispatchedWeight = $completeQty * $completeWtPerPacket;
    //                         $dispatchedPackets = $completeQty;
    //                     } elseif ($partialQty > 0) {
    //                         $dispatchedWeight = $partialQty * $partialWtPerPacket;
    //                         $dispatchedPackets = $partialQty;
    //                     }

    //                     // Update remaining packet counts
    //                     $remainingComplete = $packingList->complete_packet_count - $completeQty;
    //                     $remainingPartial = $packingList->partial_packet_count - $partialQty;
    //                     $newBalWeight = $underProduction->bal_weight - $dispatchedWeight;

    //                     // Determine declare_status and dispatch_status
    //                     $declareStatus = ($remainingComplete == 0 && $remainingPartial == 0 && $newBalWeight <= 0 && $balanceOption === 'dispatch')
    //                         ? 'dispatch'
    //                         : 'partially_dispatch';

    //                     if ($balanceOption === 'scrap' && $newBalWeight > 0) {
    //                         $declareStatus = 'scrap';
    //                     } elseif ($balanceOption === 'keep_balance' && ($remainingComplete > 0 || $remainingPartial > 0 || $newBalWeight > 0)) {
    //                         $declareStatus = 'keep_balance';
    //                     }

    //                     // Update plan_ctl_cuts with declare_status
    //                     PlanCtlCut::where('ctl_cut_id', $cutId)->update([
    //                         'ctl_bal_weight' => $balanceOption === 'keep_balance' ? $newBalWeight : 0,
    //                         'declare_status' => $declareStatus,
    //                     ]);

    //                     if ($dispatchedPackets > 0) {
    //                         // Create Dispatch record
    //                         $dispatch = Dispatch::create([
    //                             'plan_id' => $validated['plan_id'],
    //                             'coil_id' => $validated['coil_id'],
    //                             'user_id' => auth()->id(),
    //                             'type' => $processType,
    //                             'process_id' => $processId,
    //                             'cut_id' => $cutId,
    //                             'dispatch_option' => 'dispatch',
    //                             'gross_weight' => $grossWeight,
    //                             'dispatched_wt' => $dispatchedWeight,
    //                             'packets' => $dispatchedPackets,
    //                             'ctl_bal_weight' => $balanceOption === 'dispatch' && $newBalWeight > 0 ? $newBalWeight : null,
    //                             'cut_remark' => $cutRemark ?: null,
    //                             'vehicle_no' => $validated['vehicle_no'],
    //                             'driver_name' => $validated['driver_name'],
    //                             'driver_mobile' => $validated['driver_mobile'],
    //                             'transport_date' => $validated['transport_date'],
    //                             'destination' => $validated['destination'],
    //                             'location' => $validated['location'],
    //                             'remark' => $validated['remark'],
    //                         ]);

    //                         // Update ctl_packing_list
    //                         $packingList->update([
    //                             'complete_packet_count' => $remainingComplete,
    //                             'partial_packet_count' => $remainingPartial,
    //                             'complete_packet_wt' => $completeWtPerPacket,
    //                             'partial_packet_wt' => $partialWtPerPacket,
    //                         ]);

    //                         // Update under_production_cuts
    //                         $dispatchStatus = ($remainingComplete == 0 && $remainingPartial == 0 && $newBalWeight <= 0 && $balanceOption === 'dispatch')
    //                             ? 'dispatched'
    //                             : 'Pending';

    //                         $underProduction->update([
    //                             'bal_weight' => max(0, $newBalWeight),
    //                             'dispatch_status' => $dispatchStatus,
    //                         ]);

    //                         Log::info("Dispatch created for CTL cut ID {$cutId}, process ID {$processId}", [
    //                             'complete_packets' => $completeQty,
    //                             'partial_packets' => $partialQty,
    //                             'dispatched_weight' => $dispatchedWeight,
    //                             'gross_weight' => $grossWeight,
    //                             'balance_weight' => $newBalWeight,
    //                             'balance_option' => $balanceOption,
    //                             'dispatch_id' => $dispatch->id,
    //                             'cut_remark' => $cutRemark,
    //                             'declare_status' => $declareStatus,
    //                         ]);
    //                     }

    //                     // Handle balance weight for CTL cuts
    //                     if ($newBalWeight > 0 && $balanceOption === 'scrap') {
    //                         Scrap::create([
    //                             'plan_id' => $validated['plan_id'],
    //                             'process_id' => $processId,
    //                             'process_type' => $processType,
    //                             'cut_id' => $cutId,
    //                             'scrap_weight' => $newBalWeight,
    //                         ]);

    //                         $underProduction->update(['dispatch_status' => 'scraped']);

    //                         Log::info("Scrap created for CTL cut ID {$cutId}, process ID {$processId}", [
    //                             'scrap_weight' => $newBalWeight,
    //                         ]);
    //                     } elseif ($balanceOption === 'dispatch' && $newBalWeight > 0 && $dispatchedPackets == 0) {
    //                         $dispatch = Dispatch::create([
    //                             'plan_id' => $validated['plan_id'],
    //                             'coil_id' => $validated['coil_id'],
    //                             'user_id' => auth()->id(),
    //                             'type' => $processType,
    //                             'process_id' => $processId,
    //                             'cut_id' => $cutId,
    //                             'dispatch_option' => 'dispatch',
    //                             'gross_weight' => $newBalWeight,
    //                             'dispatched_wt' => $newBalWeight,
    //                             'packets' => 0,
    //                             'ctl_bal_weight' => $newBalWeight,
    //                             'cut_remark' => $cutRemark ?: null,
    //                             'vehicle_no' => $validated['vehicle_no'],
    //                             'driver_name' => $validated['driver_name'],
    //                             'driver_mobile' => $validated['driver_mobile'],
    //                             'transport_date' => $validated['transport_date'],
    //                             'destination' => $validated['destination'],
    //                             'location' => $validated['location'],
    //                             'remark' => $validated['remark'],
    //                         ]);

    //                         // Only mark as dispatched if no packets remain and balance is fully dispatched
    //                         $dispatchStatus = ($remainingComplete == 0 && $remainingPartial == 0) ? 'dispatched' : 'Pending';
    //                         $underProduction->update(['dispatch_status' => $dispatchStatus]);
    //                     } elseif ($balanceOption === 'keep_balance' && ($remainingComplete > 0 || $remainingPartial > 0 || $newBalWeight > 0)) {
    //                         $underProduction->update(['dispatch_status' => 'Pending']);
    //                     }
    //                 } elseif ($processType === 'crs') {
    //                     if ($hasDependentCtl) {
    //                         if ($balanceOption === 'dispatch') {
    //                             $dispatch = Dispatch::create([
    //                                 'plan_id' => $validated['plan_id'],
    //                                 'coil_id' => $validated['coil_id'],
    //                                 'user_id' => auth()->id(),
    //                                 'type' => $processType,
    //                                 'process_id' => $processId,
    //                                 'cut_id' => $cutId,
    //                                 'dispatch_option' => 'dispatch',
    //                                 'gross_weight' => $grossWeight,
    //                                 'dispatched_wt' => $prodWeight + $balanceWeight,
    //                                 'crs_bal_weight' => $balanceWeight,
    //                                 'cut_remark' => $cutRemark ?: null,
    //                                 'vehicle_no' => $validated['vehicle_no'],
    //                                 'driver_name' => $validated['driver_name'],
    //                                 'driver_mobile' => $validated['driver_mobile'],
    //                                 'transport_date' => $validated['transport_date'],
    //                                 'destination' => $validated['destination'],
    //                                 'location' => $validated['location'],
    //                                 'remark' => $validated['remark'],
    //                             ]);

    //                             $underProduction->update(['dispatch_status' => 'dispatched']);

    //                             Log::info("Dispatch created for CRS cut ID {$cutId} with dependent CTL, process ID {$processId}", [
    //                                 'prod_weight' => $prodWeight,
    //                                 'balance_weight' => $balanceWeight,
    //                                 'balance_option' => $balanceOption,
    //                                 'dispatch_id' => $dispatch->id,
    //                                 'cut_remark' => $cutRemark,
    //                             ]);
    //                         } elseif ($balanceOption === 'scrap') {
    //                             Scrap::create([
    //                                 'plan_id' => $validated['plan_id'],
    //                                 'process_id' => $processId,
    //                                 'process_type' => $processType,
    //                                 'cut_id' => $cutId,
    //                                 'scrap_weight' => $balanceWeight,
    //                             ]);

    //                             $underProduction->update(['dispatch_status' => 'scraped']);

    //                             Log::info("Scrap created for CRS cut ID {$cutId} with dependent CTL, process ID {$processId}", [
    //                                 'scrap_weight' => $balanceWeight,
    //                             ]);
    //                         } elseif ($balanceOption === 'keep_balance') {
    //                             $underProduction->update(['dispatch_status' => 'Pending']);
    //                         }
    //                     } else {
    //                         // Independent CRS cut: dispatched_wt should only be prod_weight
    //                         $dispatch = Dispatch::create([
    //                             'plan_id' => $validated['plan_id'],
    //                             'coil_id' => $validated['coil_id'],
    //                             'user_id' => auth()->id(),
    //                             'type' => $processType,
    //                             'process_id' => $processId,
    //                             'cut_id' => $cutId,
    //                             'dispatch_option' => 'dispatch',
    //                             'gross_weight' => $grossWeight,
    //                             'dispatched_wt' => $prodWeight,
    //                             'crs_bal_weight' => $balanceOption === 'keep_balance' ? $balanceWeight : 0,
    //                             'cut_remark' => $cutRemark ?: null,
    //                             'vehicle_no' => $validated['vehicle_no'],
    //                             'driver_name' => $validated['driver_name'],
    //                             'driver_mobile' => $validated['driver_mobile'],
    //                             'transport_date' => $validated['transport_date'],
    //                             'destination' => $validated['destination'],
    //                             'location' => $validated['location'],
    //                             'remark' => $validated['remark'],
    //                         ]);

    //                         // Update dispatch_status based on balance option
    //                         $dispatchStatus = ($balanceWeight > 0 && $balanceOption === 'keep_balance') ? 'partially_dispatch' : 'dispatched';
    //                         $underProduction->update([
    //                             'bal_weight' => $balanceOption === 'keep_balance' ? $balanceWeight : 0,
    //                             'dispatch_status' => $dispatchStatus,
    //                         ]);

    //                         Log::info("Dispatch created for CRS cut ID {$cutId} without dependent CTL, process ID {$processId}", [
    //                             'prod_weight' => $prodWeight,
    //                             'balance_weight' => $balanceOption === 'keep_balance' ? $balanceWeight : 0,
    //                             'balance_option' => $balanceOption,
    //                             'dispatch_id' => $dispatch->id,
    //                             'cut_remark' => $cutRemark,
    //                             'dispatch_status' => $dispatchStatus,
    //                         ]);

    //                         if ($balanceWeight > 0 && $balanceOption === 'scrap') {
    //                             Scrap::create([
    //                                 'plan_id' => $validated['plan_id'],
    //                                 'process_id' => $processId,
    //                                 'process_type' => $processType,
    //                                 'cut_id' => $cutId,
    //                                 'scrap_weight' => $balanceWeight,
    //                             ]);

    //                             $underProduction->update(['dispatch_status' => 'scraped']);

    //                             Log::info("Scrap created for CRS cut ID {$cutId} without dependent CTL, process ID {$processId}", [
    //                                 'scrap_weight' => $balanceWeight,
    //                             ]);
    //                         }
    //                     }
    //                 }
    //             }
    //         }

    //         // Update plan status
    //         $pendingCuts = UnderProductionCut::where('plan_id', $plan->id)
    //             ->where('dispatch_status', 'Pending')
    //             ->exists();
    //         // Additional check for CTL cuts with remaining packets
    //         $hasRemainingPackets = false;
    //         if (!empty($validated['selected_cuts'])) {
    //             foreach ($validated['selected_cuts'] as $cut) {
    //                 if ($cut['process_type'] === 'ctl') {
    //                     $cutId = $cut['cut_id'];
    //                     $packingList = CtlPackingList::where('plan_id', $planId)
    //                         ->where('cut_id', $cutId)
    //                         ->first();
    //                     if ($packingList && ($packingList->complete_packet_count > 0 || $packingList->partial_packet_count > 0)) {
    //                         $hasRemainingPackets = true;
    //                         break;
    //                     }
    //                 }
    //             }
    //         }
    //         $plan->status = ($pendingCuts || $hasRemainingPackets)
    //             ? 'partially_dispatch'
    //             : 'dispatched';
    //         $plan->save();

    //         DB::commit();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Dispatch processed successfully.',
    //             'redirect_url' => route('dispatches.index'),
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('Dispatch error: ' . $e->getMessage(), [
    //             'plan_id' => $planId,
    //             'trace' => $e->getTraceAsString(),
    //         ]);
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to process dispatch: ' . $e->getMessage(),
    //         ], 500);
    //     }
    // }



    //my code , but storing the proper dis weight

//         public function store(Request $request, $planId)
// {
//     try {
//         // Validate request
//         $validated = $request->validate([
//             'plan_id' => 'required|exists:plans,id',
//             'coil_id' => 'required|exists:coils,coil_id',
//             'inward_id' => 'required|exists:inwards,inward_id',
//             'crr_no' => 'required|string|min:1|max:255|not_in:N/A',
//             'total_prod_weight' => 'required|numeric|gt:0',
//             'rem_coil_wt' => 'required|numeric|gte:0',
//             'coil_dispatch_option' => 'required_if:rem_coil_wt,>,0|in:dispatch,scrap,keep_balance',
//             'selected_cuts' => 'nullable|array',
//             'selected_cuts.*' => 'required|array',
//             'selected_cuts.*.cut_id' => 'required|integer|gt:0',
//             'selected_cuts.*.process_id' => 'required|integer|gt:0',
//             'selected_cuts.*.process_type' => 'required|in:crs,ctl',
//             'cut_balance_options' => 'required_if:selected_cuts,!=,null|array',
//             'cut_balance_options.*.*' => 'required|in:dispatch,scrap,keep_balance',
//             'gross_weights' => 'required_if:selected_cuts,!=,null|array',
//             'gross_weights.*.*' => 'required|numeric|gt:0',
//             'cut_remarks' => 'required_if:selected_cuts,!=,null|array',
//             'cut_remarks.*.*' => 'nullable|string|max:1000',
//             'complete_packet_qty' => 'required_if:selected_cuts.*.process_type,ctl|array',
//             'complete_packet_qty.*.*' => 'nullable|integer|min:0',
//             'partial_packet_qty' => 'required_if:selected_cuts.*.process_type,ctl|array',
//             'partial_packet_qty.*.*' => 'nullable|integer|min:0',
//             'vehicle_no' => 'required|string|min:1|max:255',
//             'driver_name' => 'required|string|min:1|max:255',
//             'driver_mobile' => 'required|string|regex:/^\d{10}$/',
//             'transport_date' => 'required|date',
//             'destination' => 'required|string|min:1|max:500',
//             'location' => 'nullable|string|max:255',
//             'remark' => 'nullable|string|max:1000',
//             '*' => [
//                 function ($attribute, $value, $fail) use ($request) {
//                     if (empty($request->selected_cuts) && $request->rem_coil_wt == 0) {
//                         $fail('At least one cut or coil balance must be dispatched.');
//                     }
//                 },
//             ],
//         ]);

//             // Custom validation for CTL cut remarks and packet quantities
//         if (!empty($request->selected_cuts)) {
//             foreach ($request->selected_cuts as $index => $cut) {
//                 $processId = $cut['process_id'];
//                 $cutId = $cut['cut_id'];
//                 $processType = $cut['process_type'];
//                 $remark = $request->cut_remarks[$processId][$cutId] ?? '';

//                     if ($processType === 'ctl') {
//                     if (trim($remark) === '') {
//                         return response()->json([
//                             'success' => false,
//                             'message' => "Remark is required for CTL cut ID {$cutId} in process {$processId}",
//                         ], 422);
//                     }

//                         $packingList = CtlPackingList::where('plan_id', $planId)
//                         ->where('cut_id', $cutId)
//                         ->first();

//                         if (!$packingList) {
//                         return response()->json([
//                             'success' => false,
//                             'message' => "No packing list found for CTL cut ID {$cutId}",
//                         ], 422);
//                     }

//                         $completeQty = $request->complete_packet_qty[$processId][$cutId] ?? 0;
//                     $partialQty = $request->partial_packet_qty[$processId][$cutId] ?? 0;
//                     $remainingComplete = $packingList->complete_packet_count ?? 0;
//                     $remainingPartial = $packingList->partial_packet_count ?? 0;

//                         if ($completeQty > $remainingComplete) {
//                         return response()->json([
//                             'success' => false,
//                             'message' => "Complete packet quantity ({$completeQty}) exceeds remaining complete packets ({$remainingComplete}) for CTL cut ID {$cutId}",
//                         ], 422);
//                     }

//                         if ($partialQty > $remainingPartial) {
//                         return response()->json([
//                             'success' => false,
//                             'message' => "Partial packet quantity ({$partialQty}) exceeds remaining partial packets ({$remainingPartial}) for CTL cut ID {$cutId}",
//                         ], 422);
//                     }

//                         if ($completeQty === 0 && $partialQty === 0 && ($request->cut_balance_options[$processId][$cutId] ?? 'dispatch') !== 'scrap') {
//                         return response()->json([
//                             'success' => false,
//                             'message' => "At least one packet must be dispatched or balance must be scrapped for CTL cut ID {$cutId}",
//                         ], 422);
//                     }
//                 }
//             }
//         }

//             DB::beginTransaction();

//             $plan = Plan::findOrFail($planId);
//         $grossWeights = $validated['gross_weights'] ?? [];
//         $cutRemarks = $validated['cut_remarks'] ?? [];
//         $completePacketQtys = $request->complete_packet_qty ?? [];
//         $partialPacketQtys = $request->partial_packet_qty ?? [];

//             // Handle coil dispatch
//         if ($validated['rem_coil_wt'] > 0) {
//             if ($validated['coil_dispatch_option'] === 'dispatch') {
//                 Dispatch::create([
//                     'plan_id' => $validated['plan_id'],
//                     'coil_id' => $validated['coil_id'],
//                     'user_id' => auth()->id(),
//                     'type' => 'coil',
//                     'cut_id' => $validated['coil_id'],
//                     'dispatch_option' => 'dispatch',
//                     'gross_weight' => $validated['rem_coil_wt'],
//                     'dispatched_wt' => $validated['rem_coil_wt'],
//                     'vehicle_no' => $validated['vehicle_no'],
//                     'driver_name' => $validated['driver_name'],
//                     'driver_mobile' => $validated['driver_mobile'],
//                     'transport_date' => $validated['transport_date'],
//                     'destination' => $validated['destination'],
//                     'location' => $validated['location'],
//                     'remark' => $validated['remark'],
//                     'cut_remark' => '',
//                 ]);
//                 Coil::where('coil_id', $validated['coil_id'])->update(['balance_coil' => 0]);
//             } elseif ($validated['coil_dispatch_option'] === 'scrap') {
//                 Scrap::create([
//                     'plan_id' => $validated['plan_id'],
//                     'process_id' => null,
//                     'process_type' => 'coil',
//                     'cut_id' => $validated['coil_id'],
//                     'scrap_weight' => $validated['rem_coil_wt'],
//                 ]);
//                 Coil::where('coil_id', $validated['coil_id'])->update(['balance_coil' => 0]);
//             } elseif ($validated['coil_dispatch_option'] === 'keep_balance') {
//                 Coil::where('coil_id', $validated['coil_id'])->update(['balance_coil' => $validated['rem_coil_wt']]);
//             }
//         }

//             // Handle selected cuts if provided
//         if (!empty($validated['selected_cuts'])) {
//             foreach ($validated['selected_cuts'] as $cut) {
//                 $cutId = $cut['cut_id'];
//                 $processId = $cut['process_id'];
//                 $processType = $cut['process_type'];
//                 $grossWeight = $grossWeights[$processId][$cutId] ?? null;
//                 $cutRemark = trim($cutRemarks[$processId][$cutId] ?? '');
//                 $balanceOption = $validated['cut_balance_options'][$processId][$cutId] ?? 'dispatch';

//                     if (!$grossWeight) {
//                     throw new \Exception("Gross weight missing for cut {$cutId}");
//                 }

//                     // Load cut model
//                 $cutModel = $processType === 'crs'
//                     ? PlanCrsCut::where('crs_cut_id', $cutId)->first()
//                     : PlanCtlCut::where('ctl_cut_id', $cutId)->first();

//                     if (!$cutModel) {
//                     throw new \Exception("Cut ID {$cutId} not found");
//                 }

//                     // Load UnderProductionCut
//                 $underProduction = UnderProductionCut::where('plan_id', $plan->id)
//                     ->where('process_id', $processId)
//                     ->where('cut_id', $cutId)
//                     ->where('cut_type', $processType)
//                     ->where('dispatch_status', 'Pending')
//                     ->first();

//                     if (!$underProduction) {
//                     throw new \Exception("No pending UnderProductionCut found for cut ID {$cutId} in process {$processId}");
//                 }

//                     // Get prod_weight and balance_weight
//                 $prodWeight = $underProduction->prod_weight ?? 0;
//                 $balanceWeight = $processType === 'crs' ? ($cutModel->crs_bal_weight ?? 0) : ($cutModel->ctl_bal_weight ?? 0);

//                     if ($prodWeight <= 0) {
//                     throw new \Exception("Production weight is zero or invalid for cut ID {$cutId}");
//                 }

//                     // Validate gross_weight for CRS cuts
//                 if ($processType === 'crs' && $grossWeight > ($prodWeight + $balanceWeight)) {
//                     throw new \Exception("Gross weight ({$grossWeight}) exceeds available weight (" . ($prodWeight + $balanceWeight) . ") for cut ID {$cutId}");
//                 }

//                     // Check if CRS cut has dependent CTL cuts
//                 $hasDependentCtl = $processType === 'crs'
//                     ? PlanCtlCut::where('crs_id', $cutId)->exists()
//                     : false;

//                     // Update cut table with balance weight and declare_status for CRS
//                 if ($processType === 'crs') {
//                     PlanCrsCut::where('crs_cut_id', $cutId)->update([
//                         'crs_bal_weight' => $balanceOption === 'keep_balance' ? $balanceWeight : 0,
//                         'declare_status' => $balanceOption,
//                     ]);
//                 }

//                     if ($processType === 'ctl') {
//                     // Handle packet-wise dispatching
//                     $completeQty = $completePacketQtys[$processId][$cutId] ?? 0;
//                     $partialQty = $partialPacketQtys[$processId][$cutId] ?? 0;
//                     $packingList = CtlPackingList::where('plan_id', $planId)
//                         ->where('cut_id', $cutId)
//                         ->first();

//                         if (!$packingList) {
//                         throw new \Exception("No packing list found for CTL cut ID {$cutId}");
//                     }

//                         // Use complete_packet_wt and partial_packet_wt directly as per-packet weights
//                     $completeWtPerPacket = $packingList->complete_packet_wt ?? 0;
//                     $partialWtPerPacket = $packingList->partial_packet_wt ?? 0;

//                         $dispatchedWeight = 0;
//                     $dispatchedPackets = 0;

//                         // Calculate dispatched weight based on the provided packet type
//                     if ($completeQty > 0) {
//                         $dispatchedWeight = $completeQty * $completeWtPerPacket;
//                         $dispatchedPackets = $completeQty;
//                     } elseif ($partialQty > 0) {
//                         $dispatchedWeight = $partialQty * $partialWtPerPacket;
//                         $dispatchedPackets = $partialQty;
//                     }

//                         // Update remaining packet counts
//                     $remainingComplete = $packingList->complete_packet_count - $completeQty;
//                     $remainingPartial = $packingList->partial_packet_count - $partialQty;
//                     $newBalWeight = $underProduction->bal_weight - $dispatchedWeight;

//                         // Determine declare_status and dispatch_status
//                     $declareStatus = ($remainingComplete == 0 && $remainingPartial == 0 && $newBalWeight <= 0 && $balanceOption === 'dispatch')
//                         ? 'dispatch'
//                         : 'partially_dispatch';

//                         if ($balanceOption === 'scrap' && $newBalWeight > 0) {
//                         $declareStatus = 'scrap';
//                     } elseif ($balanceOption === 'keep_balance' && ($remainingComplete > 0 || $remainingPartial > 0 || $newBalWeight > 0)) {
//                         $declareStatus = 'keep_balance';
//                     }

//                         // Update plan_ctl_cuts with declare_status
//                     PlanCtlCut::where('ctl_cut_id', $cutId)->update([
//                         'ctl_bal_weight' => $balanceOption === 'keep_balance' ? $newBalWeight : 0,
//                         'declare_status' => $declareStatus,
//                     ]);

//                         if ($dispatchedPackets > 0) {
//                         // Create Dispatch record
//                         $dispatch = Dispatch::create([
//                             'plan_id' => $validated['plan_id'],
//                             'coil_id' => $validated['coil_id'],
//                             'user_id' => auth()->id(),
//                             'type' => $processType,
//                             'process_id' => $processId,
//                             'cut_id' => $cutId,
//                             'dispatch_option' => 'dispatch',
//                             'gross_weight' => $grossWeight,
//                             'dispatched_wt' => $dispatchedWeight,
//                             'packets' => $dispatchedPackets,
//                             'ctl_bal_weight' => $balanceOption === 'dispatch' && $newBalWeight > 0 ? $newBalWeight : null,
//                             'cut_remark' => $cutRemark ?: null,
//                             'vehicle_no' => $validated['vehicle_no'],
//                             'driver_name' => $validated['driver_name'],
//                             'driver_mobile' => $validated['driver_mobile'],
//                             'transport_date' => $validated['transport_date'],
//                             'destination' => $validated['destination'],
//                             'location' => $validated['location'],
//                             'remark' => $validated['remark'],
//                         ]);

//                             // Update ctl_packing_list
//                         $packingList->update([
//                             'complete_packet_count' => $remainingComplete,
//                             'partial_packet_count' => $remainingPartial,
//                             'complete_packet_wt' => $completeWtPerPacket,
//                             'partial_packet_wt' => $partialWtPerPacket,
//                         ]);

//                             // Update under_production_cuts
//                         $dispatchStatus = ($remainingComplete == 0 && $remainingPartial == 0 && $newBalWeight <= 0 && $balanceOption === 'dispatch')
//                             ? 'dispatched'
//                             : 'Pending';

//                             $underProduction->update([
//                             'bal_weight' => max(0, $newBalWeight),
//                             'dispatch_status' => $dispatchStatus,
//                         ]);

//                             Log::info("Dispatch created for CTL cut ID {$cutId}, process ID {$processId}", [
//                             'complete_packets' => $completeQty,
//                             'partial_packets' => $partialQty,
//                             'dispatched_weight' => $dispatchedWeight,
//                             'gross_weight' => $grossWeight,
//                             'balance_weight' => $newBalWeight,
//                             'balance_option' => $balanceOption,
//                             'dispatch_id' => $dispatch->id,
//                             'cut_remark' => $cutRemark,
//                             'declare_status' => $declareStatus,
//                         ]);
//                     }

//                         // Handle balance weight for CTL cuts
//                     if ($newBalWeight > 0 && $balanceOption === 'scrap') {
//                         Scrap::create([
//                             'plan_id' => $validated['plan_id'],
//                             'process_id' => $processId,
//                             'process_type' => $processType,
//                             'cut_id' => $cutId,
//                             'scrap_weight' => $newBalWeight,
//                         ]);

//                             $underProduction->update(['dispatch_status' => 'scraped']);

//                             Log::info("Scrap created for CTL cut ID {$cutId}, process ID {$processId}", [
//                             'scrap_weight' => $newBalWeight,
//                         ]);
//                     } elseif ($balanceOption === 'dispatch' && $newBalWeight > 0 && $dispatchedPackets == 0) {
//                         $dispatch = Dispatch::create([
//                             'plan_id' => $validated['plan_id'],
//                             'coil_id' => $validated['coil_id'],
//                             'user_id' => auth()->id(),
//                             'type' => $processType,
//                             'process_id' => $processId,
//                             'cut_id' => $cutId,
//                             'dispatch_option' => 'dispatch',
//                             'gross_weight' => $newBalWeight,
//                             'dispatched_wt' => $newBalWeight,
//                             'packets' => 0,
//                             'ctl_bal_weight' => $newBalWeight,
//                             'cut_remark' => $cutRemark ?: null,
//                             'vehicle_no' => $validated['vehicle_no'],
//                             'driver_name' => $validated['driver_name'],
//                             'driver_mobile' => $validated['driver_mobile'],
//                             'transport_date' => $validated['transport_date'],
//                             'destination' => $validated['destination'],
//                             'location' => $validated['location'],
//                             'remark' => $validated['remark'],
//                         ]);

//                             // Only mark as dispatched if no packets remain and balance is fully dispatched
//                         $dispatchStatus = ($remainingComplete == 0 && $remainingPartial == 0) ? 'dispatched' : 'Pending';
//                         $underProduction->update(['dispatch_status' => $dispatchStatus]);
//                     } elseif ($balanceOption === 'keep_balance' && ($remainingComplete > 0 || $remainingPartial > 0 || $newBalWeight > 0)) {
//                         $underProduction->update(['dispatch_status' => 'Pending']);
//                     }
//                 } elseif ($processType === 'crs') {
//                     if ($hasDependentCtl) {
//                         if ($balanceOption === 'dispatch') {
//                             $dispatch = Dispatch::create([
//                                 'plan_id' => $validated['plan_id'],
//                                 'coil_id' => $validated['coil_id'],
//                                 'user_id' => auth()->id(),
//                                 'type' => $processType,
//                                 'process_id' => $processId,
//                                 'cut_id' => $cutId,
//                                 'dispatch_option' => 'dispatch',
//                                 'gross_weight' => $grossWeight,
//                                 'dispatched_wt' => $dispatch_wt, // Use grossWeight from form input
//                                 'crs_bal_weight' => $balanceWeight,
//                                 'cut_remark' => $cutRemark ?: null,
//                                 'vehicle_no' => $validated['vehicle_no'],
//                                 'driver_name' => $validated['driver_name'],
//                                 'driver_mobile' => $validated['driver_mobile'],
//                                 'transport_date' => $validated['transport_date'],
//                                 'destination' => $validated['destination'],
//                                 'location' => $validated['location'],
//                                 'remark' => $validated['remark'],
//                             ]);

//                                 $underProduction->update(['dispatch_status' => 'dispatched']);

//                                 Log::info("Dispatch created for CRS cut ID {$cutId} with dependent CTL, process ID {$processId}", [
//                                 'prod_weight' => $prodWeight,
//                                 'balance_weight' => $balanceWeight,
//                                 'gross_weight' => $grossWeight,
//                                 'dispatched_wt' => $grossWeight,
//                                 'balance_option' => $balanceOption,
//                                 'dispatch_id' => $dispatch->id,
//                                 'cut_remark' => $cutRemark,
//                             ]);
//                         } elseif ($balanceOption === 'scrap') {
//                             Scrap::create([
//                                 'plan_id' => $validated['plan_id'],
//                                 'process_id' => $processId,
//                                 'process_type' => $processType,
//                                 'cut_id' => $cutId,
//                                 'scrap_weight' => $balanceWeight,
//                             ]);

//                                 $underProduction->update(['dispatch_status' => 'scraped']);

//                                 Log::info("Scrap created for CRS cut ID {$cutId} with dependent CTL, process ID {$processId}", [
//                                 'scrap_weight' => $balanceWeight,
//                             ]);
//                         } elseif ($balanceOption === 'keep_balance') {
//                             $underProduction->update(['dispatch_status' => 'Pending']);
//                         }
//                     } else {
//                         // Independent CRS cut
//                         $dispatch = Dispatch::create([
//                             'plan_id' => $validated['plan_id'],
//                             'coil_id' => $validated['coil_id'],
//                             'user_id' => auth()->id(),
//                             'type' => $processType,
//                             'process_id' => $processId,
//                             'cut_id' => $cutId,
//                             'dispatch_option' => 'dispatch',
//                             'gross_weight' => $grossWeight,
//                             'dispatched_wt' => $grossWeight, // Use grossWeight from form input
//                             'crs_bal_weight' => $balanceOption === 'keep_balance' ? $balanceWeight : 0,
//                             'cut_remark' => $cutRemark ?: null,
//                             'vehicle_no' => $validated['vehicle_no'],
//                             'driver_name' => $validated['driver_name'],
//                             'driver_mobile' => $validated['driver_mobile'],
//                             'transport_date' => $validated['transport_date'],
//                             'destination' => $validated['destination'],
//                             'location' => $validated['location'],
//                             'remark' => $validated['remark'],
//                         ]);

//                             // Update dispatch_status based on balance option
//                         $dispatchStatus = ($balanceWeight > 0 && $balanceOption === 'keep_balance') ? 'partially_dispatch' : 'dispatched';
//                         $underProduction->update([
//                             'bal_weight' => $balanceOption === 'keep_balance' ? $balanceWeight : 0,
//                             'dispatch_status' => $dispatchStatus,
//                         ]);

//                             Log::info("Dispatch created for CRS cut ID {$cutId} without dependent CTL, process ID {$processId}", [
//                             'prod_weight' => $prodWeight,
//                             'balance_weight' => $balanceOption === 'keep_balance' ? $balanceWeight : 0,
//                             'gross_weight' => $grossWeight,
//                             'dispatched_wt' => $grossWeight,
//                             'balance_option' => $balanceOption,
//                             'dispatch_id' => $dispatch->id,
//                             'cut_remark' => $cutRemark,
//                             'dispatch_status' => $dispatchStatus,
//                         ]);

//                             if ($balanceWeight > 0 && $balanceOption === 'scrap') {
//                             Scrap::create([
//                                 'plan_id' => $validated['plan_id'],
//                                 'process_id' => $processId,
//                                 'process_type' => $processType,
//                                 'cut_id' => $cutId,
//                                 'scrap_weight' => $balanceWeight,
//                             ]);

//                                 $underProduction->update(['dispatch_status' => 'scraped']);

//                                 Log::info("Scrap created for CRS cut ID {$cutId} without dependent CTL, process ID {$processId}", [
//                                 'scrap_weight' => $balanceWeight,
//                             ]);
//                         }
//                     }
//                 }
//             }
//         }

//             // Update plan status
//         $pendingCuts = UnderProductionCut::where('plan_id', $plan->id)
//             ->where('dispatch_status', 'Pending')
//             ->exists();
//         // Additional check for CTL cuts with remaining packets
//         $hasRemainingPackets = false;
//         if (!empty($validated['selected_cuts'])) {
//             foreach ($validated['selected_cuts'] as $cut) {
//                 if ($cut['process_type'] === 'ctl') {
//                     $cutId = $cut['cut_id'];
//                     $packingList = CtlPackingList::where('plan_id', $planId)
//                         ->where('cut_id', $cutId)
//                         ->first();
//                     if ($packingList && ($packingList->complete_packet_count > 0 || $packingList->partial_packet_count > 0)) {
//                         $hasRemainingPackets = true;
//                         break;
//                     }
//                 }
//             }
//         }
//         $plan->status = ($pendingCuts || $hasRemainingPackets)
//             ? 'partially_dispatch'
//             : 'dispatched';
//         $plan->save();

//             DB::commit();

//             return response()->json([
//             'success' => true,
//             'message' => 'Dispatch processed successfully.',
//             'redirect_url' => route('dispatches.index'),
//         ]);
//     } catch (\Exception $e) {
//         DB::rollBack();
//         Log::error('Dispatch error: ' . $e->getMessage(), [
//             'plan_id' => $planId,
//             'trace' => $e->getTraceAsString(),
//         ]);
//         return response()->json([
//             'success' => false,
//             'message' => 'Failed to process dispatch: ' . $e->getMessage(),
//         ], 500);
//     }


// }

//  public function store(Request $request, $planId)
//     {
//         try {
//             // Validate request
//             $validated = $request->validate([
//                 'plan_id' => 'required|exists:plans,id',
//                 'coil_id' => 'required|exists:coils,coil_id',
//                 'inward_id' => 'required|exists:inwards,inward_id',
//                 'crr_no' => 'required|string|min:1|max:255|not_in:N/A',
//                 'total_prod_weight' => 'required|numeric|gt:0',
//                 'rem_coil_wt' => 'required|numeric|gte:0',
//                 'coil_dispatch_option' => 'required_if:rem_coil_wt,>,0|in:dispatch,scrap,keep_balance',
//                 'selected_cuts' => 'nullable|array',
//                 'selected_cuts.*' => 'required|array',
//                 'selected_cuts.*.cut_id' => 'required|integer|gt:0',
//                 'selected_cuts.*.process_id' => 'required|integer|gt:0',
//                 'selected_cuts.*.process_type' => 'required|in:crs,ctl',
//                 'cut_balance_options' => 'required_if:selected_cuts,!=,null|array',
//                 'cut_balance_options.*.*' => 'required|in:dispatch,scrap,keep_balance',
//                 'gross_weights' => 'required_if:selected_cuts,!=,null|array',
//                 'gross_weights.*.*' => 'required|numeric|gt:0',
//                 'cut_remarks' => 'required_if:selected_cuts,!=,null|array',
//                 'cut_remarks.*.*' => 'nullable|string|max:1000',
//                 'complete_packet_qty' => 'required_if:selected_cuts.*.process_type,ctl|array',
//                 'complete_packet_qty.*.*' => 'nullable|integer|min:0',
//                 'partial_packet_qty' => 'required_if:selected_cuts.*.process_type,ctl|array',
//                 'partial_packet_qty.*.*' => 'nullable|integer|min:0',
//                 'vehicle_no' => 'required|string|min:1|max:255',
//                 'driver_name' => 'required|string|min:1|max:255',
//                 'driver_mobile' => 'required|string|regex:/^\d{10}$/',
//                 'transport_date' => 'required|date',
//                 'destination' => 'required|string|min:1|max:500',
//                 'location' => 'nullable|string|max:255',
//                 'remark' => 'nullable|string|max:1000',
//                 '*' => [
//                     function ($attribute, $value, $fail) use ($request) {
//                         if (empty($request->selected_cuts) && $request->rem_coil_wt == 0) {
//                             $fail('At least one cut or coil balance must be dispatched.');
//                         }
//                     },
//                 ],
//             ]);

//             // Custom validation for CTL cut remarks and packet quantities
//             if (!empty($request->selected_cuts)) {
//                 foreach ($request->selected_cuts as $index => $cut) {
//                     $processId = $cut['process_id'];
//                     $cutId = $cut['cut_id'];
//                     $processType = $cut['process_type'];
//                     $remark = $request->cut_remarks[$processId][$cutId] ?? '';

//                     if ($processType === 'ctl') {
//                         if (trim($remark) === '') {
//                             return response()->json([
//                                 'success' => false,
//                                 'message' => "Remark is required for CTL cut ID {$cutId} in process {$processId}",
//                             ], 422);
//                         }

//                         $packingList = CtlPackingList::where('plan_id', $planId)
//                             ->where('cut_id', $cutId)
//                             ->first();

//                         if (!$packingList) {
//                             return response()->json([
//                                 'success' => false,
//                                 'message' => "No packing list found for CTL cut ID {$cutId}",
//                             ], 422);
//                         }

//                         $completeQty = $request->complete_packet_qty[$processId][$cutId] ?? 0;
//                         $partialQty = $request->partial_packet_qty[$processId][$cutId] ?? 0;
//                         $remainingComplete = $packingList->complete_packet_count ?? 0;
//                         $remainingPartial = $packingList->partial_packet_count ?? 0;

//                         if ($completeQty > $remainingComplete) {
//                             return response()->json([
//                                 'success' => false,
//                                 'message' => "Complete packet quantity ({$completeQty}) exceeds remaining complete packets ({$remainingComplete}) for CTL cut ID {$cutId}",
//                             ], 422);
//                         }

//                         if ($partialQty > $remainingPartial) {
//                             return response()->json([
//                                 'success' => false,
//                                 'message' => "Partial packet quantity ({$partialQty}) exceeds remaining partial packets ({$remainingPartial}) for CTL cut ID {$cutId}",
//                             ], 422);
//                         }

//                         if ($completeQty === 0 && $partialQty === 0 && ($request->cut_balance_options[$processId][$cutId] ?? 'dispatch') !== 'scrap') {
//                             return response()->json([
//                                 'success' => false,
//                                 'message' => "At least one packet must be dispatched or balance must be scrapped for CTL cut ID {$cutId}",
//                             ], 422);
//                         }
//                     }
//                 }
//             }

//             DB::beginTransaction();

//             $plan = Plan::findOrFail($planId);
//             $grossWeights = $validated['gross_weights'] ?? [];
//             $cutRemarks = $validated['cut_remarks'] ?? [];
//             $completePacketQtys = $request->complete_packet_qty ?? [];
//             $partialPacketQtys = $request->partial_packet_qty ?? [];

//             // Handle coil dispatch
//             if ($validated['rem_coil_wt'] > 0) {
//                 if ($validated['coil_dispatch_option'] === 'dispatch') {
//                     Dispatch::create([
//                         'plan_id' => $validated['plan_id'],
//                         'coil_id' => $validated['coil_id'],
//                         'user_id' => auth()->id(),
//                         'type' => 'coil',
//                         'cut_id' => $validated['coil_id'],
//                         'dispatch_option' => 'dispatch',
//                         'gross_weight' => $validated['rem_coil_wt'],
//                         'dispatched_wt' => $validated['rem_coil_wt'],
//                         'vehicle_no' => $validated['vehicle_no'],
//                         'driver_name' => $validated['driver_name'],
//                         'driver_mobile' => $validated['driver_mobile'],
//                         'transport_date' => $validated['transport_date'],
//                         'destination' => $validated['destination'],
//                         'location' => $validated['location'],
//                         'remark' => $validated['remark'],
//                         'cut_remark' => '',
//                     ]);
//                     Coil::where('coil_id', $validated['coil_id'])->update(['balance_coil' => 0]);
//                 } elseif ($validated['coil_dispatch_option'] === 'scrap') {
//                     Scrap::create([
//                         'plan_id' => $validated['plan_id'],
//                         'process_id' => null,
//                         'process_type' => 'coil',
//                         'cut_id' => $validated['coil_id'],
//                         'scrap_weight' => $validated['rem_coil_wt'],
//                     ]);
//                     Coil::where('coil_id', $validated['coil_id'])->update(['balance_coil' => 0]);
//                 } elseif ($validated['coil_dispatch_option'] === 'keep_balance') {
//                     Coil::where('coil_id', $validated['coil_id'])->update(['balance_coil' => $validated['rem_coil_wt']]);
//                 }
//             }

//             // Handle selected cuts if provided
//             if (!empty($validated['selected_cuts'])) {
//                 foreach ($validated['selected_cuts'] as $cut) {
//                     $cutId = $cut['cut_id'];
//                     $processId = $cut['process_id'];
//                     $processType = $cut['process_type'];
//                     $grossWeight = $grossWeights[$processId][$cutId] ?? null;
//                     $cutRemark = trim($cutRemarks[$processId][$cutId] ?? '');
//                     $balanceOption = $validated['cut_balance_options'][$processId][$cutId] ?? 'dispatch';

//                     if (!$grossWeight) {
//                         throw new \Exception("Gross weight missing for cut {$cutId}");
//                     }

//                     // Load cut model
//                     $cutModel = $processType === 'crs'
//                         ? PlanCrsCut::where('crs_cut_id', $cutId)->first()
//                         : PlanCtlCut::where('ctl_cut_id', $cutId)->first();

//                     if (!$cutModel) {
//                         throw new \Exception("Cut ID {$cutId} not found");
//                     }

//                     // Load UnderProductionCut
//                     $underProduction = UnderProductionCut::where('plan_id', $plan->id)
//                         ->where('process_id', $processId)
//                         ->where('cut_id', $cutId)
//                         ->where('cut_type', $processType)
//                         ->where('dispatch_status', 'Pending')
//                         ->first();

//                     if (!$underProduction) {
//                         throw new \Exception("No pending UnderProductionCut found for cut ID {$cutId} in process {$processId}");
//                     }

//                     // Get prod_weight and balance_weight
//                     $prodWeight = $underProduction->prod_weight ?? 0;
//                     $balanceWeight = $processType === 'crs' ? ($cutModel->crs_bal_weight ?? 0) : ($cutModel->ctl_bal_weight ?? 0);

//                     if ($prodWeight <= 0) {
//                         throw new \Exception("Production weight is zero or invalid for cut ID {$cutId}");
//                     }

//                     // Validate gross_weight for CRS cuts
//                     if ($processType === 'crs' && $grossWeight > ($prodWeight + $balanceWeight)) {
//                         throw new \Exception("Gross weight ({$grossWeight}) exceeds available weight (" . ($prodWeight + $balanceWeight) . ") for cut ID {$cutId}");
//                     }

//                     // Check if CRS cut has dependent CTL cuts
//                     $hasDependentCtl = $processType === 'crs'
//                         ? PlanCtlCut::where('crs_id', $cutId)->exists()
//                         : false;

//                     // Update cut table with balance weight and declare_status for CRS
//                     if ($processType === 'crs') {
//                         PlanCrsCut::where('crs_cut_id', $cutId)->update([
//                             'crs_bal_weight' => $balanceOption === 'keep_balance' ? $balanceWeight : 0,
//                             'declare_status' => $balanceOption,
//                         ]);
//                     }

//                     if ($processType === 'ctl') {
//                         // Handle packet-wise dispatching
//                         $completeQty = $completePacketQtys[$processId][$cutId] ?? 0;
//                         $partialQty = $partialPacketQtys[$processId][$cutId] ?? 0;
//                         $packingList = CtlPackingList::where('plan_id', $planId)
//                             ->where('cut_id', $cutId)
//                             ->first();

//                         if (!$packingList) {
//                             throw new \Exception("No packing list found for CTL cut ID {$cutId}");
//                         }

//                         // Use complete_packet_wt and partial_packet_wt directly as per-packet weights
//                         $completeWtPerPacket = $packingList->complete_packet_wt ?? 0;
//                         $partialWtPerPacket = $packingList->partial_packet_wt ?? 0;

//                         $dispatchedWeight = 0;
//                         $dispatchedPackets = 0;

//                         // Calculate dispatched weight based on the provided packet type
//                         if ($completeQty > 0) {
//                             $dispatchedWeight = $completeQty * $completeWtPerPacket;
//                             $dispatchedPackets = $completeQty;
//                         } elseif ($partialQty > 0) {
//                             $dispatchedWeight = $partialQty * $partialWtPerPacket;
//                             $dispatchedPackets = $partialQty;
//                         }

//                         // Update remaining packet counts
//                         $remainingComplete = $packingList->complete_packet_count - $completeQty;
//                         $remainingPartial = $packingList->partial_packet_count - $partialQty;
//                         $newBalWeight = $underProduction->bal_weight - $dispatchedWeight;

//                         // Determine declare_status and dispatch_status
//                         $declareStatus = ($remainingComplete == 0 && $remainingPartial == 0 && $newBalWeight <= 0 && $balanceOption === 'dispatch')
//                             ? 'dispatch'
//                             : 'partially_dispatch';

//                         if ($balanceOption === 'scrap' && $newBalWeight > 0) {
//                             $declareStatus = 'scrap';
//                         } elseif ($balanceOption === 'keep_balance' && ($remainingComplete > 0 || $remainingPartial > 0 || $newBalWeight > 0)) {
//                             $declareStatus = 'keep_balance';
//                         }

//                         // Update plan_ctl_cuts with declare_status
//                         PlanCtlCut::where('ctl_cut_id', $cutId)->update([
//                             'ctl_bal_weight' => $balanceOption === 'keep_balance' ? $newBalWeight : 0,
//                             'declare_status' => $declareStatus,
//                         ]);

//                         if ($dispatchedPackets > 0) {
//                             // Create Dispatch record
//                             $dispatch = Dispatch::create([
//                                 'plan_id' => $validated['plan_id'],
//                                 'coil_id' => $validated['coil_id'],
//                                 'user_id' => auth()->id(),
//                                 'type' => $processType,
//                                 'process_id' => $processId,
//                                 'cut_id' => $cutId,
//                                 'dispatch_option' => 'dispatch',
//                                 'gross_weight' => $grossWeight,
//                                 'dispatched_wt' => $dispatchedWeight,
//                                 'packets' => $dispatchedPackets,
//                                 'ctl_bal_weight' => $balanceOption === 'dispatch' && $newBalWeight > 0 ? $newBalWeight : null,
//                                 'cut_remark' => $cutRemark ?: null,
//                                 'vehicle_no' => $validated['vehicle_no'],
//                                 'driver_name' => $validated['driver_name'],
//                                 'driver_mobile' => $validated['driver_mobile'],
//                                 'transport_date' => $validated['transport_date'],
//                                 'destination' => $validated['destination'],
//                                 'location' => $validated['location'],
//                                 'remark' => $validated['remark'],
//                             ]);

//                             // Update ctl_packing_list
//                             $packingList->update([
//                                 'complete_packet_count' => $remainingComplete,
//                                 'partial_packet_count' => $remainingPartial,
//                                 'complete_packet_wt' => $completeWtPerPacket,
//                                 'partial_packet_wt' => $partialWtPerPacket,
//                             ]);

//                             // Update under_production_cuts
//                             $dispatchStatus = ($remainingComplete == 0 && $remainingPartial == 0 && $newBalWeight <= 0 && $balanceOption === 'dispatch')
//                                 ? 'dispatched'
//                                 : 'Pending';

//                             $underProduction->update([
//                                 'bal_weight' => max(0, $newBalWeight),
//                                 'dispatch_status' => $dispatchStatus,
//                             ]);

//                             Log::info("Dispatch created for CTL cut ID {$cutId}, process ID {$processId}", [
//                                 'complete_packets' => $completeQty,
//                                 'partial_packets' => $partialQty,
//                                 'dispatched_weight' => $dispatchedWeight,
//                                 'gross_weight' => $grossWeight,
//                                 'balance_weight' => $newBalWeight,
//                                 'balance_option' => $balanceOption,
//                                 'dispatch_id' => $dispatch->id,
//                                 'cut_remark' => $cutRemark,
//                                 'declare_status' => $declareStatus,
//                             ]);
//                         }

//                         // Handle balance weight for CTL cuts
//                         if ($newBalWeight > 0 && $balanceOption === 'scrap') {
//                             Scrap::create([
//                                 'plan_id' => $validated['plan_id'],
//                                 'process_id' => $processId,
//                                 'process_type' => $processType,
//                                 'cut_id' => $cutId,
//                                 'scrap_weight' => $newBalWeight,
//                             ]);

//                             $underProduction->update(['dispatch_status' => 'scraped']);

//                             Log::info("Scrap created for CTL cut ID {$cutId}, process ID {$processId}", [
//                                 'scrap_weight' => $newBalWeight,
//                             ]);
//                         } elseif ($balanceOption === 'dispatch' && $newBalWeight > 0 && $dispatchedPackets == 0) {
//                             $dispatch = Dispatch::create([
//                                 'plan_id' => $validated['plan_id'],
//                                 'coil_id' => $validated['coil_id'],
//                                 'user_id' => auth()->id(),
//                                 'type' => $processType,
//                                 'process_id' => $processId,
//                                 'cut_id' => $cutId,
//                                 'dispatch_option' => 'dispatch',
//                                 'gross_weight' => $newBalWeight,
//                                 'dispatched_wt' => $newBalWeight,
//                                 'packets' => 0,
//                                 'ctl_bal_weight' => $newBalWeight,
//                                 'cut_remark' => $cutRemark ?: null,
//                                 'vehicle_no' => $validated['vehicle_no'],
//                                 'driver_name' => $validated['driver_name'],
//                                 'driver_mobile' => $validated['driver_mobile'],
//                                 'transport_date' => $validated['transport_date'],
//                                 'destination' => $validated['destination'],
//                                 'location' => $validated['location'],
//                                 'remark' => $validated['remark'],
//                             ]);

//                             // Only mark as dispatched if no packets remain and balance is fully dispatched
//                             $dispatchStatus = ($remainingComplete == 0 && $remainingPartial == 0) ? 'dispatched' : 'Pending';
//                             $underProduction->update(['dispatch_status' => $dispatchStatus]);
//                         } elseif ($balanceOption === 'keep_balance' && ($remainingComplete > 0 || $remainingPartial > 0 || $newBalWeight > 0)) {
//                             $underProduction->update(['dispatch_status' => 'Pending']);
//                         }
//                     } elseif ($processType === 'crs') {
//                         if ($hasDependentCtl) {
//                             if ($balanceOption === 'dispatch') {
//                                 $dispatch_wt = $balanceWeight; // Define dispatch_wt as balance_weight only
//                                 $dispatch = Dispatch::create([
//                                     'plan_id' => $validated['plan_id'],
//                                     'coil_id' => $validated['coil_id'],
//                                     'user_id' => auth()->id(),
//                                     'type' => $processType,
//                                     'process_id' => $processId,
//                                     'cut_id' => $cutId,
//                                     'dispatch_option' => 'dispatch',
//                                     'gross_weight' => $grossWeight,
//                                     'dispatched_wt' => $dispatch_wt, // Use balance_weight only
//                                     'crs_bal_weight' => $balanceWeight,
//                                     'cut_remark' => $cutRemark ?: null,
//                                     'vehicle_no' => $validated['vehicle_no'],
//                                     'driver_name' => $validated['driver_name'],
//                                     'driver_mobile' => $validated['driver_mobile'],
//                                     'transport_date' => $validated['transport_date'],
//                                     'destination' => $validated['destination'],
//                                     'location' => $validated['location'],
//                                     'remark' => $validated['remark'],
//                                 ]);

//                                 $underProduction->update(['dispatch_status' => 'dispatched']);

//                                 Log::info("Dispatch created for CRS cut ID {$cutId} with dependent CTL, process ID {$processId}", [
//                                     'prod_weight' => $prodWeight,
//                                     'balance_weight' => $balanceWeight,
//                                     'gross_weight' => $grossWeight,
//                                     'dispatched_wt' => $dispatch_wt,
//                                     'balance_option' => $balanceOption,
//                                     'dispatch_id' => $dispatch->id,
//                                     'cut_remark' => $cutRemark,
//                                 ]);
//                             } elseif ($balanceOption === 'scrap') {
//                                 Scrap::create([
//                                     'plan_id' => $validated['plan_id'],
//                                     'process_id' => $processId,
//                                     'process_type' => $processType,
//                                     'cut_id' => $cutId,
//                                     'scrap_weight' => $balanceWeight,
//                                 ]);

//                                 $underProduction->update(['dispatch_status' => 'scraped']);

//                                 Log::info("Scrap created for CRS cut ID {$cutId} with dependent CTL, process ID {$processId}", [
//                                     'scrap_weight' => $balanceWeight,
//                                 ]);
//                             } elseif ($balanceOption === 'keep_balance') {
//                                 $underProduction->update(['dispatch_status' => 'Pending']);
//                             }
//                         } else {
//                             // Independent CRS cut
//                             $dispatch = Dispatch::create([
//                                 'plan_id' => $validated['plan_id'],
//                                 'coil_id' => $validated['coil_id'],
//                                 'user_id' => auth()->id(),
//                                 'type' => $processType,
//                                 'process_id' => $processId,
//                                 'cut_id' => $cutId,
//                                 'dispatch_option' => 'dispatch',
//                                 'gross_weight' => $grossWeight,
//                                 'dispatched_wt' => $grossWeight, // Use grossWeight for independent CRS cuts
//                                 'crs_bal_weight' => $balanceOption === 'keep_balance' ? $balanceWeight : 0,
//                                 'cut_remark' => $cutRemark ?: null,
//                                 'vehicle_no' => $validated['vehicle_no'],
//                                 'driver_name' => $validated['driver_name'],
//                                 'driver_mobile' => $validated['driver_mobile'],
//                                 'transport_date' => $validated['transport_date'],
//                                 'destination' => $validated['destination'],
//                                 'location' => $validated['location'],
//                                 'remark' => $validated['remark'],
//                             ]);

//                             // Update dispatch_status based on balance option
//                             $dispatchStatus = ($balanceWeight > 0 && $balanceOption === 'keep_balance') ? 'partially_dispatch' : 'dispatched';
//                             $underProduction->update([
//                                 'bal_weight' => $balanceOption === 'keep_balance' ? $balanceWeight : 0,
//                                 'dispatch_status' => $dispatchStatus,
//                             ]);

//                             Log::info("Dispatch created for CRS cut ID {$cutId} without dependent CTL, process ID {$processId}", [
//                                 'prod_weight' => $prodWeight,
//                                 'balance_weight' => $balanceOption === 'keep_balance' ? $balanceWeight : 0,
//                                 'gross_weight' => $grossWeight,
//                                 'dispatched_wt' => $grossWeight,
//                                 'balance_option' => $balanceOption,
//                                 'dispatch_id' => $dispatch->id,
//                                 'cut_remark' => $cutRemark,
//                                 'dispatch_status' => $dispatchStatus,
//                             ]);

//                             if ($balanceWeight > 0 && $balanceOption === 'scrap') {
//                                 Scrap::create([
//                                     'plan_id' => $validated['plan_id'],
//                                     'process_id' => $processId,
//                                     'process_type' => $processType,
//                                     'cut_id' => $cutId,
//                                     'scrap_weight' => $balanceWeight,
//                                 ]);

//                                 $underProduction->update(['dispatch_status' => 'scraped']);

//                                 Log::info("Scrap created for CRS cut ID {$cutId} without dependent CTL, process ID {$processId}", [
//                                     'scrap_weight' => $balanceWeight,
//                                 ]);
//                             }
//                         }
//                     }
//                 }
//             }

//             // Update plan status
//             $pendingCuts = UnderProductionCut::where('plan_id', $plan->id)
//                 ->where('dispatch_status', 'Pending')
//                 ->exists();
//             // Additional check for CTL cuts with remaining packets
//             $hasRemainingPackets = false;
//             if (!empty($validated['selected_cuts'])) {
//                 foreach ($validated['selected_cuts'] as $cut) {
//                     if ($cut['process_type'] === 'ctl') {
//                         $cutId = $cut['cut_id'];
//                         $packingList = CtlPackingList::where('plan_id', $planId)
//                             ->where('cut_id', $cutId)
//                             ->first();
//                         if ($packingList && ($packingList->complete_packet_count > 0 || $packingList->partial_packet_count > 0)) {
//                             $hasRemainingPackets = true;
//                             break;
//                         }
//                     }
//                 }
//             }
//             $plan->status = ($pendingCuts || $hasRemainingPackets)
//                 ? 'partially_dispatch'
//                 : 'dispatched';
//             $plan->save();

//             DB::commit();

//             return response()->json([
//                 'success' => true,
//                 'message' => 'Dispatch processed successfully.',
//                 'redirect_url' => route('dispatches.index'),
//             ]);
//         } catch (\Exception $e) {
//             DB::rollBack();
//             Log::error('Dispatch error: ' . $e->getMessage(), [
//                 'plan_id' => $planId,
//                 'trace' => $e->getTraceAsString(),
//             ]);
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to process dispatch: ' . $e->getMessage(),
//             ], 500);
//         }
//     }



public function store(Request $request, $planId)
    {
        try {
            // Validate request
            $validated = $request->validate([
                'plan_id' => 'required|exists:plans,id',
                'coil_id' => 'required|exists:coils,coil_id',
                'inward_id' => 'required|exists:inwards,inward_id',
                'crr_no' => 'required|string|min:1|max:255|not_in:N/A',
                'total_prod_weight' => 'required|numeric|gt:0',
                'rem_coil_wt' => 'required|numeric|gte:0',
                'coil_dispatch_option' => 'required_if:rem_coil_wt,>,0|in:dispatch,scrap,keep_balance',
                'selected_cuts' => 'nullable|array',
                'selected_cuts.*' => 'required|array',
                'selected_cuts.*.cut_id' => 'required|integer|gt:0',
                'selected_cuts.*.process_id' => 'required|integer|gt:0',
                'selected_cuts.*.process_type' => 'required|in:crs,ctl',
                'cut_balance_options' => 'required_if:selected_cuts,!=,null|array',
                'cut_balance_options.*.*' => 'required|in:dispatch,scrap,keep_balance',
                'gross_weights' => 'required_if:selected_cuts,!=,null|array',
                'gross_weights.*.*' => 'required|numeric|gt:0',
                'cut_remarks' => 'required_if:selected_cuts,!=,null|array',
                'cut_remarks.*.*' => 'nullable|string|max:1000',
                'complete_packet_qty' => 'required_if:selected_cuts.*.process_type,ctl|array',
                'complete_packet_qty.*.*' => 'nullable|integer|min:0',
                'partial_packet_qty' => 'required_if:selected_cuts.*.process_type,ctl|array',
                'partial_packet_qty.*.*' => 'nullable|integer|min:0',
                'vehicle_no' => 'required|string|min:1|max:255',
                'driver_name' => 'required|string|min:1|max:255',
                'driver_mobile' => 'required|string|regex:/^\d{10}$/',
                'transport_date' => 'required|date',
                'destination' => 'required|string|min:1|max:500',
                'location' => 'nullable|string|max:255',
                'remark' => 'nullable|string|max:1000',
                '*' => [
                    function ($attribute, $value, $fail) use ($request) {
                        if (empty($request->selected_cuts) && $request->rem_coil_wt == 0) {
                            $fail('At least one cut or coil balance must be dispatched.');
                        }
                    },
                ],
            ]);

            // Custom validation for CTL cut remarks and packet quantities
            if (!empty($request->selected_cuts)) {
                foreach ($request->selected_cuts as $index => $cut) {
                    $processId = $cut['process_id'];
                    $cutId = $cut['cut_id'];
                    $processType = $cut['process_type'];
                    $remark = $request->cut_remarks[$processId][$cutId] ?? '';

                    if ($processType === 'ctl') {
                        if (trim($remark) === '') {
                            return response()->json([
                                'success' => false,
                                'message' => "Remark is required for CTL cut ID {$cutId} in process {$processId}",
                            ], 422);
                        }

                        $packingList = CtlPackingList::where('plan_id', $planId)
                            ->where('cut_id', $cutId)
                            ->first();

                        if (!$packingList) {
                            return response()->json([
                                'success' => false,
                                'message' => "No packing list found for CTL cut ID {$cutId}",
                            ], 422);
                        }

                        $completeQty = $request->complete_packet_qty[$processId][$cutId] ?? 0;
                        $partialQty = $request->partial_packet_qty[$processId][$cutId] ?? 0;
                        $remainingComplete = $packingList->complete_packet_count ?? 0;
                        $remainingPartial = $packingList->partial_packet_count ?? 0;

                        if ($completeQty > $remainingComplete) {
                            return response()->json([
                                'success' => false,
                                'message' => "Complete packet quantity ({$completeQty}) exceeds remaining complete packets ({$remainingComplete}) for CTL cut ID {$cutId}",
                            ], 422);
                        }

                        if ($partialQty > $remainingPartial) {
                            return response()->json([
                                'success' => false,
                                'message' => "Partial packet quantity ({$partialQty}) exceeds remaining partial packets ({$remainingPartial}) for CTL cut ID {$cutId}",
                            ], 422);
                        }

                        if ($completeQty === 0 && $partialQty === 0 && ($request->cut_balance_options[$processId][$cutId] ?? 'dispatch') !== 'scrap') {
                            return response()->json([
                                'success' => false,
                                'message' => "At least one packet must be dispatched or balance must be scrapped for CTL cut ID {$cutId}",
                            ], 422);
                        }
                    }
                }
            }

            DB::beginTransaction();

            $plan = Plan::findOrFail($planId);
            $grossWeights = $validated['gross_weights'] ?? [];
            $cutRemarks = $validated['cut_remarks'] ?? [];
            $completePacketQtys = $request->complete_packet_qty ?? [];
            $partialPacketQtys = $request->partial_packet_qty ?? [];

            // Handle coil dispatch
            if ($validated['rem_coil_wt'] > 0) {
                if ($validated['coil_dispatch_option'] === 'dispatch') {
                    Dispatch::create([
                        'plan_id' => $validated['plan_id'],
                        'coil_id' => $validated['coil_id'],
                        'user_id' => auth()->id(),
                        'type' => 'coil',
                        'cut_id' => $validated['coil_id'],
                        'dispatch_option' => 'dispatch',
                        'gross_weight' => $validated['rem_coil_wt'],
                        'dispatched_wt' => $validated['rem_coil_wt'],
                        'vehicle_no' => $validated['vehicle_no'],
                        'driver_name' => $validated['driver_name'],
                        'driver_mobile' => $validated['driver_mobile'],
                        'transport_date' => $validated['transport_date'],
                        'destination' => $validated['destination'],
                        'location' => $validated['location'],
                        'remark' => $validated['remark'],
                        'cut_remark' => '',
                    ]);
                    Coil::where('coil_id', $validated['coil_id'])->update(['balance_coil' => 0]);
                } elseif ($validated['coil_dispatch_option'] === 'scrap') {
                    Scrap::create([
                        'plan_id' => $validated['plan_id'],
                        'process_id' => null,
                        'process_type' => 'coil',
                        'cut_id' => $validated['coil_id'],
                        'scrap_weight' => $validated['rem_coil_wt'],
                    ]);
                    Coil::where('coil_id', $validated['coil_id'])->update(['balance_coil' => 0]);
                } elseif ($validated['coil_dispatch_option'] === 'keep_balance') {
                    Coil::where('coil_id', $validated['coil_id'])->update(['balance_coil' => $validated['rem_coil_wt']]);
                }
            }

            // Handle selected cuts if provided
            if (!empty($validated['selected_cuts'])) {
                foreach ($validated['selected_cuts'] as $cut) {
                    $cutId = $cut['cut_id'];
                    $processId = $cut['process_id'];
                    $processType = $cut['process_type'];
                    $grossWeight = $grossWeights[$processId][$cutId] ?? null;
                    $cutRemark = trim($cutRemarks[$processId][$cutId] ?? '');
                    $balanceOption = $validated['cut_balance_options'][$processId][$cutId] ?? 'dispatch';

                    if (!$grossWeight) {
                        throw new \Exception("Gross weight missing for cut {$cutId}");
                    }

                    // Load cut model
                    $cutModel = $processType === 'crs'
                        ? PlanCrsCut::where('crs_cut_id', $cutId)->first()
                        : PlanCtlCut::where('ctl_cut_id', $cutId)->first();

                    if (!$cutModel) {
                        throw new \Exception("Cut ID {$cutId} not found");
                    }

                    // Load UnderProductionCut
                    $underProduction = UnderProductionCut::where('plan_id', $plan->id)
                        ->where('process_id', $processId)
                        ->where('cut_id', $cutId)
                        ->where('cut_type', $processType)
                        ->where('dispatch_status', 'Pending')
                        ->first();

                    if (!$underProduction) {
                        throw new \Exception("No pending UnderProductionCut found for cut ID {$cutId} in process {$processId}");
                    }

                    // Get prod_weight and balance_weight
                    $prodWeight = $underProduction->prod_weight ?? 0;
                    $balanceWeight = $processType === 'crs' ? ($cutModel->crs_bal_weight ?? 0) : ($cutModel->ctl_bal_weight ?? 0);

                    if ($prodWeight <= 0) {
                        throw new \Exception("Production weight is zero or invalid for cut ID {$cutId}");
                    }

                    // Validate gross_weight for CRS cuts
                    if ($processType === 'crs') {
                        $availableWeight = $processType === 'crs' && PlanCtlCut::where('crs_id', $cutId)->exists()
                            ? ($prodWeight + $balanceWeight)
                            : $prodWeight;
                        if ($grossWeight > $availableWeight) {
                            throw new \Exception("Gross weight ({$grossWeight}) exceeds available weight ({$availableWeight}) for CRS cut ID {$cutId}");
                        }
                    }

                    // Update cut table with balance weight and declare_status for CRS
                    if ($processType === 'crs') {
                        $newCrsBalWeight = $balanceOption === 'keep_balance' ? $balanceWeight : max(0, $balanceWeight - $grossWeight);
                        PlanCrsCut::where('crs_cut_id', $cutId)->update([
                            'crs_bal_weight' => $newCrsBalWeight,
                            'declare_status' => $balanceOption,
                        ]);
                    }

                    if ($processType === 'ctl') {
                        // Handle packet-wise dispatching
                        $completeQty = $completePacketQtys[$processId][$cutId] ?? 0;
                        $partialQty = $partialPacketQtys[$processId][$cutId] ?? 0;
                        $packingList = CtlPackingList::where('plan_id', $planId)
                            ->where('cut_id', $cutId)
                            ->first();

                        if (!$packingList) {
                            throw new \Exception("No packing list found for CTL cut ID {$cutId}");
                        }

                        // Use complete_packet_wt and partial_packet_wt directly as per-packet weights
                        $completeWtPerPacket = $packingList->complete_packet_wt ?? 0;
                        $partialWtPerPacket = $packingList->partial_packet_wt ?? 0;

                        $dispatchedWeight = 0;
                        $dispatchedPackets = 0;

                        // Calculate dispatched weight based on the provided packet type
                        if ($completeQty > 0) {
                            $dispatchedWeight = $completeQty * $completeWtPerPacket;
                            $dispatchedPackets = $completeQty;
                        } elseif ($partialQty > 0) {
                            $dispatchedWeight = $partialQty * $partialWtPerPacket;
                            $dispatchedPackets = $partialQty;
                        }

                        // Update remaining packet counts
                        $remainingComplete = $packingList->complete_packet_count - $completeQty;
                        $remainingPartial = $packingList->partial_packet_count - $partialQty;
                        $newBalWeight = $underProduction->bal_weight - $dispatchedWeight;

                        // Determine declare_status and dispatch_status
                        $declareStatus = ($remainingComplete == 0 && $remainingPartial == 0 && $newBalWeight <= 0 && $balanceOption === 'dispatch')
                            ? 'dispatch'
                            : 'partially_dispatch';

                        if ($balanceOption === 'scrap' && $newBalWeight > 0) {
                            $declareStatus = 'scrap';
                        } elseif ($balanceOption === 'keep_balance' && ($remainingComplete > 0 || $remainingPartial > 0 || $newBalWeight > 0)) {
                            $declareStatus = 'keep_balance';
                        }

                        // Update plan_ctl_cuts with declare_status
                        PlanCtlCut::where('ctl_cut_id', $cutId)->update([
                            'ctl_bal_weight' => $balanceOption === 'keep_balance' ? $newBalWeight : 0,
                            'declare_status' => $declareStatus,
                        ]);

                        if ($dispatchedPackets > 0) {
                            // Create Dispatch record
                            $dispatch = Dispatch::create([
                                'plan_id' => $validated['plan_id'],
                                'coil_id' => $validated['coil_id'],
                                'user_id' => auth()->id(),
                                'type' => $processType,
                                'process_id' => $processId,
                                'cut_id' => $cutId,
                                'dispatch_option' => 'dispatch',
                                'gross_weight' => $grossWeight,
                                'dispatched_wt' => $dispatchedWeight,
                                'packets' => $dispatchedPackets,
                                'ctl_bal_weight' => $balanceOption === 'dispatch' && $newBalWeight > 0 ? $newBalWeight : null,
                                'cut_remark' => $cutRemark ?: null,
                                'vehicle_no' => $validated['vehicle_no'],
                                'driver_name' => $validated['driver_name'],
                                'driver_mobile' => $validated['driver_mobile'],
                                'transport_date' => $validated['transport_date'],
                                'destination' => $validated['destination'],
                                'location' => $validated['location'],
                                'remark' => $validated['remark'],
                            ]);

                            // Update ctl_packing_list
                            $packingList->update([
                                'complete_packet_count' => $remainingComplete,
                                'partial_packet_count' => $remainingPartial,
                                'complete_packet_wt' => $completeWtPerPacket,
                                'partial_packet_wt' => $partialWtPerPacket,
                            ]);

                            // Update under_production_cuts
                            $dispatchStatus = ($remainingComplete == 0 && $remainingPartial == 0 && $newBalWeight <= 0 && $balanceOption === 'dispatch')
                                ? 'dispatched'
                                : 'Pending';

                            $underProduction->update([
                                'bal_weight' => max(0, $newBalWeight),
                                'dispatch_status' => $dispatchStatus,
                            ]);

                            Log::info("Dispatch created for CTL cut ID {$cutId}, process ID {$processId}", [
                                'complete_packets' => $completeQty,
                                'partial_packets' => $partialQty,
                                'dispatched_weight' => $dispatchedWeight,
                                'gross_weight' => $grossWeight,
                                'balance_weight' => $newBalWeight,
                                'balance_option' => $balanceOption,
                                'dispatch_id' => $dispatch->id,
                                'cut_remark' => $cutRemark,
                                'declare_status' => $declareStatus,
                            ]);
                        }

                        // Handle balance weight for CTL cuts
                        if ($newBalWeight > 0 && $balanceOption === 'scrap') {
                            Scrap::create([
                                'plan_id' => $validated['plan_id'],
                                'process_id' => $processId,
                                'process_type' => $processType,
                                'cut_id' => $cutId,
                                'scrap_weight' => $newBalWeight,
                            ]);

                            $underProduction->update(['dispatch_status' => 'scraped']);

                            Log::info("Scrap created for CTL cut ID {$cutId}, process ID {$processId}", [
                                'scrap_weight' => $newBalWeight,
                            ]);
                        } elseif ($balanceOption === 'dispatch' && $newBalWeight > 0 && $dispatchedPackets == 0) {
                            $dispatch = Dispatch::create([
                                'plan_id' => $validated['plan_id'],
                                'coil_id' => $validated['coil_id'],
                                'user_id' => auth()->id(),
                                'type' => $processType,
                                'process_id' => $processId,
                                'cut_id' => $cutId,
                                'dispatch_option' => 'dispatch',
                                'gross_weight' => $newBalWeight,
                                'dispatched_wt' => $newBalWeight,
                                'packets' => 0,
                                'ctl_bal_weight' => $newBalWeight,
                                'cut_remark' => $cutRemark ?: null,
                                'vehicle_no' => $validated['vehicle_no'],
                                'driver_name' => $validated['driver_name'],
                                'driver_mobile' => $validated['driver_mobile'],
                                'transport_date' => $validated['transport_date'],
                                'destination' => $validated['destination'],
                                'location' => $validated['location'],
                                'remark' => $validated['remark'],
                            ]);

                            // Only mark as dispatched if no packets remain and balance is fully dispatched
                            $dispatchStatus = ($remainingComplete == 0 && $remainingPartial == 0) ? 'dispatched' : 'Pending';
                            $underProduction->update(['dispatch_status' => $dispatchStatus]);
                        } elseif ($balanceOption === 'keep_balance' && ($remainingComplete > 0 || $remainingPartial > 0 || $newBalWeight > 0)) {
                            $underProduction->update(['dispatch_status' => 'Pending']);
                        }
                    } elseif ($processType === 'crs') {
                        // Check if CRS cut has dependent CTL cuts
                        $hasDependentCtl = PlanCtlCut::where('crs_id', $cutId)->exists();

                        if ($balanceOption === 'dispatch') {
                            // Validate that balanceWeight is sufficient for dispatching
                            if ($balanceWeight <= 0) {
                                throw new \Exception("Balance weight is zero or negative for CRS cut ID {$cutId}, cannot dispatch");
                            }

                            $dispatch_wt = $balanceWeight; // Define dispatch_wt as balance_weight
                            $dispatch = Dispatch::create([
                                'plan_id' => $validated['plan_id'],
                                'coil_id' => $validated['coil_id'],
                                'user_id' => auth()->id(),
                                'type' => $processType,
                                'process_id' => $processId,
                                'cut_id' => $cutId,
                                'dispatch_option' => 'dispatch',
                                'gross_weight' => $grossWeight,
                                'dispatched_wt' => $dispatch_wt, // Use balance_weight for all CRS cuts
                                'crs_bal_weight' => $balanceOption === 'keep_balance' ? $balanceWeight : 0,
                                'cut_remark' => $cutRemark ?: null,
                                'vehicle_no' => $validated['vehicle_no'],
                                'driver_name' => $validated['driver_name'],
                                'driver_mobile' => $validated['driver_mobile'],
                                'transport_date' => $validated['transport_date'],
                                'destination' => $validated['destination'],
                                'location' => $validated['location'],
                                'remark' => $validated['remark'],
                            ]);

                            // Update dispatch_status based on balance option
                            $dispatchStatus = ($balanceWeight > 0 && $balanceOption === 'keep_balance') ? 'partially_dispatch' : 'dispatched';
                            $underProduction->update([
                                'bal_weight' => $balanceOption === 'keep_balance' ? $balanceWeight : 0,
                                'dispatch_status' => $dispatchStatus,
                            ]);

                            Log::info("Dispatch created for CRS cut ID {$cutId}, process ID {$processId}", [
                                'prod_weight' => $prodWeight,
                                'balance_weight' => $balanceWeight,
                                'gross_weight' => $grossWeight,
                                'dispatched_wt' => $dispatch_wt,
                                'balance_option' => $balanceOption,
                                'dispatch_id' => $dispatch->id,
                                'cut_remark' => $cutRemark,
                                'dispatch_status' => $dispatchStatus,
                                'has_dependent_ctl' => $hasDependentCtl,
                            ]);
                        } elseif ($balanceOption === 'scrap') {
                            Scrap::create([
                                'plan_id' => $validated['plan_id'],
                                'process_id' => $processId,
                                'process_type' => $processType,
                                'cut_id' => $cutId,
                                'scrap_weight' => $balanceWeight,
                            ]);

                            $underProduction->update(['dispatch_status' => 'scraped']);

                            Log::info("Scrap created for CRS cut ID {$cutId}, process ID {$processId}", [
                                'scrap_weight' => $balanceWeight,
                            ]);
                        } elseif ($balanceOption === 'keep_balance') {
                            $underProduction->update(['dispatch_status' => 'Pending']);
                        }
                    }
                }
            }

            // Update plan status
            $pendingCuts = UnderProductionCut::where('plan_id', $plan->id)
                ->where('dispatch_status', 'Pending')
                ->exists();
            // Additional check for CTL cuts with remaining packets
            $hasRemainingPackets = false;
            if (!empty($validated['selected_cuts'])) {
                foreach ($validated['selected_cuts'] as $cut) {
                    if ($cut['process_type'] === 'ctl') {
                        $cutId = $cut['cut_id'];
                        $packingList = CtlPackingList::where('plan_id', $planId)
                            ->where('cut_id', $cutId)
                            ->first();
                        if ($packingList && ($packingList->complete_packet_count > 0 || $packingList->partial_packet_count > 0)) {
                            $hasRemainingPackets = true;
                            break;
                        }
                    }
                }
            }
            $plan->status = ($pendingCuts || $hasRemainingPackets)
                ? 'partially_dispatch'
                : 'dispatched';
            $plan->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Dispatch processed successfully.',
                'redirect_url' => route('dispatches.index'),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Dispatch error: ' . $e->getMessage(), [
                'plan_id' => $planId,
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to process dispatch: ' . $e->getMessage(),
            ], 500);
        }
    }




    public function showTransportation(Request $request, $plan_id)
    {
        Log::info('Showing transportation details for plan_id: ' . $plan_id);

        $plan = Plan::findOrFail($plan_id);
        $dispatches = Dispatch::where('plan_id', $plan_id)->get();

        if ($dispatches->isEmpty()) {
            Log::warning('No dispatch records found for plan_id: ' . $plan_id);
        }

        // Get selected processes from dispatch records
        $selected_processes = $dispatches->where('type', 'process')
            ->pluck('process_id')
            ->filter()
            ->unique()
            ->values()
            ->toArray();
        Log::info('Selected processes: ', $selected_processes);

        // Use the first dispatch for coil-related data
        $dispatch = $dispatches->first();

        // Initialize process_details
        $process_details = [];
        $total_prod_wt = 0;

        // Populate process_details from dispatches
        foreach ($selected_processes as $process_id) {
            $processDispatches = $dispatches->where('type', 'process')->where('process_id', $process_id);
            $process = $plan->processes()->where('process_id', $process_id)->first();
            $production_line = $process ? strtoupper($process->process_type) : 'UNKNOWN';

            $cut_details = [];
            foreach ($processDispatches as $processDispatch) {
                if (!$processDispatch->cut_id) {
                    continue;
                }

                $balance_weight = $production_line === 'CRS' ? ($processDispatch->crs_bal_weight ?? 0) : ($processDispatch->ctl_bal_weight ?? 0);
                $status = $processDispatch->dispatch_option === 'scrap' ? 'Scrap' : ($processDispatch->dispatch_option === 'dispatch' && $balance_weight > 0 ? 'Dispatched' : 'Balance');

                $cut_data = [
                    'cut_id' => $processDispatch->cut_id,
                    'prod_weight' => number_format($processDispatch->total_prod_wt ?? 0, 3),
                    'gross_weight' => number_format($processDispatch->gross_weight ?? 0, 3),
                    'balance_weight' => number_format($balance_weight, 3),
                    'status' => $status,
                    'quantity' => $processDispatch->coil_qty ?? ($processDispatch->qty_per_packet ?? 0),
                    'packets' => $processDispatch->packets ?? ($processDispatch->packet_count ?? 0),
                ];

                // Add CRS or CTL specific fields
                if ($production_line === 'CRS') {
                    $crs_cut = PlanCrsCut::where('crs_cut_id', $processDispatch->cut_id)->first();
                    $cut_data['cut_width'] = number_format($crs_cut->cut_width ?? 0, 2);
                } elseif ($production_line === 'CTL') {
                    $ctl_cut = PlanCtlCut::where('ctl_cut_id', $processDispatch->cut_id)->first();
                    $cut_data['width'] = number_format($ctl_cut->width ?? 0, 2);
                    $cut_data['length'] = number_format($ctl_cut->length ?? 0, 2);
                }

                $cut_details[] = $cut_data;
                $total_prod_wt += $processDispatch->total_prod_wt ?? 0;
            }

            if (!empty($cut_details)) {
                $process_details["process_{$process_id}"] = [
                    'name' => "Process {$process_id} ({$production_line})",
                    'production_line' => $production_line,
                    'balance_option' => $processDispatch->dispatch_option ?? 'dispatch',
                    'cuts' => $cut_details,
                ];
            }
        }

        Log::info('Process details: ', $process_details);

        return view('admin.dispatch.transport', [
            'plan_id' => $plan_id,
            'inward_id' => $dispatch->inward_id ?? $plan->inward_id ?? '',
            'coil_id' => $dispatch->coil_id ?? $plan->coil_id ?? '',
            'crr_no' => $dispatch->crr_no ?? $plan->coil->crr_no ?? 'N/A',
            'grade' => $plan->grade->grade_name ?? 'N/A',
            'width' => $plan->coil->width ?? 0,
            'thickness' => $plan->coil->thickness ?? 0,
            'net_weight' => $plan->coil->net_weight ?? 0,
            'balance_weight' => $plan->coil->balance_coil ?? 0,
            'client_name' => $plan->client->client_name ?? 'N/A',
            'coil_dispatch_option' => $dispatch->dispatch_option ?? 'keep_balance',
            'plan_status' => $plan->status ?? 'Pending',
            'selected_processes' => $selected_processes,
            'process_details' => $process_details,
            'success_message' => 'Dispatch processed successfully.',
            'total_prod_wt' => number_format($total_prod_wt, 3),
        ]);
    }

    public function updateTransportation(Request $request)
    {
        dd('hi');
        Log::info('Update transportation request:', $request->all());

        $validated = $request->validate([
            'plan_id' => 'required|integer|exists:plans,id',
            'coil_id' => 'required|exists:coils,coil_id',
            'inward_id' => 'required|exists:inwards,inward_id',
            'crr_no' => 'required|string',
            'total_prod_wt' => 'required|',
            'rem_coil_wt' => 'required|numeric|min:0',
            'coil_dispatch_option' => 'required|in:dispatch,scrap,keep_balance',
            'vehicle_no' => 'required|string|max:255',
            'driver_name' => 'required|string|max:255',
            'transport_date' => 'required|date',
            'destination' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'remark' => 'nullable|string|max:1000',
            'selected_processes' => 'required|array',
            'selected_processes.*' => 'integer|exists:plan_processes,process_id',
            'action' => 'required|in:submit,submit_and_dispatch,dispatch_only',
        ]);

        // Update dispatch records
        $dispatches = Dispatch::where('plan_id', $validated['plan_id'])
            ->where('coil_id', $validated['coil_id'])
            ->where('inward_id', $validated['inward_id'])
            ->where('status', 'pending')
            ->get();

        if ($dispatches->isEmpty()) {
            Log::error('No pending dispatch records found for plan_id: ' . $validated['plan_id']);
            return redirect()->back()->with('error', 'No pending dispatch records found.');
        }

        foreach ($dispatches as $dispatch) {
            $dispatch->update([
                'vehicle_no' => $validated['vehicle_no'],
                'driver_name' => $validated['driver_name'],
                'transport_date' => $validated['transport_date'],
                'destination' => $validated['destination'],
                'location' => $validated['location'],
                'remark' => $validated['remark'],
                'status' => $validated['action'] === 'submit_and_dispatch' ? 'dispatched' : 'submitted',
            ]);
        }

        return redirect()->route('dispatches.index')->with('success', 'Transportation details updated successfully.');
    }
    
    public function transportation()
    {

        return view('admin.dispatch.transport');
    }

    public function history()
    {
        try {
            $dispatches = Dispatch::with(['plan', 'user'])->latest()->get();
            return view('admin.dispatch.history', compact('dispatches'));
        } catch (\Exception $e) {
            Log::error('Error in DispatchController@history', [
                'error' => $e->getMessage(),
            ]);
            return redirect()->back()
                ->with('error', 'Failed to load dispatch history: ' . $e->getMessage());
        }
    }




    //MAM CODE
    // public function readyToDispatch($id)
    // {
    //     try {
    //         // Load the plan with related data
    //         $plan = Plan::with([
    //             'client',
    //             'coil',
    //             'grade',
    //             'processes.crsCuts.underProductionCuts' => fn($query) => $query->where('cut_type', 'crs')->where('dispatch_status', 'Pending'),
    //             'processes.ctlCuts.underProductionCuts' => fn($query) => $query->where('cut_type', 'ctl')->where('dispatch_status', 'Pending'),
    //             'processes.crsCuts',
    //             'processes.ctlCuts',
    //             'dispatches',
    //         ])->findOrFail($id);

    //         // Collect all cuts (CTL first, then CRS) into a single array
    //         $cuts = [];
    //         $totalProdWeight = 0;
    //         $crsCutsToRemove = []; // Track CRS cuts to remove based on crs_bal_weight

    //         // Step 1: Collect all CTL cuts
    //         foreach ($plan->processes as $process) {
    //             if ($process->process_type === 'ctl') {
    //                 foreach ($process->ctlCuts as $cut) {
    //                     $underProduction = $cut->underProductionCuts->first();
    //                     if (!$underProduction) {
    //                         continue; // Skip if no pending UnderProductionCut
    //                     }

    //                     // Store crs_id for later CRS cut filtering
    //                     if (!is_null($cut->crs_id) && ($cut->crsCut && ($cut->crsCut->crs_bal_weight ?? 0) <= 0)) {
    //                         $crsCutsToRemove[] = $cut->crs_id;
    //                     }

    //                     // Fetch packet data from ctl_packing_list
    //                     $packingList = \App\Models\CtlPackingList::where('plan_id', $plan->id)
    //                         ->where('cut_id', $cut->ctl_cut_id)
    //                         ->first();

    //                     if (!$packingList) {
    //                         continue; // Skip if no packing list entry
    //                     }

    //                     // Packet data
    //                     $completePerPacketQty = $packingList->per_packet_qty ?? 0;
    //                     $partialPerPacketQty = $packingList->partial_packet_qty ?? 0;
    //                     $completePacketCount = $packingList->complete_packet_count ?? 0;
    //                     $partialPacketCount = $packingList->partial_packet_count ?? 0;
    //                     $completePacketWt = $packingList->complete_packet_wt ?? 0;
    //                     $partialPacketWt = $packingList->partial_packet_wt ?? 0;

    //                     // Calculate dispatched packets (assumed logic; adjust based on your dispatch tracking)
    //                     // For this example, assume dispatched packets are tracked in a separate logic or table
    //                     // Here, we assume all packets are available unless dispatched (simplified)
    //                     $remainingCompletePackets = $completePacketCount; // Adjust with actual dispatched count
    //                     $remainingPartialPackets = $partialPacketCount;  // Adjust with actual dispatched count

    //                     // Skip fully dispatched CTL cuts
    //                     if ($remainingCompletePackets == 0 && $remainingPartialPackets == 0) {
    //                         $underProduction->dispatch_status = 'dispatched';
    //                         $underProduction->save();
    //                         continue;
    //                     }

    //                     // Calculate weight per unit for gross weight calculation
    //                     $weightPerUnit = ($underProduction->prod_qty > 0) ? ($underProduction->prod_weight / $underProduction->prod_qty) : 0.001;

    //                     // Include CTL cut
    //                     $cuts[] = [
    //                         'process_id' => $process->process_id,
    //                         'process_type' => $process->process_type,
    //                         'cut_id' => $cut->ctl_cut_id,
    //                         'cut_width' => $cut->cut_width,
    //                         'cut_length' => $cut->cut_length,
    //                         'quantity' => $underProduction->prod_qty ?? 0,
    //                         'prod_weight' => $underProduction->prod_weight ?? 0,
    //                         'complete_per_packet_qty' => $completePerPacketQty,
    //                         'remaining_complete_packets' => $remainingCompletePackets,
    //                         'partial_per_packet_qty' => $partialPerPacketQty,
    //                         'remaining_partial_packets' => $remainingPartialPackets,
    //                         'complete_packet_wt' => $completePacketWt,
    //                         'partial_packet_wt' => $partialPacketWt,
    //                         'weight_per_unit' => $weightPerUnit,
    //                         'balance_weight' => $cut->ctl_bal_weight ?? 0,
    //                         'scrap' => \App\Models\Scrap::where('process_id', $process->process_id)
    //                             ->where('process_type', 'ctl')
    //                             ->where('cut_id', $cut->ctl_cut_id)
    //                             ->first(),
    //                         'show_checkbox' => true,
    //                         'new_plan_id' => null,
    //                     ];
    //                     $totalProdWeight += $underProduction->prod_weight ?? 0;
    //                 }
    //             }
    //         }

    //         // Step 2: Collect CRS cuts, excluding those marked for removal
    //         foreach ($plan->processes as $process) {
    //             if ($process->process_type === 'crs') {
    //                 foreach ($process->crsCuts as $cut) {
    //                     $underProduction = $cut->underProductionCuts->first();
    //                     if (!$underProduction) {
    //                         continue; // Skip if no pending UnderProductionCut
    //                     }

    //                     // Skip CRS cut if its crs_cut_id is in crsCutsToRemove
    //                     if (in_array($cut->crs_cut_id, $crsCutsToRemove)) {
    //                         $underProduction->dispatch_status = 'dispatched';
    //                         $underProduction->save();
    //                         continue;
    //                     }

    //                     // Check if CRS cut exists in plan_history
    //                     $planHistory = \App\Models\PlanHistory::where('crs_cut_id', $cut->crs_cut_id)
    //                         ->whereNull('deleted_at')
    //                         ->first();

    //                     // Determine if CRS cut has dependent CTL cuts
    //                     $hasDependentCtl = \App\Models\PlanCtlCut::where('crs_id', $cut->crs_cut_id)
    //                         ->exists();

    //                     // Calculate balance weight for independent CRS cuts
    //                     $balanceWeight = $cut->crs_bal_weight ?? 0;
    //                     $prodWeight = $underProduction->prod_weight ?? 0;
    //                     if (!$hasDependentCtl) {
    //                         $prodQty = $underProduction->prod_qty ?? 0;
    //                         $totalQty = $cut->quantity ?? 1; // Avoid division by zero
    //                         $totalWeight = $cut->weight ?? 0;
    //                         $isScrap = \App\Models\Scrap::where('process_id', $process->process_id)
    //                             ->where('process_type', 'crs')
    //                             ->where('cut_id', $cut->crs_cut_id)
    //                             ->exists();

    //                         if ($isScrap || $prodQty >= $totalQty) {
    //                             if ($cut->crs_bal_weight == 0) {
    //                                 $balanceWeight = 0;
    //                             }
    //                             // Set to 0 if scrap or fully produced
    //                             $prodWeight = $underProduction->prod_weight ?? 0;
    //                         } else {
    //                             $balanceWeight = $totalQty > 0 ? ($totalWeight * (1 - $prodQty / $totalQty)) : $totalWeight;
    //                             $prodWeight = $cut->crs_bal_weight ?? 0;
    //                         }
    //                     }

    //                     // Include CRS cut
    //                     $cuts[] = [
    //                         'process_id' => $process->process_id,
    //                         'process_type' => $process->process_type,
    //                         'cut_id' => $cut->crs_cut_id,
    //                         'cut_width' => $cut->cut_width,
    //                         'quantity' => $underProduction->prod_qty ?? 0,
    //                         'prod_weight' => $prodWeight,
    //                         'gross_weight' => $underProduction->gross_weight ?? 0,
    //                         'balance_weight' => $balanceWeight,
    //                         'scrap' => \App\Models\Scrap::where('process_id', $process->process_id)
    //                             ->where('process_type', 'crs')
    //                             ->where('cut_id', $cut->crs_cut_id)
    //                             ->first(),
    //                         'show_checkbox' => true,
    //                         'new_plan_id' => $planHistory ? $planHistory->new_plan_id : null,
    //                     ];
    //                     $totalProdWeight += $underProduction->prod_weight ?? 0;
    //                 }
    //             }
    //         }

    //         // Determine if the plan is fully dispatched
    //         $isFullyDispatched = !\App\Models\UnderProductionCut::where('plan_id', $plan->id)
    //             ->where('dispatch_status', 'Pending')
    //             ->exists();

    //         // Log cuts for debugging
    //         \Log::info('Dispatch cuts loaded', [
    //             'plan_id' => $id,
    //             'cuts_count' => count($cuts),
    //             'total_prod_weight' => $totalProdWeight,
    //             'is_fully_dispatched' => $isFullyDispatched,
    //         ]);

    //         return view('admin.dispatch.dispatch', compact('plan', 'cuts', 'totalProdWeight', 'isFullyDispatched'));
    //     } catch (\Exception $e) {
    //         \Log::error('Failed to load dispatch page', [
    //             'plan_id' => $id,
    //             'error' => $e->getMessage(),
    //             'trace' => $e->getTraceAsString(),
    //         ]);
    //         return redirect()->back()->with('error', 'Failed to load dispatch page: ' . $e->getMessage());
    //     }
    // }


    // MY CODE
    public function readyToDispatch($id)
    {
        try {
            $plan = Plan::with([
                'client',
                'coil',
                'grade',
                'processes.crsCuts.underProductionCuts' => fn($query) => $query->where('cut_type', 'crs')->where('dispatch_status', 'Pending'),
                'processes.ctlCuts.underProductionCuts' => fn($query) => $query->where('cut_type', 'ctl')->where('dispatch_status', 'Pending'),
                'processes.crsCuts',
                'processes.ctlCuts',
                'dispatches',
            ])->findOrFail($id);

            $cuts = [];
            $totalProdWeight = 0;
            $crsCutsToRemove = [];

            foreach ($plan->processes as $process) {
                if ($process->process_type === 'ctl') {
                    foreach ($process->ctlCuts as $cut) {
                        $underProduction = $cut->underProductionCuts->first();
                        if (!$underProduction) {
                            continue;
                        }

                        if (!is_null($cut->crs_id) && ($cut->crsCut && ($cut->crsCut->crs_bal_weight ?? 0) <= 0)) {
                            $crsCutsToRemove[] = $cut->crs_id;
                        }

                        $packingList = \App\Models\CtlPackingList::where('plan_id', $plan->id)
                            ->where('cut_id', $cut->ctl_cut_id)
                            ->first();

                        if (!$packingList) {
                            continue;
                        }

                        $completePerPacketQty = $packingList->per_packet_qty ?? 0;
                        $partialPerPacketQty = $packingList->partial_packet_qty ?? 0;
                        $completePacketCount = $packingList->complete_packet_count ?? 0;
                        $partialPacketCount = $packingList->partial_packet_count ?? 0;
                        $completePacketWt = $packingList->complete_packet_wt ?? 0;
                        $partialPacketWt = $packingList->partial_packet_wt ?? 0;

                        $remainingCompletePackets = $completePacketCount;
                        $remainingPartialPackets = $partialPacketCount;

                        if ($remainingCompletePackets == 0 && $remainingPartialPackets == 0) {
                            $underProduction->dispatch_status = 'dispatched';
                            $underProduction->save();
                            continue;
                        }

                        $weightPerUnit = ($underProduction->prod_qty > 0) ? ($underProduction->prod_weight / $underProduction->prod_qty) : 0.001;

                        $cuts[] = [
                            'process_id' => $process->process_id,
                            'process_type' => $process->process_type,
                            'cut_id' => $cut->ctl_cut_id,
                            'cut_width' => $cut->cut_width,
                            'cut_length' => $cut->cut_length,
                            'quantity' => $underProduction->prod_qty ?? 0,
                            'prod_weight' => $underProduction->prod_weight ?? 0,
                            'complete_per_packet_qty' => $completePerPacketQty,
                            'remaining_complete_packets' => $remainingCompletePackets,
                            'partial_per_packet_qty' => $partialPerPacketQty,
                            'remaining_partial_packets' => $remainingPartialPackets,
                            'complete_packet_wt' => $completePacketWt,
                            'partial_packet_wt' => $partialPacketWt,
                            'weight_per_unit' => $weightPerUnit,
                            'balance_weight' => $cut->ctl_bal_weight ?? 0,
                            'scrap' => \App\Models\Scrap::where('process_id', $process->process_id)
                                ->where('process_type', 'ctl')
                                ->where('cut_id', $cut->ctl_cut_id)
                                ->first(),
                            'show_checkbox' => true,
                            'new_plan_id' => null,
                        ];
                        $totalProdWeight += $underProduction->prod_weight ?? 0;
                    }
                }
            }

            foreach ($plan->processes as $process) {
                if ($process->process_type === 'crs') {
                    foreach ($process->crsCuts as $cut) {
                        $underProduction = $cut->underProductionCuts->first();
                        if (!$underProduction) {
                            continue;
                        }

                        if (in_array($cut->crs_cut_id, $crsCutsToRemove)) {
                            $underProduction->dispatch_status = 'dispatched';
                            $underProduction->save();
                            continue;
                        }

                        $planHistory = \App\Models\PlanHistory::where('crs_cut_id', $cut->crs_cut_id)
                            ->whereNull('deleted_at')
                            ->first();

                        $hasDependentCtl = \App\Models\PlanCtlCut::where('crs_id', $cut->crs_cut_id)
                            ->exists();

                        $balanceWeight = $cut->crs_bal_weight ?? 0;
                        $prodWeight = $underProduction->prod_weight ?? 0;

                        if (!$hasDependentCtl) {
                            $prodQty = $underProduction->prod_qty ?? 0;
                            $totalQty = $cut->quantity ?? 1;
                            $totalWeight = $cut->weight ?? 0;
                            $isScrap = \App\Models\Scrap::where('process_id', $process->process_id)
                                ->where('process_type', 'crs')
                                ->where('cut_id', $cut->crs_cut_id)
                                ->exists();

                            if ($isScrap || $prodQty >= $totalQty) {
                                if ($cut->crs_bal_weight == 0) {
                                    $balanceWeight = 0;
                                }
                                $prodWeight = $underProduction->prod_weight ?? 0;
                            } else {
                                $balanceWeight = $totalQty > 0 ? ($totalWeight * (1 - $prodQty / $totalQty)) : $totalWeight;
                                $prodWeight = $underProduction->prod_weight ?? 0; // Fixed to use prod_weight
                            }
                        }

                        $cuts[] = [
                            'process_id' => $process->process_id,
                            'process_type' => $process->process_type,
                            'cut_id' => $cut->crs_cut_id,
                            'cut_width' => $cut->cut_width,
                            'quantity' => $underProduction->prod_qty ?? 0,
                            'prod_weight' => $prodWeight,
                            'gross_weight' => $underProduction->gross_weight ?? 0,
                            'balance_weight' => $balanceWeight,
                            'scrap' => \App\Models\Scrap::where('process_id', $process->process_id)
                                ->where('process_type', 'crs')
                                ->where('cut_id', $cut->crs_cut_id)
                                ->first(),
                            'show_checkbox' => true,
                            'new_plan_id' => $planHistory ? $planHistory->new_plan_id : null,
                        ];
                        $totalProdWeight += $underProduction->prod_weight ?? 0;
                    }
                }
            }

            $isFullyDispatched = !\App\Models\UnderProductionCut::where('plan_id', $plan->id)
                ->where('dispatch_status', 'Pending')
                ->exists();

            \Log::info('Dispatch cuts loaded', [
                'plan_id' => $id,
                'cuts_count' => count($cuts),
                'total_prod_weight' => $totalProdWeight,
                'is_fully_dispatched' => $isFullyDispatched,
            ]);

            return view('admin.dispatch.dispatch', compact('plan', 'cuts', 'totalProdWeight', 'isFullyDispatched'));
        } catch (\Exception $e) {
            \Log::error('Failed to load dispatch page', [
                'plan_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->with('error', 'Failed to load dispatch page: ' . $e->getMessage());
        }
    }

    public function updateTransportation1(Request $request)
    {
        Log::info('Update transportation request:', $request->all());

        // Clean plan_id if malformed (e.g., "1?plan_id=1" → "1")
        $planId = $request->plan_id;
        if (strpos($planId, '?') !== false) {
            $planId = explode('?', $planId)[0];
            Log::warning('Malformed plan_id cleaned:', ['original' => $request->plan_id, 'cleaned' => $planId]);
        }

        // Log inward_id for debugging
        if (!$request->has('inward_id') || empty($request->inward_id)) {
            Log::warning('Inward ID missing or empty in request');
        } else {
            Log::info('Inward ID received:', ['inward_id' => $request->inward_id]);
        }

        // Validate request, aligning with storeTransportation
        $validator = Validator::make(array_merge($request->all(), ['plan_id' => $planId]), [
            'plan_id' => 'required|exists:plans,id',
            'coil_id' => 'required|exists:coils,coil_id',
            'inward_id' => 'required|exists:inwards,inward_id',
            'crr_no' => 'required|string',
            'total_prod_wt' => 'required|numeric|min:0',
            'rem_coil_wt' => 'required|numeric|min:0',
            'coil_dispatch_option' => 'required|in:dispatch,scrap,keep_balance',
            'selected_processes' => 'sometimes|array',
            'selected_processes.*' => 'exists:plan_processes,process_id',
            'vehicle_no' => 'required|string|max:255',
            'driver_name' => 'required|string|max:255',
            'transport_date' => 'required|date',
            'destination' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'remark' => 'nullable|string|max:1000',
            'action' => 'required|in:submit,submit_and_dispatch,dispatch_only',
        ]);

        if ($validator->fails()) {
            Log::error('Validation failed:', $validator->errors()->toArray());
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: ' . $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $plan = Plan::with(['processes'])->findOrFail($planId);

            // Convert selected_processes string to array if needed
            $selectedProcesses = $request->selected_processes;
            if (is_string($selectedProcesses)) {
                $selectedProcesses = array_filter(explode(',', $selectedProcesses));
                Log::info('Converted selected_processes string to array:', ['processes' => $selectedProcesses]);
            }

            // Update dispatch records
            $dispatchedProcessIds = [];

            // Update coil dispatch
            $coilDispatches = Dispatch::where('plan_id', $plan->id)
                ->where('coil_id', $request->coil_id)
                ->where('type', 'coil')
                ->whereNull('process_id')
                ->get();

            foreach ($coilDispatches as $dispatch) {
                $dispatch->update([
                    'vehicle_no' => $request->vehicle_no,
                    'driver_name' => $request->driver_name,
                    'transport_date' => $request->transport_date,
                    'destination' => $request->destination,
                    'location' => $request->location,
                    'remark' => $request->remark,
                    'inward_id' => $request->inward_id,
                    'crr_no' => $request->crr_no,
                    'total_prod_wt' => $request->total_prod_wt,
                    'rem_coil_wt' => $request->rem_coil_wt,
                    'coil_dispatch_option' => $request->coil_dispatch_option,
                    'updated_at' => now(),
                ]);
                Log::info("Updated coil dispatch ID {$dispatch->id}");
            }

            // Update process dispatches
            if (!empty($selectedProcesses)) {
                $processDispatches = Dispatch::where('plan_id', $plan->id)
                    ->where('coil_id', $request->coil_id)
                    ->where('type', 'process')
                    ->whereIn('process_id', $selectedProcesses)
                    ->get();

                foreach ($processDispatches as $dispatch) {
                    $dispatch->update([
                        'vehicle_no' => $request->vehicle_no,
                        'driver_name' => $request->driver_name,
                        'transport_date' => $request->transport_date,
                        'destination' => $request->destination,
                        'location' => $request->location,
                        'remark' => $request->remark,
                        'inward_id' => $request->inward_id,
                        'crr_no' => $request->crr_no,
                        'total_prod_wt' => $request->total_prod_wt,
                        'rem_coil_wt' => $request->rem_coil_wt,
                        'coil_dispatch_option' => $request->coil_dispatch_option,
                        'updated_at' => now(),
                    ]);
                    Log::info("Updated process dispatch ID {$dispatch->id} for process_id: {$dispatch->process_id}");
                    if (!in_array($dispatch->process_id, $dispatchedProcessIds)) {
                        $dispatchedProcessIds[] = $dispatch->process_id;
                    }
                }
            }

            // Update dispatch status for dispatch actions
            $dispatches = Dispatch::where('plan_id', $plan->id)
                ->where('coil_id', $request->coil_id)
                ->where('status', 'pending')
                ->get();

            if ($dispatches->isEmpty() && ($request->action === 'submit_and_dispatch' || $request->action === 'dispatch_only')) {
                Log::warning('No pending dispatch records found for plan_id: ' . $plan->id);
                return response()->json([
                    'success' => false,
                    'message' => 'No pending dispatch records found.',
                ], 404);
            }

            foreach ($dispatches as $dispatch) {
                if ($request->action === 'submit_and_dispatch' || $request->action === 'dispatch_only') {
                    $dispatch->update(['status' => 'dispatched']);
                    Log::info("Updated dispatch ID {$dispatch->id} to status: dispatched");
                    if ($dispatch->process_id && !in_array($dispatch->process_id, $dispatchedProcessIds)) {
                        $dispatchedProcessIds[] = $dispatch->process_id;
                    }
                } elseif ($request->action === 'submit') {
                    $dispatch->update(['status' => 'submitted']);
                    Log::info("Updated dispatch ID {$dispatch->id} to status: submitted");
                }
            }

            // Update plan status based on dispatched processes
            $totalProcesses = $plan->processes()->count();
            $dispatchedCount = count(array_unique($dispatchedProcessIds));
            if ($dispatchedCount > 0 && ($request->action === 'submit_and_dispatch' || $request->action === 'dispatch_only')) {
                if ($dispatchedCount === $totalProcesses) {
                    $plan->status = 'Dispatched';
                    Log::info("Plan status updated to Dispatched: all $dispatchedCount/$totalProcesses processes dispatched", ['plan_id' => $plan->id]);
                } else {
                    $plan->status = 'Partial Dispatch';
                    Log::info("Plan status updated to Partial Dispatch: $dispatchedCount/$totalProcesses processes dispatched", ['plan_id' => $plan->id]);
                }
            } else {
                $plan->status = $request->action === 'submit' ? 'Submitted' : $plan->status;
                Log::info("Plan status set to {$plan->status}: action={$request->action}", ['plan_id' => $plan->id]);
            }
            $plan->save();

            // Set success message
            $message = $request->action === 'submit' ? 'Transportation details saved successfully.' :
                ($request->action === 'submit_and_dispatch' ? 'Transportation details saved and dispatched successfully.' :
                    'Dispatched successfully.');

            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect' => route('dispatches.index'),
                'debug' => [
                    'plan_id' => $plan->id,
                    'coil_id' => $request->coil_id,
                    'inward_id' => $request->inward_id,
                    'crr_no' => $request->crr_no,
                    'total_prod_wt' => $request->total_prod_wt,
                    'rem_coil_wt' => $request->rem_coil_wt,
                    'coil_dispatch_option' => $request->coil_dispatch_option,
                    'selected_processes' => $selectedProcesses,
                    'dispatched_processes' => $dispatchedProcessIds,
                    'total_processes' => $totalProcesses,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error in DispatchController@updateTransportation', [
                'plan_id' => $planId,
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to process request: ' . $e->getMessage(),
            ], 500);
        }
    }



    public function downloadDC($planId)
    {
        try {
            $plan = Plan::with(['client', 'coil.inward', 'coil.grade', 'dispatches', 'processes'])->findOrFail($planId);
            $client = $plan->client;
            $coil = $plan->coil;
            $dispatches = $plan->dispatches;
            $inwardId = $coil->inward_id;
            // dd($inwardId);
            $inwardDetail = DB::table('inwards')->where('inward_id', $inwardId)->first();
            // dd($inwardId,$inwardDetail);
            $manufacturerDetail = DB::table('manufacturers')->where('manufacturer_id', $inwardDetail->manufacturer_id)->first();
            $manufacturerName = $manufacturerDetail->manufacturer_name;
            // dd($client,$manufacturerName);
            // Company Information
            $company = [
                'name' => config('company.name', 'CLASSIC ROOF INDIA PVT. LTD.'),
                'gst_no' => config('company.gst_no', '27AAECC9343H1ZI'),
                'state' => config('company.state', 'MAHARASHTRA'),
                'cin_no' => config('company.cin_no', 'U74900PN2011PTC140246'),
                'pan_no' => config('company.pan_no', 'AAECC9343H'),
                'mobile_no' => config('company.mobile_no', '9689946581'),
                'email' => config('company.email', 'acc.cripl@gmail.com'),
            ];

            // DC Number Generation
            $prefix = 'DCAA';
            $numericPart = str_pad($plan->id, 5, '0', STR_PAD_LEFT);
            $dcNo = $prefix . $numericPart;

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $spreadsheet->getProperties()->setCreator($company['name'])->setTitle('Delivery Challan');

            // Heading
            $sheet->setCellValue('A1', $company['name']);
            $sheet->mergeCells('A1:S1');
            $sheet->getStyle('A1')->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFF0000']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getRowDimension(1)->setRowHeight(20);

            $sheet->setCellValue('A2', ' Delivery Challan ' . $dcNo);
            $sheet->mergeCells('A2:S2');
            $sheet->getStyle('A2')->applyFromArray([
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);
            $sheet->getRowDimension(2)->setRowHeight(20);

            // Company & Client Info
            // $sheet->setCellValue('A4', 'GST NO: ' . $company['gst_no']);
            // $sheet->setCellValue('A5', 'STATE: ' . $company['state']);
            // $sheet->setCellValue('A6', 'CIN NO: ' . $company['cin_no']);
            // $sheet->setCellValue('A7', 'PAN NO: ' . $company['pan_no']);
            // $sheet->setCellValue('A8', 'MOBILE NO: ' . $company['mobile_no']);
            // $sheet->setCellValue('A9', 'EMAIL ID: ' . $company['email']);

            $sheet->setCellValue('A4', 'GST NO:');
            $sheet->setCellValue('B4', $company['gst_no']);
            $sheet->setCellValue('A5', 'STATE:');
            $sheet->setCellValue('B5', $company['state']);
            $sheet->setCellValue('A6', 'CIN NO:');
            $sheet->setCellValue('B6', $company['cin_no']);
            $sheet->setCellValue('A7', 'PAN NO:');
            $sheet->setCellValue('B7', $company['pan_no']);
            $sheet->setCellValue('A8', 'MOBILE NO:');
            $sheet->setCellValue('B8', $company['mobile_no']);
            $sheet->setCellValue('A9', 'EMAIL ID:');
            $sheet->setCellValue('B9', $company['email']);

            // Apply bold styling only to the headings in A4:A9
            $sheet->getStyle('A4:A9')->applyFromArray(['font' => ['bold' => true]]);

            // Align data in B4:B9
            $sheet->getStyle('B4:B9')->applyFromArray([
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
            ]);

            $sheet->setCellValue('O4', 'ORIGINAL FOR CONSIGNEE');
            $sheet->setCellValue('O5', 'DUPLICATE FOR TRANSPORTER');
            $sheet->setCellValue('O6', 'TRIPLICATE FOR CONSIGNOR');

            $sheet->setCellValue('A11', 'Client Details');
            $sheet->getStyle('A11')->applyFromArray(['font' => ['bold' => true]]);
            $sheet->setCellValue('G11', 'Delivery Address');
            $sheet->getStyle('G11')->applyFromArray(['font' => ['bold' => true]]);
            $sheet->setCellValue('M11', 'PACKING LIST / INVOICE NO');
            $sheet->getStyle('M11')->applyFromArray(['font' => ['bold' => true]]);

            $sheet->setCellValue('A12', $client->client_name ?? 'N/A');
            $sheet->setCellValue('A13', $client->address ?? 'N/A');
            // $sheet->setCellValue('A14', $client->city ?? 'PUNE-412106');

            // Use the first dispatch for the delivery address in the header
            $deliveryAddress = $dispatches->firstWhere('destination', '!=', null)?->destination ?? 'N/A';
            $sheet->setCellValue('G12', $client->client_name ?? 'N/A');
            $sheet->setCellValue('G13', $deliveryAddress);
            // $sheet->setCellValue('G14', $client->city ?? 'PUNE-412106');

            // $sheet->setCellValue('M12', 'DC NO: ' . $dcNo);
            // $sheet->setCellValue('M13', 'DATE: ' . ($plan->dc_date ? date('d.m.y', strtotime($plan->dc_date)) : now()->format('d.m.y')));
            // $sheet->setCellValue('M14', 'PLACE OF SUPPLY: ' . ($client->state ?? $company['state']));
            // $sheet->setCellValue('M15', 'EWB NO: ' . ($plan->ewb_no ?? ''));
            // $sheet->setCellValue('M16', 'PO NO: ' . ($plan->po_no ?? 'N/A'));
            // $sheet->setCellValue('M17', 'DATE: ' . ($plan->po_date ? date('d.m.y', strtotime($plan->po_date)) : now()->format('d.m.y')));

            // Modified code for M12:M17 (split headings and data)
            $sheet->setCellValue('M12', 'DC NO:');
            $sheet->setCellValue('N12', $dcNo);
            $sheet->setCellValue('M13', 'DATE:');
            $sheet->setCellValue('N13', $plan->dc_date ? date('d.m.y', strtotime($plan->dc_date)) : now()->format('d.m.y'));
            $sheet->setCellValue('M14', 'PLACE OF SUPPLY:');
            $sheet->setCellValue('N14', $client->state ?? $company['state']);
            $sheet->setCellValue('M15', 'EWB NO:');
            $sheet->setCellValue('N15', $plan->ewb_no ?? '');
            $sheet->setCellValue('M16', 'PO NO:');
            $sheet->setCellValue('N16', $plan->po_no ?? 'N/A');
            $sheet->setCellValue('M17', 'DATE:');
            $sheet->setCellValue('N17', $plan->po_date ? date('d.m.y', strtotime($plan->po_date)) : now()->format('d.m.y'));

            // Apply bold styling only to the headings in M12:M17
            $sheet->getStyle('M12:M17')->applyFromArray(['font' => ['bold' => true]]);

            // Align data in N12:N17
            $sheet->getStyle('N12:N17')->applyFromArray([
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
            ]);

            // $sheet->setCellValue('A15', 'STATE: ' . ($client->state ?? $company['state']));
            // $sheet->setCellValue('A16', 'STATE CODE: ' . ($client->state_code ?? '27'));
            // $sheet->setCellValue('A17', 'GST NO: ' . ($client->gst_no ?? 'N/A'));
            $sheet->setCellValue('A15', 'STATE:');
            $sheet->setCellValue('B15', $client->state ?? $company['state']);
            $sheet->setCellValue('A16', 'STATE CODE:');
            $sheet->setCellValue('B16', $client->state_code ?? '27');
            $sheet->setCellValue('A17', 'GST NO:');
            $sheet->setCellValue('B17', $client->gst_no ?? 'N/A');

            $sheet->getStyle('A15:A17')->applyFromArray(['font' => ['bold' => true]]);
            $sheet->getStyle('B15:B17')->applyFromArray([
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
            ]);

            // $sheet->setCellValue('G15', 'STATE: ' . ($client->state ?? $company['state']));
            // $sheet->setCellValue('G16', 'STATE CODE: ' . ($client->state_code ?? '27'));
            // $sheet->setCellValue('G17', 'GST NO: ' . ($client->gst_no ?? 'N/A'));

            $sheet->setCellValue('G15', 'STATE:');
            $sheet->setCellValue('H15', $client->state ?? $company['state']);
            $sheet->setCellValue('G16', 'STATE CODE:');
            $sheet->setCellValue('H16', $client->state_code ?? '27');
            $sheet->setCellValue('G17', 'GST NO:');
            $sheet->setCellValue('H17', $client->gst_no ?? 'N/A');

            // Apply bold styling to G15:G17 headings
            $sheet->getStyle('G15:G17')->applyFromArray(['font' => ['bold' => true]]);

            // Align data in H15:H17
            $sheet->getStyle('H15:H17')->applyFromArray([
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
            ]);

            // Table Headers
            $headers = [
                'CLIENT NAME',
                'Description of Goods',
                'DC DATE',
                'BASIC RATE PER TON',
                'HSN CODE',
                'MAKE',
                'CRR NO',
                'BATCH NO',
                'COIL NO.',
                'GRADE',
                'COIL WT MT',
                'THICK',
                'WIDTH (MM)',
                'LENGTH (MM)',
                'NOS',
                'NET WT IN MT',
                'GROSS WT.',
                'RATE',
                'TAXABLE VALUE',
                'GST %',
                'CGST',
                'SGST',
                'TOTAL',
            ];
            $sheet->fromArray($headers, null, 'A19');

            $data = [];
            $totalNetWt = $totalGrossWt = $totalTaxableValue = $totalCGST = $totalSGST = $totalAmount = 0;
            $processes = $plan->processes ?? collect([]);

            // Iterate over processes and their associated dispatches
            // DD($processes);
            foreach ($processes as $index => $process) {
                // Use the correct primary key name
                $processId = $process->process_id;

                // Get all dispatches for this process
                $processDispatches = $dispatches->where('process_id', $processId);

                // If no dispatches are found for this process, skip to avoid empty rows
                if ($processDispatches->isEmpty()) {
                    continue;
                }

                // Iterate over each dispatch for this process
                // dd($processDispatches);
                foreach ($processDispatches as $dispatch) {
                    $descriptions = [];
                    $NOSDetail = DB::table('under_production_cuts')->where('process_id', $dispatch->process_id)->first();
                    $NO = $NOSDetail->qty_per_packet ?? 0;
                    // dd($NOSDetail,$NO);

                    // Base description
                    if ($dispatch->process_type === 'ctl') {
                        $descriptions[] = "CTL DISPATCHED";
                    } elseif ($dispatch->process_type === 'crs') {
                        $descriptions[] = "CRS DETAILS";
                    }

                    // Add cut remark
                    if ($dispatch->cut_remark) {
                        $descriptions[] = $dispatch->cut_remark;
                    }

                    $description = !empty($descriptions) ? implode(" ", array_unique($descriptions)) : "";

                    // Get cut length
                    $cutLength = 'N/A';
                    if ($dispatch->cut_id) {
                        $ctlCuts = PlanCtlCut::where('ctl_cut_id', $dispatch->cut_id)->get();
                        foreach ($ctlCuts as $ctlCut) {
                            $cutLength = $ctlCut->cut_length ?? 'N/A';
                        }
                    }

                    $netWt = $coil->net_weight ?? 0;
                    $grossWt = $coil->gross_weight ?? 0;
                    $ratePerTon = $coil->basic_rate_per_ton ?? 0;
                    $taxableValue = $netWt * $ratePerTon;
                    $gstPercent = $process->gst_percent ?? 18;
                    $cgst = $taxableValue * (9 / 100);
                    $sgst = $cgst;
                    $total = $taxableValue + $cgst + $sgst;

                    // 🔁 Loop for each packet
                    // dd($dispatch);
                    $packetCount = $dispatch->packets ?? 1;
                    for ($i = 1; $i <= $packetCount; $i++) {
                        $data[] = [
                            $client->client_name ?? 'N/A',
                            $description, // Optional: show packet number
                            $process->dc_date ? date('d.m.y', strtotime($process->dc_date)) : now()->format('d.m.y'),
                            $ratePerTon,
                            $coil->inward->hsn_code ?? 'N/A',
                            $manufacturerName ?? 'N/A',
                            $coil->crr_no ?? 'N/A',
                            $coil->inward->invoice_no ?? 'N/A',
                            $coil->coil_no ?? 'N/A',
                            $coil->grade?->grade_name ?? 'N/A',
                            $coil->net_weight ?? 0,
                            $coil->thickness ?? 0,
                            $coil->width ?? 0,
                            $cutLength,
                            $NO ?? 0,
                            number_format($netWt, 3),
                            number_format($grossWt, 3),
                            $ratePerTon,
                            number_format($taxableValue, 2),
                            $gstPercent . '%',
                            number_format($cgst, 2),
                            number_format($sgst, 2),
                            number_format($total, 2),
                        ];

                        // Totals (optional: divide weight per packet)
                        $totalNetWt = $netWt;
                        $totalGrossWt = $grossWt;
                        $totalTaxableValue += $taxableValue;
                        $totalCGST += $cgst;
                        $totalSGST += $sgst;
                        $totalAmount += $total;
                    }
                }

            }

            $sheet->fromArray($data, null, 'A20');
            $rowCount = count($data) + 20;

            // Totals Row
            $sheet->setCellValue('N' . $rowCount, 'TOTAL ( A )');
            $sheet->setCellValue('P' . $rowCount, number_format($totalNetWt, 3));
            $sheet->setCellValue('Q' . $rowCount, number_format($totalGrossWt, 3));
            $sheet->setCellValue('S' . $rowCount, number_format($totalTaxableValue, 2));
            $sheet->setCellValue('U' . $rowCount, number_format($totalCGST, 2));
            $sheet->setCellValue('V' . $rowCount, number_format($totalSGST, 2));
            $sheet->setCellValue('W' . $rowCount, number_format($totalAmount, 2));

            // Jobwork Summary
            $sheet->setCellValue('A' . ($rowCount + 2), 'TOTAL ( B ) OUR JOB WORK CHARGES ON VALUE ON ABOVE');
            $sheet->setCellValue('S' . ($rowCount + 2), number_format($totalTaxableValue, 2));
            $sheet->setCellValue('U' . ($rowCount + 2), number_format($totalCGST, 2));
            $sheet->setCellValue('V' . ($rowCount + 2), number_format($totalSGST, 2));
            $sheet->setCellValue('W' . ($rowCount + 2), number_format($totalAmount, 2));

            // Footer - List all vehicles used in dispatches
            $vehicleNos = $dispatches->pluck('vehicle_no')->unique()->implode(', ');
            $sheet->setCellValue('A' . ($rowCount + 4), 'VEHICLE NO: ' . ($vehicleNos ?: 'N/A'));
            $sheet->setCellValue('A' . ($rowCount + 6), 'NOTE: JOBWORK MATERIAL SEND BACK TO PRINCIPAL MANUFACTURER.');
            $sheet->setCellValue('A' . ($rowCount + 7), 'TERMS AND CONDITIONS');
            $sheet->setCellValue('A' . ($rowCount + 8), 'SUBJECT TO PUNE JURISDICTION');
            $sheet->setCellValue('S' . ($rowCount + 8), $company['name']);
            $sheet->setCellValue('S' . ($rowCount + 9), 'Authorised Signatory');
            $sheet->setCellValue('A' . ($rowCount + 10), 'ITC NOT ALLOWED');

            // Styling
            $sheet->getStyle('A19:V19')->applyFromArray([
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFCCCCCC']],
            ]);

            $sheet->getStyle('T20:V' . $rowCount)->getNumberFormat()->setFormatCode('#,##0.00');

            // Log and Export
            Log::info('Delivery Challan Export', ['plan_id' => $planId, 'delivery_address' => $deliveryAddress]);

            $fileName = 'Delivery_Challan_' . $dcNo . '.xlsx';

            return new StreamedResponse(function () use ($spreadsheet) {
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
            }, 200, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
                'Cache-Control' => 'max-age=0',
                'Pragma' => 'public',
            ]);
        } catch (\Exception $e) {
            Log::error('Error generating Delivery Challan: ' . $e->getMessage(), [
                'plan_id' => $planId,
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['error' => 'Failed to generate Delivery Challan: ' . $e->getMessage()], 500);
        }
    }

}