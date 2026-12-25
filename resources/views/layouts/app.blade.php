<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Stockroom' }} · Stockroom</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-5 py-4">
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="font-semibold tracking-tight">Stockroom</a>
            @auth
                <div class="flex items-center gap-4 text-sm text-slate-600">
                    @can('viewAny', App\Models\Product::class)<a href="{{ route('products.index') }}">Products</a><a href="{{ route('categories.index') }}">Categories</a>@endcan
                    @can('viewAny', App\Models\Customer::class)<a href="{{ route('customers.index') }}">Customers</a>@endcan
                    @can('viewAny', App\Models\Sale::class)@if(Route::has('sales.index'))<a href="{{ route('sales.index') }}">Sales</a>@endif @endcan
                    @if(Route::has('reports.sales') && auth()->user()->hasRole(App\Enums\UserRole::Admin, App\Enums\UserRole::Manager))<a href="{{ route('reports.sales') }}">Reports</a>@endif
                    <span>{{ auth()->user()->company->name }} · {{ auth()->user()->role->value }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="font-medium text-slate-900">Log out</button></form>
                </div>
            @endauth
        </div>
    </header>
    <main class="mx-auto max-w-5xl px-5 py-10">@yield('content')</main>
</body>
</html>
