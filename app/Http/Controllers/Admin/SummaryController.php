<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Dispatch;
use App\Models\Plan;
use App\Models\PlanCrsCut;
use App\Models\PlanCtlCut;
use App\Models\PlanProcess;
use App\Models\Scrap;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;


class SummaryController extends Controller
{






    // dispatche weight visible
    // public function summary(Request $request)
    // {
    //     $query = Plan::with([
    //         'client',
    //         'coil',
    //         'scraps.scrapDetails',
    //         'processes.crsCuts.scrap',
    //         'processes.crsCuts.dispatch',
    //         'processes' => function ($query) {
    //             $query->where('process_type', 'crs')
    //                 ->orWhere(function ($q) {
    //                     $q->where('process_type', 'ctl')
    //                         ->whereHas('ctlCuts', function ($q2) {
    //                             $q2->groupBy('process_id')
    //                                 ->havingRaw('COUNT(*) > 1');
    //                         });
    //                 });
    //         },
    //         'processes.ctlCuts' => function ($query) {
    //             $query->whereExists(function ($subquery) {
    //                 $subquery->select(DB::raw(1))
    //                     ->from('plan_ctl_cuts as pct2')
    //                     ->whereColumn('pct2.process_id', 'plan_ctl_cuts.process_id')
    //                     ->groupBy('pct2.process_id')
    //                     ->havingRaw('COUNT(*) > 1');
    //             });
    //         },
    //         'processes.ctlCuts.scrap',
    //         'processes.ctlCuts.dispatch',
    //     ])
    //         ->whereIn('status', ['completed', 'Dispatched', 'partially_dispatched', 'partially_dispatch'])
    //         ->whereHas('client');

    //     if ($request->has('client_id') && $request->client_id) {
    //         $query->where('client_id', $request->client_id);
    //     }

    //     $plans = $query->paginate(100);

    //     $plans->getCollection()->transform(function ($plan) {
    //         // Calculate total dispatched weight (only for dispatch_option = 'dispatch')
    //         $dispatchedWeight = Dispatch::where('plan_id', $plan->id)
    //             ->where('dispatch_option', 'dispatch')
    //             ->sum('dispatched_wt');

    //         // Calculate total declared scrap weight (from scrap table)
    //         $scrapWeight = $plan->scraps()->sum('scrap_weight');

    //         // Calculate dispatched scrap weight from scrap_details via scraps
    //         $dispatchedScrapWeight = $plan->scraps->reduce(function ($carry, $scrap) {
    //             return $carry + $scrap->scrapDetails->sum('actual_dispatch_weight');
    //         }, 0);

    //         // Debug log
    //         Log::debug('Scrap Weights for Plan ' . $plan->id, [
    //             'plan_id' => $plan->id,
    //             'scraps_count' => $plan->scraps->count(),
    //             'scrap_ids' => $plan->scraps->pluck('id')->toArray(),
    //             'scrap_details' => $plan->scraps->flatMap->scrapDetails->toArray(),
    //             'declared_scrap_weight' => $scrapWeight,
    //             'dispatched_scrap_weight' => $dispatchedScrapWeight,
    //         ]);

    //         $fgWeight = 0;
    //         $hasDependentCtl = false;

    //         foreach ($plan->processes as $process) {
    //             if ($process->process_type === 'ctl') {
    //                 $dependentCtlCuts = $process->ctlCuts->whereNotNull('crs_id');
    //                 if ($dependentCtlCuts->isNotEmpty()) {
    //                     $hasDependentCtl = true;
    //                     $fgWeight += $dependentCtlCuts->sum('weight') ?? 0;
    //                 }
    //             }
    //         }

    //         if (!$hasDependentCtl) {
    //             foreach ($plan->processes as $process) {
    //                 if ($process->process_type === 'crs') {
    //                     $fgWeight += $process->crsCuts->sum('weight') ?? 0;
    //                 } elseif ($process->process_type === 'ctl') {
    //                     $independentCtlCuts = $process->ctlCuts->whereNull('crs_id');
    //                     $fgWeight += $independentCtlCuts->sum('weight') ?? 0;
    //                 }
    //             }
    //         }

    //         $adjustedDispatchedWeight = max(0, $dispatchedWeight);

    //         // CRS & CTL Balance Weight (TON)
    //         $crsBalWeight = $plan->crs_bal_weight ?? 0;
    //         $ctlBalWeight = $plan->ctl_bal_weight ?? 0;
    //         $totalBalanceWeight = $crsBalWeight + $ctlBalWeight;

    //         // Assigning formatted values
    //         $plan->fg_weight = number_format($fgWeight, 3);
    //         $plan->dispatched_weight = number_format($adjustedDispatchedWeight, 3);
    //         $plan->declared_scrap_weight = number_format($scrapWeight, 3);
    //         $plan->dispatched_scrap_weight = number_format($dispatchedScrapWeight, 3);
    //         $plan->crs_bal_weight = number_format($crsBalWeight, 3);
    //         $plan->ctl_bal_weight = number_format($ctlBalWeight, 3);
    //         $plan->weight_balance = number_format($totalBalanceWeight, 3);

    //         return $plan;
    //     });

    //     return view('admin.plan.summary', compact('plans'));
    // }



