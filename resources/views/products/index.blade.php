@extends('layouts.app', ['title' => 'Products'])

@section('content')
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <p class="text-sm text-slate-500">Inventory</p>
        <h1 class="mt-1 text-3xl font-semibold">Products</h1>
        <p class="mt-2 text-sm text-slate-600">Manage your catalog, prices, and stock levels.</p>
    </div>
    <a href="{{ route('products.create') }}" class="inline-flex items-center justify-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">New product</a>
</div>

@if (session('status'))
    <p class="mt-4 rounded-md border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800" role="status">{{ session('status') }}</p>
@endif

<div class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[42rem] text-left text-sm">
            <caption class="sr-only">Products, prices, stock levels, and available actions</caption>
            <thead class="bg-slate-100 text-slate-600">
                <tr>
                    <th scope="col" class="p-3 font-medium">Product</th>
                    <th scope="col" class="p-3 font-medium">SKU</th>
                    <th scope="col" class="p-3 font-medium">Category</th>
                    <th scope="col" class="p-3 text-right font-medium">Price (minor units)</th>
                    <th scope="col" class="p-3 font-medium">Stock</th>
                    <th scope="col" class="p-3 text-right font-medium"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr class="border-t border-slate-100 hover:bg-slate-50">
                        <td class="p-3 font-medium text-slate-900">{{ $product->name }}</td>
                        <td class="p-3 text-slate-600">{{ $product->sku }}</td>
                        <td class="p-3 text-slate-600">{{ $product->category?->name ?? '—' }}</td>
                        <td class="p-3 text-right tabular-nums">{{ number_format($product->price_minor) }}</td>
                        <td class="p-3 tabular-nums">
                            {{ $product->stock_quantity }}
                            @if ($product->stock_quantity <= $product->low_stock_level)
                                <span class="ml-1 inline-flex rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">Low stock</span>
                            @endif
                        </td>
                        <td class="p-3 text-right whitespace-nowrap">
                            <a class="underline underline-offset-2" href="{{ route('products.stock.index', $product) }}">Stock</a>
                            <a class="ml-3 underline underline-offset-2" href="{{ route('products.edit', $product) }}">Edit</a>
                            <form class="ml-3 inline" method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-700 underline underline-offset-2" aria-label="Delete {{ $product->name }}">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="p-8 text-center" colspan="6">
                            <p class="font-medium text-slate-900">Your product catalog is empty</p>
                            <p class="mt-1 text-sm text-slate-600">Add a product to start tracking its price and stock.</p>
                            <a href="{{ route('products.create') }}" class="mt-4 inline-flex rounded-md border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">Add your first product</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $products->links() }}</div>
@endsection
