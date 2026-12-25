@extends('layouts.app', ['title' => $customer->exists ? 'Edit customer' : 'New customer'])

@section('content')
<div class="mx-auto max-w-xl rounded-xl border border-slate-200 bg-white p-7"><h1 class="text-2xl font-semibold">{{ $customer->exists ? 'Edit customer' : 'New customer' }}</h1>
<form method="POST" action="{{ $customer->exists ? route('customers.update', $customer) : route('customers.store') }}" class="mt-6 space-y-4">@csrf @if($customer->exists)@method('PUT')@endif
<label class="block text-sm font-medium">Name<input name="name" value="{{ old('name', $customer->name) }}" required maxlength="160" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">@error('name')<span class="text-red-600">{{ $message }}</span>@enderror</label>
<label class="block text-sm font-medium">Email<input type="email" name="email" value="{{ old('email', $customer->email) }}" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">@error('email')<span class="text-red-600">{{ $message }}</span>@enderror</label>
<label class="block text-sm font-medium">Phone<input name="phone" value="{{ old('phone', $customer->phone) }}" maxlength="40" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">@error('phone')<span class="text-red-600">{{ $message }}</span>@enderror</label>
<label class="block text-sm font-medium">Address<textarea name="address" rows="3" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">{{ old('address', $customer->address) }}</textarea>@error('address')<span class="text-red-600">{{ $message }}</span>@enderror</label>
<div class="flex gap-3"><button class="rounded bg-slate-900 px-4 py-2 text-white">Save customer</button><a class="px-4 py-2 underline" href="{{ route('customers.index') }}">Cancel</a></div></form></div>
@endsection