    //from grok
    public function summary(Request $request)
    {
        $query = Plan::with([
            'client',
            'coil',
            'scraps.scrapDetails',
            'processes.crsCuts.scrap',
            'processes.crsCuts.dispatch',
            'processes.ctlCuts.scrap',
            'processes.ctlCuts.dispatch',
        ])
            ->whereIn('status', ['completed', 'Dispatched', 'partially_dispatched', 'partially_dispatch'])
            ->whereHas('client');

        if ($request->has('client_id') && $request->client_id) {
            $query->where('client_id', $request->client_id);
        }

        $plans = $query->paginate(100);

        $latestPlanIds = [];
        $crrData = [];

        foreach ($plans as $plan) {
            $crrNo = $plan->coil->crr_no ?? 'N/A';
            if (!isset($latestPlanIds[$crrNo])) {
                $latestPlanIds[$crrNo] = $plan->id;
            }

            if (!isset($crrData[$crrNo])) {
                $crrData[$crrNo] = [
                    'client_name' => $plan->client->client_name ?? 'N/A',
                    'client_id' => $plan->client->client_id ?? null,
                    'coil_id' => $plan->coil->coil_id ?? null,
                    'net_weight' => $plan->coil->net_weight ?? 0,
                    'balance_coil_weight' => 0,
                    'fg_weight' => 0,
                    'dispatched_fg_weight' => 0,
                    'dispatched_coil_weight' => 0,
                    'balance_weight' => 0,
                    'declared_scrap_weight' => 0,
                    'dispatched_scrap_weight' => 0,
                ];
            }

            // FG Weight Logic
            $fgWeight = 0;
            $hasDependentCtl = false;

            foreach ($plan->processes as $process) {
                if ($process->process_type === 'ctl') {
                    $dependentCtlCuts = $process->ctlCuts->whereNotNull('crs_id');
                    if ($dependentCtlCuts->isNotEmpty()) {
                        $hasDependentCtl = true;
                        $fgWeight += $dependentCtlCuts->sum('weight') ?? 0;
                    }
                }
            }

            if (!$hasDependentCtl) {
                foreach ($plan->processes as $process) {
                    if ($process->process_type === 'crs') {
                        $fgWeight += $process->crsCuts->sum('weight') ?? 0;
                    } elseif ($process->process_type === 'ctl') {
                        $independentCtlCuts = $process->ctlCuts->whereNull('crs_id');
                        $fgWeight += $independentCtlCuts->sum('weight') ?? 0;
                    }
                }
            }

            $crrData[$crrNo]['fg_weight'] += $fgWeight;

            // Dispatched FG Weight (CRS/CTL only)
            $dispatchedFgWeight = Dispatch::where('plan_id', $plan->id)
                ->where('dispatch_option', 'dispatch')
                ->whereIn('type', ['crs', 'ctl'])
                ->sum('dispatched_wt');
            $crrData[$crrNo]['dispatched_fg_weight'] += $dispatchedFgWeight ?? 0;

            // Dispatched Coil Weight
            $dispatchedCoilWeight = Dispatch::where('plan_id', $plan->id)
                ->where('dispatch_option', 'dispatch')
                ->where('type', 'coil')
                ->sum('dispatched_wt');
            $crrData[$crrNo]['dispatched_coil_weight'] += $dispatchedCoilWeight ?? 0;

            // Balance Weight
            $crsBalWeight = $plan->crs_bal_weight ?? 0;
            $ctlBalWeight = $plan->ctl_bal_weight ?? 0;
            $crrData[$crrNo]['balance_weight'] += $crsBalWeight + $ctlBalWeight;

            // Balance Coil Weight (use latest plan)
            if ($plan->id === $latestPlanIds[$crrNo]) {
                $crrData[$crrNo]['balance_coil_weight'] = $plan->coil->balance_coil ?? 0;
            }

            // Declared Scrap Weight
            $declaredScrapWeight = $plan->scraps()->sum('scrap_weight');
            $crrData[$crrNo]['declared_scrap_weight'] += $declaredScrapWeight ?? 0;

            // Dispatched Scrap Weight
            $dispatchedScrapWeight = $plan->scraps->reduce(function ($carry, $scrap) {
                return $carry + $scrap->scrapDetails->sum('actual_dispatch_weight');
            }, 0);
            $crrData[$crrNo]['dispatched_scrap_weight'] += $dispatchedScrapWeight ?? 0;

            // Validate Equation
            $total = $crrData[$crrNo]['fg_weight'] +
                $crrData[$crrNo]['balance_coil_weight'] +
                $crrData[$crrNo]['balance_weight'] +
                $crrData[$crrNo]['declared_scrap_weight'] +
                $crrData[$crrNo]['dispatched_coil_weight'];
            if (abs($total - $crrData[$crrNo]['net_weight']) > 0.001) {
                Log::warning('Equation validation failed for CRR: ' . $crrNo, [
                    'plan_id' => $plan->id,
                    'net_weight' => $crrData[$crrNo]['net_weight'],
                    'fg_weight' => $crrData[$crrNo]['fg_weight'],
                    'balance_coil_weight' => $crrData[$crrNo]['balance_coil_weight'],
                    'balance_weight' => $crrData[$crrNo]['balance_weight'],
                    'declared_scrap_weight' => $crrData[$crrNo]['declared_scrap_weight'],
                    'dispatched_coil_weight' => $crrData[$crrNo]['dispatched_coil_weight'],
                    'total' => $total,
                ]);
            }

            // Assign formatted values to plan
            $plan->fg_weight = number_format($fgWeight, 3);
            $plan->dispatched_fg_weight = number_format($dispatchedFgWeight, 3);
            $plan->dispatched_coil_weight = number_format($dispatchedCoilWeight, 3);
            $plan->balance_coil_weight = number_format($crrData[$crrNo]['balance_coil_weight'], 3);
            $plan->declared_scrap_weight = number_format($declaredScrapWeight, 3);
            $plan->dispatched_scrap_weight = number_format($dispatchedScrapWeight, 3);
            $plan->crs_bal_weight = number_format($crsBalWeight, 3);
            $plan->ctl_bal_weight = number_format($ctlBalWeight, 3);
            $plan->weight_balance = number_format($crsBalWeight + $ctlBalWeight, 3);
        }

        return view('admin.plan.summary', compact('plans', 'crrData'));
    }






    // public function details(Request $request)
    // {
    //     $crrNo = $request->query('crrNo');
    //     $clientName = $request->query('clientName', 'Unknown Client');

    //     if (!$crrNo) {
    //         Log::error('No CRR No provided in details request', ['url' => $request->fullUrl()]);
    //         return view('admin.plan.details', ['details' => []]);
    //     }

    //     $plans = Plan::with([
    //         'client',
    //         'coil',
    //         'processes.crsCuts.scrap',
    //         'processes.crsCuts.dispatch',
    //         'processes.ctlCuts.scrap',
    //         'processes.ctlCuts.dispatch',
    //     ])
    //         ->whereHas('coil', function ($query) use ($crrNo) {
    //             $query->where('crr_no', $crrNo);
    //         })
    //         ->whereIn('status', ['completed', 'Dispatched', 'partially_dispatched', 'partially_dispatch'])
    //         ->whereHas('client')
    //         ->get();

    //     $details = [];
    //     $srNo = 1;

    //     foreach ($plans as $plan) {
    //         foreach ($plan->processes as $process) {
    //             if ($process->process_type === 'crs' && $process->process_id) {
    //                 foreach ($process->crsCuts as $crsCut) {
    //                     // Calculate dispatched FG weight (dispatch_option = 'dispatch')
    //                     $dispatchedFgWeight = Dispatch::where('plan_id', $plan->id)
    //                         ->where('process_id', $process->process_id)
    //                         ->where('type', 'crs')
    //                         ->where('cut_id', $crsCut->crs_cut_id)
    //                         ->where('dispatch_option', 'dispatch')
    //                         ->sum('dispatched_wt');

    //                     // Calculate scrap weight from Scrap table
    //                     $scrapWeight = Scrap::where('plan_id', $plan->id)
    //                         ->where('process_id', $process->process_id)
    //                         ->where('process_type', 'crs')
    //                         ->where('cut_id', $crsCut->crs_cut_id)
    //                         ->sum('scrap_weight');

    //                     // Calculate dispatched scrap weight (dispatch_option = 'scrap')
    //                     $dispatchedScrapWeight = Dispatch::where('plan_id', $plan->id)
    //                         ->where('process_id', $process->process_id)
    //                         ->where('type', 'crs')
    //                         ->where('cut_id', $crsCut->crs_cut_id)
    //                         ->where('dispatch_option', 'scrap')
    //                         ->sum('dispatched_wt');

    //                     // Adjust dispatched weight to exclude scrap
    //                     $adjustedDispatchedWeight = max(0, $dispatchedFgWeight - ($scrapWeight + $dispatchedScrapWeight));

