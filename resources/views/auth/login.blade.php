@extends('layouts.app', ['title' => 'Log in'])

@section('content')
<div class="mx-auto max-w-md rounded-xl border border-slate-200 bg-white p-7 shadow-sm">
    <h1 class="text-2xl font-semibold">Welcome back</h1>
    <p class="mt-2 text-sm text-slate-600">Log in to manage your company inventory.</p>
    <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-4">
        @csrf
        <label class="block text-sm font-medium">Email address
            <input name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 font-normal">
            @error('email')<span class="mt-1 block text-sm text-red-600">{{ $message }}</span>@enderror
        </label>
        <label class="block text-sm font-medium">Password
            <input name="password" type="password" required class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 font-normal">
        </label>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> Remember me</label>
        <button class="w-full rounded-md bg-slate-900 px-4 py-2.5 font-medium text-white">Log in</button>
    </form>
    <p class="mt-5 text-sm text-slate-600">New company? <a class="font-medium text-slate-900 underline" href="{{ route('register') }}">Register here</a></p>
</div>
@endsection
