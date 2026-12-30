@extends('admin.layouts.master')

@section('title', 'Update Product')
@section('page_title', 'Update Product')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('productList') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 transition hover:text-emerald-600">
            &larr; Back to products
        </a>

        <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200/80 sm:p-8">
            <h2 class="text-lg font-bold text-slate-900">Edit Product</h2>
            <p class="mt-1 text-sm text-slate-500">Update pricing, stock, image, or details.</p>

            <form action="{{ route('update') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
                @csrf
                <input type="hidden" name="oldImage" value="{{ $products->photo }}">
                <input type="hidden" name="productId" value="{{ $products->id }}">

                <div data-dropzone class="flex flex-col items-center gap-4 rounded-xl border border-dashed border-slate-300 bg-slate-50/50 p-5 transition sm:flex-row">
                    <img src="{{ \App\Support\Media::url($products->photo, 'products') }}" id="output" alt="{{ $products->name }}"
                        class="h-28 w-28 shrink-0 rounded-xl bg-white object-cover ring-1 ring-slate-200">
                    <div class="w-full space-y-2 text-center sm:text-left">
                        <label for="photo" class="block text-sm font-semibold text-slate-700">Replace Image (optional)</label>
                        <input id="photo" type="file" name="photo" accept="image/*" onchange="loadFile(event)"
                            class="block w-full text-sm text-slate-600 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100">
                        <p class="text-xs text-slate-400">Drag &amp; drop an image here or browse &mdash; PNG, JPG, or WEBP up to 4MB.</p>
                        <p id="file-name-label" class="text-xs font-medium text-emerald-700"></p>
                        @error('photo')
                            <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="categoryId" class="mb-1.5 block text-sm font-medium text-slate-700">Category</label>
                        <select id="categoryId" name="categoryId"
                            class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('categoryId') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                            <option value="">Choose category...</option>
                            @foreach ($categories as $item)
                                <option value="{{ $item->id }}" @selected(old('categoryId', $products->category_id) == $item->id)>{{ $item->name }}</option>
                            @endforeach
                        </select>
                        @error('categoryId')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Product name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $products->name) }}"
                            class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('name') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                        @error('name')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="price" class="mb-1.5 block text-sm font-medium text-slate-700">Price (MMK)</label>
                        <input id="price" type="number" min="0" step="1" name="price" value="{{ old('price', $products->price) }}"
                            class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('price') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                        @error('price')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="stock" class="mb-1.5 block text-sm font-medium text-slate-700">Stock quantity</label>
                        <input id="stock" type="number" min="0" step="1" name="stock" value="{{ old('stock', $products->stock) }}"
                            class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('stock') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                        @error('stock')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div x-data="{ count: {{ mb_strlen((string) old('description', $products->description)) }} }">
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                        <span class="text-xs font-medium" :class="count >= 1900 ? 'text-amber-600' : 'text-slate-400'" x-text="count + ' / 2000'"></span>
                    </div>
                    <textarea id="description" name="description" rows="4" maxlength="2000" @input="count = $el.value.length"
                        class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('description') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">{{ old('description', $products->description) }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                        class="cursor-pointer rounded-xl bg-emerald-600 px-6 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                        Save Changes
                    </button>
                    <a href="{{ route('productList') }}" class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-200">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
