@extends('admin.layouts.master')

@section('title', 'Products')
@section('page_title', 'Product Catalog')

@section('content')
    <div class="space-y-5">
        {{-- Toolbar --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('createProductPage') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Product
                </a>
                <a href="{{ route('productList') }}"
                    class="rounded-xl px-3.5 py-2 text-sm font-medium transition {{ request()->route('amt') === null ? 'bg-emerald-600 text-white' : 'bg-white text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50' }}">
                    All Products
                </a>
                <a href="{{ route('productList', 'amt') }}"
                    class="rounded-xl px-3.5 py-2 text-sm font-medium transition {{ request()->route('amt') !== null ? 'bg-red-600 text-white' : 'bg-white text-red-700 ring-1 ring-red-200 hover:bg-red-50' }}">
                    Low Stock (&le; 3)
                </a>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ count($data) }} shown</span>
            </div>

            <form action="{{ url()->current() }}" method="GET" class="flex items-center gap-2">
                <input type="text" name="searchKey" value="{{ request('searchKey') }}" placeholder="Search products..."
                    class="w-full rounded-xl border-0 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 ring-1 ring-slate-200 transition focus:ring-2 focus:ring-emerald-600 sm:w-64">
                <button type="submit" class="cursor-pointer rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Search
                </button>
            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-slate-200/80">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50/80 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th class="px-6 py-3.5">Product</th>
                            <th class="px-6 py-3.5">Category</th>
                            <th class="px-6 py-3.5">Price</th>
                            <th class="px-6 py-3.5">Stock</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($data as $item)
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-3.5">
                                        <img src="{{ \App\Support\Media::url($item->photo, 'products') }}" alt="{{ $item->name }}"
                                            class="h-12 w-12 shrink-0 rounded-xl object-cover ring-1 ring-slate-200">
                                        <span class="font-semibold text-slate-900">{{ $item->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5">
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">{{ $item->categoryName ?? 'Uncategorized' }}</span>
                                </td>
                                <td class="px-6 py-3.5 font-semibold text-slate-900">{{ number_format($item->price) }} MMK</td>
                                <td class="px-6 py-3.5">
                                    @if ($item->stock <= 3)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-700 ring-1 ring-red-200/80">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                            {{ $item->stock }} (Low)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            {{ $item->stock }} in stock
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('productDetail', $item->id) }}"
                                            class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-700 ring-1 ring-slate-200 transition hover:bg-slate-50">
                                            View
                                        </a>
                                        <a href="{{ route('updatePage', $item->id) }}"
                                            class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200 transition hover:bg-emerald-50">
                                            Edit
                                        </a>
                                        <a href="{{ route('productDelete', $item->id) }}"
                                            onclick="return confirm('Delete this product?')"
                                            class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-red-700 ring-1 ring-red-200 transition hover:bg-red-50">
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">
                                    No products found.
                                    <a href="{{ route('createProductPage') }}" class="font-semibold text-emerald-600 hover:underline">Add your first product</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