    //                     $details[] = [
    //                         'srNo' => $srNo++,
    //                         'clientName' => $plan->client->client_name ?? 'N/A',
    //                         'clientId' => $plan->client->client_id ?? 0,
    //                         'crrNo' => $plan->coil->crr_no ?? 'N/A',
    //                         'coilWidth' => $plan->coil && $plan->coil->width !== null ? number_format($plan->coil->width, 0) : 'N/A',
    //                         'cutWidth' => $crsCut->cut_width !== null ? number_format($crsCut->cut_width, 1) : 'N/A',
    //                         'coilWeight' => $plan->coil && $plan->coil->net_weight !== null ? number_format($plan->coil->net_weight, 3) : '0.000',
    //                         'balanceCoilWeight' => $plan->balance_weight !== null ? number_format($plan->balance_weight, 3) : '0.000',
    //                         'dim' => ($crsCut->cut_width !== null ? number_format($crsCut->cut_width, 1) : 'N/A') . ' x ' . ($crsCut->quantity !== null ? number_format($crsCut->quantity, 0) : 'N/A'),
    //                         'scrap' => number_format($scrapWeight, 3),
    //                         'disp' => number_format($adjustedDispatchedWeight, 3),
    //                         'crsFg' => $crsCut->weight !== null ? number_format($crsCut->weight, 3) : '0.000',
    //                         'crsBal' => $crsCut->crs_bal_weight !== null ? number_format($crsCut->crs_bal_weight, 3) : '0.000',
    //                         'ctlFg' => '0.000',
    //                         'ctlBal' => '0.000',
    //                         'process' => 'crs',
    //                         'planId' => $plan->id,
    //                         'processId' => $process->process_id,
    //                         'cutId' => $crsCut->crs_cut_id,
    //                         'coilId' => $plan->coil->coil_id ?? 0,
    //                     ];
    //                 }
    //             } elseif ($process->process_type === 'ctl' && $process->process_id) {
    //                 foreach ($process->ctlCuts as $ctlCut) {
    //                     // Calculate dispatched FG weight (dispatch_option = 'dispatch')
    //                     $dispatchedFgWeight = Dispatch::where('plan_id', $plan->id)
    //                         ->where('process_id', $process->process_id)
    //                         ->where('type', 'ctl')
    //                         ->where('cut_id', $ctlCut->ctl_cut_id)
    //                         ->where('dispatch_option', 'dispatch')
    //                         ->sum('dispatched_wt');

    //                     // Calculate scrap weight from Scrap table
    //                     $scrapWeight = Scrap::where('plan_id', $plan->id)
    //                         ->where('process_id', $process->process_id)
    //                         ->where('process_type', 'ctl')
    //                         ->where('cut_id', $ctlCut->ctl_cut_id)
    //                         ->sum('scrap_weight');

    //                     // Calculate dispatched scrap weight (dispatch_option = 'scrap')
    //                     $dispatchedScrapWeight = Dispatch::where('plan_id', $plan->id)
    //                         ->where('process_id', $process->process_id)
    //                         ->where('type', 'ctl')
    //                         ->where('cut_id', $ctlCut->ctl_cut_id)
    //                         ->where('dispatch_option', 'scrap')
    //                         ->sum('dispatched_wt');

    //                     // Adjust dispatched weight to exclude scrap
    //                     $adjustedDispatchedWeight = max(0, $dispatchedFgWeight - ($scrapWeight + $dispatchedScrapWeight));

    //                     $details[] = [
    //                         'srNo' => $srNo++,
    //                         'clientName' => $plan->client->client_name ?? 'N/A',
    //                         'clientId' => $plan->client->client_id ?? 0,
    //                         'crrNo' => $plan->coil->crr_no ?? 'N/A',
    //                         'coilWidth' => $plan->coil && $plan->coil->width !== null ? number_format($plan->coil->width, 0) : 'N/A',
    //                         'cutWidth' => $ctlCut->cut_width !== null ? number_format($ctlCut->cut_width, 1) : 'N/A',
    //                         'coilWeight' => $plan->coil && $plan->coil->net_weight !== null ? number_format($plan->coil->net_weight, 3) : '0.000',
    //                         'balanceCoilWeight' => $plan->balance_weight !== null ? number_format($plan->balance_weight, 3) : '0.000',
    //                         'dim' => ($ctlCut->cut_width !== null ? number_format($ctlCut->cut_width, 1) : 'N/A') . ' x ' . ($ctlCut->cut_length !== null ? number_format($ctlCut->cut_length, 0) : 'N/A'),
    //                         'scrap' => number_format($scrapWeight, 3),
    //                         'disp' => number_format($adjustedDispatchedWeight, 3),
    //                         'crsFg' => '0.000',
    //                         'crsBal' => '0.000',
    //                         'ctlFg' => $ctlCut->weight !== null ? number_format($ctlCut->weight, 3) : '0.000',
    //                         'ctlBal' => $ctlCut->ctl_bal_weight !== null ? number_format($ctlCut->ctl_bal_weight, 3) : '0.000',
    //                         'process' => 'ctl',
    //                         'planId' => $plan->id,
    //                         'processId' => $process->process_id,
    //                         'cutId' => $ctlCut->ctl_cut_id,
    //                         'coilId' => $plan->coil->coil_id ?? 0,
    //                     ];
    //                 }
    //             }
    //         }
    //     }

    //     return view('admin.plan.details', compact('details'));
    // }

