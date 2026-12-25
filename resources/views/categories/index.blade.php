@extends('layouts.app', ['title' => 'Categories'])

@section('content')
<div class="flex items-center justify-between"><div><p class="text-sm text-slate-500">Inventory setup</p><h1 class="mt-1 text-3xl font-semibold">Categories</h1></div><a href="{{ route('categories.create') }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white">New category</a></div>
@if (session('status'))<p class="mt-4 rounded bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('status') }}</p>@endif
<div class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white"><table class="w-full text-left text-sm"><thead class="bg-slate-100 text-slate-600"><tr><th class="p-3">Name</th><th class="p-3">Products</th><th class="p-3"></th></tr></thead><tbody>
@forelse ($categories as $category)<tr class="border-t border-slate-100"><td class="p-3 font-medium">{{ $category->name }}</td><td class="p-3">{{ $category->products_count }}</td><td class="p-3 text-right"><a class="underline" href="{{ route('categories.edit', $category) }}">Edit</a><form class="ml-3 inline" method="POST" action="{{ route('categories.destroy', $category) }}">@csrf @method('DELETE')<button class="text-red-700 underline">Delete</button></form></td></tr>@empty<tr><td class="p-5 text-slate-500" colspan="3">No categories yet.</td></tr>@endforelse
</tbody></table></div><div class="mt-4">{{ $categories->links() }}</div>
@endsection
