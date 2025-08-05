<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inward;
use App\Models\Dispatch;
use App\Models\Scrap;
use App\Models\UnderProductionCut;
use App\Models\Client;
use Carbon\Carbon;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display the dashboard with metrics.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Default date range: last 7 days
        $startDate = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->subDays(6)->startOfDay();
        $endDate = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now()->endOfDay();

        // Total Inwards
        $totalInwards = Inward::whereBetween('inward_date', [$startDate, $endDate])
            ->join('coils', 'inwards.inward_id', '=', 'coils.inward_id')
            ->count('coils.inward_id');
        $totalInwardWeight = Inward::whereBetween('inward_date', [$startDate, $endDate])
            ->join('coils', 'inwards.inward_id', '=', 'coils.inward_id')
            ->sum('coils.net_weight');
        $totalInwardsDisplay = "$totalInwards | " . number_format($totalInwardWeight, 3) . " TON";

        // Percentage change for inwards
        $prevStartDate = $startDate->copy()->subDays(7);
        $prevEndDate = $startDate->copy()->subDay();
        $prevInwardsCount = Inward::whereBetween('inward_date', [$prevStartDate, $prevEndDate])->count();
        $inwardsChange = $prevInwardsCount > 0
            ? number_format((($totalInwards - $prevInwardsCount) / $prevInwardsCount) * 100, 1) . '% from yesterday'
            : '+0% from yesterday';

        // Total Plans Under Production (grouped by plan_id)
        $plansUnderProduction = UnderProductionCut::whereBetween('under_production_cuts.created_at', [$startDate, $endDate])
            ->join('plans', 'plans.id', 'under_production_cuts.plan_id')
            ->where('plans.status', 'Under Production')
            ->groupBy('plan_id')
            ->selectRaw('SUM(weight) as total_weight')
            ->get()
            ->sum('total_weight');
        $plansUnderProductionDisplay = number_format($plansUnderProduction, 3) . ' TON';

        // Percentage change for plans under production
        $prevPlansUnderProduction = UnderProductionCut::whereBetween('under_production_cuts.created_at', [$prevStartDate, $prevEndDate])
            ->join('plans', 'plans.id', 'under_production_cuts.plan_id')
            ->where('plans.status', 'Under Production')
            ->groupBy('plan_id')
            ->groupBy('plan_id')
            ->selectRaw('SUM(weight) as total_weight')
            ->get()
            ->sum('total_weight');
        $plansChange = $prevPlansUnderProduction > 0
            ? number_format((($plansUnderProduction - $prevPlansUnderProduction) / $prevPlansUnderProduction) * 100, 1) . '% from yesterday'
            : '+0% from yesterday';

        // Finished Goods (grouped by plan_id)
        $finishedGoods = UnderProductionCut::whereBetween('under_production_cuts.created_at', [$startDate, $endDate])
            ->join('plans', 'plans.id', 'under_production_cuts.plan_id')
            ->where('status', 'Completed')
            ->groupBy('plan_id')
            ->selectRaw('SUM(prod_weight) as total_prod_weight')
            ->get()
            ->sum('total_prod_weight');
        $finishedGoodsDisplay = number_format($finishedGoods, 3) . ' TON';

        // Percentage change for finished goods
        $prevFinishedGoods = UnderProductionCut::whereBetween('under_production_cuts.created_at', [$prevStartDate, $prevEndDate])
            ->join('plans', 'plans.id', '=', 'under_production_cuts.plan_id')
            ->where('plans.status', 'Completed')
            ->groupBy('plan_id')
            ->selectRaw('SUM(prod_weight) as total_prod_weight')
            ->get()
            ->sum('total_prod_weight');
        $finishedGoodsChange = $prevFinishedGoods > 0
            ? number_format((($finishedGoods - $prevFinishedGoods) / $prevFinishedGoods) * 100, 1) . '% from yesterday'
            : '+0% from yesterday';

        // Dispatched Goods (grouped by plan_id, filtered by plans.status case-insensitive)
        $dispatchedGoods = Dispatch::join('plans', 'dispatches.plan_id', '=', 'plans.id')
            ->whereBetween('dispatches.created_at', [$startDate, $endDate])
            ->whereRaw('LOWER(plans.status) IN (?, ?)', ['partially_dispatched', 'dispatched'])
            ->groupBy('dispatches.plan_id')
            ->selectRaw('SUM(dispatches.gross_weight) as total_gross_weight')
            ->get();

        // Check if data exists
        if ($dispatchedGoods->isNotEmpty()) {
            $dispatchedGoodsTotal = $dispatchedGoods->sum('total_gross_weight');
            $dispatchedGoodsDisplay = number_format($dispatchedGoodsTotal, 3) . ' TON';
        } else {
            $dispatchedGoodsDisplay = 'No data available';
        }

        // Percentage change for dispatched goods
        $prevDispatchedGoods = Dispatch::leftJoin('plans', 'dispatches.plan_id', '=', 'plans.id')
            ->whereBetween('dispatches.created_at', [$prevStartDate, $prevEndDate])
            ->whereRaw('LOWER(plans.status) IN (?, ?)', ['partially_dispatched', 'dispatched'])
            ->groupBy('dispatches.plan_id')
            ->selectRaw('SUM(dispatches.gross_weight) as total_gross_weight')
            ->get();

        // Check if previous data exists
        if ($prevDispatchedGoods->isNotEmpty()) {
            $dispatchedGoodsTotal = $dispatchedGoods->sum('total_gross_weight');
            $prevDispatchedGoodsTotal = $prevDispatchedGoods->sum('total_gross_weight');
            $dispatchedGoodsChange = number_format((($dispatchedGoodsTotal - $prevDispatchedGoodsTotal) / $prevDispatchedGoodsTotal) * 100, 1) . '% from yesterday';
        } else {
            $dispatchedGoodsChange = '+0% from yesterday';
        }

        // Total Scrap
        $totalScrap = Scrap::whereBetween('scrap.created_at', [$startDate, $endDate])
            ->sum('scrap_weight');
        $totalScrapDisplay = number_format($totalScrap, 3) . ' TON';

        // Percentage change for total scrap
        $prevTotalScrap = Scrap::whereBetween('scrap.created_at', [$prevStartDate, $prevEndDate])
            ->sum('scrap_weight');
        $scrapChange = $prevTotalScrap > 0
            ? number_format((($totalScrap - $prevTotalScrap) / $prevTotalScrap) * 100, 1) . '% from yesterday'
            : '+0% from yesterday';

        // Total Scrap Dispatched
        $scrapDispatched = Scrap::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'dispatch')
            ->sum('scrap_weight');
        $scrapDispatchedDisplay = number_format($scrapDispatched, 3) . ' TON';

        // Percentage change for scrap dispatched
        $prevScrapDispatched = Scrap::whereBetween('created_at', [$prevStartDate, $prevEndDate])
            ->where('status', 'dispatch')
            ->sum('scrap_weight');
        $scrapDispatchedChange = $prevScrapDispatched > 0
            ? number_format((($scrapDispatched - $prevScrapDispatched) / $prevScrapDispatched) * 100, 1) . '% from yesterday'
            : '+0% from yesterday';

        // Inward and Dispatch Daily Ratio
        $inwardRatio = Inward::whereBetween('inward_date', [$startDate, $endDate])
            ->join('coils', 'inwards.inward_id', '=', 'coils.inward_id')
            ->count('coils.inward_id');
        $dispatchRatio = Dispatch::leftJoin('plans', 'dispatches.plan_id', '=', 'plans.id')
            ->whereBetween('dispatches.created_at', [$startDate, $endDate])
            ->whereRaw('LOWER(plans.status) IN (?, ?)', ['partially_dispatched', 'dispatched'])
            ->distinct('dispatches.plan_id')
            ->count('dispatches.plan_id');

        // Coil Ratios
        $coilInward = Inward::whereBetween('inward_date', [$startDate, $endDate])
            ->join('coils', 'inwards.inward_id', '=', 'coils.inward_id')
            ->count('coils.inward_id');
        $coilUnderProduction = UnderProductionCut::whereBetween('under_production_cuts.created_at', [$startDate, $endDate])
            ->distinct('plan_id')
            ->count('plan_id');
        $coilDispatch = Dispatch::leftJoin('plans', 'dispatches.plan_id', '=', 'plans.id')
            ->whereBetween('dispatches.created_at', [$startDate, $endDate])

            ->whereRaw('LOWER(plans.status) IN (?, ?)', ['partially_dispatched', 'dispatched'])
            ->distinct('dispatches.plan_id')
            ->count('dispatches.plan_id');
        $coilScrap = Scrap::whereBetween('scrap.created_at', [$startDate, $endDate])
            ->distinct('plan_id')
            ->count('plan_id');

        // Top 5 Clients
        $topClients = Client::select('clients.client_id', 'clients.client_name')
            ->join('inwards', 'clients.client_id', '=', 'inwards.client_id')
            ->whereBetween('inwards.inward_date', [$startDate, $endDate])
            ->groupBy('clients.client_id', 'clients.client_name')
            ->selectRaw('COUNT(inwards.inward_id) as inward_count')
            ->orderByDesc('inward_count')
            ->take(5)
            ->get()
            ->map(function ($client, $index) {
                return [
                    'name' => $client->client_name,
                    'percentage' => 70 - ($index * 5), // Example percentage calculation
                    'flag' => ['in', 'ca', 'gb', 'au', 'us'][$index], // Example flags
                    'color' => ['primary', 'danger', 'success', 'warning', 'info'][$index]
                ];
            })->toArray();

        return view('home2', compact(
            'totalInwardsDisplay',
            'inwardsChange',
            'plansUnderProductionDisplay',
            'plansChange',
            'finishedGoodsDisplay',
            'finishedGoodsChange',
            'dispatchedGoodsDisplay',
            'dispatchedGoodsChange',
            'totalScrapDisplay',
            'scrapChange',
            'scrapDispatchedDisplay',
            'scrapDispatchedChange',
            'inwardRatio',
            'dispatchRatio',
            'coilInward',
            'coilUnderProduction',
            'coilDispatch',
            'coilScrap',
            'topClients',
            'startDate',
            'endDate'
        ));
    }


    /**
     * Fetch chart data based on date range.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getChartData(Request $request)
    {
        $startDate = Carbon::parse($request->input('start_date'))->startOfDay();
        $endDate = Carbon::parse($request->input('end_date'))->endOfDay();

        $inwardsData = [];
        $dispatchedData = [];
        $labels = [];

        $currentDate = $startDate->copy();
        while ($currentDate <= $endDate) {
            $labels[] = $currentDate->format('D');
            $inwardsData[] = Inward::whereDate('inward_date', $currentDate)->count();
            $dispatchedData[] = Dispatch::leftJoin('plans', 'dispatches.plan_id', '=', 'plans.id')
                ->whereDate('dispatches.created_at', $currentDate)
                ->whereRaw('LOWER(plans.status) IN (?, ?)', ['partially_dispatched', 'dispatched'])
                ->distinct('dispatches.plan_id')
                ->count('dispatches.plan_id');
            $currentDate->addDay();
        }

        $response = [
            'labels' => $labels,
            'inwards' => $inwardsData,
            'dispatched' => $dispatchedData,
            'inwardRatio' => Inward::whereBetween('inward_date', [$startDate, $endDate])->count(),
            'dispatchRatio' => Dispatch::leftJoin('plans', 'dispatches.plan_id', '=', 'plans.id')
                ->whereBetween('dispatches.created_at', [$startDate, $endDate])
                ->whereRaw('LOWER(plans.status) IN (?, ?)', ['partially_dispatched', 'dispatched'])
                ->distinct('dispatches.plan_id')
                ->count('dispatches.plan_id'),
            'coilInward' => Inward::whereBetween('inward_date', [$startDate, $endDate])->count(),
            'coilUnderProduction' => UnderProductionCut::whereBetween('under_production_cuts.created_at', [$startDate, $endDate])
                ->distinct('plan_id')
                ->count('plan_id'),
            'coilDispatch' => Dispatch::leftJoin('plans', 'dispatches.plan_id', '=', 'plans.id')
                ->whereBetween('dispatches.created_at', [$startDate, $endDate])
                ->where('dispatches.type', 'coil')
                ->whereRaw('LOWER(plans.status) IN (?, ?)', ['partially_dispatched', 'dispatched'])
                ->distinct('dispatches.plan_id')
                ->count('dispatches.plan_id'),
            'coilScrap' => Scrap::whereBetween('scrap.created_at', [$startDate, $endDate])->count(),
        ];

        \Log::info('Chart Data Response', $response); // Log the response for debugging
        return response()->json($response);
    }
}