    // from frok
    public function details(Request $request)
    {
        $crrNo = $request->query('crrNo');
        $clientName = $request->query('clientName', 'Unknown Client');

        if (!$crrNo) {
            Log::error('No CRR No provided in details request', ['url' => $request->fullUrl()]);
            return view('admin.plan.details', ['details' => []]);
        }

        // Fetch the latest plan for the given crrNo
        $plans = Plan::with([
            'client',
            'coil',
            'processes.crsCuts.scrap',
            'processes.crsCuts.dispatch',
            'processes.ctlCuts.scrap',
            'processes.ctlCuts.dispatch',
        ])
            ->whereHas('coil', function ($query) use ($crrNo) {
                $query->where('crr_no', $crrNo);
            })
            ->whereIn('status', ['completed', 'Dispatched', 'partially_dispatched', 'partially_dispatch'])
            ->whereHas('client')
            ->orderBy('created_at', 'desc') // Order by creation date to get the latest plan first
            ->get();

        $details = [];
        $srNo = 1;
        $latestPlanId = $plans->first() ? $plans->first()->id : null; // Get the ID of the latest plan

        foreach ($plans as $plan) {
            foreach ($plan->processes as $process) {
                if ($process->process_type === 'crs' && $process->process_id) {
                    foreach ($process->crsCuts as $crsCut) {
                        // Calculate dispatched FG weight (dispatch_option = 'dispatch')
                        $dispatchedFgWeight = Dispatch::where('plan_id', $plan->id)
                            ->where('process_id', $process->process_id)
                            ->where('type', 'crs')
                            ->where('cut_id', $crsCut->crs_cut_id)
                            ->where('dispatch_option', 'dispatch')
                            ->sum('dispatched_wt');

                        // Calculate scrap weight from Scrap table
                        $scrapWeight = Scrap::where('plan_id', $plan->id)
                            ->where('process_id', $process->process_id)
                            ->where('process_type', 'crs')
                            ->where('cut_id', $crsCut->crs_cut_id)
                            ->sum('scrap_weight');

                        // Calculate dispatched scrap weight (dispatch_option = 'scrap')
                        $dispatchedScrapWeight = Dispatch::where('plan_id', $plan->id)
                            ->where('process_id', $process->process_id)
                            ->where('type', 'crs')
                            ->where('cut_id', $crsCut->crs_cut_id)
                            ->where('dispatch_option', 'scrap')
                            ->sum('dispatched_wt');

                        // Adjust dispatched weight to exclude scrap
                        $adjustedDispatchedWeight = max(0, $dispatchedFgWeight - ($scrapWeight + $dispatchedScrapWeight));

                        // Only set balanceCoilWeight for the latest plan
                        $balanceCoilWeight = ($plan->id === $latestPlanId)
                            ? ($plan->balance_weight !== null ? number_format($plan->balance_weight, 3) : '0.000')
                            : '0.000';

                        $details[] = [
                            'srNo' => $srNo++,
                            'clientName' => $plan->client->client_name ?? 'N/A',
                            'clientId' => $plan->client->client_id ?? 0,
                            'crrNo' => $plan->coil->crr_no ?? 'N/A',
                            'coilWidth' => $plan->coil && $plan->coil->width !== null ? number_format($plan->coil->width, 0) : 'N/A',
                            'cutWidth' => $crsCut->cut_width !== null ? number_format($crsCut->cut_width, 1) : 'N/A',
                            'coilWeight' => $plan->coil && $plan->coil->net_weight !== null ? number_format($plan->coil->net_weight, 3) : '0.000',
                            'balanceCoilWeight' => $balanceCoilWeight,
                            'dim' => ($crsCut->cut_width !== null ? number_format($crsCut->cut_width, 1) : 'N/A') . ' x ' . ($crsCut->quantity !== null ? number_format($crsCut->quantity, 0) : 'N/A'),
                            'scrap' => number_format($scrapWeight, 3),
                            'disp' => number_format($adjustedDispatchedWeight, 3),
                            'crsFg' => $crsCut->weight !== null ? number_format($crsCut->weight, 3) : '0.000',
                            'crsBal' => $crsCut->crs_bal_weight !== null ? number_format($crsCut->crs_bal_weight, 3) : '0.000',
                            'ctlFg' => '0.000',
                            'ctlBal' => '0.000',
                            'process' => 'crs',
                            'planId' => $plan->id,
                            'processId' => $process->process_id,
                            'cutId' => $crsCut->crs_cut_id,
                            'coilId' => $plan->coil->coil_id ?? 0,
                        ];
                    }
                } elseif ($process->process_type === 'ctl' && $process->process_id) {
                    foreach ($process->ctlCuts as $ctlCut) {
                        // Calculate dispatched FG weight (dispatch_option = 'dispatch')
                        $dispatchedFgWeight = Dispatch::where('plan_id', $plan->id)
                            ->where('process_id', $process->process_id)
                            ->where('type', 'ctl')
                            ->where('cut_id', $ctlCut->ctl_cut_id)
                            ->where('dispatch_option', 'dispatch')
                            ->sum('dispatched_wt');

                        // Calculate scrap weight from Scrap table
                        $scrapWeight = Scrap::where('plan_id', $plan->id)
                            ->where('process_id', $process->process_id)
                            ->where('process_type', 'ctl')
                            ->where('cut_id', $ctlCut->ctl_cut_id)
                            ->sum('scrap_weight');

                        // Calculate dispatched scrap weight (dispatch_option = 'scrap')
                        $dispatchedScrapWeight = Dispatch::where('plan_id', $plan->id)
                            ->where('process_id', $process->process_id)
                            ->where('type', 'ctl')
                            ->where('cut_id', $ctlCut->ctl_cut_id)
                            ->where('dispatch_option', 'scrap')
                            ->sum('dispatched_wt');

                        // Adjust dispatched weight to exclude scrap
                        $adjustedDispatchedWeight = max(0, $dispatchedFgWeight - ($scrapWeight + $dispatchedScrapWeight));

                        // Only set balanceCoilWeight for the latest plan
                        $balanceCoilWeight = ($plan->id === $latestPlanId)
                            ? ($plan->balance_weight !== null ? number_format($plan->balance_weight, 3) : '0.000')
                            : '0.000';

                        $details[] = [
                            'srNo' => $srNo++,
                            'clientName' => $plan->client->client_name ?? 'N/A',
                            'clientId' => $plan->client->client_id ?? 0,
                            'crrNo' => $plan->coil->crr_no ?? 'N/A',
                            'coilWidth' => $plan->coil && $plan->coil->width !== null ? number_format($plan->coil->width, 0) : 'N/A',
                            'cutWidth' => $ctlCut->cut_width !== null ? number_format($ctlCut->cut_width, 1) : 'N/A',
                            'coilWeight' => $plan->coil && $plan->coil->net_weight !== null ? number_format($plan->coil->net_weight, 3) : '0.000',
                            'balanceCoilWeight' => $balanceCoilWeight,
                            'dim' => ($ctlCut->cut_width !== null ? number_format($ctlCut->cut_width, 1) : 'N/A') . ' x ' . ($ctlCut->cut_length !== null ? number_format($ctlCut->cut_length, 0) : 'N/A'),
                            'scrap' => number_format($scrapWeight, 3),
                            'disp' => number_format($adjustedDispatchedWeight, 3),
                            'crsFg' => '0.000',
                            'crsBal' => '0.000',
                            'ctlFg' => $ctlCut->weight !== null ? number_format($ctlCut->weight, 3) : '0.000',
                            'ctlBal' => $ctlCut->ctl_bal_weight !== null ? number_format($ctlCut->ctl_bal_weight, 3) : '0.000',
                            'process' => 'ctl',
                            'planId' => $plan->id,
                            'processId' => $process->process_id,
                            'cutId' => $ctlCut->ctl_cut_id,
                            'coilId' => $plan->coil->coil_id ?? 0,
                        ];
                    }
                }
            }
        }

        return view('admin.plan.details', compact('details'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'process' => 'required|in:crs,ctl',
            'client_id' => 'required|exists:clients,id',
            'cut_id' => 'required|integer',
            'balance_weight' => 'required|numeric|min:0',
            'plan_id' => 'required|exists:plans,id',
        ]);

        try {
            DB::beginTransaction();

            $originalPlan = Plan::with('coil', 'client')->findOrFail($request->plan_id);

            $newPlan = Plan::create([
                'client_id' => $originalPlan->client_id,
                'coil_id' => $originalPlan->coil_id,
                'inward_id' => $originalPlan->inward_id,
                'grade_id' => $originalPlan->grade_id,
                'total_used_weight' => 0,
                'total_scrap' => 0,
                'balance_weight' => $request->balance_weight,
                'status' => 'pending',
                'dispatch_status' => 'pending',
            ]);

            $newProcess = PlanProcess::create([
                'plan_id' => $newPlan->id,
                'process_type' => $request->process,
            ]);

            $newCutId = null;
            if ($request->process === 'crs') {
                $originalCut = PlanCrsCut::findOrFail($request->cut_id);
                $newCut = PlanCrsCut::create([
                    'process_id' => $newProcess->id,
                    'cut_width' => $originalCut->cut_width,
                    'quantity' => $originalCut->quantity,
                    'weight' => $request->balance_weight,
                    'prod_qty' => 0,
                    'current_weight' => 0,
                    'bal_weight' => $request->balance_weight,
                    'crs_bal_weight' => $request->balance_weight,
                ]);
                $newCutId = $newCut->crs_cut_id;

                // Update original CRS cut balance weights
                $originalCut->crs_bal_weight = max(0, $originalCut->crs_bal_weight - $request->balance_weight);
                $originalCut->bal_weight = max(0, $originalCut->bal_weight - $request->balance_weight);
                $originalCut->save();
            } else {
                $originalCut = PlanCtlCut::findOrFail($request->cut_id);
                $newCut = PlanCtlCut::create([
                    'process_id' => $newProcess->id,
                    'cut_width' => $originalCut->cut_width,
                    'cut_length' => $originalCut->cut_length,
                    'quantity' => $originalCut->quantity,
                    'weight' => $request->balance_weight,
                    'prod_qty' => 0,
                    'current_weight' => 0,
                    'bal_weight' => $request->balance_weight,
                    'ctl_bal_weight' => $request->balance_weight,
                    'crs_id' => $originalCut->crs_id,
                    'dependent_index' => $originalCut->dependent_index,
                ]);
                $newCutId = $newCut->ctl_cut_id;

                // Update original CTL cut balance weights
                $originalCut->ctl_bal_weight = max(0, $originalCut->ctl_bal_weight - $request->balance_weight);
                $originalCut->bal_weight = max(0, $originalCut->bal_weight - $request->balance_weight);
                $originalCut->save();
            }

            // Update original plan balance weight
            $originalPlan->balance_weight = max(0, $originalPlan->balance_weight - $request->balance_weight);
            $originalPlan->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Plan created successfully',
                'new_plan_id' => $newPlan->id,
                'new_cut_id' => $newCutId,
                'process' => $request->process,
                'balance_weight' => $request->balance_weight,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Store Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getCrsCut($cutId)
    {
        $cut = PlanCrsCut::find($cutId);
        if (!$cut) {
            return response()->json(['error' => 'CRS cut not found'], 404);
        }
        return response()->json([
            'cut' => [
                'cut_width' => $cut->cut_width,
                'quantity' => $cut->quantity,
                'weight' => $cut->weight,
                'crs_bal_weight' => $cut->crs_bal_weight,
            ],
        ]);
    }

    public function getCtlCut($cutId)
    {
        $cut = PlanCtlCut::find($cutId);
        if (!$cut) {
            return response()->json(['error' => 'CTL cut not found'], 404);
        }
        return response()->json([
            'cut' => [
                'cut_width' => $cut->cut_width,
                'cut_length' => $cut->cut_length,
                'quantity' => $cut->quantity,
                'weight' => $cut->weight,
                'ctl_bal_weight' => $cut->ctl_bal_weight,
                'crs_id' => $cut->crs_id,
                'dependent_index' => $cut->dependent_index,
                'crs_process_id' => $cut->crs_id ? PlanProcess::find($cut->process_id)->id : null,
                'crs_index' => $cut->dependent_index ? explode('-', $cut->dependent_index)[1] : null,
            ],
        ]);
    }

    public function scrap(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'cut_id' => 'required|integer',
            'process' => 'required|in:crs,ctl',
            'weight' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            Log::info('Scrap Request Data: ', $request->all());

            // Fetch plan and its associated client
            $plan = Plan::with('coil', 'processes', 'client')->findOrFail($request->plan_id);
            if (!$plan->client) {
                throw new \Exception('Client not found for plan_id: ' . $request->plan_id);
            }
            Log::info('Plan and Client Fetched: ', ['plan' => $plan->toArray(), 'client' => $plan->client->toArray()]);

            // Validate cut_id and get process_id
            $processId = null;
            $cut = null;
            if ($request->process === 'crs') {
                $cut = PlanCrsCut::where('crs_cut_id', $request->cut_id)->first();
                if (!$cut) {
                    throw new \Exception('CRS cut not found for cut_id: ' . $request->cut_id);
                }
                Log::info('CrsCut Found: ', $cut->toArray());
                $processId = $cut->process_id;
            } else {
                $cut = PlanCtlCut::where('ctl_cut_id', $request->cut_id)->first();
                if (!$cut) {
                    throw new \Exception('CTL cut not found for cut_id: ' . $request->cut_id);
                }
                Log::info('CtlCut Found: ', $cut->toArray());
                $processId = $cut->process_id;
            }

            // Validate process_id
            if (!$processId) {
                throw new \Exception('No process_id associated with cut_id: ' . $request->cut_id);
            }

            // Verify or create PlanProcess
            $process = PlanProcess::where('process_id', $processId)
                ->where('plan_id', $request->plan_id)
                ->where('process_type', $request->process)
                ->first();

            if (!$process) {
                Log::info('No PlanProcess found. Creating new one.');
                $process = PlanProcess::create([
                    'plan_id' => $request->plan_id,
                    'process_type' => $request->process,
                ]);
                if (!$process->process_id) {
                    throw new \Exception('Failed to create PlanProcess: No process_id generated.');
                }
                Log::info('Created new PlanProcess: ', $process->toArray());
                $processId = $process->process_id;
            } else {
                Log::info('Existing PlanProcess found: ', $process->toArray());
            }

            // Create scrap record
            $scrapData = [
                'plan_id' => $request->plan_id,
                'process_id' => $processId,
                'cut_id' => $request->cut_id,
                'process_type' => $request->process,
                'scrap_weight' => $request->weight,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $scrap = Scrap::create($scrapData);
            Log::info('Scrap Record Created: ', $scrap->toArray());

            // Update balance weight in crs_cuts or ctl_cuts
            if ($request->process === 'crs') {
                $cut->crs_bal_weight = max(0, $cut->crs_bal_weight - $request->weight);
                $cut->bal_weight = max(0, $cut->bal_weight - $request->weight);
                $cut->save();
                Log::info('CrsCut Updated: ', $cut->toArray());
            } else {
                $cut->ctl_bal_weight = max(0, $cut->ctl_bal_weight - $request->weight);
                $cut->bal_weight = max(0, $cut->bal_weight - $request->weight);
                $cut->save();
                Log::info('CtlCut Updated: ', $cut->toArray());
            }

            // Update plan balance weight
            $plan->balance_weight = max(0, $plan->balance_weight - $request->weight);
            $plan->save();
            Log::info('Plan Updated: ', $plan->toArray());

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Weight successfully marked as scrap.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Scrap Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark as scrap: ' . $e->getMessage(),
            ], 500);
        }
    }















