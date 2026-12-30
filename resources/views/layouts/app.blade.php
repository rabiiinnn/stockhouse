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
        <div class="mx-auto flex max-w-5xl flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="font-semibold tracking-tight">Stockroom</a>
            @auth
                <div class="flex flex-col gap-3 text-sm text-slate-600 sm:items-end">
                    <nav aria-label="Main navigation" class="flex flex-wrap items-center gap-x-4 gap-y-2">
                        @can('viewAny', App\Models\Product::class)<a class="hover:text-slate-900" href="{{ route('products.index') }}">Products</a><a class="hover:text-slate-900" href="{{ route('categories.index') }}">Categories</a>@endcan
                        @can('viewAny', App\Models\Customer::class)<a class="hover:text-slate-900" href="{{ route('customers.index') }}">Customers</a>@endcan
                        @can('viewAny', App\Models\Sale::class)@if(Route::has('sales.index'))<a class="hover:text-slate-900" href="{{ route('sales.index') }}">Sales</a>@endif @endcan
                        @if(Route::has('reports.sales') && auth()->user()->hasRole(App\Enums\UserRole::Admin, App\Enums\UserRole::Manager))<a class="hover:text-slate-900" href="{{ route('reports.sales') }}">Reports</a>@endif
                    </nav>
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-2 text-xs text-slate-500">
                        <span>{{ auth()->user()->company->name }} · {{ auth()->user()->role->value }}</span>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button class="font-medium text-slate-900 underline-offset-2 hover:underline">Log out</button></form>
                    </div>
                </div>
            @endauth
        </div>
    </header>
    <main class="mx-auto max-w-5xl px-5 py-10">@yield('content')</main>
</body>
</html>
