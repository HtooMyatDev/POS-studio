@extends('admin.layouts.master')

@section('title', 'Categories')
@section('page_title', 'Categories')

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Create Form --}}
        <div class="lg:col-span-4">
            <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200/80">
                <h2 class="text-base font-bold text-slate-900">New Category</h2>
                <p class="mt-1 text-xs text-slate-500">Group products to make browsing easier for customers.</p>

                <form action="{{ route('createCategory') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="categoryName" class="mb-1.5 block text-sm font-medium text-slate-700">Category name</label>
                        <input id="categoryName" type="text" name="categoryName" value="{{ old('categoryName') }}"
                            placeholder="e.g. Beverages, Electronics"
                            class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('categoryName') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                        @error('categoryName')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="inline-flex w-full cursor-pointer items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                        Create Category
                    </button>
                </form>
            </div>
        </div>

        {{-- List --}}
        <div class="lg:col-span-8">
            <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-slate-200/80">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <h2 class="text-base font-bold text-slate-900">All Categories</h2>
                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">{{ $categories->total() }} total</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50/80 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                            <tr>
                                <th class="px-6 py-3">ID</th>
                                <th class="px-6 py-3">Name</th>
                                <th class="px-6 py-3">Products</th>
                                <th class="px-6 py-3">Created</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($categories as $item)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="px-6 py-3.5 font-medium text-slate-400">#{{ $item->id }}</td>
                                    <td class="px-6 py-3.5 font-semibold text-slate-900">{{ $item->name }}</td>
                                    <td class="px-6 py-3.5 text-slate-600">{{ $item->products_count ?? 0 }}</td>
                                    <td class="px-6 py-3.5 text-slate-500">{{ $item->created_at?->format('M j, Y') }}</td>
                                    <td class="px-6 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('updateCategoryPage', $item->id) }}"
                                                class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200 transition hover:bg-emerald-50">
                                                Edit
                                            </a>
                                            <a href="{{ route('deleteCategory', $item->id) }}"
                                                data-pos-confirm="Delete category '{{ $item->name }}'? Products in this category will become uncategorized."
                                                data-pos-confirm-title="Delete Category?"
                                                data-pos-confirm-label="Delete"
                                                class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-red-700 ring-1 ring-red-200 transition hover:bg-red-50">
                                                Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="mx-auto mb-2.5 flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                                        </div>
                                        <p class="text-sm font-semibold text-slate-700">No categories yet</p>
                                        <p class="mt-0.5 text-xs text-slate-400">Create one using the form on the left to get started.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($categories->hasPages())
                    <div class="border-t border-slate-100 px-6 py-4">
                        {{ $categories->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