    // public function downloadSummaryExcel(Request $request)
    // {
    //     Log::info('Starting Summary Excel export at ' . now()->format('H:i:s') . ' IST on ' . now()->format('l, F d, Y'));

    //     $query = Plan::with([
    //         'client',
    //         'coil',
    //         'scraps.scrapDetails', // Updated to include scrapDetails
    //         'processes.crsCuts.scrap',
    //         'processes.crsCuts.dispatch',
    //         'processes.ctlCuts' => function ($query) {
    //             $query->with('scrap', 'dispatch');
    //         },
    //     ])
    //         ->whereIn('status', ['completed', 'Dispatched', 'partially_dispatched', 'partially_dispatch'])
    //         ->whereHas('client');

    //     if ($request->has('client_id') && $request->client_id) {
    //         $query->where('client_id', $request->client_id);
    //     }

    //     $plans = $query->get();

    //     $companyName = config('company.name', 'CLASSIC ROOF INDIA PVT. LTD.');
    //     if (is_callable($companyName)) {
    //         $companyName = $companyName();
    //         if (!is_string($companyName)) {
    //             Log::error('Company name Closure did not return a string', ['returned_type' => gettype($companyName)]);
    //             $companyName = 'CLASSIC ROOF INDIA PVT. LTD.';
    //         }
    //     } elseif (!is_string($companyName)) {
    //         Log::warning('Company name is not a string or Closure', ['type' => gettype($companyName)]);
    //         $companyName = 'CLASSIC ROOF INDIA PVT. LTD.';
    //     }

