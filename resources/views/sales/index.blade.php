@extends('layouts.app', ['title' => 'Sales'])

@section('content')
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <p class="text-sm text-slate-500">Billing</p>
        <h1 class="mt-1 text-3xl font-semibold">Sales</h1>
        <p class="mt-2 text-sm text-slate-600">Review invoices or record a new sale.</p>
    </div>
    <a href="{{ route('sales.create') }}" class="inline-flex items-center justify-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">New sale</a>
</div>

@if (session('status'))
    <p class="mt-4 rounded-md border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800" role="status">{{ session('status') }}</p>
@endif

<div class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[44rem] text-left text-sm">
            <caption class="sr-only">Sales invoices and totals</caption>
            <thead class="bg-slate-100 text-slate-600">
                <tr>
                    <th scope="col" class="p-3 font-medium">Invoice</th>
                    <th scope="col" class="p-3 font-medium">Date</th>
                    <th scope="col" class="p-3 font-medium">Customer</th>
                    <th scope="col" class="p-3 text-right font-medium">Items</th>
                    <th scope="col" class="p-3 text-right font-medium">Total (minor units)</th>
                    <th scope="col" class="p-3 text-right font-medium"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sales as $sale)
                    <tr class="border-t border-slate-100 hover:bg-slate-50">
                        <td class="p-3 font-medium text-slate-900">{{ $sale->invoice_number }}</td>
                        <td class="p-3 whitespace-nowrap text-slate-600">{{ $sale->sold_at->format('Y-m-d H:i') }}</td>
                        <td class="p-3">{{ $sale->customer?->name ?? 'Walk-in' }}</td>
                        <td class="p-3 text-right tabular-nums">{{ $sale->items_count }}</td>
                        <td class="p-3 text-right tabular-nums">{{ number_format($sale->total_minor) }}</td>
                        <td class="p-3 text-right whitespace-nowrap"><a class="underline underline-offset-2" href="{{ route('sales.show', $sale) }}">View invoice</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center">
                            <p class="font-medium text-slate-900">No sales recorded yet</p>
                            <p class="mt-1 text-sm text-slate-600">Create a sale to make an invoice and update stock.</p>
                            <a href="{{ route('sales.create') }}" class="mt-4 inline-flex rounded-md border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">Create your first sale</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $sales->links() }}</div>
@endsection
