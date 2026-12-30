@extends('user.layouts.master')

@section('title', 'Shop')

@section('content')
    {{-- Compact Hero Banner --}}
    <section class="relative overflow-hidden border-b border-emerald-100 bg-gradient-to-br from-emerald-50 via-white to-teal-50/80 text-slate-900">
        <div class="pointer-events-none absolute -top-24 -right-24 h-80 w-80 rounded-full bg-emerald-200/40 blur-3xl"></div>
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(rgba(16,185,129,0.1)_1px,transparent_1px)] [background-size:24px_24px]"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-100/80 px-3 py-1 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-200/80">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Fresh Catalog Updated Daily
                </span>
                <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl lg:text-5xl">
                    Discover quality products at fair prices.
                </h1>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                    Browse by category, compare prices, add items to your cart, and check out with fast local delivery.
                </p>

                <form action="{{ route('userHome') }}" method="GET" class="mt-6 flex max-w-xl items-center gap-2">
                    @if (request('categoryId'))
                        <input type="hidden" name="categoryId" value="{{ request('categoryId') }}">
                    @endif
                    <div class="relative flex-1">
                        <input type="text" data-search-input name="searchKey" value="{{ request('searchKey') }}" placeholder="Search products by name..."
                            class="block w-full rounded-xl border-0 bg-white py-3 pr-10 pl-4 text-sm text-slate-900 placeholder:text-slate-400 shadow-xs ring-1 ring-slate-200 transition focus:ring-2 focus:ring-emerald-600">
                        <kbd class="pointer-events-none absolute top-1/2 right-3 hidden -translate-y-1/2 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-400 ring-1 ring-slate-200 sm:inline-flex">/</kbd>
                    </div>
                    <button type="submit"
                        class="shrink-0 cursor-pointer rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                        Search
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- Catalog Section --}}
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        @if (! ($hasAnyProducts ?? true))
            <div class="rounded-2xl bg-white px-6 py-16 text-center shadow-xs ring-1 ring-slate-200/80">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200/80">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                        <line x1="12" y1="22.08" x2="12" y2="12" />
                    </svg>
                </div>
                <p class="text-base font-semibold text-slate-900">No products available yet</p>
                <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">Our store catalog is currently empty. Please check back soon once new products are added.</p>
                @if (Auth::check() && in_array(Auth::user()->role, ['admin', 'superadmin'], true))
                    <a href="{{ route('createProductPage') }}" class="mt-5 inline-flex rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                        Add First Product
                    </a>
                @elseif (Auth::check())
                    <a href="{{ route('contact#page') }}" class="mt-5 inline-flex rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                        Contact Store
                    </a>
                @else
                    <a href="{{ route('login') }}" class="mt-5 inline-flex rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                        Sign in
                    </a>
                @endif
            </div>
        @else
        {{-- Category Pills --}}
        <div class="flex flex-wrap items-center gap-2 pb-6">
            <a href="{{ route('userHome') }}"
                class="rounded-full px-4 py-2 text-sm font-medium transition {{ ! request('categoryId') ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50' }}">
                All Products
            </a>
            @foreach ($categories as $item)
                <a href="{{ route('userHome', array_filter(['categoryId' => $item->id, 'searchKey' => request('searchKey'), 'sortingRule' => request('sortingRule')])) }}"
                    class="rounded-full px-4 py-2 text-sm font-medium transition {{ (string) request('categoryId') === (string) $item->id ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50' }}">
                    {{ $item->name }}
                    <span class="ml-1 text-xs opacity-70">({{ $item->products_count }})</span>
                </a>
            @endforeach
        </div>

        {{-- Filters Bar --}}
        <form action="{{ route('userHome') }}" method="GET"
            class="mb-8 flex flex-col gap-3 rounded-2xl bg-white p-4 shadow-xs ring-1 ring-slate-200/80 md:flex-row md:items-center md:justify-between">
            @if (request('categoryId'))
                <input type="hidden" name="categoryId" value="{{ request('categoryId') }}">
            @endif

            <div class="flex flex-wrap items-center gap-2.5">
                <input type="number" min="0" name="minVal" value="{{ request('minVal') }}" placeholder="Min price"
                    class="w-32 rounded-xl border-0 bg-slate-50 px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 ring-1 ring-slate-200 focus:bg-white focus:ring-2 focus:ring-emerald-600">
                <span class="text-slate-400">&ndash;</span>
                <input type="number" min="0" name="maxVal" value="{{ request('maxVal') }}" placeholder="Max price"
                    class="w-32 rounded-xl border-0 bg-slate-50 px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 ring-1 ring-slate-200 focus:bg-white focus:ring-2 focus:ring-emerald-600">
                <input type="text" name="searchKey" value="{{ request('searchKey') }}" placeholder="Keyword..."
                    class="w-40 rounded-xl border-0 bg-slate-50 px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 ring-1 ring-slate-200 focus:bg-white focus:ring-2 focus:ring-emerald-600 sm:w-44">
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <select name="sortingRule" onchange="this.form.submit()"
                    class="rounded-xl border-0 bg-slate-50 py-2 pr-8 pl-3 text-sm text-slate-700 ring-1 ring-slate-200 focus:bg-white focus:ring-2 focus:ring-emerald-600">
                    <option value="created_at,desc" @selected(request('sortingRule', 'created_at,desc') === 'created_at,desc')>Newest First</option>
                    <option value="created_at,asc" @selected(request('sortingRule') === 'created_at,asc')>Oldest First</option>
                    <option value="price,asc" @selected(request('sortingRule') === 'price,asc')>Price: Low to High</option>
                    <option value="price,desc" @selected(request('sortingRule') === 'price,desc')>Price: High to Low</option>
                    <option value="name,asc" @selected(request('sortingRule') === 'name,asc')>Name: A &ndash; Z</option>
                    <option value="name,desc" @selected(request('sortingRule') === 'name,desc')>Name: Z &ndash; A</option>
                </select>
                <button type="submit"
                    class="cursor-pointer rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Apply
                </button>
                @if (request()->hasAny(['searchKey', 'categoryId', 'minVal', 'maxVal', 'sortingRule']))
                    <a href="{{ route('userHome') }}" class="rounded-xl px-3 py-2 text-sm font-medium text-slate-500 hover:text-slate-800">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Active Filter Chips & Result Count --}}
        @php
            $sortLabels = [
                'created_at,asc' => 'Oldest First',
                'price,asc' => 'Price: Low to High',
                'price,desc' => 'Price: High to Low',
                'name,asc' => 'Name: A–Z',
                'name,desc' => 'Name: Z–A',
            ];
            $activeCategory = request('categoryId') ? $categories->firstWhere('id', (int) request('categoryId')) : null;
            $hasActiveChips = $activeCategory
                || request()->filled('searchKey')
                || request()->filled('minVal')
                || request()->filled('maxVal')
                || (request()->filled('sortingRule') && isset($sortLabels[request('sortingRule')]));
        @endphp
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <p class="text-sm font-medium text-slate-500">
                    Showing <span class="font-semibold text-slate-900">{{ $products->count() }}</span> {{ Str::plural('product', $products->count()) }}
                </p>
                @if ($hasActiveChips)
                    <span class="hidden text-slate-300 sm:inline">|</span>
                    @if ($activeCategory)
                        <a href="{{ route('userHome', array_filter(request()->except('categoryId'))) }}"
                            class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80 transition hover:bg-emerald-100">
                            Category: {{ $activeCategory->name }}
                            <span aria-hidden="true">&times;</span>
                        </a>
                    @endif
                    @if (request()->filled('searchKey'))
                        <a href="{{ route('userHome', array_filter(request()->except('searchKey'))) }}"
                            class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80 transition hover:bg-emerald-100">
                            "{{ request('searchKey') }}"
                            <span aria-hidden="true">&times;</span>
                        </a>
                    @endif
                    @if (request()->filled('minVal'))
                        <a href="{{ route('userHome', array_filter(request()->except('minVal'))) }}"
                            class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80 transition hover:bg-emerald-100">
                            Min: {{ number_format((float) request('minVal')) }} MMK
                            <span aria-hidden="true">&times;</span>
                        </a>
                    @endif
                    @if (request()->filled('maxVal'))
                        <a href="{{ route('userHome', array_filter(request()->except('maxVal'))) }}"
                            class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80 transition hover:bg-emerald-100">
                            Max: {{ number_format((float) request('maxVal')) }} MMK
                            <span aria-hidden="true">&times;</span>
                        </a>
                    @endif
                    @if (request()->filled('sortingRule') && isset($sortLabels[request('sortingRule')]))
                        <a href="{{ route('userHome', array_filter(request()->except('sortingRule'))) }}"
                            class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700 ring-1 ring-slate-200 transition hover:bg-slate-200">
                            Sort: {{ $sortLabels[request('sortingRule')] }}
                            <span aria-hidden="true">&times;</span>
                        </a>
                    @endif
                    <a href="{{ route('userHome') }}" class="text-xs font-semibold text-slate-500 underline-offset-2 transition hover:text-emerald-600 hover:underline">
                        Clear all
                    </a>
                @endif
            </div>
        </div>

        {{-- Product Grid --}}
        @if ($products->count() > 0)
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($products as $item)
                    <article class="group flex flex-col overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-slate-200/80 transition hover:-translate-y-0.5 hover:shadow-md">
                        <a href="{{ route('product#detail', $item->id) }}" class="relative block aspect-[4/3] overflow-hidden bg-slate-100">
                            <img src="{{ \App\Support\Media::url($item->photo, 'products') }}" alt="{{ $item->name }}"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            @if ($item->category_name)
                                <span class="absolute top-3 left-3 rounded-full bg-white/90 px-2.5 py-0.5 text-[11px] font-semibold text-slate-800 shadow-xs backdrop-blur-xs">
                                    {{ $item->category_name }}
                                </span>
                            @endif
                            @if ($item->stock <= 0)
                                <span class="absolute top-3 right-3 rounded-full bg-red-600 px-2.5 py-0.5 text-[11px] font-semibold text-white">Out of stock</span>
                            @elseif ($item->stock <= 3)
                                <span class="absolute top-3 right-3 rounded-full bg-amber-500 px-2.5 py-0.5 text-[11px] font-semibold text-white">{{ $item->stock }} left</span>
                            @endif
                        </a>

                        <div class="flex flex-1 flex-col p-5">
                            <a href="{{ route('product#detail', $item->id) }}" class="text-base font-bold text-slate-900 transition hover:text-emerald-600">
                                {{ $item->name }}
                            </a>
                            <p class="mt-1 line-clamp-2 flex-1 text-sm text-slate-500">{{ Str::limit($item->description, 80) }}</p>

                            <div class="mt-4 flex items-center justify-between gap-3 pt-3 border-t border-slate-100">
                                <span class="text-lg font-bold text-slate-900">{{ number_format($item->price) }} <span class="text-xs font-medium text-slate-500">MMK</span></span>
                                @if (Auth::check() && Auth::user()->role === 'user')
                                    <form action="{{ route('addToCart') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="productId" value="{{ $item->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" @disabled($item->stock <= 0)
                                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:bg-slate-300">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                            Add
                                        </button>
                                    </form>
                                @elseif (Auth::check())
                                    <a href="{{ route('updatePage', $item->id) }}"
                                        class="inline-flex items-center rounded-xl bg-emerald-50 px-3.5 py-2 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80 transition hover:bg-emerald-100">
                                        Edit
                                    </a>
                                @elseif ($item->stock <= 0)
                                    <span class="inline-flex cursor-not-allowed items-center rounded-xl bg-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-500">
                                        Out of stock
                                    </span>
                                @else
                                    <a href="{{ route('login') }}"
                                        class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                        Add
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl bg-white px-6 py-16 text-center shadow-xs ring-1 ring-slate-200/80">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <p class="text-base font-semibold text-slate-900">No products match your filters</p>
                <p class="mt-1 text-sm text-slate-500">Try clearing your search or selecting another category.</p>
                <a href="{{ route('userHome') }}" class="mt-5 inline-flex rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    View all products
                </a>
            </div>
        @endif
        @endif
    </section>
@endsection
