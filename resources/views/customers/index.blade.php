@extends('layouts.app', ['title' => 'Customers'])

@section('content')
<div class="flex items-center justify-between"><div><p class="text-sm text-slate-500">Contacts</p><h1 class="mt-1 text-3xl font-semibold">Customers</h1></div><a href="{{ route('customers.create') }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white">New customer</a></div>
@if (session('status'))<p class="mt-4 rounded bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('status') }}</p>@endif
<div class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white"><table class="w-full text-left text-sm"><thead class="bg-slate-100 text-slate-600"><tr><th class="p-3">Name</th><th class="p-3">Email</th><th class="p-3">Phone</th><th class="p-3">Sales</th><th class="p-3"></th></tr></thead><tbody>
@forelse ($customers as $customer)<tr class="border-t border-slate-100"><td class="p-3 font-medium">{{ $customer->name }}</td><td class="p-3">{{ $customer->email ?? '—' }}</td><td class="p-3">{{ $customer->phone ?? '—' }}</td><td class="p-3">{{ $customer->sales_count }}</td><td class="p-3 text-right"><a class="underline" href="{{ route('customers.edit', $customer) }}">Edit</a>@if($customer->sales_count === 0)<form class="ml-3 inline" method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Delete this customer?')">@csrf @method('DELETE')<button type="submit" class="text-red-700 underline">Delete</button></form>@else<span class="ml-3 text-xs text-slate-500">Linked to sales</span>@endif</td></tr>@empty<tr><td class="p-5 text-slate-500" colspan="5">No customers yet.</td></tr>@endforelse
</tbody></table></div><div class="mt-4">{{ $customers->links() }}</div>
@endsection
