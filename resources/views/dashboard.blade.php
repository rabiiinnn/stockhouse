@extends('layouts.app', ['title' => 'Dashboard'])

@section('content')
<p class="text-sm font-medium text-slate-500">{{ auth()->user()->company->name }}</p>
<h1 class="mt-1 text-3xl font-semibold tracking-tight">Dashboard</h1>
<p class="mt-3 text-slate-600">A quick look at your company activity.</p>
<div class="mt-6 grid gap-4 sm:grid-cols-2">
    <div class="rounded-lg border border-slate-200 bg-white p-5">
        <p class="text-sm text-slate-500">Sales today</p>
        <p class="mt-2 text-3xl font-semibold tabular-nums">{{ number_format($todaySaleCount) }}</p>
    </div>
    <div class="rounded-lg border border-slate-200 bg-white p-5">
        <p class="text-sm text-slate-500">Total today (minor currency units)</p>
        <p class="mt-2 text-3xl font-semibold tabular-nums">{{ number_format($todayTotalMinor) }}</p>
    </div>
</div>
<div class="mt-8 grid gap-4 sm:grid-cols-3">
    @can('viewAny', App\Models\Product::class)<a href="{{ route('products.index') }}" class="rounded-lg border border-slate-200 bg-white p-5 hover:border-slate-400"><h2 class="font-medium">Products</h2><p class="mt-2 text-sm text-slate-500">Manage your catalog and stock levels.</p></a>@endcan
    @can('viewAny', App\Models\Customer::class)<a href="{{ route('customers.index') }}" class="rounded-lg border border-slate-200 bg-white p-5 hover:border-slate-400"><h2 class="font-medium">Customers</h2><p class="mt-2 text-sm text-slate-500">Manage your customer contacts.</p></a>@endcan
    @can('viewAny', App\Models\Sale::class)<a href="{{ route('sales.index') }}" class="rounded-lg border border-slate-200 bg-white p-5 hover:border-slate-400"><h2 class="font-medium">Sales</h2><p class="mt-2 text-sm text-slate-500">Create sales and view invoices.</p></a>@endcan
    @if ($canSeeStock)<a href="{{ route('reports.sales') }}" class="rounded-lg border border-slate-200 bg-white p-5 hover:border-slate-400"><h2 class="font-medium">Sales report</h2><p class="mt-2 text-sm text-slate-500">Review sales totals over a date range.</p></a>@endif
</div>
@if ($canSeeStock)
    <section class="mt-8">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold">Low stock</h2>
            <a class="text-sm underline underline-offset-2" href="{{ route('products.index') }}">View products</a>
        </div>
        <div class="mt-3 rounded-lg border border-slate-200 bg-white">
            @forelse ($lowStockProducts as $product)
                <a href="{{ route('products.stock.index', $product) }}" class="flex flex-col gap-1 border-b border-slate-100 px-5 py-3 last:border-0 hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between">
                    <span class="font-medium">{{ $product->name }}</span>
                    <span class="text-sm text-amber-800">{{ $product->stock_quantity }} left · alert at {{ $product->low_stock_level }}</span>
                </a>
            @empty
                <p class="p-5 text-sm text-slate-500">No low-stock items.</p>
            @endforelse
        </div>
    </section>
@endif
@endsection
