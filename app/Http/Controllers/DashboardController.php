<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();
        $todaySales = Sale::query()->whereDate('sold_at', today());
        $canSeeStock = $user->hasRole(UserRole::Admin, UserRole::Manager);

        return view('dashboard', [
            'todaySaleCount' => (clone $todaySales)->count(),
            'todayTotalMinor' => (clone $todaySales)->sum('total_minor'),
            'lowStockProducts' => $canSeeStock
                ? Product::query()->whereColumn('stock_quantity', '<=', 'low_stock_level')->orderBy('stock_quantity')->limit(10)->get()
                : collect(),
            'canSeeStock' => $canSeeStock,
        ]);
    }
}
