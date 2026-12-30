@extends('layouts.app', ['title' => 'Sales report'])

@section('content')
<div>
    <p class="text-sm text-slate-500">Analytics</p>
    <h1 class="mt-1 text-3xl font-semibold">Sales report</h1>
    <p class="mt-2 text-sm text-slate-600">Review sales totals for a date range.</p>
</div>
<form method="GET" action="{{ route('reports.sales') }}" class="mt-6 flex flex-col gap-4 rounded-lg border border-slate-200 bg-white p-4 sm:flex-row sm:flex-wrap sm:items-end">
    <label class="text-sm font-medium">From
        <input type="date" name="start_date" value="{{ request('start_date', $startDate->format('Y-m-d')) }}" class="mt-1 block w-full rounded border border-slate-300 px-3 py-2 sm:w-auto">
    </label>
    <label class="text-sm font-medium">To
        <input type="date" name="end_date" value="{{ request('end_date', $endDate->format('Y-m-d')) }}" class="mt-1 block w-full rounded border border-slate-300 px-3 py-2 sm:w-auto">
    </label>
    <button class="rounded bg-slate-900 px-4 py-2 text-white hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">Apply dates</button>
</form>
@if ($errors->any())
    <p class="mt-3 text-sm text-red-700" role="alert">{{ $errors->first() }}</p>
@endif
<div class="mt-6 grid gap-4 sm:grid-cols-2">
    <div class="rounded-lg border border-slate-200 bg-white p-5">
        <p class="text-sm text-slate-500">Sales</p>
        <p class="mt-2 text-3xl font-semibold tabular-nums">{{ number_format($saleCount) }}</p>
    </div>
    <div class="rounded-lg border border-slate-200 bg-white p-5">
        <p class="text-sm text-slate-500">Total (minor currency units)</p>
        <p class="mt-2 text-3xl font-semibold tabular-nums">{{ number_format($totalMinor) }}</p>
    </div>
</div>
<h2 class="mt-8 text-xl font-semibold">Daily totals</h2>
<div class="mt-4 overflow-hidden rounded-lg border border-slate-200 bg-white">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[32rem] text-left text-sm">
            <caption class="sr-only">Sales totals by day in the selected range</caption>
            <thead class="bg-slate-100 text-slate-600">
                <tr>
                    <th scope="col" class="p-3 font-medium">Date</th>
                    <th scope="col" class="p-3 text-right font-medium">Sales count</th>
                    <th scope="col" class="p-3 text-right font-medium">Total (minor units)</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dailyTotals as $row)
                    <tr class="border-t border-slate-100 hover:bg-slate-50">
                        <td class="p-3">{{ $row->report_date }}</td>
                        <td class="p-3 text-right tabular-nums">{{ number_format($row->sales_count) }}</td>
                        <td class="p-3 text-right tabular-nums">{{ number_format($row->total_minor) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="p-6 text-center text-slate-500">No sales in this date range.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
