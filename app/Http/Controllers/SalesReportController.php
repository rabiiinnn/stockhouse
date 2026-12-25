<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalesReportRequest;
use App\Models\Sale;
use Carbon\CarbonImmutable;
use Illuminate\View\View;

class SalesReportController extends Controller
{
    public function __invoke(SalesReportRequest $request): View
    {
        $filters = $request->validated();
        $startDate = isset($filters['start_date'])
            ? CarbonImmutable::parse($filters['start_date'])->startOfDay()
            : now()->startOfMonth()->startOfDay();
        $endDate = isset($filters['end_date'])
            ? CarbonImmutable::parse($filters['end_date'])->endOfDay()
            : now()->endOfDay();

        $sales = Sale::query()->whereBetween('sold_at', [$startDate, $endDate]);
        $dailyTotals = (clone $sales)
            ->selectRaw('DATE(sold_at) as report_date, COUNT(*) as sales_count, SUM(total_minor) as total_minor')
            ->groupByRaw('DATE(sold_at)')
            ->orderByDesc('report_date')
            ->get();

        return view('reports.sales', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'saleCount' => (clone $sales)->count(),
            'totalMinor' => (clone $sales)->sum('total_minor'),
            'dailyTotals' => $dailyTotals,
        ]);
    }
}