    //     $company = [
    //         'name' => $companyName,
    //         'address' => 'Gat no 261/7, Near Arklite lamps, chakan-talegaon road, chakan, Kharabwadi, Maharashtra 410501',
    //         'format' => 'CRIPL/PRD/F/06, Rev 00 dated 01.11.2024',
    //     ];

    //     $spreadsheet = new Spreadsheet();
    //     $spreadsheet->getProperties()->setCreator($company['name'])->setTitle('Plan Summary');
    //     $sheet = $spreadsheet->getActiveSheet();
    //     $sheet->setTitle('Plan Summary');

    //     $sheet->setCellValue('A1', $company['name']);
    //     $sheet->mergeCells('A1:K1');
    //     $sheet->setCellValue('A2', $company['address']);
    //     $sheet->mergeCells('A2:K2');
    //     $sheet->setCellValue('J3', 'Format Number, Rev and Date -');
    //     $sheet->setCellValue('J4', $company['format']);
    //     $sheet->mergeCells('J3:K3');
    //     $sheet->mergeCells('J4:K4');
    //     $sheet->setCellValue('A5', 'PLAN SUMMARY TABLE');
    //     $sheet->mergeCells('A5:K5');
    //     $sheet->setCellValue('A6', 'Date: ' . now()->format('d-M-y H:i:s') . ' IST');
    //     $sheet->mergeCells('A6:K6');

    //     $headers = [
    //         'Sr. No.',
    //         'Client Name',
    //         'CRR No.',
    //         'Net Weight (TON)',
    //         'Coil Width (mm)',
    //         'FG Weight (TON)',
    //         'Balance Coil Weight (TON)',
    //         'Balance Weight (TON)',
    //         'Declared Scrap Weight (TON)',
    //         'Dispatched Scrap Weight (TON)',
    //         'Dispatched FG Weight (TON)',
    //     ];
    //     $sheet->fromArray($headers, null, 'A8');
    //     $sheet->getStyle('A8:K8')->applyFromArray([
    //         'font' => ['bold' => true],
    //         'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    //         'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
    //         'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFCCCCCC']],
    //     ]);

    //     $crrData = [];

    //     foreach ($plans as $plan) {
    //         $crrNo = $plan->coil->crr_no ?? 'N/A';
    //         if (!isset($crrData[$crrNo])) {
    //             $crrData[$crrNo] = [
    //                 'client_name' => $plan->client->client_name ?? 'N/A',
    //                 'net_weight' => $plan->coil->net_weight ?? 0,
    //                 'coil_width' => null,
    //                 'fg_weight' => 0,
    //                 'dispatched_fg_weight' => 0,
    //                 'balance_weight' => 0,
    //                 'balance_coil_weight' => 0,
    //                 'declared_scrap_weight' => 0,
    //                 'dispatched_scrap_weight' => 0,
    //             ];
    //         }

    //         if ($plan->coil && $plan->coil->width !== null) {
    //             $crrData[$crrNo]['coil_width'] = number_format($plan->coil->width, 0);
    //         }

    //         // FG Weight Logic
    //         $fgWeight = 0;
    //         $hasDependentCtl = false;

    //         foreach ($plan->processes as $process) {
    //             if ($process->process_type === 'ctl') {
    //                 $dependentCtlCuts = collect($process->ctlCuts)->whereNotNull('crs_id');
    //                 if ($dependentCtlCuts->isNotEmpty()) {
    //                     $hasDependentCtl = true;
    //                     $fgWeight += $dependentCtlCuts->sum('weight') ?? 0;
    //                 }
    //             }
    //         }

    //         if (!$hasDependentCtl) {
    //             foreach ($plan->processes as $process) {
    //                 if ($process->process_type === 'crs') {
    //                     $fgWeight += collect($process->crsCuts)->sum('weight') ?? 0;
    //                 } elseif ($process->process_type === 'ctl') {
    //                     $independentCtlCuts = collect($process->ctlCuts)->whereNull('crs_id');
    //                     $fgWeight += $independentCtlCuts->sum('weight') ?? 0;
    //                 }
    //             }
    //         }

    //         $crrData[$crrNo]['fg_weight'] += $fgWeight;

    //         // Dispatched FG Weight
    //         $dispatchedFgWeight = Dispatch::where('plan_id', $plan->id)
    //             ->where('dispatch_option', 'dispatch')
    //             ->sum('dispatched_wt');
    //         $crrData[$crrNo]['dispatched_fg_weight'] += $dispatchedFgWeight ?? 0;

    //         // Balance Weight
    //         $crsBalWeight = $plan->crs_bal_weight ?? 0;
    //         $ctlBalWeight = $plan->ctl_bal_weight ?? 0;
    //         $crrData[$crrNo]['balance_weight'] += $crsBalWeight + $ctlBalWeight;

    //         // Balance Coil Weight
    //         $crrData[$crrNo]['balance_coil_weight'] += $plan->balance_weight ?? 0;

    //         // Declared Scrap Weight
    //         $declaredScrapWeight = $plan->scraps()->sum('scrap_weight');
    //         $crrData[$crrNo]['declared_scrap_weight'] += $declaredScrapWeight ?? 0;

    //         // Dispatched Scrap Weight from scrap_details
    //         $dispatchedScrapWeight = $plan->scraps->reduce(function ($carry, $scrap) {
    //             return $carry + $scrap->scrapDetails->sum('actual_dispatch_weight');
    //         }, 0);
    //         $crrData[$crrNo]['dispatched_scrap_weight'] += $dispatchedScrapWeight ?? 0;

    //         // Debug log
    //         Log::debug('Excel Export Scrap Weights for Plan ' . $plan->id, [
    //             'plan_id' => $plan->id,
    //             'scraps_count' => $plan->scraps->count(),
    //             'scrap_ids' => $plan->scraps->pluck('id')->toArray(),
    //             'scrap_details' => $plan->scraps->flatMap->scrapDetails->toArray(),
    //             'declared_scrap_weight' => $declaredScrapWeight,
    //             'dispatched_scrap_weight' => $dispatchedScrapWeight,
    //         ]);
    //     }

    //     $data = [];
    //     $srNo = 1;
    //     foreach ($crrData as $crrNo => $info) {
    //         // Calculate remaining FG weight
    //         $remainingFgWeight = max(0, $info['fg_weight'] - $info['dispatched_fg_weight']);
    //         $data[] = [
    //             (string) $srNo++,
    //             $info['client_name'],
    //             $crrNo,
    //             (string) number_format($info['net_weight'], 3),
    //             (string) ($info['coil_width'] ?? 'N/A'),
    //             (string) number_format($remainingFgWeight, 3),
    //             (string) number_format($info['balance_coil_weight'], 3),
    //             (string) number_format($info['balance_weight'], 3),
    //             (string) number_format($info['declared_scrap_weight'], 3),
    //             (string) number_format($info['dispatched_scrap_weight'], 3),
    //             (string) number_format($info['dispatched_fg_weight'], 3),
    //         ];
    //     }

