@extends('layouts.app', ['title' => 'Create company'])

@section('content')
<div class="mx-auto max-w-md rounded-xl border border-slate-200 bg-white p-7 shadow-sm">
    <h1 class="text-2xl font-semibold">Create your workspace</h1>
    <p class="mt-2 text-sm text-slate-600">Your account will be the company administrator.</p>
    <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-4">
        @csrf
        @foreach (['company_name' => 'Company name', 'name' => 'Your name', 'email' => 'Email address'] as $field => $label)
            <label class="block text-sm font-medium">{{ $label }}
                <input name="{{ $field }}" value="{{ old($field) }}" required @if ($field === 'email') type="email" @else type="text" @endif class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 font-normal">
                @error($field)<span class="mt-1 block text-sm text-red-600">{{ $message }}</span>@enderror
            </label>
        @endforeach
        <label class="block text-sm font-medium">Password
            <input name="password" type="password" required class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 font-normal">
            @error('password')<span class="mt-1 block text-sm text-red-600">{{ $message }}</span>@enderror
        </label>
        <label class="block text-sm font-medium">Confirm password
            <input name="password_confirmation" type="password" required class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 font-normal">
        </label>
        <button class="w-full rounded-md bg-slate-900 px-4 py-2.5 font-medium text-white">Create company</button>
    </form>
    <p class="mt-5 text-sm text-slate-600">Already registered? <a class="font-medium text-slate-900 underline" href="{{ route('login') }}">Log in</a></p>
</div>
@endsection
