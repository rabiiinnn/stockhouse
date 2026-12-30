@extends('layouts.app', ['title' => 'Stock history'])

@section('content')
<div class="flex items-start justify-between"><div><p class="text-sm text-slate-500">{{ $product->sku }}</p><h1 class="mt-1 text-3xl font-semibold">{{ $product->name }}</h1><p class="mt-2 text-slate-600">Current stock: <strong>{{ $product->stock_quantity }}</strong></p></div><a class="underline" href="{{ route('products.index') }}">Back to products</a></div>
@if(session('status'))<p class="mt-4 rounded bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('status') }}</p>@endif
<div class="mt-6 rounded-lg border border-slate-200 bg-white p-5">
    <h2 class="font-semibold">Add stock or adjust count</h2>
    <p class="mt-1 text-sm text-slate-600">Stock in adds units. Adjustments can add or remove units.</p>
    <form method="POST" action="{{ route('products.stock.store', $product) }}" class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @csrf
        <label class="text-sm font-medium">Movement
            <select name="type" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
                <option value="stock_in" @selected(old('type') === 'stock_in')>Stock in</option>
                <option value="adjustment" @selected(old('type') === 'adjustment')>Adjustment</option>
            </select>
            @error('type')<span class="mt-1 block text-sm font-normal text-red-600">{{ $message }}</span>@enderror
        </label>
        <label class="text-sm font-medium">Quantity change
            <input type="number" name="quantity_change" value="{{ old('quantity_change') }}" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
            <span class="mt-1 block text-xs font-normal text-slate-500">For an adjustment, use a negative number to remove stock.</span>
            @error('quantity_change')<span class="mt-1 block text-sm font-normal text-red-600">{{ $message }}</span>@enderror
        </label>
        <label class="text-sm font-medium">Note
            <input name="note" value="{{ old('note') }}" maxlength="255" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
            @error('note')<span class="mt-1 block text-sm font-normal text-red-600">{{ $message }}</span>@enderror
        </label>
        <div class="flex items-end"><button class="w-full rounded bg-slate-900 px-4 py-2 text-white hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 sm:w-auto">Save movement</button></div>
    </form>
</div>

<h2 class="mt-8 text-xl font-semibold">Movement history</h2>
<div class="mt-4 overflow-hidden rounded-lg border border-slate-200 bg-white">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[42rem] text-left text-sm">
            <caption class="sr-only">Stock movement history for {{ $product->name }}</caption>
            <thead class="bg-slate-100 text-slate-600">
                <tr>
                    <th scope="col" class="p-3 font-medium">When</th>
                    <th scope="col" class="p-3 font-medium">Type</th>
                    <th scope="col" class="p-3 text-right font-medium">Change</th>
                    <th scope="col" class="p-3 text-right font-medium">Stock after</th>
                    <th scope="col" class="p-3 font-medium">User</th>
                    <th scope="col" class="p-3 font-medium">Note</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($movements as $movement)
                    <tr class="border-t border-slate-100 hover:bg-slate-50">
                        <td class="p-3 whitespace-nowrap">{{ $movement->created_at->format('Y-m-d H:i') }}</td>
                        <td class="p-3">{{ str_replace('_', ' ', ucfirst($movement->type)) }}</td>
                        <td class="p-3 text-right font-medium tabular-nums {{ $movement->quantity_change < 0 ? 'text-red-700' : 'text-emerald-700' }}">{{ $movement->quantity_change > 0 ? '+' : '' }}{{ $movement->quantity_change }}</td>
                        <td class="p-3 text-right tabular-nums">{{ $movement->stock_after }}</td>
                        <td class="p-3">{{ $movement->user->name }}</td>
                        <td class="p-3">{{ $movement->note ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-6 text-center text-slate-500">No movements yet. The first stock change will appear here.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $movements->links() }}</div>
@endsection