    //     if (!empty($data)) {
    //         $sheet->fromArray($data, null, 'A9');
    //         $sheet->getStyle("A9:K" . (8 + count($data)))->applyFromArray([
    //             'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
    //             'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    //         ]);
    //     }

    //     $footerRow = 9 + count($data);
    //     $sheet->setCellValue("A{$footerRow}", 'PREPARED BY');
    //     $sheet->setCellValue("G{$footerRow}", 'CHECKED BY');
    //     $sheet->mergeCells("A{$footerRow}:F{$footerRow}");
    //     $sheet->mergeCells("G{$footerRow}:K{$footerRow}");

    //     foreach (['A' => 10, 'B' => 20, 'C' => 15, 'D' => 15, 'E' => 15, 'F' => 15, 'G' => 15, 'H' => 15, 'I' => 15, 'J' => 15, 'K' => 15] as $col => $width) {
    //         $sheet->getColumnDimension($col)->setWidth($width);
    //     }

    //     $sheet->getStyle('A1:A6')->applyFromArray([
    //         'font' => ['bold' => true, 'size' => 12],
    //         'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    //     ]);
    //     $sheet->getStyle('J3:J4')->applyFromArray([
    //         'font' => ['bold' => true],
    //         'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
    //     ]);

    //     Log::info('Summary Excel Export', [
    //         'total_plans' => $plans->count(),
    //         'total_rows' => count($data),
    //         'timestamp' => now()->format('Y-m-d H:i:s') . ' IST',
    //     ]);

    //     $fileName = 'Plan_Summary_' . now()->format('Ymd_His') . '.xlsx';
    //     return new \Symfony\Component\HttpFoundation\StreamedResponse(function () use ($spreadsheet) {
    //         $writer = new Xlsx($spreadsheet);
    //         $writer->save('php://output');
    //     }, 200, [
    //         'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    //         'Content-Disposition' => "attachment; filename={$fileName}",
    //         'Cache-Control' => 'max-age=0',
    //         'Pragma' => 'public',
    //     ]);
    // }


