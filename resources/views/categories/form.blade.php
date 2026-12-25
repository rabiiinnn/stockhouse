@extends('layouts.app', ['title' => $category->exists ? 'Edit category' : 'New category'])

@section('content')
<div class="mx-auto max-w-xl rounded-xl border border-slate-200 bg-white p-7"><h1 class="text-2xl font-semibold">{{ $category->exists ? 'Edit category' : 'New category' }}</h1>
<form method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}" class="mt-6 space-y-4">@csrf @if($category->exists)@method('PUT')@endif
<label class="block text-sm font-medium">Name<input name="name" value="{{ old('name', $category->name) }}" required maxlength="120" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">@error('name')<span class="text-red-600">{{ $message }}</span>@enderror</label>
<div class="flex gap-3"><button class="rounded bg-slate-900 px-4 py-2 text-white">Save category</button><a class="px-4 py-2 underline" href="{{ route('categories.index') }}">Cancel</a></div></form></div>
@endsection
