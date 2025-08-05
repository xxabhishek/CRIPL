<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Scrap;
use App\Models\ScrapDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Validator;

class ScrapController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }



    public function index()
    {
        try {
            $clients = Scrap::select('plans.client_id', 'clients.client_name')
                ->join('plans', 'scrap.plan_id', '=', 'plans.id')
                ->join('clients', 'plans.client_id', '=', 'clients.client_id')
                ->where('scrap.status', 'pending') // Filter for dispatch status
                ->groupBy('plans.client_id', 'clients.client_name')
                ->get()
                ->map(function ($client) {
                    $plans = Plan::where('client_id', $client->client_id)
                        ->whereHas('scraps', function ($query) {
                            $query->where('status', 'pending'); // Ensure only plans with dispatched scraps
                        })
                        ->with([
                            'coil',
                            'scraps' => function ($query) {
                                $query->where('status', 'pending'); // Load only dispatched scraps
                            }
                        ])
                        ->get();

                    $totalCoils = $plans->count();
                    $balanceWeight = $plans->sum(function ($plan) {
                        return $plan->coil ? $plan->coil->balance_coil : 0;
                    });
                    $scrapWeight = $plans->sum(function ($plan) {
                        return $plan->scraps->sum('scrap_weight');
                    });
                    $totalSavedScrapWeight = Scrap::whereIn('plan_id', $plans->pluck('id'))
                        ->where('status', 'dispatch')
                        ->sum('scrap_weight');

                    return [
                        'client_id' => $client->client_id,
                        'client_name' => $client->client_name ?? 'Client ' . $client->client_id,
                        'total_coils' => $totalCoils,
                        'balance_weight' => $balanceWeight,
                        'scrap_weight' => $scrapWeight,
                        'total_saved_scrap_weight' => (float) $totalSavedScrapWeight,
                    ];
                });

            return view('admin.scrap.index', compact('clients'));
        } catch (\Exception $e) {
            Log::error('Error fetching scrap overview: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->with('error', 'Failed to load scrap overview: ' . $e->getMessage());
        }
    }

    public function details($clientId)
    {
        try {
            $client = \App\Models\Client::where('client_id', $clientId)->first();
            $clientName = $client ? ($client->client_name ?? 'Client ' . $clientId) : 'Unknown Client';

            // Fetch plans for the client with their coil and non-dispatched scraps
            $plans = Plan::where('client_id', $clientId)
                ->with([
                    'coil' => function ($query) {
                        $query->select('coil_id', 'crr_no', 'grade_id', 'width', 'thickness', 'net_weight', 'balance_coil');
                    },
                    'scraps' => function ($query) {
                        $query->where('status', '!=', 'dispatch');
                    }
                ])
                ->get();

            if ($plans->isEmpty()) {
                Log::warning("No plans found for client_id: {$clientId}");
                return view('admin.scrap.scrap_details', [
                    'clientId' => $clientId,
                    'clientName' => $clientName,
                    'scraps' => [],
                    'totalScrapWeight' => 0,
                ]);
            }

            // Map scraps from plans, including plan_id and process_type
            $scraps = $plans->flatMap(function ($plan) {
                return $plan->scraps->map(function ($scrap) use ($plan) {
                    if (!$plan->coil || is_null($plan->coil_id)) {
                        Log::warning("Invalid coil for scrap ID: {$scrap->id}", [
                            'plan_id' => $plan->id,
                            'coil_id_in_plan' => $plan->coil_id,
                        ]);
                        return null;
                    }
                    $isSaved = $scrap->status === 'dispatch';
                    return [
                        'scrap_id' => $scrap->id,
                        'coil_id' => $plan->coil->coil_id,
                        'crr_no' => $plan->coil->crr_no ?? 'N/A',
                        'plan_id' => $plan->id, // Added plan_id
                        'process_type' => $scrap->process_type ?? 'N/A', // Added process_type
                        'scrap_weight' => (float) $scrap->scrap_weight,
                        'is_saved' => $isSaved,
                    ];
                });
            })->filter(function ($scrap) {
                return $scrap && $scrap['scrap_weight'] > 0;
            })->values()->toArray();

            $totalScrapWeight = array_sum(array_column($scraps, 'scrap_weight')); // Updated to use scrap_weight

            return view('admin.scrap.scrap_details', compact('clientId', 'clientName', 'scraps', 'totalScrapWeight'));
        } catch (\Exception $e) {
            Log::error('Error fetching scrap details for client ' . $clientId . ': ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return redirect()->route('scrap.index')->with('error', 'Failed to load scrap details: ' . $e->getMessage());
        }
    }
    public function Dispatchindex()
    {
        try {
            $clients = Scrap::select('plans.client_id', 'clients.client_name')
                ->join('plans', 'scrap.plan_id', '=', 'plans.id')
                ->join('clients', 'plans.client_id', '=', 'clients.client_id')
                ->where('scrap.status', 'dispatch') // Filter for dispatch status
                ->groupBy('plans.client_id', 'clients.client_name')
                ->get()
                ->map(function ($client) {
                    $plans = Plan::where('client_id', $client->client_id)
                        ->whereHas('scraps', function ($query) {
                            $query->where('status', 'dispatch'); // Ensure only plans with dispatched scraps
                        })
                        ->with([
                            'coil',
                            'scraps' => function ($query) {
                                $query->where('status', 'dispatch'); // Load only dispatched scraps
                            }
                        ])
                        ->get();

                    $totalCoils = $plans->count();
                    $balanceWeight = $plans->sum(function ($plan) {
                        return $plan->coil ? $plan->coil->balance_coil : 0;
                    });
                    $scrapWeight = $plans->sum(function ($plan) {
                        return $plan->scraps->sum('scrap_weight');
                    });
                    $totalSavedScrapWeight = Scrap::whereIn('plan_id', $plans->pluck('id'))
                        ->where('status', 'dispatch')
                        ->sum('scrap_weight');

                    return [
                        'client_id' => $client->client_id,
                        'client_name' => $client->client_name ?? 'Client ' . $client->client_id,
                        'total_coils' => $totalCoils,
                        'balance_weight' => $balanceWeight,
                        'scrap_weight' => $scrapWeight,
                        'total_saved_scrap_weight' => (float) $totalSavedScrapWeight,
                    ];
                });

            return view('admin.scrap.dispatch-index', compact('clients'));
        } catch (\Exception $e) {
            Log::error('Error fetching scrap overview: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->with('error', 'Failed to load scrap overview: ' . $e->getMessage());
        }
    }
    public function Dispatchdetails($clientId)
    {
        try {
            $client = \App\Models\Client::where('client_id', $clientId)->first();
            $clientName = $client ? ($client->client_name ?? 'Client ' . $clientId) : 'Unknown Client';

            // Fetch plans for the client with their coil and non-dispatched scraps
            $plans = Plan::where('client_id', $clientId)
                ->with([
                    'coil' => function ($query) {
                        $query->select('coil_id', 'crr_no', 'grade_id', 'width', 'thickness', 'net_weight', 'balance_coil');
                    },
                    'scraps' => function ($query) {
                        $query->where('status', '=', 'dispatch');
                    }
                ])
                ->get();

            if ($plans->isEmpty()) {
                Log::warning("No plans found for client_id: {$clientId}");
                return view('admin.scrap.dispatch_details', [
                    'clientId' => $clientId,
                    'clientName' => $clientName,
                    'scraps' => [],
                    'totalScrapWeight' => 0,
                ]);
            }

            $scraps = $plans->flatMap(function ($plan) {
                return $plan->scraps()
                    ->join('scrap_details', 'scrap.id', '=', 'scrap_details.scrap_id') // Adjust table/column names
                    ->select(
                        'scrap.id as scrap_id',
                        'scrap.process_type',
                        'scrap.scrap_weight',
                        'scrap.status',
                        'scrap_details.scrap_dispatch_date',
                        'scrap_details.vehicle_no',
                        'scrap.scrap_weight'
                    )
                    ->get()
                    ->map(function ($scrap) use ($plan) {
                        if (!$plan->coil || is_null($plan->coil_id)) {
                            Log::warning("Invalid coil for scrap ID: {$scrap->scrap_id}", [
                                'plan_id' => $plan->id,
                                'coil_id_in_plan' => $plan->coil_id,
                            ]);
                            return null;
                        }
                        $isSaved = $scrap->status === 'dispatch';
                        return [
                            'scrap_id' => $scrap->scrap_id,
                            'coil_id' => $plan->coil->coil_id,
                            'crr_no' => $plan->coil->crr_no ?? 'N/A',
                            'plan_id' => $plan->id,
                            'process_type' => $scrap->process_type ?? 'N/A',
                            'scrap_weight' => (float) $scrap->scrap_weight,
                            'is_saved' => $isSaved,
                            'dispatch_date' => $scrap->scrap_dispatch_date,
                            'vehicle_no' => $scrap->vehicle_no ?? $scrap->scrap_vehicle_no ?? 'N/A',
                            'scrap_dispatch_weight' => (float) ($scrap->scrap_dispatch_weight ?? 0),
                        ];
                    });
            })->filter(function ($scrap) {
                return $scrap && $scrap['scrap_weight'] > 0;
            })->values()->toArray();

            $totalScrapWeight = array_sum(array_column($scraps, 'scrap_weight'));
            return view('admin.scrap.dispatch_details', compact('clientId', 'clientName', 'scraps', 'totalScrapWeight', 'client'));
        } catch (\Exception $e) {
            Log::error('Error fetching scrap details for client ' . $clientId . ': ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return redirect()->route('scrap.index')->with('error', 'Failed to load scrap details: ' . $e->getMessage());
        }
    }
    public function getCoils($clientId)
    {
        try {
            // Fetch plans for the client with their coils, grades, and scraps
            $plans = Plan::where('client_id', $clientId)
                ->with(['coil.grade', 'scraps'])
                ->get();

            if ($plans->isEmpty()) {
                return response()->json([
                    'error' => 'No plans found for this client.',
                    'coils' => [],
                    'total_saved_scrap_weight' => 0,
                ], 404);
            }

            $coils = $plans->map(function ($plan) {
                $coil = $plan->coil;
                if (!$coil) {
                    return null;
                }

                // Calculate scrap weight for this plan
                $scrapWeight = $plan->scraps->sum('scrap_weight');

                // Check if the coil's scrap is dispatched
                $isSaved = $plan->scraps->contains('status', 'dispatched');

                return [
                    'coil_id' => $coil->coil_id,
                    'crr_no' => $coil->crr_no ?? 'N/A',
                    'grade' => $coil->grade ? $coil->grade->grade_name : 'N/A',
                    'width' => $coil->width ?? 0,
                    'thickness' => $coil->thickness ?? 0,
                    'net_weight' => $coil->net_weight ?? 0,
                    'balance_weight' => $coil->balance_coil ?? 0,
                    'scrap_weight' => $scrapWeight,
                    'is_saved' => $isSaved,
                ];
            })->filter()->values();

            // Calculate total dispatched scrap weight for the client
            $totalSavedScrapWeight = Scrap::whereIn('plan_id', $plans->pluck('id'))
                ->where('status', 'dispatched')
                ->sum('scrap_weight');

            return response()->json([
                'coils' => $coils,
                'total_saved_scrap_weight' => (float) $totalSavedScrapWeight,
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching coils for client ' . $clientId . ': ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'error' => 'Failed to fetch coil details: ' . $e->getMessage(),
            ], 500);
        }
    }

    // public function create(Request $request)
    // {
    //     $clientId      = $request->query('clientId');
    //     $clientName    = $request->query('clientName', 'Unknown Client');
    //     $selectedCoils = $request->query('selectedCoils') ? explode(',', $request->query('selectedCoils')) : [];
    //     $weightTypes   = $request->query('weightTypes') ? explode(',', $request->query('weightTypes')) : [];

    //     $coils = [];
    //     if ($clientId) {
    //         try {
    //             $coils = Plan::where('client_id', $clientId)
    //                 ->with(['coil' => function ($query) {
    //                     $query->select('coil_id', 'crr_no', 'grade_id', 'width', 'thickness', 'net_weight');
    //                 }])
    //                 ->get()
    //                 ->filter(function ($plan) use ($selectedCoils) {
    //                     return in_array($plan->coil_id, $selectedCoils);
    //                 })
    //                 ->map(function ($plan, $index) use ($weightTypes) {
    //                     if (! $plan->coil) {
    //                         Log::warning("Coil not found for plan ID: {$plan->id}, coil_id: {$plan->coil_id}");
    //                         return null;
    //                     }
    //                     $weightType = $weightTypes[$index] ?? 'scrap';
    //                     $weight     = $weightType === 'balance' ? (float) ($plan->balance_weight ?? 0) : (float) ($plan->total_scrap ?? 0);
    //                     return [
    //                         'coil_id'         => $plan->coil_id,
    //                         'crr_no'          => $plan->coil->crr_no ?? 'N/A',
    //                         'grade'           => $plan->coil->grade_id ?? 'N/A',
    //                         'width'           => (float) ($plan->coil->width ?? 0),
    //                         'thickness'       => (float) ($plan->coil->thickness ?? 0),
    //                         'net_weight'      => (float) ($plan->coil->net_weight ?? 0),
    //                         'balance_weight'  => (float) ($plan->balance_weight ?? 0),
    //                         'scrap_weight'    => (float) ($plan->total_scrap ?? 0),
    //                         'dispatch_weight' => $weight,
    //                         'weight_type'     => $weightType,
    //                     ];
    //                 })->filter()->toArray();
    //         } catch (\Exception $e) {
    //             Log::error('Error in create method for client_id: ' . $clientId, [
    //                 'error' => $e->getMessage(),
    //                 'trace' => $e->getTraceAsString(),
    //             ]);
    //             $coils = [];
    //         }
    //     }

    //     return view('admin.scrap.create', compact('clientId', 'clientName', 'coils'));
    // }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'client_id' => 'required|integer|exists:clients,client_id',
            'client_name' => 'required|string|max:255',
            'scrap_ids' => 'required|array',
            'scrap_ids.*' => 'required|integer|exists:scrap,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            foreach ($request->scrap_ids as $scrapId) {
                $scrap = Scrap::find($scrapId);
                if ($scrap && $scrap->status !== 'dispatched') {
                    $scrap->update(['status' => 'pending']);
                }
            }

            return redirect()->route('scrap.create', [
                'clientId' => $request->client_id,
                'clientName' => urlencode($request->client_name),
                'selectedScraps' => implode(',', $request->scrap_ids)
            ])->with('success', 'Scrap details saved successfully');
        } catch (\Exception $e) {
            Log::error('Error saving scrap details: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return redirect()->back()
                ->with('error', 'Failed to save scrap details: ' . $e->getMessage());
        }
    }

    public function create(Request $request)
    {
        $clientId = $request->query('clientId');
        $clientName = $request->query('clientName', 'Unknown Client');
        $selectedScraps = $request->query('selectedScraps') ? explode(',', $request->query('selectedScraps')) : [];

        if (empty($clientId) || empty($selectedScraps)) {
            return redirect()->route('scrap.index')->with('error', 'Invalid client or scrap selection');
        }

        try {
            $scraps = Scrap::whereIn('id', $selectedScraps)
                ->whereHas('plan', function ($query) use ($clientId) {
                    $query->where('client_id', $clientId);
                })
                ->with([
                    'plan.coil' => function ($query) {
                        $query->select('coil_id', 'crr_no');
                    }
                ])
                ->get()
                ->map(function ($scrap) {
                    if (!$scrap->plan->coil || is_null($scrap->plan->coil_id)) {
                        Log::warning("Invalid coil for scrap ID: {$scrap->id} in create", [
                            'plan_id' => $scrap->plan_id,
                            'coil_id_in_plan' => $scrap->plan->coil_id,
                        ]);
                        return null;
                    }
                    return [
                        'scrap_id' => $scrap->id,
                        'coil_id' => $scrap->plan->coil->coil_id,
                        'crr_no' => $scrap->plan->coil->crr_no ?? 'N/A',
                        'plan_id' => $scrap->plan_id ?? 'N/A',
                        'process_type' => $scrap->process_type ?? 'N/A',
                        'scrap_weight' => (float) $scrap->scrap_weight,
                    ];
                })->filter(function ($scrap) {
                    return $scrap && $scrap['scrap_weight'] > 0;
                })->values()->toArray();

            $totalScrapWeight = array_sum(array_column($scraps, 'scrap_weight'));

            return view('admin.scrap.create', compact('clientId', 'clientName', 'scraps', 'totalScrapWeight'));
        } catch (\Exception $e) {
            Log::error('Error in create method for client_id: ' . $clientId, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('scrap.index')->with('error', 'Failed to load dispatch page: ' . $e->getMessage());
        }
    }

    public function getCoilDetails($clientId)
    {
        try {
            DB::enableQueryLog();
            $plans = Plan::where('client_id', $clientId)
                ->with([
                    'coil' => function ($query) {
                        $query->select('coil_id', 'crr_no', 'grade_id', 'width', 'thickness', 'net_weight');
                    }
                ])
                ->get();

            $savedCoilIds = Scrap::where('client_id', $clientId)
                ->pluck('coil_id')
                ->toArray();

            $coils = $plans->map(function ($plan) use ($savedCoilIds) {
                if (!$plan->coil) {
                    Log::warning("Coil not found for plan ID: {$plan->id}, coil_id: {$plan->coil_id}");
                    return null;
                }
                return [
                    'coil_id' => $plan->coil_id,
                    'crr_no' => $plan->coil->crr_no ?? 'N/A',
                    'grade' => $plan->coil->grade_id ?? 'N/A',
                    'width' => (float) ($plan->coil->width ?? 0),
                    'thickness' => (float) ($plan->coil->thickness ?? 0),
                    'net_weight' => (float) ($plan->coil->net_weight ?? 0),
                    'balance_weight' => (float) ($plan->balance_weight ?? 0),
                    'scrap_weight' => (float) ($plan->total_scrap ?? 0),
                    'is_saved' => in_array($plan->coil_id, $savedCoilIds),
                ];
            })->filter()->values()->toArray();

            $totalSavedScrapWeight = (float) Scrap::where('client_id', $clientId)
                ->sum('scrap_weight');

            $queries = DB::getQueryLog();
            Log::debug('Queries executed for client_id: ' . $clientId, $queries);

            if (empty($coils)) {
                return response()->json([
                    'error' => 'No coils found for the specified client or no matching coil data.',
                    'total_saved_scrap_weight' => $totalSavedScrapWeight,
                ], 404);
            }

            return response()->json([
                'coils' => $coils,
                'total_saved_scrap_weight' => $totalSavedScrapWeight,
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching coil details for client_id: ' . $clientId, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Failed to fetch coil details: ' . $e->getMessage()], 500);
        }
    }

    // public function store(Request $request)
    // {
    //     try {
    //         Log::debug('Store request data:', $request->all());

    //         $validated = $request->validate([
    //             'coil_ids'        => 'required|array',
    //             'coil_ids.*'      => 'exists:coils,coil_id',
    //             'weight_types'    => 'required|array',
    //             'weight_types.*'  => 'in:scrap,balance',
    //             'vehicle_details' => 'required|string|max:255',
    //             'driver_name'     => 'required|string|max:255',
    //             'transport_date'  => 'required|date',
    //             'destination'     => 'required|string|max:255',
    //         ]);

    //         $plans = Plan::whereIn('coil_id', $request->coil_ids)
    //             ->where('client_id', $request->client_id)
    //             ->get();

    //         Log::debug('Fetched plans:', $plans->toArray());

    //         if ($plans->isEmpty()) {
    //             Log::error('No valid plans found for coil_ids: ' . implode(',', $request->coil_ids) . ', client_id: ' . $request->client_id);
    //             return response()->json(['error' => 'No valid plans found for the selected coils.'], 422);
    //         }

    //         DB::beginTransaction();
    //         foreach ($plans as $index => $plan) {
    //             $weightType  = $request->weight_types[$index] ?? 'scrap';
    //             $scrapWeight = $weightType === 'balance' ? (float) ($plan->balance_weight ?? 0) : (float) ($plan->total_scrap ?? 0);

    //             $scrapData = [
    //                 'plan_id'         => $plan->id,
    //                 'cut_id'         => $plan->coil_id,
    //                 'user_id'         => Auth::id(),
    //                 'scrap_weight'    => $scrapWeight,
    //                 "process_type"    => "coil",
    //                 'vehicle_details' => $request->vehicle_details,
    //                 'driver_name'     => $request->driver_name,
    //                 'transport_date'  => $request->transport_date,
    //                 'destination'     => $request->destination,
    //                 'status'          => 'dispatched',
    //             ];
    //             Log::debug('Creating scrap entry:', $scrapData);

    //             Scrap::create($scrapData);

    //             $plan->update([
    //                 'dispatch_status' => 'dispatched',
    //                 'updated_at'      => now(),
    //             ]);
    //         }

    //         DB::commit();
    //         Log::info('Scrap details saved successfully for client_id: ' . $request->client_id);
    //         return response()->json(['message' => 'Scrap details saved successfully.', 'redirect' => route('scrap.index')]);
    //     } catch (\Illuminate\Validation\ValidationException $e) {
    //         DB::rollBack();
    //         Log::error('Validation error in store method:', [
    //             'errors' => $e->errors(),
    //             'input'  => $request->all(),
    //         ]);
    //         return response()->json(['error' => 'Validation failed: ' . json_encode($e->errors())], 422);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('Error saving scrap details: ' . $e->getMessage(), [
    //             'trace' => $e->getTraceAsString(),
    //             'input' => $request->all(),
    //         ]);
    //         return response()->json(['error' => 'Failed to save scrap details: ' . $e->getMessage()], 500);
    //     }
    // }

    public function saveScrap(Request $request)
    {
        try {
            $data = $request->validate([
                'process_id' => 'required|integer|exists:plan_processes,process_id',
                'process_type' => 'required|in:crs,ctl',
                'plan_id' => 'required|integer|exists:plans,id',
                'client_id' => 'required|integer|exists:clients,client_id',
                'coil_id' => 'required|integer|exists:coils,coil_id',
                'user_id' => 'required|integer|exists:users,id',
                'scrap_weight' => 'required|numeric|min:0',
                'crs_bal_weight' => 'required|numeric|min:0',
                'ctl_bal_weight' => 'required|numeric|min:0',
                'crs_gross_weight' => 'required|numeric|min:0',
                'packets' => 'required|integer|min:0',
            ]);

            // Check if scrap entry already exists for this process
            $existingScrap = Scrap::where('plan_id', $data['plan_id'])
                ->where('process_id', $data['process_id'])
                ->where('process_type', $data['process_type'])
                ->first();

            if ($existingScrap) {
                return response()->json([
                    'message' => 'Scrap data already saved for this process.'
                ], 400);
            }

            // Create new scrap record
            Scrap::create($data);

            // Update plan balance weight
            $plan = Plan::findOrFail($data['plan_id']);
            $plan->balance_weight = max(0, $plan->balance_weight - $data['scrap_weight']);
            $plan->save();

            Log::info('Scrap data saved', [
                'plan_id' => $data['plan_id'],
                'process_id' => $data['process_id'],
                'process_type' => $data['process_type'],
                'scrap_weight' => $data['scrap_weight'],
            ]);

            return response()->json([
                'message' => 'Scrap data saved successfully.'
            ]);
        } catch (\Exception $e) {
            Log::error('Error in PlanController@saveScrap', [
                'plan_id' => $request->input('plan_id'),
                'process_id' => $request->input('process_id'),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'message' => 'Failed to save scrap data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save production data for under production cuts.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function saveProduction(Request $request)
    {
        try {
            $data = $request->validate([
                'plan_id' => 'required|integer|exists:plans,id',
                'production_data' => 'required|array',
                'production_data.*.process_id' => 'required|integer|exists:plan_processes,process_id',
                'production_data.*.process_type' => 'required|in:crs,ctl',
                'production_data.*.cut_id' => 'required|integer',
                'production_data.*.prod_qty' => 'required|numeric|min:0',
                'production_data.*.current_weight' => 'required|numeric|min:0',
                'production_data.*.bal_weight' => 'required|numeric|min:0',
            ]);

            DB::beginTransaction();

            foreach ($data['production_data'] as $item) {
                // Validate cut_id exists in the correct table
                if ($item['process_type'] === 'crs') {
                    $cutExists = DB::table('plan_crs_cuts')
                        ->where('crs_cut_id', $item['cut_id'])
                        ->where('process_id', $item['process_id'])
                        ->exists();
                } else {
                    $cutExists = DB::table('plan_ctl_cuts')
                        ->where('ctl_cut_id', $item['cut_id'])
                        ->where('process_id', $item['process_id'])
                        ->exists();
                }

                if (!$cutExists) {
                    throw new \Exception("Invalid cut_id {$item['cut_id']} for process {$item['process_id']} ({$item['process_type']})");
                }

                // Update or create under production cut
                UnderProductionCut::updateOrCreate(
                    [
                        'plan_id' => $data['plan_id'],
                        'process_id' => $item['process_id'],
                        'cut_id' => $item['cut_id'],
                    ],
                    [
                        'prod_qty' => $item['prod_qty'],
                        'current_weight' => $item['current_weight'],
                        'bal_weight' => $item['bal_weight'],
                    ]
                );

                // Update the corresponding cut record
                if ($item['process_type'] === 'crs') {
                    DB::table('plan_crs_cuts')
                        ->where('crs_cut_id', $item['cut_id'])
                        ->where('process_id', $item['process_id'])
                        ->update([
                            'prod_qty' => $item['prod_qty'],
                            'current_weight' => $item['current_weight'],
                            'bal_weight' => $item['bal_weight'],
                            'crs_bal_weight' => $item['bal_weight'],
                            'updated_at' => now(),
                        ]);
                } else {
                    DB::table('plan_ctl_cuts')
                        ->where('ctl_cut_id', $item['cut_id'])
                        ->where('process_id', $item['process_id'])
                        ->update([
                            'prod_qty' => $item['prod_qty'],
                            'current_weight' => $item['current_weight'],
                            'bal_weight' => $item['bal_weight'],
                            'ctl_bal_weight' => $item['bal_weight'],
                            'updated_at' => now(),
                        ]);
                }
            }

            DB::commit();

            Log::info('Production data saved', [
                'plan_id' => $data['plan_id'],
                'production_data_count' => count($data['production_data']),
            ]);

            return response()->json([
                'message' => 'Production data saved successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in PlanController@saveProduction', [
                'plan_id' => $request->input('plan_id'),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'message' => 'Failed to save production data: ' . $e->getMessage()
            ], 500);
        }
    }

    // public function saveScrapDispatch(Request $request)
    // {
    //     // Log the incoming request for debugging
    //     Log::info('Scrap dispatch request received', $request->all());

    //     // Validate the request
    //     $validator = Validator::make($request->all(), [
    //         'client_id' => 'required|integer|exists:clients,client_id', // Fixed to client_id
    //         'scrap_ids' => 'required|array|min:1',
    //         'scrap_ids.*' => 'required|integer|exists:scrap,id',
    //         'coil_ids' => 'required|array|min:1',
    //         'coil_ids.*' => 'nullable|integer|exists:coils,coil_id',
    //         'scrap_weights' => 'required|array|min:1',
    //         'scrap_weights.*' => 'required|numeric|min:0',
    //         'vehicle_no' => 'required|string|max:255',
    //         'driver_name' => 'required|string|max:255',
    //         'driver_mobile' => 'required|digits:10',
    //         'scrap_dispatch_date' => 'required|date',
    //         'destination' => 'required|string|max:255', // Validate but don't save
    //     ]);

    //     if ($validator->fails()) {
    //         Log::error('Validation failed for scrap dispatch', ['errors' => $validator->errors()]);
    //         return response()->json([
    //             'error' => 'Validation failed',
    //             'errors' => $validator->errors(),
    //         ], 422);
    //     }

    //     try {
    //         // Extract validated data
    //         $validated = $validator->validated();
    //         $scrapIds = $validated['scrap_ids'];
    //         $coilIds = $validated['coil_ids'];
    //         $scrapWeights = $validated['scrap_weights'];

    //         // Ensure arrays are aligned
    //         if (count($scrapIds) !== count($coilIds) || count($scrapIds) !== count($scrapWeights)) {
    //             Log::error('Mismatched array lengths', [
    //                 'scrap_ids_count' => count($scrapIds),
    //                 'coil_ids_count' => count($coilIds),
    //                 'scrap_weights_count' => count($scrapWeights),
    //             ]);
    //             return response()->json([
    //                 'error' => 'Mismatched data arrays',
    //             ], 422);
    //         }

    //         // Save each scrap dispatch record
    //         foreach ($scrapIds as $index => $scrapId) {
    //             ScrapDetail::create([ // Updated to ScrapDetails
    //                 'scrap_id' => $scrapId,
    //                 'coil_id' => $coilIds[$index] ?? null,
    //                 'client_id' => $validated['client_id'],
    //                 'scrap_weight' => $scrapWeights[$index],
    //                 'actual_dispatch_weight' => $scrapWeights,
    //                 'scrap_dispatch_date' => $validated['scrap_dispatch_date'],
    //                 'vehicle_no' => $validated['vehicle_no'],
    //                 'driver_name' => $validated['driver_name'],
    //                 'driver_mobile' => $validated['driver_mobile'],
    //                 'logistic_id' => null, // Not provided in form
    //             ]);
    //             Scrap::where('id', $scrapId)
    //                 ->update([
    //                     "status" => "dispatch"
    //                 ]);
    //         }

    //         Log::info('Scrap dispatch saved successfully', ['scrap_ids' => $scrapIds]);

    //         return response()->json([
    //             'success' => true,
    //             'redirect' => route('scrap.index'),
    //         ], 200);

    //     } catch (\Exception $e) {
    //         Log::error('Failed to save scrap dispatch', [
    //             'error' => $e->getMessage(),
    //             'trace' => $e->getTraceAsString(),
    //         ]);
    //         return response()->json([
    //             'error' => 'Failed to save scrap dispatch: ' . $e->getMessage(),
    //         ], 500);
    //     }
    // }

    public function saveScrapDispatch(Request $request)
    {
        // Log the incoming request for debugging
        Log::info('Scrap dispatch request received', $request->all());

        // Validate the request
        $validator = Validator::make($request->all(), [
            'client_id' => 'required|integer|exists:clients,client_id',
            'scrap_ids' => 'required|array|min:1',
            'scrap_ids.*' => 'required|integer|exists:scrap,id',
            'coil_ids' => 'required|array|min:1',
            'coil_ids.*' => 'nullable|integer|exists:coils,coil_id',
            'scrap_weights' => 'required|array|min:1',
            'scrap_weights.*' => 'required|numeric|min:0',
            'vehicle_no' => 'required|string|max:255',
            'driver_name' => 'required|string|max:255',
            'driver_mobile' => 'required|digits:10',
            'scrap_dispatch_date' => 'required|date',
            'destination' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            Log::error('Validation failed for scrap dispatch', ['errors' => $validator->errors()]);
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            // Extract validated data
            $validated = $validator->validated();
            $scrapIds = $validated['scrap_ids'];
            $coilIds = $validated['coil_ids'];
            $scrapWeights = $validated['scrap_weights'];

            // Ensure arrays are aligned
            if (count($scrapIds) !== count($coilIds) || count($scrapIds) !== count($scrapWeights)) {
                Log::error('Mismatched array lengths', [
                    'scrap_ids_count' => count($scrapIds),
                    'coil_ids_count' => count($coilIds),
                    'scrap_weights_count' => count($scrapWeights),
                ]);
                return response()->json([
                    'error' => 'Mismatched data arrays',
                ], 422);
            }

            // Save each scrap dispatch record
            foreach ($scrapIds as $index => $scrapId) {
                ScrapDetail::create([
                    'scrap_id' => $scrapId,
                    'coil_id' => $coilIds[$index] ?? null,
                    'client_id' => $validated['client_id'],
                    'scrap_weight' => $scrapWeights[$index],
                    'actual_dispatch_weight' => $scrapWeights[$index], // Fixed to use single value
                    'scrap_dispatch_date' => $validated['scrap_dispatch_date'],
                    'vehicle_no' => $validated['vehicle_no'],
                    'driver_name' => $validated['driver_name'],
                    'driver_mobile' => $validated['driver_mobile'],
                    'logistic_id' => null,
                ]);
                Scrap::where('id', $scrapId)
                    ->update([
                        'status' => 'dispatch'
                    ]);
            }

            Log::info('Scrap dispatch saved successfully', ['scrap_ids' => $scrapIds]);

            return response()->json([
                'success' => true,
                'redirect' => route('scrap.index'),
            ], 200);

        } catch (\Exception $e) {
            Log::error('Failed to save scrap dispatch', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'error' => 'Failed to save scrap dispatch: ' . $e->getMessage(),
            ], 500);
        }
    }
    
}