   public function downloadSummaryExcel(Request $request)
{
    Log::info('Starting Summary Excel export at ' . now()->format('H:i:s') . ' IST on ' . now()->format('l, F d, Y'));

    // Query plans with necessary relationships
    $query = Plan::with([
        'client',
        'coil',
        'scraps.scrapDetails',
        'processes.crsCuts' => function ($query) {
            $query->whereHas('dispatch', function ($q) {
                $q->where('dispatch_option', 'dispatch');
            })->orWhereHas('scrap');
        },
        'processes.ctlCuts' => function ($query) {
            $query->whereHas('dispatch', function ($q) {
                $q->where('dispatch_option', 'dispatch');
            })->orWhereHas('scrap');
        },
    ])
        ->whereIn('status', ['completed', 'Dispatched', 'partially_dispatched', 'partially_dispatch'])
        ->whereHas('client')
        ->orderBy('created_at', 'desc');

    if ($request->has('client_id') && $request->client_id) {
        $query->where('client_id', $request->client_id);
    }

    $plans = $query->get();

    // Company details
    $companyName = config('company.name', 'CLASSIC ROOF INDIA PVT. LTD.');
    if (is_callable($companyName)) {
        $companyName = $companyName();
        if (!is_string($companyName)) {
            Log::error('Company name Closure did not return a string', ['returned_type' => gettype($companyName)]);
            $companyName = 'CLASSIC ROOF INDIA PVT. LTD.';
        }
    } elseif (!is_string($companyName)) {
        Log::warning('Company name is not a string or Closure', ['type' => gettype($companyName)]);
        $companyName = 'CLASSIC ROOF INDIA PVT. LTD.';
    }

    $company = [
        'name' => $companyName,
        'address' => 'Gat no 261/7, Near Arklite lamps, chakan-talegaon road, chakan, Kharabwadi, Maharashtra 410501',
        'format' => 'CRIPL/PRD/F/06, Rev 00 dated 01.11.2024',
    ];

    // Initialize spreadsheet
    $spreadsheet = new Spreadsheet();
    $spreadsheet->getProperties()->setCreator($company['name'])->setTitle('Plan Summary');
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Plan Summary');

    // Set header information
    $sheet->setCellValue('A1', $company['name']);
    $sheet->mergeCells('A1:L1');
    $sheet->setCellValue('A2', $company['address']);
    $sheet->mergeCells('A2:L2');
    $sheet->setCellValue('K3', 'Format Number, Rev and Date -');
    $sheet->setCellValue('K4', $company['format']);
    $sheet->mergeCells('K3:L3');
    $sheet->mergeCells('K4:L4');
    $sheet->setCellValue('A5', 'PLAN SUMMARY TABLE');
    $sheet->mergeCells('A5:L5');
    $sheet->setCellValue('A6', 'Date: ' . now()->format('d-M-y H:i:s') . ' IST');
    $sheet->mergeCells('A6:L6');

    // Define table headers
    $headers = [
        'Sr. No.',
        'Client Name',
        'CRR No.',
        'Net Weight (TON)',
        'Coil Width (mm)',
        'FG Weight (TON)',
        'Balance Coil Weight (TON)',
        'Balance Weight (TON)',
        'Declared Scrap Weight (TON)',
        'Dispatched Scrap Weight (TON)',
        'Dispatched FG Weight (TON)',
        'Dispatched Coil Weight (TON)',
    ];
    $sheet->fromArray($headers, null, 'A8');
    $sheet->getStyle('A8:L8')->applyFromArray([
        'font' => ['bold' => true],
        'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
        'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
        'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFCCCCCC']],
    ]);

    // Aggregate data by CRR No.
    $crrData = [];
    $latestPlanIds = [];
    $processedPlans = []; // Track processed plan IDs to avoid double-counting

    foreach ($plans as $plan) {
        $crrNo = $plan->coil->crr_no ?? 'N/A';
        $planId = $plan->id;

        // Skip if plan already processed for this CRR No. (use latest plan)
        if (isset($processedPlans[$crrNo]) && $planId !== $latestPlanIds[$crrNo]) {
            continue;
        }

        if (!isset($latestPlanIds[$crrNo])) {
            $latestPlanIds[$crrNo] = $planId;
            $processedPlans[$crrNo] = true;
        }

        if (!isset($crrData[$crrNo])) {
            $crrData[$crrNo] = [
                'client_name' => $plan->client->client_name ?? 'N/A',
                'client_id' => $plan->client->client_id ?? null,
                'coil_id' => $plan->coil->coil_id ?? null,
                'net_weight' => $plan->coil->net_weight ?? 0,
                'coil_width' => $plan->coil->width ? number_format($plan->coil->width, 0) : 'N/A',
                'fg_weight' => 0,
                'dispatched_fg_weight' => 0,
                'dispatched_coil_weight' => 0,
                'balance_weight' => 0,
                'balance_coil_weight' => 0,
                'declared_scrap_weight' => 0,
                'dispatched_scrap_weight' => 0,
                'plan_ids' => [], // Track plan IDs for debugging
            ];
        }

        $crrData[$crrNo]['plan_ids'][] = $planId;

        // FG Weight Logic
        $fgWeight = 0;
        $hasDependentCtl = false;

        foreach ($plan->processes as $process) {
            if ($process->process_type === 'ctl') {
                $dependentCtlCuts = collect($process->ctlCuts)->whereNotNull('crs_id');
                if ($dependentCtlCuts->isNotEmpty()) {
                    $hasDependentCtl = true;
                    $fgWeight += $dependentCtlCuts->sum('weight') ?? 0;
                }
            }
        }

        if (!$hasDependentCtl) {
            foreach ($plan->processes as $process) {
                if ($process->process_type === 'crs') {
                    $fgWeight += collect($process->crsCuts)->sum('weight') ?? 0;
                } elseif ($process->process_type === 'ctl') {
                    $independentCtlCuts = collect($process->ctlCuts)->whereNull('crs_id');
                    $fgWeight += $independentCtlCuts->sum('weight') ?? 0;
                }
            }
        }

        $crrData[$crrNo]['fg_weight'] += $fgWeight;

        // Dispatched FG Weight (CRS/CTL only)
        $dispatchedFgWeight = Dispatch::where('plan_id', $planId)
            ->where('dispatch_option', 'dispatch')
            ->whereIn('type', ['crs', 'ctl'])
            ->sum('dispatched_wt');
        $crrData[$crrNo]['dispatched_fg_weight'] += $dispatchedFgWeight ?? 0;

        // Dispatched Coil Weight
        $dispatchedCoilWeight = Dispatch::where('plan_id', $planId)
            ->where('dispatch_option', 'dispatch')
            ->where('type', 'coil')
            ->sum('dispatched_wt');
        $crrData[$crrNo]['dispatched_coil_weight'] += $dispatchedCoilWeight ?? 0;

        // Balance Weight
        $crsBalWeight = $plan->crs_bal_weight ?? 0;
        $ctlBalWeight = $plan->ctl_bal_weight ?? 0;
        $crrData[$crrNo]['balance_weight'] += $crsBalWeight + $ctlBalWeight;

        // Balance Coil Weight (use coils.balance_coil for the latest plan)
        if ($planId === $latestPlanIds[$crrNo]) {
            $crrData[$crrNo]['balance_coil_weight'] = $plan->coil->balance_coil ?? 0;
        }

        // Declared Scrap Weight
        $declaredScrapWeight = $plan->scraps()->sum('scrap_weight');
        $crrData[$crrNo]['declared_scrap_weight'] += $declaredScrapWeight ?? 0;

        // Dispatched Scrap Weight
        $dispatchedScrapWeight = $plan->scraps->reduce(function ($carry, $scrap) {
            return $carry + $scrap->scrapDetails->sum('actual_dispatch_weight');
        }, 0);
        $crrData[$crrNo]['dispatched_scrap_weight'] += $dispatchedScrapWeight ?? 0;

        // Detailed logging for each plan
        Log::debug('Plan weights for CRR: ' . $crrNo, [
            'plan_id' => $planId,
            'fg_weight' => $fgWeight,
            'dispatched_fg_weight' => $dispatchedFgWeight,
            'dispatched_coil_weight' => $dispatchedCoilWeight,
            'balance_weight' => $crsBalWeight + $ctlBalWeight,
            'balance_coil_weight' => $crrData[$crrNo]['balance_coil_weight'],
            'declared_scrap_weight' => $declaredScrapWeight,
            'dispatched_scrap_weight' => $dispatchedScrapWeight,
        ]);

        // Validate the equation
        $remainingFgWeight = max(0, $crrData[$crrNo]['fg_weight'] - $crrData[$crrNo]['dispatched_fg_weight']);
        $total = $remainingFgWeight +
                 $crrData[$crrNo]['balance_coil_weight'] +
                 $crrData[$crrNo]['balance_weight'] +
                 $crrData[$crrNo]['declared_scrap_weight'] +
                 $crrData[$crrNo]['dispatched_fg_weight'] +
                 $crrData[$crrNo]['dispatched_coil_weight'];

        if (abs($total - $crrData[$crrNo]['net_weight']) > 0.001) {
            Log::warning('Equation validation failed for CRR: ' . $crrNo, [
                'plan_ids' => $crrData[$crrNo]['plan_ids'],
                'net_weight' => $crrData[$crrNo]['net_weight'],
                'remaining_fg_weight' => $remainingFgWeight,
                'fg_weight' => $crrData[$crrNo]['fg_weight'],
                'dispatched_fg_weight' => $crrData[$crrNo]['dispatched_fg_weight'],
                'balance_coil_weight' => $crrData[$crrNo]['balance_coil_weight'],
                'balance_weight' => $crrData[$crrNo]['balance_weight'],
                'declared_scrap_weight' => $crrData[$crrNo]['declared_scrap_weight'],
                'dispatched_coil_weight' => $crrData[$crrNo]['dispatched_coil_weight'],
                'total' => $total,
                'difference' => $total - $crrData[$crrNo]['net_weight'],
            ]);
        }
    }

    // Prepare data for Excel
    $data = [];
    $srNo = 1;
    foreach ($crrData as $crrNo => $info) {
        $remainingFgWeight = max(0, $info['fg_weight'] - $info['dispatched_fg_weight']);
        $data[] = [
            (string) $srNo++,
            $info['client_name'],
            $crrNo,
            number_format($info['net_weight'], 3),
            $info['coil_width'],
            number_format($remainingFgWeight, 3),
            number_format($info['balance_coil_weight'], 3),
            number_format($info['balance_weight'], 3),
            number_format($info['declared_scrap_weight'], 3),
            number_format($info['dispatched_scrap_weight'], 3),
            number_format($info['dispatched_fg_weight'], 3),
            number_format($info['dispatched_coil_weight'], 3),
        ];
    }

    // Write data to spreadsheet
    if (!empty($data)) {
        $sheet->fromArray($data, null, 'A9');
        $sheet->getStyle("A9:L" . (8 + count($data)))->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
        ]);
    }

    // Add footer
    $footerRow = 9 + count($data);
    $sheet->setCellValue("A{$footerRow}", 'PREPARED BY');
    $sheet->setCellValue("G{$footerRow}", 'CHECKED BY');
    $sheet->mergeCells("A{$footerRow}:F{$footerRow}");
    $sheet->mergeCells("G{$footerRow}:L{$footerRow}");

    // Set column widths
    foreach (['A' => 10, 'B' => 20, 'C' => 15, 'D' => 15, 'E' => 15, 'F' => 15, 'G' => 15, 'H' => 15, 'I' => 15, 'J' => 15, 'K' => 15, 'L' => 15] as $col => $width) {
        $sheet->getColumnDimension($col)->setWidth($width);
    }

    // Apply styles
    $sheet->getStyle('A1:A6')->applyFromArray([
        'font' => ['bold' => true, 'size' => 12],
        'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    ]);
    $sheet->getStyle('K3:K4')->applyFromArray([
        'font' => ['bold' => true],
        'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT],
    ]);

    // Log export details
    Log::info('Summary Excel Export', [
        'total_plans' => $plans->count(),
        'total_rows' => count($data),
        'timestamp' => now()->format('Y-m-d H:i:s') . ' IST',
    ]);

    // Generate and stream the Excel file
    $fileName = 'Plan_Summary_' . now()->format('Ymd_His') . '.xlsx';
    return new \Symfony\Component\HttpFoundation\StreamedResponse(function () use ($spreadsheet) {
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
    }, 200, [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'Content-Disposition' => "attachment; filename={$fileName}",
        'Cache-Control' => 'max-age=0',
        'Pragma' => 'public',
    ]);
}



}