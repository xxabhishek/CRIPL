<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Coil;
use App\Models\CtlPackingList;
use App\Models\Grade;
use App\Models\Inward;
use App\Models\Line;
use App\Models\Manufacturer;
use App\Models\Plan;
use App\Models\PlanCrsCut;
use App\Models\PlanCtlCut;
use App\Models\PlanHistory;
use App\Models\PlanProcess;
use App\Models\Scrap;
use App\Models\UnderProductionCut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PlanController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function list()
    {
        $plans = Plan::with(['client', 'coil'])->get()->map(function ($plan) {
            return [
                'id' => $plan->id,
                'client_name' => $plan->client->client_name,
                'crr_no' => $plan->coil->crr_no,
            ];
        });

        return response()->json($plans);
    }

    public function create()
    {
        $clients = Client::all();
        $coils = Coil::all();
        $grades = Grade::all();
        $line = Line::all();

        return view('admin.plan.create', compact('clients', 'coils', 'grades', 'line'));
    }
    public function index()
    {
        DB::enableQueryLog();
        // $plans = Plan::with(['client', 'coil', 'grade'])->latest()->paginate(10);

        $plans = Plan::with([
            'client',
            'coil',
            'grade',
            'inward',
            'processes.crsCuts',
            'processes.ctlCuts',
        ])
            ->select([
                'plans.*',
                \DB::raw('COALESCE((
                    SELECT SUM(plan_crs_cuts.crs_bal_weight)
                    FROM plan_crs_cuts
                    WHERE plan_crs_cuts.process_id IN (
                        SELECT plan_processes.process_id
                        FROM plan_processes
                        WHERE plan_processes.plan_id = plans.id
                        AND plan_processes.process_type = "crs"
                    )
                ), 0) as total_crs_bal_weight'),
                \DB::raw('COALESCE((
                    SELECT SUM(plan_ctl_cuts.ctl_bal_weight)
                    FROM plan_ctl_cuts
                    WHERE plan_ctl_cuts.process_id IN (
                        SELECT plan_processes.process_id
                        FROM plan_processes
                        WHERE plan_processes.plan_id = plans.id
                        AND plan_processes.process_type = "ctl"
                    )
                ), 0) as total_ctl_bal_weight'),
            ])
            ->orderBy('created_at', 'asc')
            ->latest()->paginate(40);
        // dd($plan);
        Log::info(DB::getQueryLog());
        return view('admin.plan.index', compact('plans'));
    }
    public function indexStatus($status)
    {
        DB::enableQueryLog();
        // $plans = Plan::with(['client', 'coil', 'grade'])->latest()->paginate(10);

        $plans = Plan::with([
            'client',
            'coil',
            'grade',
            'inward',
            'processes.crsCuts',
            'processes.ctlCuts',
        ])
            ->where('plans.status', $status)
            ->select([
                'plans.*',
                \DB::raw('COALESCE((
                    SELECT SUM(plan_crs_cuts.crs_bal_weight)
                    FROM plan_crs_cuts
                    WHERE plan_crs_cuts.process_id IN (
                        SELECT plan_processes.process_id
                        FROM plan_processes
                        WHERE plan_processes.plan_id = plans.id
                        AND plan_processes.process_type = "crs"
                    )
                ), 0) as total_crs_bal_weight'),
                \DB::raw('COALESCE((
                    SELECT SUM(plan_ctl_cuts.ctl_bal_weight)
                    FROM plan_ctl_cuts
                    WHERE plan_ctl_cuts.process_id IN (
                        SELECT plan_processes.process_id
                        FROM plan_processes
                        WHERE plan_processes.plan_id = plans.id
                        AND plan_processes.process_type = "ctl"
                    )
                ), 0) as total_ctl_bal_weight'),
            ])
            ->latest()->paginate(10);
        // dd($plan);
        Log::info(DB::getQueryLog());
        return view('admin.plan.index', compact('plans'));
    }

    //     public function recreate($cut_id)
//     {
//         // dd($cut_id);
// //         // Fetch the Plan associated with the given crs_cut_id

    //         $plan = Plan::whereHas('processes.crsCuts', function ($query) use ($cut_id) {
//             $query->where('plan_crs_cuts.crs_cut_id', $cut_id);
//         })
//             ->with([
//                 'coil',
//                 'coil.grade',
//                 'coil.inward.client',
//                 'processes.crsCuts',
//             ])
//             ->firstOrFail();
//         // dd($plan);
//         // Extract CRS cut details
//         $crsBalWeights = $plan->processes->flatMap(function ($process) {
//             return $process->crsCuts->map(function ($cut) {
//                 return [
//                     'crs_bal_weight' => $cut->crs_bal_weight,
//                     'cut_width'      => $cut->cut_width,
//                     'cut_id'         => $cut->crs_cut_id,
//                 ];
//             });
//         });
//         // dd($crsBalWeights);

    //         // Get the specific CRS cut that matches the provided cut_id
//         $cut = $crsBalWeights->firstWhere('cut_id', $cut_id) ?? $crsBalWeights->first();

    //         // Fetch all clients and grades
//         $clients = Client::all();
//         $grades  = Grade::all();

    //         // Prepare crr_info for coil details, using CRS cut values for width and net_weight
//         $crr_info = [
//             'grade_id'              => $plan->grade_id ?? '',
//             'thickness'             => $plan->coil->thickness ?? 0,
//             'material_type_density' => $plan->coil->density ?? 0,
//             'width'                 => $cut['cut_width'] ?? 0,
//             'net_weight'            => $cut['crs_bal_weight'] ?? 0,
//             'inward_id'             => $plan->coil->inward_id ?? 0,
//             'crr_no'                => $plan->coil->crr_no ?? '',
//             'cut_id'                => $cut['cut_id'] ?? 0,
//         ];

    //         return view('admin.plan.recreate', compact('clients', 'grades', 'plan', 'cut', 'crr_info'));
