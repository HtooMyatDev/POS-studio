@extends('admin.layouts.master')

@section('title', 'Product Details')
@section('page_title', 'Product Details')

@section('content')
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('productList') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 transition hover:text-emerald-600">
            &larr; Back to products
        </a>

        <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-slate-200/80">
            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="bg-slate-100 p-6 flex items-center justify-center">
                    <img src="{{ \App\Support\Media::url($data->photo, 'products') }}" alt="{{ $data->name }}"
                        class="max-h-96 w-full rounded-xl object-cover shadow-xs">
                </div>
                <div class="flex flex-col justify-between p-6 sm:p-8">
                    <div>
                        <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80">
                            {{ $data->categoryName ?? 'Uncategorized' }}
                        </span>
                        <h2 class="mt-3 text-2xl font-bold text-slate-900">{{ $data->name }}</h2>
                        <p class="mt-2 text-2xl font-bold text-emerald-600">{{ number_format($data->price) }} <span class="text-sm font-medium text-slate-500">MMK</span></p>

                        <div class="mt-4 flex items-center gap-2">
                            <span class="text-sm font-medium text-slate-500">Stock:</span>
                            @if ($data->stock <= 3)
                                <span class="rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-700 ring-1 ring-red-200/80">{{ $data->stock }} (Low Stock)</span>
                            @else
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">{{ $data->stock }} units</span>
                            @endif
                        </div>

                        <div class="mt-6 border-t border-slate-100 pt-5">
                            <h3 class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Description</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $data->description }}</p>
                        </div>
                    </div>

                    <div class="mt-8 flex items-center gap-3">
                        <a href="{{ route('updatePage', $data->id) }}"
                            class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                            Edit Product
                        </a>
                        <a href="{{ route('productList') }}"
                            class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-200">
                            Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