//     }

    //my code

    public function recreate($planId, Request $request)
    {
        $cut_id = $request->query('cut_id');
        $process = $request->query('process');
        $balance_weight = $request->query('balance_weight');
        $coil_id = $request->query('coil_id');

        // Fetch the Plan associated with the given plan_id and cut_id
        $plan = Plan::where('id', $planId)
            ->whereHas('processes.crsCuts', function ($query) use ($cut_id, $process) {
                if ($process === 'crs') {
                    $query->where('plan_crs_cuts.crs_cut_id', $cut_id);
                } elseif ($process === 'ctl') {
                    $query->where('plan_ctl_cuts.ctl_cut_id', $cut_id);
                }
            })
            ->with([
                'coil',
                'coil.grade',
                'coil.inward.client',
                'processes.crsCuts',
                'processes.ctlCuts',
            ])
            ->firstOrFail();

        // Extract cuts based on process type
        $cuts = $process === 'crs' ? $plan->processes->flatMap(function ($process) {
            return $process->crsCuts->map(function ($cut) {
                return [
                    'crs_bal_weight' => $cut->crs_bal_weight,
                    'cut_width' => $cut->cut_width,
                    'cut_id' => $cut->crs_cut_id,
                ];
            });
        }) : $plan->processes->flatMap(function ($process) {
            return $process->ctlCuts->map(function ($cut) {
                return [
                    'ctl_bal_weight' => $cut->ctl_bal_weight,
                    'cut_width' => $cut->cut_width,
                    'cut_length' => $cut->cut_length,
                    'cut_id' => $cut->ctl_cut_id,
                ];
            });
        });

        // Get the specific cut that matches the provided cut_id
        $cut = $cuts->firstWhere('cut_id', $cut_id);

        // Fetch all clients and grades
        $clients = Client::all();
        $grades = Grade::all();

        // Prepare crr_info for coil details
        $crr_info = [
            'grade_id' => $plan->grade_id ?? '',
            'thickness' => $plan->coil->thickness ?? 0,
            'material_type_density' => $plan->coil->density ?? 0,
            'width' => $cut['cut_width'] ?? $plan->coil->width ?? 0,
            'net_weight' => $balance_weight ?? ($process === 'crs' ? $cut['crs_bal_weight'] : $cut['ctl_bal_weight']) ?? 0,
            'inward_id' => $plan->coil->inward_id ?? 0,
            'crr_no' => $plan->coil->crr_no ?? '',
            'cut_id' => $cut_id ?? 0,
            'cut_length' => $cut['cut_length'] ?? 0,
        ];

        return view('admin.plan.recreate', compact('clients', 'grades', 'plan', 'cut', 'crr_info'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,client_id',
            'cut_id' => 'nullable|exists:plan_crs_cuts,crs_cut_id',
            'coil_id' => 'required|exists:coils,coil_id',
            'inward_id' => 'required|integer',
            'grade_id' => 'nullable|exists:grades,id',
            'total_used_weight' => ['required', 'regex:/^\d*\.\d{3}$/'],
            'balance_weight' => ['required', 'regex:/^\d*\.\d{3}$/'],
            'processes' => 'required|array',
            'processes.*.type' => 'required|in:crs,ctl',
            'processes.*.cuts' => 'required|array',
            'processes.*.cuts.*.width' => 'required|numeric|min:0',
            'processes.*.cuts.*.quantity' => 'required|integer|min:1',
            'processes.*.cuts.*.weight' => ['required', 'regex:/^\d*\.\d{3}$/'],
            'processes.*.cuts.*.length' => 'nullable|numeric|min:0',
            'processes.*.cuts.*.dependent_index' => 'nullable|string',
            'processes.*.cuts.*.remainingWeight' => ['required', 'regex:/^\d*\.\d{3}$/'],
        ]);

        try {
            DB::beginTransaction();

            $plan = Plan::create([
                'client_id' => $data['client_id'],
                'coil_id' => $data['coil_id'],
                'inward_id' => $data['inward_id'],
                'grade_id' => $data['grade_id'],
                'total_used_weight' => $data['total_used_weight'],
                'balance_weight' => $data['balance_weight'],
            ]);

            $totalCutWidth = 0;
            // Store CRS cuts first to ensure they exist before linking CTL cuts
            $crsCuts = [];
            foreach ($data['processes'] as $processIndex => $processData) {
                $process = PlanProcess::create([
                    'plan_id' => $plan->id,
                    'process_type' => $processData['type'],
                ]);

                foreach ($processData['cuts'] as $cutIndex => $cutData) {
                    if ($processData['type'] === 'crs') {
                        $crsCut = PlanCrsCut::create([
                            'process_id' => $process->process_id,
                            'cut_width' => $cutData['width'],
                            'quantity' => $cutData['quantity'],
                            'weight' => $cutData['weight'],
                            'crs_bal_weight' => $cutData['remainingWeight'],
                        ]);
                        // Store CRS cut ID with its process and cut index for later reference
                        $crsCuts[$processIndex . '-' . $cutIndex] = $crsCut->crs_cut_id;
                        $totalCutWidth += $cutData['width'] * $cutData['quantity'];
                    }
                }
            }

            // Now process CTL cuts, linking to the correct CRS cut
            foreach ($data['processes'] as $processData) {
                if ($processData['type'] === 'ctl') {
                    $process = PlanProcess::where('plan_id', $plan->id)
                        ->where('process_type', 'ctl')
                        ->firstOrCreate([
                            'plan_id' => $plan->id,
                            'process_type' => $processData['type'],
                        ]);

                    foreach ($processData['cuts'] as $cutData) {
                        $dependentIndex = $cutData['dependent_index'] ?? null;
                        $crsId = null;

                        // Match dependent_index to stored crs_cut_id
                        if ($dependentIndex && isset($crsCuts[$dependentIndex])) {
                            $crsId = $crsCuts[$dependentIndex];
                        }

                        PlanCtlCut::create([
                            'process_id' => $process->process_id,
                            'dependent_index' => $dependentIndex,
                            'cut_width' => $cutData['width'],
                            'cut_length' => $cutData['length'] ?? null,
                            'quantity' => $cutData['quantity'],
                            'weight' => $cutData['weight'],
                            'ctl_bal_weight' => $cutData['remainingWeight'],
                            'crs_id' => $crsId,
                        ]);
                    }
                }
            }

            // Update balance width for the coil
            if ($totalCutWidth > 0) {
                $getcoil = Coil::where('coil_id', $plan->coil_id)->first();
                $bal_width = $getcoil->width - $totalCutWidth;
                Coil::where('coil_id', $plan->coil_id)->update(['balance_width' => $bal_width]);
            }

            // Update balance weight
            Coil::where('coil_id', $plan->coil_id)->update(['balance_coil' => $data['balance_weight']]);

            // Handle existing CRS cut updates
            if (!empty($data['cut_id'])) {
                $getinfo = PlanCrsCut::where('crs_cut_id', $data['cut_id'])
                    ->join('plan_processes', 'plan_processes.process_id', 'plan_crs_cuts.process_id')
                    ->select('plan_id', 'plan_crs_cuts.*')
                    ->first();

                if ($getinfo) {
                    foreach ($data['processes'] as $processData) {
                        foreach ($processData['cuts'] as $cutData) {
                            if ($processData['type'] === 'ctl') {
                                $bal_crs_wt = $getinfo->crs_bal_weight - $cutData['weight'];
                                PlanCrsCut::where('crs_cut_id', $data['cut_id'])
                                    ->update(['crs_bal_weight' => $bal_crs_wt]);
                            }
                        }
                    }

                    PlanHistory::create([
                        'old_plan_id' => $getinfo->plan_id,
                        'new_plan_id' => $plan->id,
                        'coil_id' => $data['coil_id'],
                        'crs_cut_id' => $data['cut_id'],
                    ]);
                }
            }

            DB::commit();

            return response()->json(['message' => 'Plan created successfully'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create plan: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'Failed to create plan: ' . $e->getMessage()], 500);
        }
    }


    // public function storeRecreate(Request $request)
    // {
    //     $data = $request->validate([
    //         'client_id'                          => 'required|exists:clients,client_id',
    //         'cut_id'                             => 'nullable|exists:plan_crs_cuts,crs_cut_id',
    //         'coil_id'                            => 'required|exists:coils,coil_id',
    //         'inward_id'                          => 'required|integer',
    //         'grade_id'                           => 'nullable|exists:grades,id',
    //         'total_used_weight'                  => ['required', 'regex:/^\d*\.\d{3}$/'],
    //         'balance_weight'                     => ['required', 'regex:/^\d*\.\d{3}$/'],
    //         'processes'                          => 'required|array',
    //         'processes.*.type'                   => 'required|in:crs,ctl',
    //         'processes.*.cuts'                   => 'required|array',
    //         'processes.*.cuts.*.width'           => 'required|numeric|min:0',
    //         'processes.*.cuts.*.quantity'        => 'required|integer|min:1',
    //         'processes.*.cuts.*.weight'          => ['required', 'regex:/^\d*\.\d{3}$/'],
    //         'processes.*.cuts.*.length'          => 'nullable|numeric|min:0',
    //         'processes.*.cuts.*.dependent_index' => 'nullable|string',
    //         'processes.*.cuts.*.remainingWeight' => ['required', 'regex:/^\d*\.\d{3}$/'],
    //     ]);

    //     try {
    //         DB::beginTransaction();

    //         $plan = Plan::create([
    //             'client_id'         => $data['client_id'],
    //             'coil_id'           => $data['coil_id'],
    //             'inward_id'         => $data['inward_id'],
    //             'grade_id'          => $data['grade_id'],
    //             'total_used_weight' => $data['total_used_weight'],
    //             'balance_weight'    => $data['balance_weight'],
    //         ]);

    //         $totalCutWidth = 0;
    //         // Store CRS cuts first to ensure they exist before linking CTL cuts
    //         $crsCuts = [];
    //         foreach ($data['processes'] as $processIndex => $processData) {
    //             $process = PlanProcess::create([
    //                 'plan_id'      => $plan->id,
    //                 'process_type' => $processData['type'],
    //             ]);

    //             foreach ($processData['cuts'] as $cutIndex => $cutData) {
    //                 if ($processData['type'] === 'crs') {
    //                     $crsCut = PlanCrsCut::create([
    //                         'process_id'     => $process->process_id,
    //                         'cut_width'      => $cutData['width'],
    //                         'recreatewidth'  => $cutData['reCreatewidth'],
    //                         'quantity'       => $cutData['quantity'],
    //                         'weight'         => $cutData['weight'],
    //                         'crs_bal_weight' => $cutData['remainingWeight'],
    //                     ]);
    //                     // Store CRS cut ID with its process and cut index for later reference
    //                     $crsCuts[$processIndex . '-' . $cutIndex] = $crsCut->crs_cut_id;
    //                     $totalCutWidth += $cutData['width'] * $cutData['quantity'];
    //                 }

    //             }
    //             if (! empty($data['cut_id'])) {
    //                 $getinfo = PlanCrsCut::where('crs_cut_id', $data['cut_id'])
    //                     ->join('plan_processes', 'plan_processes.process_id', 'plan_crs_cuts.process_id')
    //                     ->select('plan_id', 'plan_crs_cuts.*')
    //                     ->first();

    //                 if ($getinfo) {
    //                     $bal_crs_wt = $getinfo->crs_bal_weight - $cutData['weight'];
    //                     PlanCrsCut::where('crs_cut_id', $data['cut_id'])
    //                         ->update(['crs_bal_weight' => $bal_crs_wt]);

    //                     PlanHistory::create([
    //                         'old_plan_id' => $getinfo->plan_id,
    //                         'new_plan_id' => $plan->id,
    //                         'coil_id'     => $data['coil_id'],
    //                         'crs_cut_id'  => $data['cut_id'],
    //                     ]);
    //                 }
    //             }
    //         }

    //         // Now process CTL cuts, linking to the correct CRS cut
    //         foreach ($data['processes'] as $processData) {
    //             if ($processData['type'] === 'ctl') {
    //                 $process = PlanProcess::where('plan_id', $plan->id)
    //                     ->where('process_type', 'ctl')
    //                     ->firstOrCreate([
    //                         'plan_id'      => $plan->id,
    //                         'process_type' => $processData['type'],
    //                     ]);

    //                 foreach ($processData['cuts'] as $cutData) {
    //                     $dependentIndex = $cutData['dependent_index'] ?? null;
    //                     $crsId          = null;

    //                     // Match dependent_index to stored crs_cut_id
    //                     if ($dependentIndex && isset($crsCuts[$dependentIndex])) {
    //                         $crsId = $crsCuts[$dependentIndex];
    //                     }

    //                     PlanCtlCut::create([
    //                         'process_id'      => $process->process_id,
    //                         'dependent_index' => $dependentIndex,
    //                         'cut_width'       => $cutData['width'],
    //                         'cut_length'      => $cutData['length'] ?? null,
    //                         'quantity'        => $cutData['quantity'],
    //                         'weight'          => $cutData['weight'],
    //                         'ctl_bal_weight'  => $cutData['remainingWeight'],
    //                         'crs_id'          => $crsId,
    //                     ]);

    //                     // Update existing CRS cut balance weight if cut_id is provided
    //                     if (! empty($data['cut_id'])) {
    //                         $getinfo = PlanCrsCut::where('crs_cut_id', $data['cut_id'])
    //                             ->join('plan_processes', 'plan_processes.process_id', 'plan_crs_cuts.process_id')
    //                             ->select('plan_id', 'plan_crs_cuts.*')
    //                             ->first();

    //                         if ($getinfo) {
    //                             $bal_crs_wt = $getinfo->crs_bal_weight - $cutData['weight'];
    //                             PlanCrsCut::where('crs_cut_id', $data['cut_id'])
    //                                 ->update(['crs_bal_weight' => $bal_crs_wt]);

    //                             PlanHistory::create([
    //                                 'old_plan_id' => $getinfo->plan_id,
    //                                 'new_plan_id' => $plan->id,
    //                                 'coil_id'     => $data['coil_id'],
    //                                 'crs_cut_id'  => $data['cut_id'],
    //                             ]);
    //                         }
    //                     }
    //                 }
    //             }
    //         }



    //         DB::commit();

    //         return response()->json(['message' => 'Plan created successfully'], 200);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('Failed to create plan: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
    //         return response()->json(['message' => 'Failed to create plan: ' . $e->getMessage()], 500);
    //     }
    // }



    public function storeRecreate(Request $request)
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,client_id',
            'cut_id' => 'nullable|exists:plan_crs_cuts,crs_cut_id',
            'coil_id' => 'required|exists:coils,coil_id',
            'inward_id' => 'required|integer',
            'grade_id' => 'nullable|exists:grades,id',
            'total_used_weight' => ['required', 'regex:/^\d*\.\d{3}$/'],
            'balance_weight' => ['required', 'regex:/^\d*\.\d{3}$/'],
            'processes' => 'required|array',
            'processes.*.type' => 'required|in:crs,ctl',
            'processes.*.cuts' => 'required|array',
            'processes.*.cuts.*.width' => 'required|numeric|min:0',
            'processes.*.cuts.*.quantity' => 'required|integer|min:1',
            'processes.*.cuts.*.weight' => ['required', 'regex:/^\d*\.\d{3}$/'],
            'processes.*.cuts.*.length' => 'nullable|numeric|min:0',
            'processes.*.cuts.*.dependent_index' => 'nullable|string',
            'processes.*.cuts.*.remainingWeight' => ['required', 'regex:/^\d*\.\d{3}$/'],
        ]);

        try {
            DB::beginTransaction();

            $plan = Plan::create([
                'client_id' => $data['client_id'],
                'coil_id' => $data['coil_id'],
                'inward_id' => $data['inward_id'],
                'grade_id' => $data['grade_id'],
                'total_used_weight' => $data['total_used_weight'],
                'balance_weight' => $data['balance_weight'],
            ]);

            $totalCutWidth = 0;
            $crsCuts = [];
            $totalDeductedWeight = 0; // Track total weight to deduct from CRS balance

            // Process CRS cuts
            foreach ($data['processes'] as $processIndex => $processData) {
                if ($processData['type'] === 'crs') {
                    $process = PlanProcess::create([
                        'plan_id' => $plan->id,
                        'process_type' => $processData['type'],
                    ]);

                    foreach ($processData['cuts'] as $cutIndex => $cutData) {
                        $crsCut = PlanCrsCut::create([
                            'process_id' => $process->process_id,
                            'cut_width' => $cutData['width'],
                            'recreatewidth' => $cutData['reCreatewidth'] ?? null,
                            'quantity' => $cutData['quantity'],
                            'weight' => $cutData['weight'],
                            'crs_bal_weight' => $cutData['remainingWeight'],
                        ]);
                        $crsCuts[$processIndex . '-' . $cutIndex] = $crsCut->crs_cut_id;
                        $totalCutWidth += $cutData['width'] * $cutData['quantity'];
                        $totalDeductedWeight += floatval($cutData['weight']);
                    }
                }
            }

            // Process CTL cuts
            foreach ($data['processes'] as $processData) {
                if ($processData['type'] === 'ctl') {
                    $process = PlanProcess::where('plan_id', $plan->id)
                        ->where('process_type', 'ctl')
                        ->firstOrCreate([
                            'plan_id' => $plan->id,
                            'process_type' => $processData['type'],
                        ]);

                    foreach ($processData['cuts'] as $cutData) {
                        $dependentIndex = $cutData['dependent_index'] ?? null;
                        $crsId = null;

                        if ($dependentIndex && isset($crsCuts[$dependentIndex])) {
                            $crsId = $crsCuts[$dependentIndex];
                        }

                        PlanCtlCut::create([
                            'process_id' => $process->process_id,
                            'dependent_index' => $dependentIndex,
                            'cut_width' => $cutData['width'],
                            'cut_length' => $cutData['length'] ?? null,
                            'quantity' => $cutData['quantity'],
                            'weight' => $cutData['weight'],
                            'ctl_bal_weight' => $cutData['remainingWeight'],
                            'crs_id' => $crsId,
                        ]);

                        $totalDeductedWeight += floatval($cutData['weight']);
                    }
                }
            }

            // Update CRS balance weight only once if cut_id is provided
            if (!empty($data['cut_id'])) {
                $getinfo = PlanCrsCut::where('crs_cut_id', $data['cut_id'])
                    ->join('plan_processes', 'plan_processes.process_id', 'plan_crs_cuts.process_id')
                    ->select('plan_id', 'plan_crs_cuts.*')
                    ->first();

                if ($getinfo) {
                    $bal_crs_wt = $getinfo->crs_bal_weight - $totalDeductedWeight;

                    // Prevent negative balance
                    if ($bal_crs_wt < 0) {
                        \Log::error('Negative CRS balance detected', [
                            'crs_cut_id' => $data['cut_id'],
                            'bal_crs_wt' => $bal_crs_wt,
                            'deducted_weight' => $totalDeductedWeight,
                        ]);
                        throw new \Exception('Cannot reduce CRS balance below zero.');
                    }

                    \Log::info('CRS Balance Update', [
                        'crs_cut_id' => $data['cut_id'],
                        'initial_crs_bal_weight' => $getinfo->crs_bal_weight,
                        'deducted_weight' => $totalDeductedWeight,
                        'new_crs_bal_weight' => $bal_crs_wt,
                    ]);

                    PlanCrsCut::where('crs_cut_id', $data['cut_id'])
                        ->update(['crs_bal_weight' => $bal_crs_wt]);

                    PlanHistory::create([
                        'old_plan_id' => $getinfo->plan_id,
                        'new_plan_id' => $plan->id,
                        'coil_id' => $data['coil_id'],
                        'crs_cut_id' => $data['cut_id'],
                    ]);
                } else {
                    \Log::warning('CRS cut not found', [
                        'cut_id' => $data['cut_id'],
                    ]);
                }
            }

            // Update coil balance width and weight if needed
            /*
            if ($totalCutWidth > 0) {
                $getcoil = Coil::where('coil_id', $plan->coil_id)->first();
                $bal_width = $getcoil->width - $totalCutWidth;
                Coil::where('coil_id', $plan->coil_id)->update(['balance_width' => $bal_width]);
            }
            Coil::where('coil_id', $plan->coil_id)->update(['balance_coil' => $data['balance_weight']]);
            */

            DB::commit();

            return response()->json(['message' => 'Plan created successfully'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Failed to create plan: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'Failed to create plan: ' . $e->getMessage()], 500);
        }
    }



    public function edit($id)
    {
        try {
            // Fetch the plan with related data
            $plan = Plan::with(['client', 'coil', 'grade', 'processes.crsCuts', 'processes.ctlCuts'])
                ->findOrFail($id);

            // Log plan details for debugging
            Log::info('Fetching plan for edit', [
                'plan_id' => $id,
                'client_id' => $plan->client_id,
                'client_name' => $plan->client ? $plan->client->client_name : null,
                'coil_id' => $plan->coil_id,
                'crr_no' => $plan->coil ? $plan->coil->crr_no : null,
                'grade_id' => $plan->grade_id,
                'process_count' => $plan->processes->count(),
            ]);

            // Prepare CRS and CTL cuts using Eloquent relationships
            $crs_coil = [];
            $ctl_coil = [];
            $crsCutIndexMap = []; // Map process_id to array of cuts for index validation

            foreach ($plan->processes as $process) {
                if ($process->process_type === 'crs') {
                    $crsCutIndexMap[$process->process_id] = [];
                    foreach ($process->crsCuts as $index => $cut) {
                        $crs_coil[] = (object) [
                            'crs_cut_id' => $cut->crs_cut_id,
                            'process_id' => $cut->process_id,
                            'cut_width' => $cut->cut_width,
                            'quantity' => $cut->quantity,
                            'weight' => $cut->weight,
                            'prod_qty' => $cut->prod_qty,
                            'current_weight' => $cut->current_weight,
                            'bal_weight' => $cut->bal_weight,
                            'crs_bal_weight' => $cut->crs_bal_weight,
                            'created_at' => $cut->created_at,
                            'updated_at' => $cut->updated_at,
                            'index' => $index, // Explicit index for JavaScript
                        ];
                        $crsCutIndexMap[$process->process_id][] = $cut;
                    }
                } elseif ($process->process_type === 'ctl') {
                    foreach ($process->ctlCuts as $index => $cut) {
                        // Validate dependent_index
                        $dependent_index = $cut->dependent_index ?? '-1';
                        if ($dependent_index !== '-1') {
                            [$procId, $cutIdx] = explode('-', $dependent_index);
                            if (!isset($crsCutIndexMap[$procId]) || !isset($crsCutIndexMap[$procId][$cutIdx])) {
                                Log::warning('Invalid dependent_index for CTL cut', [
                                    'ctl_cut_id' => $cut->ctl_cut_id,
                                    'process_id' => $cut->process_id,
                                    'dependent_index' => $dependent_index,
                                ]);
                                $dependent_index = '-1';
                                $cut->dependent_index = '-1';
                                $cut->save();
                            }
                        }
                        $ctl_coil[] = (object) [
                            'ctl_cut_id' => $cut->ctl_cut_id,
                            'process_id' => $cut->process_id,
                            'dependent_index' => $dependent_index,
                            'cut_width' => $cut->cut_width,
                            'cut_length' => $cut->cut_length,
                            'quantity' => $cut->quantity,
                            'weight' => $cut->weight,
                            'prod_qty' => $cut->prod_qty,
                            'current_weight' => $cut->current_weight,
                            'bal_weight' => $cut->bal_weight,
                            'created_at' => $cut->created_at,
                            'updated_at' => $cut->updated_at,
                            'index' => $index, // Explicit index for JavaScript
                        ];
                    }
                }
            }

            // Log fetched cuts
            Log::info('Fetched cuts for plan', [
                'plan_id' => $id,
                'crs_cuts_count' => count($crs_coil),
                'ctl_cuts_count' => count($ctl_coil),
            ]);

            // Fetch all clients and grades
            $clients = Client::select('client_id', 'client_name')->get();
            $grades = Grade::select('id', 'grade_name')->get();

            // Log clients and grades
            Log::info('Fetched clients and grades', [
                'clients_count' => $clients->count(),
                'grades_count' => $grades->count(),
            ]);

            // Calculate net weight and warning
            $net_weight = $plan->coil ? $plan->coil->net_weight : 0;
            $warning = null;
            if ($net_weight <= 0) {
                $warning = 'This plan has a zero or negative net weight (' . number_format($net_weight, 3) . ' TON), which may limit some functionality.';
            }

            // Return the view with the fetched data
            return view('admin.plan.edit', compact(
                'plan',
                'clients',
                'grades',
                'crs_coil',
                'ctl_coil',
                'warning'
            ));

        } catch (\Exception $e) {
            Log::error('Error fetching plan data for edit', [
                'plan_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('plans.index')
                ->with('error', 'Failed to load plan for editing: ' . $e->getMessage());
        }
    }
    /**
     * Update the specified plan in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id The ID of the plan to update
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,client_id',
            'coil_id' => 'required|exists:coils,coil_id',
            'inward_id' => 'required|exists:inwards,inward_id',
            'grade_id' => 'nullable|exists:grades,id',
            'total_used_weight' => 'required|numeric|min:0',
            // 'total_scrap'                        => 'required|numeric|min:0',
            'balance_weight' => 'required|numeric|min:0',
            'processes' => 'required|array',
            'processes.*.type' => 'required|in:crs,ctl',
            'processes.*.cuts' => 'required|array',
            'processes.*.cuts.*.width' => 'required|numeric|min:0',
            'processes.*.cuts.*.quantity' => 'required|integer|min:1',
            'processes.*.cuts.*.weight' => 'required|numeric|min:0',
            'processes.*.cuts.*.length' => 'nullable|numeric|min:0',
            'processes.*.cuts.*.dependent_index' => 'nullable|string',
            'processes.*.cuts.*.remainingWeight' => 'nullable|numeric|min:0',
        ]);

        // Find the plan
        $plan = Plan::findOrFail($id);

        // Start a database transaction
        \DB::beginTransaction();
        try {
            // Update plan details
            $plan->update([
                'client_id' => $validated['client_id'],
                'coil_id' => $validated['coil_id'],
                'inward_id' => $validated['inward_id'],
                'grade_id' => $validated['grade_id'],
                'total_used_weight' => $validated['total_used_weight'],
                // 'total_scrap'       => $validated['total_scrap'],
                'balance_weight' => $validated['balance_weight'],
                'updated_at' => now(),
            ]);

            // Delete existing processes and their cuts
            $plan->processes()->each(function ($process) {
                if ($process->process_type === 'crs') {
                    $process->crsCuts()->delete();
                } else {
                    $process->ctlCuts()->delete();
                }
                $process->delete();
            });

            // Create new processes and cuts
            $newProcesses = [];
            foreach ($validated['processes'] as $processData) {
                $process = $plan->processes()->create([
                    'process_type' => $processData['type'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $cuts = [];
                if ($processData['type'] === 'crs') {
                    $totalCutWidth = 0;
                    foreach ($processData['cuts'] as $cut) {
                        $cuts[] = PlanCrsCut::create([
                            'process_id' => $process->process_id,
                            'cut_width' => $cut['width'],
                            'quantity' => $cut['quantity'],
                            'weight' => $cut['weight'],
                            'bal_weight' => $cut['remainingWeight'] ?? $cut['weight'],
                            'crs_bal_weight' => $cut['remainingWeight'] ?? $cut['weight'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $totalCutWidth += $cut['width'] * $cut['quantity'];
                    }

                    if ($totalCutWidth > 0) {
                        $getcoil = Coil::where('coil_id', $plan->coil_id)->first();
                        $bal_width = $getcoil->width - $totalCutWidth;
                        Coil::where('coil_id', $plan->coil_id)->update(['balance_width' => $bal_width]);
                    }

                } else {
                    foreach ($processData['cuts'] as $cut) {
                        $cuts[] = PlanCtlCut::create([
                            'process_id' => $process->process_id,
                            'dependent_index' => $cut['dependent_index'] ?? '-1',
                            'cut_width' => $cut['width'],
                            'cut_length' => $cut['length'],
                            'quantity' => $cut['quantity'],
                            'weight' => $cut['weight'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
                $newProcesses[] = [
                    'process' => $process,
                    'cuts' => $cuts,
                ];
            }
            Coil::where('coil_id', $plan->coil_id)
                ->update(['balance_coil' => $validated['balance_weight']]);
            $plan->refresh(); // Reload the plan to get the updated attributes

            \DB::commit();
            return response()->json(['message' => 'Plan updated successfully'], 200);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Failed to update plan: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to update plan: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $plan = Plan::findOrFail($id);
            foreach ($plan->processes as $process) {
                $process->crsCuts()->delete();
                $process->ctlCuts()->delete();
                $process->delete();
            }
            $plan->delete();

            DB::commit();
            return redirect()->route('plans.index')->with('success', 'Plan deleted successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('plans.index')->with('error', 'Failed to delete plan: ' . $e->getMessage());
        }
    }

    public function getClientinfoInward($clientId)
    {
        try {
            Log::info("Fetching coils for client ID: {$clientId}");

            if (!Inward::where('client_id', $clientId)->exists()) {
                Log::warning("No inwards found for client ID: {$clientId}");
                return response()->json([], 200);
            }

            $coils = Coil::join('inwards', 'coils.inward_id', '=', 'inwards.inward_id')
                ->where('inwards.client_id', $clientId)
                ->where('balance_coil', '>', 0)
                ->select('coils.coil_id as id', 'coils.crr_no')
                ->get();

            Log::info("Found coils: " . $coils->toJson());

            return response()->json($coils);
        } catch (\Exception $e) {
            Log::error("Error in getClientinfoInward: " . $e->getMessage(), [
                'clientId' => $clientId,
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['message' => 'Failed to fetch coils: ' . $e->getMessage()], 500);
        }
    }

    public function getCrrinfoInward(Request $request, $coilId)
    {
        try {
            Log::info("Fetching coil details for coil ID: {$coilId}");

            $crr_info = Coil::join('inwards', 'coils.inward_id', '=', 'inwards.inward_id')
                ->join('material_types', 'coils.material_type_id', '=', 'material_types.id')
                ->join('grades', 'coils.grade_id', '=', 'grades.id')
                ->where('coils.coil_id', $coilId)
                ->select(
                    'coils.coil_id',
                    'coils.inward_id',
                    'coils.crr_no',
                    'coils.balance_coil as net_weight',
                    'coils.balance_width as width',
                    'coils.thickness',
                    'coils.grade_id',
                    'grades.grade_name',
                    'material_types.density as material_type_density'
                )
                ->first();

            if (!$crr_info) {
                Log::warning("Coil not found for coil ID: {$coilId}");
                return response()->json(['message' => 'Coil not found'], 404);
            }

            $clientId = Inward::where('inward_id', $crr_info->inward_id)->value('client_id');

            Log::info("Coil details fetched: " . json_encode($crr_info));

            return response()->json([
                'crr_info' => $crr_info,
                'clientId' => $clientId,
            ]);
        } catch (\Exception $e) {
            Log::error("Error in getCrrinfoInward: " . $e->getMessage(), [
                'coilId' => $coilId,
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['message' => 'Failed to fetch coil details: ' . $e->getMessage()], 500);
        }
    }

    public function approve(Plan $plan)
    {
        if (strtolower($plan->status) !== 'pending') {
            Log::warning('Attempted to approve non-pending plan', [
                'plan_id' => $plan->id,
                'status' => $plan->status,
            ]);
            return redirect()->route('plans.show', $plan->id)
                ->with('error', 'Plan must be in Pending status to approve.');
        }

        $plan->update(['status' => 'approved']);
        return redirect()->route('plans.show', $plan->id)->with('success', 'Plan approved successfully');
    }



    //mukta mam code
    public function underProduction(Request $request, $id)
    {
        $plan = Plan::with(['processes.crsCuts', 'processes.ctlCuts'])->findOrFail($id);

        // If the request is to start production (no form data), update status
        if (!$request->has('cuts')) {
            if (strtolower($plan->status) !== 'approved') {
                Log::warning('Attempted to start production for non-approved plan', [
                    'plan_id' => $id,
                    'status' => $plan->status,
                ]);
                return redirect()->route('plans.show', $id)
                    ->with('error', 'Plan must be in Approved status to start production.');
            }

            $plan->status = 'Under Production';
            $plan->save();
            Log::info('Plan status updated to Under Production', ['plan_id' => $id]);
            return redirect()->route('plans.show', $id)
                ->with('success', 'Production started successfully.');
        }

        // Existing logic for handling form submission
        $cuts = $request->input('cuts', []);

        DB::beginTransaction();
        try {
            $totalCurrentWeight = 0;
            foreach ($cuts as $processIndex => $processCuts) {
                foreach ($processCuts as $cutType => $cutData) {
                    foreach ($cutData as $cutIndex => $cut) {
                        if ($cutType === 'crs') {
                            $crsCut = PlanCrsCut::find($cut['cut_id']);
                            if ($crsCut) {
                                if ($cut['prod_qty'] > $crsCut->quantity) {
                                    throw new \Exception("Production quantity for CRS cut ID {$cut['cut_id']} exceeds available quantity.");
                                }
                                $crsCut->prod_qty = $cut['prod_qty'] ?? 0;
                                $crsCut->current_weight = $cut['current_weight'] ?? 0;
                                $crsCut->bal_weight = $cut['bal_weight'] ?? 0;

                                $crsCut->save();
                                $totalCurrentWeight += $crsCut->current_weight;
                            }
                        } elseif ($cutType === 'ctl') {
                            $ctlCut = PlanCtlCut::find($cut['cut_id']);
                            if ($ctlCut) {
                                if ($cut['prod_qty'] > $ctlCut->quantity) {
                                    throw new \Exception("Production quantity for CTL cut ID {$cut['cut_id']} exceeds available quantity.");
                                }
                                $ctlCut->prod_qty = $cut['prod_qty'] ?? 0;
                                $ctlCut->current_weight = $cut['current_weight'] ?? 0;
                                $ctlCut->bal_weight = $cut['bal_weight'] ?? 0;
                                $ctlCut->ctl_bal_weight = $cut['bal_weight'] ?? 0;
                                $ctlCut->save();
                                $totalCurrentWeight += $ctlCut->current_weight;
                            }
                        }
                    }
                }
            }

            // Update balance_weight in plans table
            $plan->balance_weight = $plan->coil->net_weight - $totalCurrentWeight;
            $plan->save();

            // Check if all quantities are fulfilled to mark plan as Completed
            $allCompleted = true;
            foreach ($plan->processes as $process) {
                if ($process->process_type === 'crs') {
                    foreach ($process->crsCuts as $cut) {
                        if ($cut->prod_qty != $cut->quantity) {
                            $allCompleted = false;
                            break;
                        }
                    }
                } elseif ($process->process_type === 'ctl') {
                    foreach ($process->ctlCuts as $cut) {
                        if ($cut->prod_qty != $cut->quantity) {
                            $allCompleted = false;
                            break;
                        }
                    }
                }
                if (!$allCompleted) {
                    break;
                }

            }

            if ($allCompleted) {
                $plan->status = 'Completed';
                $plan->save();
                Log::info('Plan status updated to Completed', ['plan_id' => $id]);
            }

            DB::commit();
            return redirect()->route('plans.show', $id)->with('success', 'Plan updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Under production update failed', ['plan_id' => $id, 'error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Failed to update plan: ' . $e->getMessage());
        }
    }

    // public function underProduction(Request $request, $id)
    // {
    //     $plan = Plan::with(['processes.crsCuts', 'processes.ctlCuts', 'underProductionCuts'])->findOrFail($id);

    //     // Log incoming request data for debugging
    //     Log::info('underProduction request data', [
    //         'plan_id' => $id,
    //         'form_data' => $request->all(),
    //         'is_ajax' => $request->ajax(),
    //         'headers' => $request->headers->all(),
    //     ]);

    //     // Handle non-AJAX request to start production
    //     if (!$request->has('plan_id') && !$request->ajax()) {
    //         if (strtolower($plan->status) !== 'approved') {
    //             Log::warning('Attempted to start production for non-approved plan', [
    //                 'plan_id' => $id,
    //                 'status' => $plan->status,
    //             ]);
    //             return redirect()->route('plans.show', $id)
    //                 ->with('error', 'Plan must be in Approved status to start production.');
    //         }

    //         $plan->status = 'Under Production';
    //         $plan->save();
    //         Log::info('Plan status updated to Under Production', ['plan_id' => $id]);
    //         return redirect()->route('plans.show', $id)
    //             ->with('success', 'Production started successfully.');
    //     }

    //     // Handle form submission (AJAX or non-AJAX)
    //     DB::beginTransaction();
    //     try {
    //         $totalCurrentWeight = 0;
    //         $underProductionCuts = [];

    //         // Process CRS cuts
    //         if ($request->has('crs_cut_id')) {
    //             $crsCutIds = $request->input('crs_cut_id', []);
    //             $crsProdQtys = $request->input('crs_prod_qty', []);
    //             $crsGrossWeights = $request->input('crs_gross_weight', []);
    //             $crsProcessIds = $request->input('crs_process_id', []);
    //             $crsScraps = $request->input('crs_scrap', []);

    //             foreach ($crsCutIds as $index => $cutId) {
    //                 $crsCut = PlanCrsCut::find($cutId);
    //                 if (!$crsCut) {
    //                     throw new \Exception("CRS cut ID {$cutId} not found.");
    //                 }

    //                 $prodQty = isset($crsProdQtys[$index]) ? (int) $crsProdQtys[$index] : 0;
    //                 $grossWeight = isset($crsGrossWeights[$index]) ? (float) $crsGrossWeights[$index] : 0;
    //                 $processId = $crsProcessIds[$index] ?? null;

    //                 if ($prodQty > $crsCut->quantity) {
    //                     throw new \Exception("Production quantity for CRS cut ID {$cutId} exceeds available quantity.");
    //                 }

    //                 // Calculate weights
    //                 $totalWeight = $crsCut->weight;
    //                 $currentWeight = $crsCut->quantity > 0 ? ($prodQty / $crsCut->quantity) * $totalWeight : 0;
    //                 $balWeight = $totalWeight - $currentWeight;

    //                 // Update or create under_production_cuts record
    //                 $underProductionCut = UnderProductionCut::updateOrCreate(
    //                     [
    //                         'plan_id' => $plan->id,
    //                         'process_id' => $processId,
    //                         'cut_id' => $cutId,
    //                         'cut_type' => 'crs',
    //                     ],
    //                     [
    //                         'prod_qty' => $prodQty,
    //                         'weight' => $totalWeight,
    //                         'prod_weight' => $currentWeight,
    //                         'bal_weight' => $balWeight,
    //                         'gross_weight' => $grossWeight,
    //                         'dispatch_status' => 'Pending',
    //                     ]
    //                 );

    //                 // Handle scrap
    //                 if (in_array($cutId, $crsScraps)) {
    //                     Scrap::updateOrCreate(
    //                         [
    //                             'plan_id' => $plan->id,
    //                             'process_id' => $processId,
    //                             'process_type' => 'crs',
    //                             'cut_id' => $cutId,
    //                         ],
    //                         [
    //                             'scrap_weight' => $balWeight,
    //                         ]
    //                     );
    //                     $underProductionCut->bal_weight = 0;
    //                     $underProductionCut->save();
    //                 } else {
    //                     Scrap::where([
    //                         'plan_id' => $plan->id,
    //                         'process_id' => $processId,
    //                         'process_type' => 'crs',
    //                         'cut_id' => $cutId,
    //                     ])->delete();
    //                 }

    //                 $totalCurrentWeight += $currentWeight;
    //                 $underProductionCuts[] = $underProductionCut->toArray();
    //             }
    //         }

    //         // Process CTL cuts
    //         if ($request->has('ctl_cut_id')) {
    //             $ctlCutIds = $request->input('ctl_cut_id', []);
    //             $ctlProdQtys = $request->input('ctl_prod_qty', []);
    //             $ctlGrossWeights = $request->input('ctl_gross_weight', []);
    //             $ctlProcessIds = $request->input('ctl_process_id', []);
    //             $ctlPackets = $request->input('ctl_packets', []);
    //             $ctlQtyPerPackets = $request->input('ctl_qty_per_packet', []);
    //             $ctlScraps = $request->input('ctl_scrap', []);

    //             foreach ($ctlCutIds as $index => $cutId) {
    //                 $ctlCut = PlanCtlCut::find($cutId);
    //                 if (!$ctlCut) {
    //                     throw new \Exception("CTL cut ID {$cutId} not found.");
    //                 }

    //                 $prodQty = isset($ctlProdQtys[$index]) ? (int) $ctlProdQtys[$index] : 0;
    //                 $grossWeight = isset($ctlGrossWeights[$index]) ? (float) $ctlGrossWeights[$index] : 0;
    //                 $processId = $ctlProcessIds[$index] ?? null;
    //                 $packets = isset($ctlPackets[$index]) ? (int) $ctlPackets[$index] : 0;
    //                 $qtyPerPacket = isset($ctlQtyPerPackets[$index]) ? (int) $ctlQtyPerPackets[$index] : 0;

    //                 if ($prodQty > $ctlCut->quantity) {
    //                     throw new \Exception("Production quantity for CTL cut ID {$cutId} exceeds available quantity.");
    //                 }

    //                 // Calculate weights
    //                 $totalWeight = $ctlCut->weight;
    //                 $currentWeight = $ctlCut->quantity > 0 ? ($prodQty / $ctlCut->quantity) * $totalWeight : 0;
    //                 $balWeight = $totalWeight - $currentWeight;

    //                 // Update or create under_production_cuts record
    //                 $underProductionCut = UnderProductionCut::updateOrCreate(
    //                     [
    //                         'plan_id' => $plan->id,
    //                         'process_id' => $processId,
    //                         'cut_id' => $cutId,
    //                         'cut_type' => 'ctl',
    //                     ],
    //                     [
    //                         'prod_qty' => $prodQty,
    //                         'weight' => $totalWeight,
    //                         'prod_weight' => $currentWeight,
    //                         'bal_weight' => $balWeight,
    //                         'gross_weight' => $grossWeight,
    //                         'packets' => $packets,
    //                         'qty_per_packet' => $qtyPerPacket,
    //                         'dispatch_status' => 'Pending',
    //                     ]
    //                 );

    //                 // Handle scrap
    //                 if (in_array($cutId, $ctlScraps)) {
    //                     Scrap::updateOrCreate(
    //                         [
    //                             'plan_id' => $plan->id,
    //                             'process_id' => $processId,
    //                             'process_type' => 'ctl',
    //                             'cut_id' => $cutId,
    //                         ],
    //                         [
    //                             'scrap_weight' => $balWeight,
    //                         ]
    //                     );
    //                     $underProductionCut->bal_weight = 0;
    //                     $underProductionCut->save();
    //                 } else {
    //                     Scrap::where([
    //                         'plan_id' => $plan->id,
    //                         'process_id' => $processId,
    //                         'process_type' => 'ctl',
    //                         'cut_id' => $cutId,
    //                     ])->delete();
    //                 }

    //                 $totalCurrentWeight += $currentWeight;
    //                 $underProductionCuts[] = $underProductionCut->toArray();
    //             }
    //         }

    //         // Update balance_weight in plans table
    //         $plan->balance_weight = $plan->coil->net_weight - $totalCurrentWeight;
    //         $plan->crs_bal_weight = $plan->processes->where('process_type', 'crs')->sum(function ($process) {
    //             return $process->crsCuts->sum('bal_weight');
    //         });
    //         $plan->ctl_bal_weight = $plan->processes->where('process_type', 'ctl')->sum(function ($process) {
    //             return $process->ctlCuts->sum('bal_weight');
    //         });
    //         $plan->save();

    //         // Check if all quantities are fulfilled to mark plan as Completed
    //         $allCompleted = true;
    //         foreach ($plan->processes as $process) {
    //             if ($process->process_type === 'crs') {
    //                 foreach ($process->crsCuts as $cut) {
    //                     $underProductionCut = UnderProductionCut::where([
    //                         'plan_id' => $plan->id,
    //                         'process_id' => $process->process_id,
    //                         'cut_id' => $cut->crs_cut_id,
    //                         'cut_type' => 'crs',
    //                     ])->first();
    //                     if (!$underProductionCut || $underProductionCut->prod_qty != $cut->quantity) {
    //                         $allCompleted = false;
    //                         break;
    //                     }
    //                 }
    //             } elseif ($process->process_type === 'ctl') {
    //                 foreach ($process->ctlCuts as $cut) {
    //                     $underProductionCut = UnderProductionCut::where([
    //                         'plan_id' => $plan->id,
    //                         'process_id' => $process->process_id,
    //                         'cut_id' => $cut->ctl_cut_id,
    //                         'cut_type' => 'ctl',
    //                     ])->first();
    //                     if (!$underProductionCut || $underProductionCut->prod_qty != $cut->quantity) {
    //                         $allCompleted = false;
    //                         break;
    //                     }
    //                 }
    //             }
    //             if (!$allCompleted) {
    //                 break;
    //             }
    //         }

    //         if ($allCompleted) {
    //             $plan->status = 'Completed';
    //             $plan->save();
    //             Log::info('Plan status updated to Completed', ['plan_id' => $id]);
    //         }

    //         DB::commit();

    //         // Log the response data
    //         Log::info('underProduction response', [
    //             'plan_id' => $id,
    //             'success' => true,
    //             'underProductionCuts' => $underProductionCuts,
    //             'message' => empty($underProductionCuts) ? 'No cuts processed, but plan status updated.' : 'Plan saved successfully.',
    //         ]);

    //         // Return JSON response
    //         return response()->json([
    //             'success' => true,
    //             'underProductionCuts' => $underProductionCuts,
    //             'message' => empty($underProductionCuts) ? 'No cuts processed, but plan status updated.' : 'Plan saved successfully.',
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('Under production update failed', ['plan_id' => $id, 'error' => $e->getMessage()]);
    //         return response()->json([
    //             'success' => false,
    //             'errors' => [$e->getMessage()],
    //         ], 422);
    //     }
    // }



    //mine 29-07-25
//     public function underProduction(Request $request, $id)
// {
//     $plan = Plan::with(['processes.crsCuts', 'processes.ctlCuts'])->findOrFail($id);

    //     // If the request is to start production (no form data), update status
//     if (!$request->has('crs_cut_id') && !$request->has('ctl_cut_id')) {
//         if (strtolower($plan->status) !== 'approved') {
//             Log::warning('Attempted to start production for non-approved plan', [
//                 'plan_id' => $id,
//                 'status' => $plan->status,
//             ]);
//             return redirect()->route('plans.show', $id)
//                 ->with('error', 'Plan must be in Approved status to start production.');
//         }

    //         $plan->status = 'Under Production';
//         $plan->save();
//         Log::info('Plan status updated to Under Production', ['plan_id' => $id]);
//         return redirect()->route('plans.show', $id)
//             ->with('success', 'Production started successfully.');
//     }

    //     // Handle form submission
//     DB::beginTransaction();
//     try {
//         $totalCurrentWeight = 0;
//         $underProductionCuts = [];

    //         // Process CRS cuts
//         if ($request->has('crs_cut_id')) {
//             foreach ($request->crs_cut_id as $index => $cutId) {
//                 $crsCut = PlanCrsCut::find($cutId);
//                 if (!$crsCut) {
//                     throw new \Exception("CRS cut ID {$cutId} not found.");
//                 }

    //                 $prodQty = (int) ($request->crs_prod_qty[$index] ?? 0);
//                 $grossWeight = (float) ($request->crs_gross_weight[$index] ?? 0);
//                 $isScrap = in_array($cutId, $request->crs_scrap ?? []);

    //                 if ($prodQty > $crsCut->quantity) {
//                     throw new \Exception("Production quantity for CRS cut ID {$cutId} exceeds available quantity.");
//                 }

    //                 $currentWeight = $crsCut->quantity > 0 ? ($prodQty / $crsCut->quantity) * $crsCut->weight : 0;
//                 $balWeight = $isScrap ? 0 : max(0, $crsCut->weight - $currentWeight);

    //                 // Update or create under_production_cuts record
//                 $underProductionCut = \App\Models\UnderProductionCut::updateOrCreate(
//                     [
//                         'plan_id' => $plan->id,
//                         'process_id' => $request->crs_process_id[$index],
//                         'cut_id' => $cutId,
//                         'cut_type' => 'crs',
//                     ],
//                     [
//                         'prod_qty' => $prodQty,
//                         'weight' => $crsCut->weight,
//                         'prod_weight' => $currentWeight,
//                         'bal_weight' => $balWeight,
//                         'gross_weight' => $grossWeight,
//                         'dispatch_status' => $isScrap ? 'scrap' : 'Pending',
//                     ]
//                 );

    //                 $totalCurrentWeight += $currentWeight;
//                 $underProductionCuts[] = $underProductionCut;
//             }
//         }

    //         // Process CTL cuts
//         if ($request->has('ctl_cut_id')) {
//             foreach ($request->ctl_cut_id as $index => $cutId) {
//                 $ctlCut = PlanCtlCut::find($cutId);
//                 if (!$ctlCut) {
//                     throw new \Exception("CTL cut ID {$cutId} not found.");
//                 }

    //                 $prodQty = (int) ($request->ctl_prod_qty[$index] ?? 0);
//                 $grossWeight = (float) ($request->ctl_gross_weight[$index] ?? 0);
//                 $packets = (int) ($request->ctl_packets[$index] ?? 0);
//                 $qtyPerPacket = (int) ($request->ctl_qty_per_packet[$index] ?? 0);
//                 $isScrap = in_array($cutId, $request->ctl_scrap ?? []);

    //                 if ($prodQty > $ctlCut->quantity) {
//                     throw new \Exception("Production quantity for CTL cut ID {$cutId} exceeds available quantity.");
//                 }

    //                 $currentWeight = $ctlCut->quantity > 0 ? ($prodQty / $ctlCut->quantity) * $ctlCut->weight : 0;
//                 $balWeight = $isScrap ? 0 : max(0, $ctlCut->weight - $currentWeight);

    //                 // Update or create under_production_cuts record
//                 $underProductionCut = \App\Models\UnderProductionCut::updateOrCreate(
//                     [
//                         'plan_id' => $plan->id,
//                         'process_id' => $request->ctl_process_id[$index],
//                         'cut_id' => $cutId,
//                         'cut_type' => 'ctl',
//                     ],
//                     [
//                         'prod_qty' => $prodQty,
//                         'weight' => $ctlCut->weight,
//                         'prod_weight' => $currentWeight,
//                         'bal_weight' => $balWeight,
//                         'gross_weight' => $grossWeight,
//                         'packets' => $packets,
//                         'qty_per_packet' => $qtyPerPacket,
//                         'dispatch_status' => $isScrap ? 'scrap' : 'Pending',
//                     ]
//                 );

    //                 $totalCurrentWeight += $currentWeight;
//                 $underProductionCuts[] = $underProductionCut;
//             }
//         }

    //         // Update balance_weight in plans table
//         $plan->balance_weight = $plan->coil->net_weight - $totalCurrentWeight;
//         $plan->crs_bal_weight = 0;
//         $plan->ctl_bal_weight = 0;

    //         foreach ($plan->processes as $process) {
//             if ($process->process_type === 'crs') {
//                 $plan->crs_bal_weight += $process->crsCuts->sum('bal_weight');
//             } elseif ($process->process_type === 'ctl') {
//                 $plan->ctl_bal_weight += $process->ctlCuts->sum('bal_weight');
//             }
//         }

    //         $plan->save();

    //         // Check if all quantities are fulfilled to mark plan as Completed
//         $allCompleted = true;
//         foreach ($plan->processes as $process) {
//             if ($process->process_type === 'crs') {
//                 foreach ($process->crsCuts as $cut) {
//                     $upc = \App\Models\UnderProductionCut::where('plan_id', $plan->id)
//                         ->where('process_id', $process->process_id)
//                         ->where('cut_id', $cut->crs_cut_id)
//                         ->where('cut_type', 'crs')
//                         ->first();
//                     if (!$upc || $upc->prod_qty != $cut->quantity) {
//                         $allCompleted = false;
//                         break;
//                     }
//                 }
//             } elseif ($process->process_type === 'ctl') {
//                 foreach ($process->ctlCuts as $cut) {
//                     $upc = \App\Models\UnderProductionCut::where('plan_id', $plan->id)
//                         ->where('process_id', $process->process_id)
//                         ->where('cut_id', $cut->ctl_cut_id)
//                         ->where('cut_type', 'ctl')
//                         ->first();
//                     if (!$upc || $upc->prod_qty != $cut->quantity) {
//                         $allCompleted = false;
//                         break;
//                     }
//                 }
//             }
//             if (!$allCompleted) {
//                 break;
//             }
//         }

    //         if ($allCompleted) {
//             $plan->status = 'Completed';
//             $plan->save();
//             Log::info('Plan status updated to Completed', ['plan_id' => $id]);
//         }

    //         DB::commit();
//         return response()->json([
//             'success' => true,
//             'message' => 'Plan updated successfully.',
//             'underProductionCuts' => $underProductionCuts,
//         ]);
//     } catch (\Exception $e) {
//         DB::rollBack();
//         Log::error('Under production update failed', ['plan_id' => $id, 'error' => $e->getMessage()]);
//         return response()->json([
//             'success' => false,
//             'errors' => ['Failed to update plan: ' . $e->getMessage()],
//         ], 422);
//     }
// }



    public function show($id)
    {

        try {
            // Load the plan with related models and calculated balance weights
            $plan = Plan::with([
                'client',
                'coil',
                'grade',
                'inward',
                'processes.crsCuts',
                'processes.ctlCuts',
            ])
                ->select([
                    'plans.*',
                    DB::raw('COALESCE((
                        SELECT SUM(plan_crs_cuts.crs_bal_weight)
                        FROM plan_crs_cuts
                        WHERE plan_crs_cuts.process_id IN (
                            SELECT plan_processes.process_id
                            FROM plan_processes
                            WHERE plan_processes.plan_id = plans.id
                            AND plan_processes.process_type = "crs"
                        )
                    ), 0) as total_crs_bal_weight'),
                    DB::raw('COALESCE((
                        SELECT SUM(plan_ctl_cuts.ctl_bal_weight)
                        FROM plan_ctl_cuts
                        WHERE plan_ctl_cuts.process_id IN (
                            SELECT plan_processes.process_id
                            FROM plan_processes
                            WHERE plan_processes.plan_id = plans.id
                            AND plan_processes.process_type = "ctl"
                        )
                    ), 0) as total_ctl_bal_weight'),
                ])
                ->findOrFail($id);
            //dd($plan);
            Log::info('Plan loaded for show view', [
                'plan_id' => $id,
                'client_id' => $plan->client_id,
                'client' => $plan->client ? $plan->client->toArray() : 'Client not loaded',
                'coil_id' => $plan->coil_id,
                'coil' => $plan->coil ? $plan->coil->toArray() : 'Coil not loaded',
                'processes_count' => $plan->processes->count(),
                'total_crs_bal_weight' => $plan->total_crs_bal_weight,
                'total_ctl_bal_weight' => $plan->total_ctl_bal_weight,
            ]);

            return view('admin.plan.show', compact('plan'));
        } catch (\Exception $e) {
            Log::error('Error in PlanController@show', [
                'plan_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->route('plans.index')
                ->with('error', 'Failed to load plan details: ' . $e->getMessage());
        }
    }

    public function update1(Request $request, $id)
    {
        Log::info('Before update - Plan ID: ' . $id . ', Status: ' . json_encode(Plan::find($id)->status));
        Log::info('Update Input Data: ', $request->all());

        $plan = Plan::findOrFail($id);

        if (is_array($plan->status)) {
            $plan->status = !empty($plan->status) ? implode(', ', array_map('strval', $plan->status)) : 'N/A';
            $plan->save();
            Log::warning('Normalized plan status to string before update', [
                'plan_id' => $id,
                'status' => $plan->status,
            ]);
        }

        $validated = $request->validate([
            'cut_id.*' => [
                'required',
                'integer',
                function ($attribute, $value, $fail) {
                    if (!PlanCrsCut::where('id', $value)->exists() && !PlanCtlCut::where('ctl_cut_id', $value)->exists()) {
                        $fail("The cut ID {$value} does not exist in plan_crs_cuts or plan_ctl_cuts.");
                    }
                },
            ],
            'qty.*' => 'required|numeric|min:0',
            'prod_qty.*' => 'nullable|numeric|min:0',
            'current_weight.*' => 'nullable|numeric|min:0',
            'bal_weight.*' => 'nullable|numeric|min:0',
            'hiddenbal_weight.*' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            foreach ($request->cut_id as $index => $cutId) {
                $crsCut = PlanCrsCut::where('id', $cutId)->first();
                $ctlCut = PlanCtlCut::where('ctl_cut_id', $cutId)->first();

                if ($crsCut) {
                    if ($request->prod_qty[$index] > $crsCut->quantity) {
                        throw new \Exception("Production quantity for CRS cut ID {$cutId} exceeds available quantity.");
                    }
                    $crsCut->update([
                        'prod_qty' => $request->prod_qty[$index] ?? 0,
                        'current_weight' => $request->current_weight[$index] ?? 0,
                        'bal_weight' => $request->bal_weight[$index] ?? 0,

                        'crs_bal_weight' => $request->bal_weight[$index] ?? 0,
                    ]);
                    Log::info("Updated CRS Cut ID: {$cutId}, prod_qty: " . ($request->prod_qty[$index] ?? 0));
                } elseif ($ctlCut) {
                    if ($request->prod_qty[$index] > $ctlCut->quantity) {
                        throw new \Exception("Production quantity for CTL cut ID {$cutId} exceeds available quantity.");
                    }
                    $ctlCut->update([
                        'prod_qty' => $request->prod_qty[$index] ?? 0,
                        'current_weight' => $request->current_weight[$index] ?? 0,
                        'bal_weight' => $request->bal_weight[$index] ?? 0,
                        'ctl_bal_weight' => $request->bal_weight[$index] ?? 0,
                    ]);
                    Log::info("Updated CTL Cut ID: {$cutId}, prod_qty: " . ($request->prod_qty[$index] ?? 0));
                } else {
                    Log::error("Cut ID {$cutId} not found for Plan ID: {$id}");
                    throw new \Exception("Invalid cut ID: {$cutId}");
                }
            }

            $totalUsedWeight = array_sum($request->current_weight ?? [0]);
            $plan->coil->update([
                'used_coil' => $totalUsedWeight,
                'balanced_coil' => $plan->coil->curb_weight - $totalUsedWeight,
            ]);

            $qtyValues = $request->input('qty', []);
            $prodQtyValues = $request->input('prod_qty', []);
            $status = 'Under Production';
            if ($qtyValues && $prodQtyValues && $qtyValues === array_map('strval', $prodQtyValues)) {
                $status = 'Completed';
                Log::info('Plan status updated to Completed', ['plan_id' => $id]);
            }
            $plan->status = $status;
            $plan->save();

            DB::commit();

            Log::info('After update - Plan ID: ' . $id . ', Status: ' . json_encode($plan->status));

            return redirect()->route('plans.show', $plan->id)->with('success', 'Plan updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in update1', [
                'plan_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('plans.show', $id)->with('error', 'Failed to update plan: ' . $e->getMessage());
        }
    }

    public function updatePlanStatus(Request $request, $id, $status)
    {
        $plan = Plan::findOrFail($id);

        if (strtolower($plan->status) !== 'under production' || $status !== 'completed') {
            Log::warning('Invalid status update attempt', [
                'plan_id' => $id,
                'current_status' => $plan->status,
                'requested_status' => $status,
            ]);
            return redirect()->route('plans.show', $id)->with('error', 'Invalid status update.');
        }

        DB::beginTransaction();
        try {
            $plan->status = 'Completed';
            $plan->save();

            $totalUsedWeight = 0;

            foreach ($plan->processes as $process) {
                if ($process->process_type === 'crs') {
                    foreach ($process->crsCuts as $cut) {
                        // Get UnderProductionCut data
                        $underProduction = \App\Models\UnderProductionCut::where('plan_id', $plan->id)
                            ->where('cut_id', $cut->crs_cut_id)
                            ->where('cut_type', 'crs')
                            ->first();

                        // Check if cut is scrap
                        $isScrap = \App\Models\Scrap::where('plan_id', $plan->id)
                            ->where('cut_id', $cut->cow_cut_id)
                            ->where('process_type', 'crs')
                            ->exists();

                        $cut->prod_qty = $underProduction ? $underProduction->prod_qty : ($isScrap ? 0 : $cut->quantity);
                        $cut->current_weight = $underProduction ? $underProduction->prod_weight : ($isScrap ? 0 : $cut->weight);
                        $cut->crs_bal_weight += $underProduction ? $underProduction->bal_weight : ($isScrap ? 0 : 0);
                        $cut->save();

                        $totalUsedWeight += $cut->current_weight;

                        Log::info('Updated CRS cut', [
                            'crs_cut_id' => $cut->crs_cut_id,
                            'prod_qty' => $cut->prod_qty,
                            'current_weight' => $cut->current_weight,
                            'bal_weight' => $cut->bal_weight,
                        ]);
                    }
                } elseif ($process->process_type === 'ctl') {
                    foreach ($process->ctlCuts as $cut) {
                        // Get UnderProductionCut data
                        $underProduction = \App\Models\UnderProductionCut::where('plan_id', $plan->id)
                            ->where('cut_id', $cut->ctl_cut_id)
                            ->where('cut_type', 'ctl')
                            ->first();

                        // Check if cut is scrap
                        $isScrap = \App\Models\Scrap::where('plan_id', $plan->id)
                            ->where('cut_id', $cut->ctl_cut_id)
                            ->where('process_type', 'ctl')
                            ->exists();

                        $cut->prod_qty = $underProduction ? $underProduction->prod_qty : ($isScrap ? 0 : $cut->quantity);
                        $cut->packets = $underProduction?->packets ?? 0;
                        $cut->current_weight = $underProduction ? $underProduction->prod_weight : ($isScrap ? 0 : $cut->weight);
                        $cut->ctl_bal_weight = $underProduction ? $underProduction->bal_weight : ($isScrap ? 0 : 0);
                        $cut->save();

                        $totalUsedWeight += $cut->current_weight;

                        Log::info('Updated CTL cut', [
                            'ctl_cut_id' => $cut->ctl_cut_id,
                            'prod_qty' => $cut->prod_qty,
                            'current_weight' => $cut->current_weight,
                            'bal_weight' => $cut->bal_weight,
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('plans.show', $id)->with('success', 'Plan marked as Completed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to mark plan as Completed', [
                'plan_id' => $id,
                'error' => $e->getMessage(),
            ]);
            return redirect()->route('plans.show', $id)->with('error', 'Failed to mark plan as Completed: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, $id)
    {
        $plan = Plan::findOrFail($id);

        $validated = $request->validate([
            'reject_reason' => 'required|string|max:255',
            'reject_type' => 'required|in:reject,reject_by_client,reject_by_employee',
        ]);

        try {
            $plan->update([
                'status' => 'rejected',
                'reject_reason' => $validated['reject_reason'] . ' (' . $validated['reject_type'] . ')',
            ]);

            Log::info('Plan rejected', [
                'plan_id' => $id,
                'reject_reason' => $validated['reject_reason'],
                'reject_type' => $validated['reject_type'],
            ]);

            return redirect()->route('plans.show', $id)->with('success', 'Plan rejected successfully.');
        } catch (\Exception $e) {
            Log::error('Error rejecting plan', [
                'plan_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('plans.show', $id)->with('error', 'Failed to reject plan: ' . $e->getMessage());
        }
    }

    // public function updateStatus(Request $request, $id)
    // {
    //     $plan   = Plan::findOrFail($id);
    //     $status = $request->input('status');

    //     if ($status === 'Completed') {
    //         $plan->status = $status;
    //         $plan->save();
    //         return redirect()->route('plans.readyToDispatch', $plan->id)->with('success', 'Plan marked as Completed and ready for dispatch.');
    //     }

    //     // Handle other status updates (Pending, Approved, Under Production, Rejected)
    //     $plan->status = $status;
    //     $plan->save();
    //     return redirect()->back()->with('success', 'Plan status updated to ' . $status);
    // }

    public function dispatchIndex($planId)
    {
        try {
            // Load the plan with related data
            $plan = Plan::with(['client', 'coil', 'grade', 'inward', 'processes.crsCuts', 'processes.ctlCuts'])
                ->findOrFail($planId);

            // Calculate total production weight and remaining coil weight
            $totalProdWeight = 0;
            foreach ($plan->processes as $process) {
                $totalProdWeight += $process->process_type === 'crs'
                    ? $process->crsCuts->sum('current_weight')
                    : $process->ctlCuts->sum('current_weight');
            }

            $remCoilWeight = $plan->coil->net_weight - $totalProdWeight;

            // Log the data for debugging
            Log::info('Dispatch index data prepared', [
                'plan_id' => $plan->id,
                'total_prod_weight' => $totalProdWeight,
                'rem_coil_weight' => $remCoilWeight,
            ]);

            // Render the dispatch view
            return view('admin.plan.dispatch', compact('plan', 'totalProdWeight', 'remCoilWeight'));
        } catch (\Exception $e) {
            Log::error('Error loading dispatch index', [
                'plan_id' => $planId,
                'error' => $e->getMessage(),
            ]);
            return redirect()->route('plans.show', $planId)
                ->with('error', 'Unable to load dispatch plan: ' . $e->getMessage());
        }
    }

    public function saveUnderProduction(Request $request)
    {
        // dd($request-all());
        try {
            $cuts = $request->input('cuts', []);

            if (empty($cuts)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No cuts data provided to save.',
                ], 400);
            }

            foreach ($cuts as $cutData) {
                UnderProductionCut::updateOrCreate(
                    [
                        'process_id' => $cutData['process_id'],
                        'cut_type' => $cutData['cut_type'],
                        'cut_id' => $cutData['cut_id'],
                    ],
                    [
                        'prod_qty' => $cutData['prod_qty'],
                        'current_weight' => $cutData['current_weight'],
                        'bal_weight' => $cutData['bal_weight'],
                    ]
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Under production plan saved successfully!',
            ]);
        } catch (\Exception $e) {
            \Log::error('Error saving under production plan: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to save under production plan: ' . $e->getMessage(),
            ], 500);
        }
    }

    // public function saveProduction(Request $request)
    // {
    //     try {
    //         // Validate the request
    //         $validated = $request->validate([
    //             'plan_id' => 'required|exists:plans,id',
    //             'crs_cut_id.*' => 'nullable|exists:plan_crs_cuts,crs_cut_id',
    //             'crs_prod_qty.*' => 'nullable|integer|min:0',
    //             'crs_scrap' => 'nullable|array',
    //             'crs_scrap.*' => 'nullable|exists:plan_crs_cuts,crs_cut_id',
    //             'ctl_cut_id.*' => 'nullable|exists:plan_ctl_cuts,ctl_cut_id',
    //             'ctl_prod_qty.*' => 'nullable|integer|min:0',
    //             'ctl_packets.*' => 'nullable|integer|min:0',
    //             'ctl_qty_per_packet.*' => 'nullable|integer|min:0', // Added validation for qty per packet
    //             'ctl_scrap' => 'nullable|array',
    //             'ctl_scrap.*' => 'nullable|exists:plan_ctl_cuts,ctl_cut_id',
    //             'sheetsPerPacket' => 'nullable|integer|min:1',
    //         ]);

    //         $planId = $request->input('plan_id');
    //         $crsBalWeight = 0;
    //         $ctlBalWeight = 0;

    //         // Log request data for debugging
    //         Log::info('saveProduction request data', $request->all());

    //         // Process CRS cuts
    //         if ($request->has('crs_cut_id')) {
    //             foreach ($request->crs_cut_id as $index => $crsCutId) {
    //                 if (!$crsCutId) {
    //                     continue;
    //                 }

    //                 // Fetch the CRS cut details
    //                 $crsCut = PlanCrsCut::find($crsCutId);
    //                 if (!$crsCut) {
    //                     Log::warning('CRS cut not found', ['crs_cut_id' => $crsCutId]);
    //                     continue;
    //                 }

    //                 $isScrap = in_array($crsCutId, $request->crs_scrap ?? []);
    //                 $existingUnder = UnderProductionCut::where('cut_id', $crsCutId)
    //                     ->where('cut_type', 'crs')
    //                     ->first();

    //                 // Use existing values if prod_qty is not provided
    //                 $prodQty = isset($request->crs_prod_qty[$index]) ? (int) $request->crs_prod_qty[$index] : ($existingUnder ? $existingUnder->prod_qty : 0);

    //                 // Skip updating completed cuts unless explicitly changed
    //                 if ($existingUnder && $existingUnder->prod_qty >= $crsCut->quantity && !$isScrap && !isset($request->crs_prod_qty[$index])) {
    //                     $crsBalWeight += $existingUnder->bal_weight;
    //                     continue;
    //                 }

    //                 // Calculate weights
    //                 $weight = $crsCut->weight;
    //                 $prodWeight = $crsCut->quantity > 0 ? ($prodQty / $crsCut->quantity) * $weight : 0;
    //                 $balWeight = $weight - $prodWeight;

    //                 // Update or create UnderProductionCut
    //                 if ($existingUnder) {
    //                     UnderProductionCut::where('cut_id', $crsCutId)
    //                         ->where('cut_type', 'crs')
    //                         ->update([
    //                             'prod_qty' => $prodQty,
    //                             'weight' => $weight,
    //                             'prod_weight' => $prodWeight,
    //                             'bal_weight' => ($isScrap || $balWeight < 0) ? 0 : $balWeight,
    //                             'updated_at' => now(),
    //                         ]);
    //                 } else {
    //                     UnderProductionCut::create([
    //                         'plan_id' => $planId,
    //                         'cut_id' => $crsCutId,
    //                         'cut_type' => 'crs',
    //                         'process_id' => $crsCut->process_id,
    //                         'prod_qty' => $prodQty,
    //                         'weight' => $weight,
    //                         'prod_weight' => $prodWeight,
    //                         'bal_weight' => ($isScrap || $balWeight < 0) ? 0 : $balWeight,
    //                         'created_at' => now(),
    //                         'updated_at' => now(),
    //                     ]);
    //                 }

    //                 // Update PlanCrsCut for completion or scrap
    //                 if ($prodQty >= $crsCut->quantity || $isScrap) {
    //                     $get_bal_wt = PlanCrsCut::where('crs_cut_id', $crsCutId)->first();
    //                     $crs_bal_weight = $get_bal_wt->crs_bal_weight - $balWeight;
    //                     PlanCrsCut::where('crs_cut_id', $crsCutId)
    //                         ->update([
    //                             'crs_bal_weight' => $crs_bal_weight,
    //                             'prod_qty' => $prodQty,
    //                         ]);
    //                 }

    //                 // Handle scrap
    //                 if ($isScrap) {
    //                     $exists = Scrap::where('cut_id', $crsCutId)
    //                         ->where('process_type', 'crs')
    //                         ->first();

    //                     if ($exists) {
    //                         Scrap::where('cut_id', $crsCutId)
    //                             ->where('process_type', 'crs')
    //                             ->update(['scrap_weight' => $balWeight]);
    //                     } else {
    //                         Scrap::create([
    //                             'cut_id' => $crsCutId,
    //                             'plan_id' => $planId,
    //                             'process_id' => $crsCut->process_id,
    //                             'process_type' => 'crs',
    //                             'scrap_weight' => $balWeight,
    //                         ]);
    //                     }
    //                 }

    //                 $crsBalWeight += ($isScrap || $balWeight < 0) ? 0 : $balWeight;
    //             }
    //         }

    //         // Process CTL cuts
    //         if ($request->has('ctl_cut_id')) {
    //             foreach ($request->ctl_cut_id as $index => $ctlCutId) {
    //                 if (!$ctlCutId) {
    //                     continue;
    //                 }

    //                 // Fetch the CTL cut details
    //                 $ctlCut = PlanCtlCut::find($ctlCutId);
    //                 if (!$ctlCut) {
    //                     Log::warning('CTL cut not found', ['ctl_cut_id' => $ctlCutId]);
    //                     continue;
    //                 }

    //                 $isScrap = in_array($ctlCutId, $request->ctl_scrap ?? []);
    //                 $existingUnder = UnderProductionCut::where('cut_id', $ctlCutId)
    //                     ->where('cut_type', 'ctl')
    //                     ->first();

    //                 // Use existing values if prod_qty or packets is not provided
    //                 $prodQty = isset($request->ctl_prod_qty[$index]) ? (int) $request->ctl_prod_qty[$index] : ($existingUnder ? $existingUnder->prod_qty : 0);
    //                 $numPackets = isset($request->ctl_packets[$index]) ? (int) $request->ctl_packets[$index] : ($existingUnder ? $existingUnder->packets : 0);
    //                 $qtyPerPacket = isset($request->ctl_qty_per_packet[$index]) ? (int) $request->ctl_qty_per_packet[$index] : ($existingUnder ? $existingUnder->qty_per_packet : 0);

    //                 // Skip updating completed cuts unless explicitly changed
    //                 if ($existingUnder && $existingUnder->prod_qty >= $ctlCut->quantity && !$isScrap && !isset($request->ctl_prod_qty[$index])) {
    //                     $ctlBalWeight += $existingUnder->bal_weight;
    //                     continue;
    //                 }

    //                 // Calculate weights
    //                 $weight = $ctlCut->weight;
    //                 $prodWeight = $ctlCut->quantity > 0 ? ($prodQty / $ctlCut->quantity) * $weight : 0;
    //                 $balWeight = $weight - $prodWeight;

    //                 // Calculate packet data for ctl_packing_list
    //                 $completePacketCount = $qtyPerPacket > 0 ? floor($prodQty / $qtyPerPacket) : 0;
    //                 $partialPacketPerQty = $qtyPerPacket > 0 ? $prodQty % $qtyPerPacket : 0;
    //                 $partialPacketCount = $partialPacketPerQty > 0 ? 1 : 0;
    //                 $perUnitWeight = $ctlCut->quantity > 0 ? $weight / $ctlCut->quantity : 0;
    //                 $completePacketWt = $qtyPerPacket * $perUnitWeight;
    //                 $partialPacketWt = $partialPacketPerQty * $perUnitWeight;

    //                 // Log for debugging
    //                 Log::info('CTL cut processing and packing details', [
    //                     'ctl_cut_id' => $ctlCutId,
    //                     'prod_qty' => $prodQty,
    //                     'num_packets' => $numPackets,
    //                     'qty_per_packet' => $qtyPerPacket,
    //                     'complete_packet_count' => $completePacketCount,
    //                     'partial_packet_qty' => $partialPacketPerQty,
    //                     'partial_packet_count' => $partialPacketCount,
    //                     'complete_packet_wt' => $completePacketWt,
    //                     'partial_packet_wt' => $partialPacketWt,
    //                 ]);

    //                 // Update or create UnderProductionCut
    //                 if ($existingUnder) {
    //                     UnderProductionCut::where('cut_id', $ctlCutId)
    //                         ->where('cut_type', 'ctl')
    //                         ->update([
    //                             'prod_qty' => $prodQty,
    //                             'weight' => $weight,
    //                             'prod_weight' => $prodWeight,
    //                             'bal_weight' => ($isScrap || $balWeight < 0) ? 0 : $balWeight,
    //                             'packets' => $numPackets,
    //                             'qty_per_packet' => $qtyPerPacket, // Added qty_per_packet
    //                             'updated_at' => now(),
    //                         ]);
    //                 } else {
    //                     UnderProductionCut::create([
    //                         'plan_id' => $planId,
    //                         'cut_id' => $ctlCutId,
    //                         'cut_type' => 'ctl',
    //                         'process_id' => $ctlCut->process_id,
    //                         'prod_qty' => $prodQty,
    //                         'weight' => $weight,
    //                         'prod_weight' => $prodWeight,
    //                         'bal_weight' => ($isScrap || $balWeight < 0) ? 0 : $balWeight,
    //                         'packets' => $numPackets,
    //                         'qty_per_packet' => $qtyPerPacket, // Added qty_per_packet
    //                         'created_at' => now(),
    //                         'updated_at' => now(),
    //                     ]);
    //                 }

    //                 // Update or create CtlPackingList
    //                 $existingPacking = CtlPackingList::where('cut_id', $ctlCutId)->first();
    //                 if ($existingPacking) {
    //                     CtlPackingList::where('cut_id', $ctlCutId)->update([
    //                         'plan_id' => $planId,
    //                         'per_packet_qty' => $qtyPerPacket,
    //                         'partial_packet_qty' => $partialPacketPerQty,
    //                         'complete_packet_count' => $completePacketCount,
    //                         'partial_packet_count' => $partialPacketCount,
    //                         'complete_packet_wt' => $completePacketWt,
    //                         'partial_packet_wt' => $partialPacketWt,
    //                         'updated_at' => now(),
    //                     ]);
    //                 } else {
    //                     CtlPackingList::create([
    //                         'plan_id' => $planId,
    //                         'cut_id' => $ctlCutId,
    //                         'per_packet_qty' => $qtyPerPacket,
    //                         'partial_packet_qty' => $partialPacketPerQty,
    //                         'complete_packet_count' => $completePacketCount,
    //                         'partial_packet_count' => $partialPacketCount,
    //                         'complete_packet_wt' => $completePacketWt,
    //                         'partial_packet_wt' => $partialPacketWt,
    //                         'created_at' => now(),
    //                         'updated_at' => now(),
    //                     ]);
    //                 }

    //                 // Update PlanCtlCut for completion or scrap
    //                 if ($prodQty >= $ctlCut->quantity || $isScrap) {
    //                     PlanCtlCut::where('ctl_cut_id', $ctlCutId)
    //                         ->update([
    //                             'ctl_bal_weight' => 0,
    //                             'prod_qty' => $prodQty,
    //                         ]);
    //                 } else {
    //                     PlanCtlCut::where('ctl_cut_id', $ctlCutId)
    //                         ->update([
    //                             'ctl_bal_weight' => $balWeight,
    //                             'prod_qty' => $prodQty,
    //                         ]);
    //                 }

    //                 // Handle scrap
    //                 if ($isScrap) {
    //                     $exists = Scrap::where('cut_id', $ctlCutId)
    //                         ->where('process_type', 'ctl')
    //                         ->first();

    //                     if ($exists) {
    //                         Scrap::where('cut_id', $ctlCutId)
    //                             ->where('process_type', 'ctl')
    //                             ->update(['scrap_weight' => $balWeight]);
    //                     } else {
    //                         Scrap::create([
    //                             'cut_id' => $ctlCutId,
    //                             'plan_id' => $planId,
    //                             'process_id' => $ctlCut->process_id,
    //                             'process_type' => 'ctl',
    //                             'scrap_weight' => $balWeight,
    //                         ]);
    //                     }
    //                 }

    //                 $ctlBalWeight += ($isScrap || $balWeight < 0) ? 0 : $balWeight;
    //             }
    //         }

    //         return redirect()->back()->with('success', 'Production data saved successfully!');
    //     } catch (\Exception $e) {
    //         Log::error('Error saving production data: ' . $e->getMessage(), [
    //             'request' => $request->all(),
    //             'trace' => $e->getTraceAsString(),
    //         ]);
    //         return redirect()->back()->with('error', 'Failed to save production data: ' . $e->getMessage());
    //     }
    // }


    public function saveProduction(Request $request)
    {
        try {
            // Validate the request
            $validated = $request->validate([
                'plan_id' => 'required|exists:plans,id',
                'crs_cut_id.*' => 'nullable|exists:plan_crs_cuts,crs_cut_id',
                'crs_prod_qty.*' => 'nullable|integer|min:0',
                'crs_gross_weight.*' => 'nullable|numeric|min:0', // Add validation for gross_weight
                'crs_scrap' => 'nullable|array',
                'crs_scrap.*' => 'nullable|exists:plan_crs_cuts,crs_cut_id',
                'ctl_cut_id.*' => 'nullable|exists:plan_ctl_cuts,ctl_cut_id',
                'ctl_prod_qty.*' => 'nullable|integer|min:0',
                'ctl_packets.*' => 'nullable|integer|min:0',
                'ctl_qty_per_packet.*' => 'nullable|integer|min:0',
                'ctl_scrap' => 'nullable|array',
                'ctl_scrap.*' => 'nullable|exists:plan_ctl_cuts,ctl_cut_id',
                'sheetsPerPacket' => 'nullable|integer|min:1',
            ]);

            $planId = $request->input('plan_id');
            $crsBalWeight = 0;
            $ctlBalWeight = 0;

            // Log request data for debugging
            Log::info('saveProduction request data', $request->all());

            // Process CRS cuts
            if ($request->has('crs_cut_id')) {
                foreach ($request->crs_cut_id as $index => $crsCutId) {
                    if (!$crsCutId) {
                        continue;
                    }

                    // Fetch the CRS cut details
                    $crsCut = PlanCrsCut::find($crsCutId);
                    if (!$crsCut) {
                        Log::warning('CRS cut not found', ['crs_cut_id' => $crsCutId]);
                        continue;
                    }

                    $isScrap = in_array($crsCutId, $request->crs_scrap ?? []);
                    $existingUnder = UnderProductionCut::where('cut_id', $crsCutId)
                        ->where('cut_type', 'crs')
                        ->first();

                    // Use existing values if prod_qty is not provided
                    $prodQty = isset($request->crs_prod_qty[$index]) ? (int) $request->crs_prod_qty[$index] : ($existingUnder ? $existingUnder->prod_qty : 0);
                    $grossWeight = isset($request->crs_gross_weight[$index]) ? (float) $request->crs_gross_weight[$index] : ($existingUnder ? $existingUnder->gross_weight : 0);

                    // Skip updating completed cuts unless explicitly changed
                    if ($existingUnder && $existingUnder->prod_qty >= $crsCut->quantity && !$isScrap && !isset($request->crs_prod_qty[$index])) {
                        $crsBalWeight += $existingUnder->bal_weight;
                        continue;
                    }

                    // Calculate weights
                    $weight = $crsCut->weight;
                    $prodWeight = $crsCut->quantity > 0 ? ($prodQty / $crsCut->quantity) * $weight : 0;
                    $balWeight = $weight - $prodWeight;

                    // Update or create UnderProductionCut
                    if ($existingUnder) {
                        UnderProductionCut::where('cut_id', $crsCutId)
                            ->where('cut_type', 'crs')
                            ->update([
                                'prod_qty' => $prodQty,
                                'weight' => $weight,
                                'prod_weight' => $prodWeight,
                                'bal_weight' => ($isScrap || $balWeight < 0) ? 0 : $balWeight,
                                'gross_weight' => $grossWeight, // Update gross_weight
                                'updated_at' => now(),
                            ]);
                    } else {
                        UnderProductionCut::create([
                            'plan_id' => $planId,
                            'cut_id' => $crsCutId,
                            'cut_type' => 'crs',
                            'process_id' => $crsCut->process_id,
                            'prod_qty' => $prodQty,
                            'weight' => $weight,
                            'prod_weight' => $prodWeight,
                            'bal_weight' => ($isScrap || $balWeight < 0) ? 0 : $balWeight,
                            'gross_weight' => $grossWeight, // Create with gross_weight
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    // Update PlanCrsCut for completion or scrap
                    if ($prodQty >= $crsCut->quantity || $isScrap) {
                        $get_bal_wt = PlanCrsCut::where('crs_cut_id', $crsCutId)->first();
                        $crs_bal_weight = $get_bal_wt->crs_bal_weight - $balWeight;
                        PlanCrsCut::where('crs_cut_id', $crsCutId)
                            ->update([
                                'crs_bal_weight' => $crs_bal_weight,
                                'prod_qty' => $prodQty,
                            ]);
                    }

                    // Handle scrap
                    if ($isScrap) {
                        $exists = Scrap::where('cut_id', $crsCutId)
                            ->where('process_type', 'crs')
                            ->first();

                        if ($exists) {
                            Scrap::where('cut_id', $crsCutId)
                                ->where('process_type', 'crs')
                                ->update(['scrap_weight' => $balWeight]);
                        } else {
                            Scrap::create([
                                'cut_id' => $crsCutId,
                                'plan_id' => $planId,
                                'process_id' => $crsCut->process_id,
                                'process_type' => 'crs',
                                'scrap_weight' => $balWeight,
                            ]);
                        }
                    }

                    $crsBalWeight += ($isScrap || $balWeight < 0) ? 0 : $balWeight;
                }
            }

            // Process CTL cuts (no changes needed here unless gross_weight is also applicable for CTL)
            if ($request->has('ctl_cut_id')) {
                foreach ($request->ctl_cut_id as $index => $ctlCutId) {
                    if (!$ctlCutId) {
                        continue;
                    }

                    // Fetch the CTL cut details
                    $ctlCut = PlanCtlCut::find($ctlCutId);
                    if (!$ctlCut) {
                        Log::warning('CTL cut not found', ['ctl_cut_id' => $ctlCutId]);
                        continue;
                    }

                    $isScrap = in_array($ctlCutId, $request->ctl_scrap ?? []);
                    $existingUnder = UnderProductionCut::where('cut_id', $ctlCutId)
                        ->where('cut_type', 'ctl')
                        ->first();

                    // Use existing values if prod_qty or packets is not provided
                    $prodQty = isset($request->ctl_prod_qty[$index]) ? (int) $request->ctl_prod_qty[$index] : ($existingUnder ? $existingUnder->prod_qty : 0);
                    $numPackets = isset($request->ctl_packets[$index]) ? (int) $request->ctl_packets[$index] : ($existingUnder ? $existingUnder->packets : 0);
                    $qtyPerPacket = isset($request->ctl_qty_per_packet[$index]) ? (int) $request->ctl_qty_per_packet[$index] : ($existingUnder ? $existingUnder->qty_per_packet : 0);

                    // Skip updating completed cuts unless explicitly changed
                    if ($existingUnder && $existingUnder->prod_qty >= $ctlCut->quantity && !$isScrap && !isset($request->ctl_prod_qty[$index])) {
                        $ctlBalWeight += $existingUnder->bal_weight;
                        continue;
                    }

                    // Calculate weights
                    $weight = $ctlCut->weight;
                    $prodWeight = $ctlCut->quantity > 0 ? ($prodQty / $ctlCut->quantity) * $weight : 0;
                    $balWeight = $weight - $prodWeight;

                    // Calculate packet data for ctl_packing_list
                    $completePacketCount = $qtyPerPacket > 0 ? floor($prodQty / $qtyPerPacket) : 0;
                    $partialPacketPerQty = $qtyPerPacket > 0 ? $prodQty % $qtyPerPacket : 0;
                    $partialPacketCount = $partialPacketPerQty > 0 ? 1 : 0;
                    $perUnitWeight = $ctlCut->quantity > 0 ? $weight / $ctlCut->quantity : 0;
                    $completePacketWt = $qtyPerPacket * $perUnitWeight;
                    $partialPacketWt = $partialPacketPerQty * $perUnitWeight;

                    // Log for debugging
                    Log::info('CTL cut processing and packing details', [
                        'ctl_cut_id' => $ctlCutId,
                        'prod_qty' => $prodQty,
                        'num_packets' => $numPackets,
                        'qty_per_packet' => $qtyPerPacket,
                        'complete_packet_count' => $completePacketCount,
                        'partial_packet_qty' => $partialPacketPerQty,
                        'partial_packet_count' => $partialPacketCount,
                        'complete_packet_wt' => $completePacketWt,
                        'partial_packet_wt' => $partialPacketWt,
                    ]);

                    // Update or create UnderProductionCut
                    if ($existingUnder) {
                        UnderProductionCut::where('cut_id', $ctlCutId)
                            ->where('cut_type', 'ctl')
                            ->update([
                                'prod_qty' => $prodQty,
                                'weight' => $weight,
                                'prod_weight' => $prodWeight,
                                'bal_weight' => ($isScrap || $balWeight < 0) ? 0 : $balWeight,
                                'packets' => $numPackets,
                                'qty_per_packet' => $qtyPerPacket,
                                'updated_at' => now(),
                            ]);
                    } else {
                        UnderProductionCut::create([
                            'plan_id' => $planId,
                            'cut_id' => $ctlCutId,
                            'cut_type' => 'ctl',
                            'process_id' => $ctlCut->process_id,
                            'prod_qty' => $prodQty,
                            'weight' => $weight,
                            'prod_weight' => $prodWeight,
                            'bal_weight' => ($isScrap || $balWeight < 0) ? 0 : $balWeight,
                            'packets' => $numPackets,
                            'qty_per_packet' => $qtyPerPacket,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    // Update or create CtlPackingList
                    $existingPacking = CtlPackingList::where('cut_id', $ctlCutId)->first();
                    if ($existingPacking) {
                        CtlPackingList::where('cut_id', $ctlCutId)->update([
                            'plan_id' => $planId,
                            'per_packet_qty' => $qtyPerPacket,
                            'partial_packet_qty' => $partialPacketPerQty,
                            'complete_packet_count' => $completePacketCount,
                            'partial_packet_count' => $partialPacketCount,
                            'complete_packet_wt' => $completePacketWt,
                            'partial_packet_wt' => $partialPacketWt,
                            'updated_at' => now(),
                        ]);
                    } else {
                        CtlPackingList::create([
                            'plan_id' => $planId,
                            'cut_id' => $ctlCutId,
                            'per_packet_qty' => $qtyPerPacket,
                            'partial_packet_qty' => $partialPacketPerQty,
                            'complete_packet_count' => $completePacketCount,
                            'partial_packet_count' => $partialPacketCount,
                            'complete_packet_wt' => $completePacketWt,
                            'partial_packet_wt' => $partialPacketWt,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    // Update PlanCtlCut for completion or scrap
                    if ($prodQty >= $ctlCut->quantity || $isScrap) {
                        PlanCtlCut::where('ctl_cut_id', $ctlCutId)
                            ->update([
                                'ctl_bal_weight' => 0,
                                'prod_qty' => $prodQty,
                            ]);
                    } else {
                        PlanCtlCut::where('ctl_cut_id', $ctlCutId)
                            ->update([
                                'ctl_bal_weight' => $balWeight,
                                'prod_qty' => $prodQty,
                            ]);
                    }

                    // Handle scrap
                    if ($isScrap) {
                        $exists = Scrap::where('cut_id', $ctlCutId)
                            ->where('process_type', 'ctl')
                            ->first();

                        if ($exists) {
                            Scrap::where('cut_id', $ctlCutId)
                                ->where('process_type', 'ctl')
                                ->update(['scrap_weight' => $balWeight]);
                        } else {
                            Scrap::create([
                                'cut_id' => $ctlCutId,
                                'plan_id' => $planId,
                                'process_id' => $ctlCut->process_id,
                                'process_type' => 'ctl',
                                'scrap_weight' => $balWeight,
                            ]);
                        }
                    }

                    $ctlBalWeight += ($isScrap || $balWeight < 0) ? 0 : $balWeight;
                }
            }

            return redirect()->back()->with('success', 'Production data saved successfully!');
        } catch (\Exception $e) {
            Log::error('Error saving production data: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->with('error', 'Failed to save production data: ' . $e->getMessage());
        }
    }
    public function updateCuts(Request $request, $id)
    {
        try {
            $plan = Plan::findOrFail($id);
            foreach ($request->cuts as $cutData) {
                $table = $cutData['process_type'] === 'crs' ? PlanCrsCut::class : PlanCtlCut::class;
                $table::where('id', $cutData['cut_id'])->update([
                    'current_qty' => $cutData['current_qty'],
                    'current_weight' => ($cutData['current_qty'] / $table::find($cutData['cut_id'])->quantity) * $table::find($cutData['cut_id'])->prod_weight,
                    'gross_weight' => $cutData['gross_weight'],
                    'is_scrap' => $cutData['is_scrap'],
                    'crs_bal_weight' => $cutData['process_type'] === 'crs' ? max(0, $table::find($cutData['cut_id'])->prod_weight - (($cutData['current_qty'] / $table::find($cutData['cut_id'])->quantity) * $table::find($cutData['cut_id'])->prod_weight)) : null,
                    'ctl_bal_weight' => $cutData['process_type'] === 'ctl' ? max(0, $table::find($cutData['cut_id'])->prod_weight - (($cutData['current_qty'] / $table::find($cutData['cut_id'])->quantity) * $table::find($cutData['cut_id'])->prod_weight)) : null,
                ]);
            }
            return response()->json(['message' => 'Cuts updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to update cuts: ' . $e->getMessage()], 500);
        }
    }



    // public function downloadPlanExcel($planId)
    // {
    //     Log::info('Starting Excel export', ['planId' => $planId]);
    //     try {
    //         // Load plan with related data
    //         $plan = Plan::with([
    //             'client',
    //             'coil.inward',
    //             'coil.grade',
    //             'coil.manufacturer',
    //             'processes.crsCuts',
    //             'processes.ctlCuts',
    //             'underProductionCuts',
    //         ])->findOrFail($planId);

    //         $manufacturerId = DB::table('inwards')->where('inward_id', $plan->inward_id)->first();
    //         $manufacturerDetail = DB::table('manufacturers')->where('manufacturer_id', $manufacturerId->manufacturer_id)->first();
    //         $manufacturerName = $manufacturerDetail->manufacturer_name;

    //         // Company Information
    //         $company = [
    //             'name' => config('company.name', 'CLASSIC ROOF INDIA PVT. LTD.'),
    //             'address' => 'Gat no 261/7, Near Arklite lamps, chakan-talegaon road, chakan, Kharabwadi, Maharashtra 410501',
    //             'format' => 'CRIPL/PRD/F/06, Rev 00 dated 01.11.2024',
    //         ];

    //         // Map plan status to display-friendly text
    //         $status = match (strtolower($plan->status ?? 'N/A')) {
    //             'pending' => 'Pending',
    //             'approved' => 'Approved',
    //             'under production' => 'Under Production',
    //             'completed' => 'Completed',
    //             'ready to dispatch' => 'Ready to Dispatch',
    //             'partially dispatched' => 'Partially Dispatched',
    //             'dispatched' => 'Dispatched',
    //             default => 'N/A',
    //         };

    //         // Initialize Spreadsheet
    //         $spreadsheet = new Spreadsheet();
    //         $spreadsheet->getProperties()->setCreator($company['name'])->setTitle('Production Plan');

    //         // CRS Sheet
    //         $crsSheet = $spreadsheet->createSheet();
    //         $crsSheet->setTitle('CRS Plan');

    //         // CRS Header
    //         $crsSheet->setCellValue('A1', $company['name']);
    //         $crsSheet->mergeCells('A1:P1');
    //         $crsSheet->setCellValue('A2', $company['address']);
    //         $crsSheet->mergeCells('A2:P2');
    //         $crsSheet->setCellValue('N3', 'Format Number, Rev and Date -');
    //         $crsSheet->setCellValue('N4', $company['format']);
    //         $crsSheet->mergeCells('N3:P3');
    //         $crsSheet->mergeCells('N4:P4');
    //         $crsSheet->setCellValue('A5', 'PRODUCTION PLAN');
    //         $crsSheet->mergeCells('A5:P5');
    //         $crsSheet->setCellValue('A6', 'WO No: CRIPL CRS -2023');
    //         $crsSheet->setCellValue('I6', now()->format('d-M-y'));
    //         $crsSheet->setCellValue('M6', 'Name of Document - SLITTING Production Plan');
    //         $crsSheet->mergeCells('A6:H6');
    //         $crsSheet->mergeCells('M6:P6');

    //         // CRS Table Headers
    //         $crsHeaders = [
    //             'SR No.',
    //             'CRR NO',
    //             'Client Name',
    //             'Coil Grade',
    //             'Coil Make',
    //             'COIL NO.',
    //             'THICKNESS',
    //             'Total Coil Width',
    //             'Cut Width',
    //             'Used Coil Weight (IN MT)',
    //             'Setup Plan',
    //             'CTL Plan',
    //             'CRS WT',
    //             'COIL BUILD UP',
    //             'Tolerance',
    //             'REMARK',
    //         ];
    //         $crsSheet->fromArray($crsHeaders, null, 'A8');
    //         $crsSheet->getStyle('A8:P8')->applyFromArray([
    //             'font' => ['bold' => true],
    //             'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    //             'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
    //             'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFCCCCCC']],
    //         ]);

    //         // CRS Table Data
    //         $crsData = [];
    //         $rowIndex = 1;
    //         $totalWeight = 0;
    //         $numberOfCuts = 0;
    //         foreach ($plan->processes as $process) {
    //             if ($process->process_type === 'crs') {
    //                 $numberOfCuts = $process->crsCuts->count();
    //                 foreach ($process->crsCuts as $cut) {
    //                     // Check if there is a dependent CTL cut
    //                     $hasDependentCtl = DB::table('plan_ctl_cuts')
    //                         ->where('crs_id', $cut->crs_cut_id)
    //                         ->exists();
    //                     $ctlPlanValue = $hasDependentCtl ? number_format($cut->cut_width ?? 0, 0) : 'N/A';

    //                     $underProductionCut = $plan->underProductionCuts->firstWhere(function ($item) use ($cut) {
    //                         return $item->cut_id == $cut->crs_cut_id && $item->cut_type == 'crs';
    //                     });
    //                     $isScrap = Scrap::where('plan_id', $plan->id)
    //                         ->where('process_id', $process->process_id)
    //                         ->where('process_type', 'crs')
    //                         ->where('cut_id', $cut->crs_cut_id)
    //                         ->exists();
    //                     $weight = $underProductionCut ? $underProductionCut->prod_weight : $cut->weight;
    //                     $totalWeight += $weight;
    //                     $remark = $plan->coil->remark ?? '';
    //                     if ($isScrap) {
    //                         $remark .= ($remark ? ' ' : '') . 'Scrap';
    //                     }

    //                     $crsData[] = [
    //                         $rowIndex++,
    //                         $plan->coil->crr_no ?? 'N/A',
    //                         $plan->client->client_name ?? 'N/A',
    //                         $plan->grade->grade_name ?? 'N/A',
    //                         $manufacturerName ?? 'N/A',
    //                         $plan->coil->inward->inward_code ?? 'N/A',
    //                         number_format($plan->coil->thickness ?? 0, 1),
    //                         number_format($plan->coil->width ?? 0, 0),
    //                         number_format($cut->cut_width ?? 0, 0),
    //                         number_format($weight, 3),
    //                         number_format($cut->cut_width, 0) . 'x' . number_format($cut->quantity, 0),
    //                         $ctlPlanValue,
    //                         number_format($cut->crs_bal_weight ?? 0, 3),
    //                         'N/A',
    //                         '', // Empty Tolerance
    //                         $remark,
    //                     ];
    //                 }
    //             }
    //         }

    //         if (!empty($crsData)) {
    //             $crsSheet->fromArray($crsData, null, 'A9');
    //             $crsSheet->getStyle("A9:P" . (8 + count($crsData)))->applyFromArray([
    //                 'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
    //                 'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    //             ]);
    //         }

    //         // CRS Footer
    //         $footerRow = 9 + count($crsData);
    //         $crsSheet->setCellValue("I{$footerRow}", number_format($totalWeight, 3));
    //         $crsSheet->setCellValue("A" . ($footerRow + 2), 'PREPARED BY');
    //         $crsSheet->setCellValue("I" . ($footerRow + 2), 'CHECKED BY');
    //         $crsSheet->mergeCells("A{$footerRow}:H{$footerRow}");
    //         $crsSheet->mergeCells("I{$footerRow}:P{$footerRow}");
    //         $crsSheet->mergeCells("A" . ($footerRow + 2) . ":H" . ($footerRow + 2));
    //         $crsSheet->mergeCells("I" . ($footerRow + 2) . ":P" . ($footerRow + 2));

    //         // CTL Sheet
    //         $ctlSheet = $spreadsheet->createSheet();
    //         $ctlSheet->setTitle('CTL Plan');

    //         // CTL Header
    //         $ctlSheet->setCellValue('A1', $company['name']);
    //         $ctlSheet->mergeCells('A1:M1');
    //         $ctlSheet->setCellValue('A2', $company['address']);
    //         $ctlSheet->mergeCells('A2:M2');
    //         $ctlSheet->setCellValue('K3', 'Format Number, Rev and Date -');
    //         $ctlSheet->setCellValue('K4', $company['format']);
    //         $ctlSheet->mergeCells('K3:M3');
    //         $ctlSheet->mergeCells('K4:M4');
    //         $ctlSheet->setCellValue('A5', 'PRODUCTION PLAN');
    //         $ctlSheet->mergeCells('A5:M5');
    //         $ctlSheet->setCellValue('A6', 'WO No: CRIPL-CTL-2023');
    //         $ctlSheet->setCellValue('I6', now()->format('d-M-y'));
    //         $ctlSheet->mergeCells('A6:H6');

    //         // CTL Table Headers
    //         $ctlHeaders = [
    //             'SR.No',
    //             'CRR NO',
    //             'CLIENT NAME',
    //             'Coil Grade',
    //             'Make',
    //             'COIL NO.',
    //             'THICKNESS',
    //             'COIL SIZE',
    //             'LENGTH',
    //             'Used COIL WEIGHT (IN MT)',
    //             'NOS OF SLIT',
    //             'EACH PACK QTY',
    //             'REMARK and Method of Packing',
    //         ];
    //         $ctlSheet->fromArray($ctlHeaders, null, 'A8');
    //         $ctlSheet->getStyle('A8:M8')->applyFromArray([
    //             'font' => ['bold' => true],
    //             'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    //             'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
    //             'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFCCCCCC']],
    //         ]);

    //         // CTL Table Data
    //         $ctlData = [];
    //         $rowIndex = 1;
    //         $totalWeight = 0;
    //         $numberOfCuts = 0;
    //         foreach ($plan->processes as $process) {
    //             if ($process->process_type === 'ctl') {
    //                 $numberOfCuts = $process->ctlCuts->count();
    //                 foreach ($process->ctlCuts as $cut) {
    //                     // Check if there is a dependent CRS cut
    //                     $hasDependentCrs = !is_null($cut->crs_id);
    //                     $coilWidth = $hasDependentCrs ? number_format($plan->coil->width ?? 0, 0) : 'N/A';

    //                     $underProductionCut = $plan->underProductionCuts->firstWhere(function ($item) use ($cut) {
    //                         return $item->cut_id == $cut->ctl_cut_id && $item->cut_type == 'ctl';
    //                     });
    //                     $isScrap = Scrap::where('plan_id', $plan->id)
    //                         ->where('process_id', $process->process_id)
    //                         ->where('process_type', 'ctl')
    //                         ->where('cut_id', $cut->ctl_cut_id)
    //                         ->exists();
    //                     $weight = $underProductionCut ? $underProductionCut->prod_weight : $cut->weight;
    //                     $totalWeight += $weight;
    //                     $packets = $underProductionCut ? $underProductionCut->packets ?? 0 : 0;
    //                     $qtyPerPacket = $underProductionCut ? $underProductionCut->qty_per_packet ?? 0 : 0;
    //                     $packQty = $packets > 0 && $qtyPerPacket > 0 ? "{$qtyPerPacket} NOS X {$packets} PKTS" : '-';
    //                     $remark = $plan->coil->remark ?? '';
    //                     if ($packets > 0 && $qtyPerPacket > 0) {
    //                         $remark .= ($remark ? ' ' : '') . 'HDPE + Runner Packing';
    //                     }
    //                     if ($isScrap) {
    //                         $remark .= ($remark ? ' ' : '') . 'Scrap';
    //                     }

    //                     $ctlData[] = [
    //                         $rowIndex++,
    //                         $plan->coil->crr_no ?? 'N/A',
    //                         $plan->client->client_name ?? 'N/A',
    //                         $plan->grade->grade_name ?? 'N/A',
    //                         $manufacturerName ?? 'N/A',
    //                         $plan->coil->inward->inward_code ?? 'N/A',
    //                         number_format($plan->coil->thickness ?? 0, 1),
    //                         $coilWidth,
    //                         number_format($cut->cut_length, 0),
    //                         number_format($weight, 3),
    //                         $numberOfCuts,
    //                         $packQty,
    //                         $remark,
    //                     ];
    //                 }
    //             }
    //         }

    //         if (!empty($ctlData)) {
    //             $ctlSheet->fromArray($ctlData, null, 'A9');
    //             $ctlSheet->getStyle("A9:M" . (8 + count($ctlData)))->applyFromArray([
    //                 'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
    //                 'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    //             ]);
    //         }

    //         // CTL Footer
    //         $footerRow = 9 + count($ctlData);
    //         $ctlSheet->setCellValue("J{$footerRow}", number_format($totalWeight, 3));
    //         $crsSheet->setCellValue("A" . ($footerRow + 2), 'PREPARED BY');
    //         $ctlSheet->setCellValue("A" . ($footerRow + 2), 'PREPARED BY');
    //         $crsSheet->setCellValue("I" . ($footerRow + 2), 'CHECKED BY');
    //         $ctlSheet->setCellValue("I" . ($footerRow + 2), 'CHECKED BY');
    //         $ctlSheet->mergeCells("A{$footerRow}:I{$footerRow}");
    //         $ctlSheet->mergeCells("J{$footerRow}:M{$footerRow}");
    //         $ctlSheet->mergeCells("A" . ($footerRow + 2) . ":H" . ($footerRow + 2));
    //         $ctlSheet->mergeCells("I" . ($footerRow + 2) . ":M" . ($footerRow + 2));

    //         // Remove default sheet
    //         $spreadsheet->removeSheetByIndex(0);

    //         // Set column widths
    //         foreach (['A' => 10, 'B' => 15, 'C' => 20, 'D' => 15, 'E' => 15, 'F' => 15, 'G' => 10, 'H' => 10, 'I' => 10, 'J' => 15, 'K' => 15, 'L' => 15, 'M' => 20, 'N' => 15, 'O' => 10, 'P' => 20] as $col => $width) {
    //             $crsSheet->getColumnDimension($col)->setWidth($width);
    //             if ($col <= 'M') {
    //                 $ctlSheet->getColumnDimension($col)->setWidth($width);
    //             }
    //         }

    //         // Apply header styles
    //         foreach ([$crsSheet, $ctlSheet] as $sheet) {
    //             $sheet->getStyle('A1:A5')->applyFromArray([
    //                 'font' => ['bold' => true, 'size' => 12],
    //                 'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    //             ]);
    //             $sheet->getStyle('N3:N4')->applyFromArray([
    //                 'font' => ['bold' => true],
    //                 'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
    //             ]);
    //         }

    //         // Log the export
    //         Log::info('Plan Excel Export', [
    //             'plan_id' => $planId,
    //             'client_name' => $plan->client->client_name ?? 'N/A',
    //             'status' => $status,
    //         ]);

    //         // Generate Excel
    //         $fileName = 'Production_Plan_' . $planId . '.xlsx';

    //         return new StreamedResponse(function () use ($spreadsheet) {
    //             $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    //             $writer->save('php://output');
    //         }, 200, [
    //             'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    //             'Content-Disposition' => "attachment; filename={$fileName}",
    //             'Cache-Control' => 'max-age=0',
    //             'Pragma' => 'public',
    //         ]);

    //     } catch (\Exception $e) {
    //         Log::error('Error generating Excel: ' . $e->getMessage(), [
    //             'plan_id' => $planId,
    //             'trace' => $e->getTraceAsString(),
    //         ]);

    //         return response()->json(['error' => 'Failed to generate Excel: ' . $e->getMessage()], 500);
    //     }
    // }



    public function downloadPlanExcel($planId)
    {
        Log::info('Starting Excel export', ['planId' => $planId]);
        try {
            // Load plan with related data
            $plan = Plan::with([
                'client',
                'coil.inward',
                'coil.grade',
                'coil.manufacturer',
                'processes.crsCuts',
                'processes.ctlCuts',
                'underProductionCuts',
            ])->findOrFail($planId);

            // Safe access for manufacturer name with null checks
            $manufacturerId = DB::table('inwards')->where('inward_id', $plan->inward_id)->first();
            $manufacturerName = 'N/A';
            if ($manufacturerId && isset($manufacturerId->manufacturer_id)) {
                $manufacturerDetail = DB::table('manufacturers')
                    ->where('manufacturer_id', $manufacturerId->manufacturer_id)
                    ->first();
                $manufacturerName = $manufacturerDetail->manufacturer_name ?? 'N/A';
            }

            // Company Information
            $companyName = config('company.name', 'CLASSIC ROOF INDIA PVT. LTD.');
            if (is_callable($companyName)) {
                $companyName = $companyName();
                if (!is_string($companyName)) {
                    Log::error('Company name Closure did not return a string', [
                        'returned_type' => gettype($companyName),
                        'returned_value' => $companyName,
                    ]);
                    $companyName = 'CLASSIC ROOF INDIA PVT. LTD.'; // Fallback
                }
            } elseif (!is_string($companyName)) {
                Log::warning('Company name is not a string or Closure', [
                    'type' => gettype($companyName),
                    'value' => $companyName,
                ]);
                $companyName = 'CLASSIC ROOF INDIA PVT. LTD.'; // Fallback
            }

            $company = [
                'name' => $companyName,
                'address' => 'Gat no 261/7, Near Arklite lamps, chakan-talegaon road, chakan, Kharabwadi, Maharashtra 410501',
                'format' => 'CRIPL/PRD/F/06, Rev 00 dated 01.11.2024',
            ];

            // Map plan status to display-friendly text
            $status = match (strtolower($plan->status ?? 'N/A')) {
                'pending' => 'Pending',
                'approved' => 'Approved',
                'under production' => 'Under Production',
                'completed' => 'Completed',
                'ready to dispatch' => 'Ready to Dispatch',
                'partially dispatched' => 'Partially Dispatched',
                'dispatched' => 'Dispatched',
                default => 'N/A',
            };

            // Initialize Spreadsheet
            $spreadsheet = new Spreadsheet();
            $spreadsheet->getProperties()->setCreator($company['name'])->setTitle('Production Plan');

            // CRS Sheet
            $crsSheet = $spreadsheet->createSheet();
            $crsSheet->setTitle('CRS Plan');

            // CRS Header
            $crsSheet->setCellValue('A1', $company['name']);
            $crsSheet->mergeCells('A1:P1');
            $crsSheet->setCellValue('A2', $company['address']);
            $crsSheet->mergeCells('A2:P2');
            $crsSheet->setCellValue('N3', 'Format Number, Rev and Date -');
            $crsSheet->setCellValue('N4', $company['format']);
            $crsSheet->mergeCells('N3:P3');
            $crsSheet->mergeCells('N4:P4');
            $crsSheet->setCellValue('A5', 'PRODUCTION PLAN');
            $crsSheet->mergeCells('A5:P5');
            $crsSheet->setCellValue('A6', 'WO No: CRIPL CRS -2023');
            $crsSheet->setCellValue('I6', now()->format('d-M-y'));
            $crsSheet->setCellValue('M6', 'Name of Document - SLITTING Production Plan');
            $crsSheet->mergeCells('A6:H6');
            $crsSheet->mergeCells('M6:P6');

            // CRS Table Headers
            $crsHeaders = [
                'SR No.',
                'CRR NO',
                'Client Name',
                'Coil Grade',
                'Coil Make',
                'COIL NO.',
                'THICKNESS',
                'Total Coil Width',
                'Cut Width',
                'Used Coil Weight (IN MT)',
                'Setup Plan',
                'CTL Plan',
                'CRS WT',
                'COIL BUILD UP',
                'Tolerance',
                'REMARK',
            ];
            $crsSheet->fromArray($crsHeaders, null, 'A8');
            $crsSheet->getStyle('A8:P8')->applyFromArray([
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFCCCCCC']],
            ]);

            // CRS Table Data
            $crsData = [];
            $rowIndex = 1;
            $totalWeight = 0;
            foreach ($plan->processes as $process) {
                if ($process->process_type === 'crs') {
                    foreach ($process->crsCuts as $cut) {
                        // Check if there is a dependent CTL cut
                        $ctlPlanValue = DB::table('plan_ctl_cuts')
                            ->where('crs_id', $cut->crs_cut_id)
                            ->exists() ? number_format($cut->cut_width ?? 0, 0) : 'N/A';

                        $underProductionCut = $plan->underProductionCuts->firstWhere(function ($item) use ($cut) {
                            return $item->cut_id == $cut->crs_cut_id && $item->cut_type == 'crs';
                        });

                        $isScrap = \App\Models\Scrap::where([
                            'plan_id' => $plan->id,
                            'process_id' => $process->process_id,
                            'process_type' => 'crs',
                            'cut_id' => $cut->crs_cut_id,
                        ])->exists();

                        $weight = $underProductionCut ? ($underProductionCut->prod_weight ?? $cut->weight ?? 0) : ($cut->weight ?? 0);
                        if (strtolower($plan->status) === 'under production' && $underProductionCut) {
                            // Log types and values to catch Closures
                            Log::debug('Under Production CRS Cut Properties', [
                                'plan_id' => $planId,
                                'cut_id' => $cut->crs_cut_id,
                                'prod_weight_type' => gettype($underProductionCut->prod_weight),
                                'prod_weight_value' => $underProductionCut->prod_weight,
                                'bal_weight_type' => gettype($underProductionCut->bal_weight),
                                'bal_weight_value' => $underProductionCut->bal_weight,
                            ]);
                            // Ensure weight is not a Closure
                            if (is_callable($underProductionCut->prod_weight)) {
                                Log::error('Closure detected in prod_weight for CRS cut', [
                                    'plan_id' => $planId,
                                    'cut_id' => $cut->crs_cut_id,
                                ]);
                                $weight = $cut->weight ?? 0; // Fallback
                            }
                        }
                        $totalWeight += (float) $weight;

                        // Safely handle remark to ensure it's a string
                        $remark = is_string($plan->coil->remark ?? '') ? $plan->coil->remark : '';
                        if ($isScrap) {
                            $remark .= ($remark ? ' ' : '') . 'Scrap';
                        }

                        // Ensure all values are strings
                        $crsData[] = [
                            (string) $rowIndex++,
                            (string) ($plan->coil->crr_no ?? 'N/A'),
                            (string) ($plan->client->client_name ?? 'N/A'),
                            (string) ($plan->grade->grade_name ?? 'N/A'),
                            (string) ($manufacturerName),
                            (string) ($plan->coil->inward->inward_code ?? 'N/A'),
                            (string) number_format((float) ($plan->coil->thickness ?? 0), 1),
                            (string) number_format((float) ($plan->coil->width ?? 0), 0),
                            (string) number_format((float) ($cut->cut_width ?? 0), 0),
                            (string) number_format((float) $weight, 3),
                            (string) (number_format((float) ($cut->cut_width ?? 0), 0) . 'x' . number_format((float) ($cut->quantity ?? 0), 0)),
                            (string) $ctlPlanValue,
                            (string) number_format((float) ($cut->crs_bal_weight ?? 0), 3),
                            (string) 'N/A',
                            (string) '',
                            (string) $remark,
                        ];
                    }
                }
            }

            if (!empty($crsData)) {
                $crsSheet->fromArray($crsData, null, 'A9');
                $crsSheet->getStyle("A9:P" . (8 + count($crsData)))->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
                    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
                ]);
            }

            // CRS Footer
            $footerRow = 9 + count($crsData);
            $crsSheet->setCellValue("I{$footerRow}", number_format($totalWeight, 3));
            $crsSheet->setCellValue("A" . ($footerRow + 2), 'PREPARED BY');
            $crsSheet->setCellValue("I" . ($footerRow + 2), 'CHECKED BY');
            $crsSheet->mergeCells("A{$footerRow}:H{$footerRow}");
            $crsSheet->mergeCells("I{$footerRow}:P{$footerRow}");
            $crsSheet->mergeCells("A" . ($footerRow + 2) . ":H" . ($footerRow + 2));
            $crsSheet->mergeCells("I" . ($footerRow + 2) . ":P" . ($footerRow + 2));

            // CTL Sheet
            $ctlSheet = $spreadsheet->createSheet();
            $ctlSheet->setTitle('CTL Plan');

            // CTL Header
            $ctlSheet->setCellValue('A1', $company['name']);
            $ctlSheet->mergeCells('A1:M1');
            $ctlSheet->setCellValue('A2', $company['address']);
            $ctlSheet->mergeCells('A2:M2');
            $ctlSheet->setCellValue('K3', 'Format Number, Rev and Date -');
            $ctlSheet->setCellValue('K4', $company['format']);
            $ctlSheet->mergeCells('K3:M3');
            $ctlSheet->mergeCells('K4:M4');
            $ctlSheet->setCellValue('A5', 'PRODUCTION PLAN');
            $ctlSheet->mergeCells('A5:M5');
            $ctlSheet->setCellValue('A6', 'WO No: CRIPL-CTL-2023');
            $ctlSheet->setCellValue('I6', now()->format('d-M-y'));
            $ctlSheet->mergeCells('A6:H6');

            // CTL Table Headers
            $ctlHeaders = [
                'SR.No',
                'CRR NO',
                'CLIENT NAME',
                'Coil Grade',
                'Make',
                'COIL NO.',
                'THICKNESS',
                'COIL SIZE',
                'LENGTH',
                'Used COIL WEIGHT (IN MT)',
                'NOS OF SLIT',
                'EACH PACK QTY',
                'REMARK and Method of Packing',
            ];
            $ctlSheet->fromArray($ctlHeaders, null, 'A8');
            $ctlSheet->getStyle('A8:M8')->applyFromArray([
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFCCCCCC']],
            ]);

            // CTL Table Data
            $ctlData = [];
            $rowIndex = 1;
            $totalWeight = 0;
            $numberOfCuts = 0;
            foreach ($plan->processes as $process) {
                if ($process->process_type === 'ctl') {
                    $numberOfCuts = $process->ctlCuts->count();
                    foreach ($process->ctlCuts as $cut) {
                        $hasDependentCrs = !is_null($cut->crs_id);
                        $coilWidth = $hasDependentCrs ? number_format((float) ($plan->coil->width ?? 0), 0) : 'N/A';

                        $underProductionCut = $plan->underProductionCuts->firstWhere(function ($item) use ($cut) {
                            return $item->cut_id == $cut->ctl_cut_id && $item->cut_type == 'ctl';
                        });

                        $isScrap = \App\Models\Scrap::where([
                            'plan_id' => $plan->id,
                            'process_id' => $process->process_id,
                            'process_type' => 'ctl',
                            'cut_id' => $cut->ctl_cut_id,
                        ])->exists();

                        $weight = $underProductionCut ? ($underProductionCut->prod_weight ?? $cut->weight ?? 0) : ($cut->weight ?? 0);
                        $packets = $underProductionCut ? ($underProductionCut->packets ?? 0) : 0;
                        $qtyPerPacket = $underProductionCut ? ($underProductionCut->qty_per_packet ?? 0) : 0;
                        $packQty = ($packets > 0 && $qtyPerPacket > 0) ? "{$qtyPerPacket} NOS X {$packets} PKTS" : '-';

                        if (strtolower($plan->status) === 'under production' && $underProductionCut) {
                            // Log types and values to catch Closures
                            Log::debug('Under Production CTL Cut Properties', [
                                'plan_id' => $planId,
                                'cut_id' => $cut->ctl_cut_id,
                                'prod_weight_type' => gettype($underProductionCut->prod_weight),
                                'prod_weight_value' => $underProductionCut->prod_weight,
                                'bal_weight_type' => gettype($underProductionCut->bal_weight),
                                'bal_weight_value' => $underProductionCut->bal_weight,
                                'packets_type' => gettype($underProductionCut->packets),
                                'packets_value' => $underProductionCut->packets,
                                'qty_per_packet_type' => gettype($underProductionCut->qty_per_packet),
                                'qty_per_packet_value' => $underProductionCut->qty_per_packet,
                            ]);
                            // Ensure properties are not Closures
                            if (is_callable($underProductionCut->prod_weight)) {
                                Log::error('Closure detected in prod_weight for CTL cut', [
                                    'plan_id' => $planId,
                                    'cut_id' => $cut->ctl_cut_id,
                                ]);
                                $weight = $cut->weight ?? 0; // Fallback
                            }
                            if (is_callable($underProductionCut->packets)) {
                                Log::error('Closure detected in packets for CTL cut', [
                                    'plan_id' => $planId,
                                    'cut_id' => $cut->ctl_cut_id,
                                ]);
                                $packets = 0; // Fallback
                            }
                            if (is_callable($underProductionCut->qty_per_packet)) {
                                Log::error('Closure detected in qty_per_packet for CTL cut', [
                                    'plan_id' => $planId,
                                    'cut_id' => $cut->ctl_cut_id,
                                ]);
                                $qtyPerPacket = 0; // Fallback
                            }
                        }
                        $totalWeight += (float) $weight;

                        // Safely handle remark to ensure it's a string
                        $remark = is_string($plan->coil->remark ?? '') ? $plan->coil->remark : '';
                        if ($packets > 0 && $qtyPerPacket > 0) {
                            $remark .= ($remark ? ' ' : '') . 'HDPE + Runner Packing';
                        }
                        if ($isScrap) {
                            $remark .= ($remark ? ' ' : '') . 'Scrap';
                        }

                        // Ensure all values are strings
                        $ctlData[] = [
                            (string) $rowIndex++,
                            (string) ($plan->coil->crr_no ?? 'N/A'),
                            (string) ($plan->client->client_name ?? 'N/A'),
                            (string) ($plan->grade->grade_name ?? 'N/A'),
                            (string) ($manufacturerName),
                            (string) ($plan->coil->inward->inward_code ?? 'N/A'),
                            (string) number_format((float) ($plan->coil->thickness ?? 0), 1),
                            (string) $coilWidth,
                            (string) number_format((float) ($cut->cut_length ?? 0), 0),
                            (string) number_format((float) $weight, 3),
                            (string) $numberOfCuts,
                            (string) $packQty,
                            (string) $remark,
                        ];
                    }
                }
            }

            if (!empty($ctlData)) {
                $ctlSheet->fromArray($ctlData, null, 'A9');
                $ctlSheet->getStyle("A9:M" . (8 + count($ctlData)))->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
                    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
                ]);
            }

            // CTL Footer
            $footerRow = 9 + count($ctlData);
            $ctlSheet->setCellValue("J{$footerRow}", number_format($totalWeight, 3));
            $ctlSheet->setCellValue("A" . ($footerRow + 2), 'PREPARED BY');
            $ctlSheet->setCellValue("I" . ($footerRow + 2), 'CHECKED BY');
            $ctlSheet->mergeCells("A{$footerRow}:I{$footerRow}");
            $ctlSheet->mergeCells("J{$footerRow}:M{$footerRow}");
            $ctlSheet->mergeCells("A" . ($footerRow + 2) . ":H" . ($footerRow + 2));
            $ctlSheet->mergeCells("I" . ($footerRow + 2) . ":M" . ($footerRow + 2));

            // Remove default sheet
            $spreadsheet->removeSheetByIndex(0);

            // Set column widths
            foreach (['A' => 10, 'B' => 15, 'C' => 20, 'D' => 15, 'E' => 15, 'F' => 15, 'G' => 10, 'H' => 10, 'I' => 10, 'J' => 15, 'K' => 15, 'L' => 15, 'M' => 20, 'N' => 15, 'O' => 10, 'P' => 20] as $col => $width) {
                $crsSheet->getColumnDimension($col)->setWidth($width);
                if ($col <= 'M') {
                    $ctlSheet->getColumnDimension($col)->setWidth($width);
                }
            }

            // Apply header styles
            foreach ([$crsSheet, $ctlSheet] as $sheet) {
                $sheet->getStyle('A1:A5')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12],
                    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getStyle('N3:N4')->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT],
                ]);
            }

            // Log the export
            Log::info('Plan Excel Export', [
                'plan_id' => $planId,
                'client_name' => $plan->client->client_name ?? 'N/A',
                'status' => $status,
            ]);

            // Generate Excel
            $fileName = 'Production_Plan_' . $planId . '.xlsx';

            return new StreamedResponse(function () use ($spreadsheet) {
                $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
                $writer->save('php://output');
            }, 200, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => "attachment; filename={$fileName}",
                'Cache-Control' => 'max-age=0',
                'Pragma' => 'public',
            ]);

        } catch (\Exception $e) {
            Log::error('Error generating Excel: ' . $e->getMessage(), [
                'plan_id' => $planId,
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['error' => 'Failed to generate Excel: ' . $e->getMessage()], 500);
        }
    }


}
