@extends('user.layouts.master')

@section('title', $data->name)

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8" x-data="{ tab: '{{ $errors->has('message') ? 'reviews' : 'description' }}', qty: 1, rateOpen: false, imageOpen: false, selectedRating: {{ (int) ($userRating ?? 5) }}, hoverRating: 0 }">
        {{-- Breadcrumb --}}
        <nav class="mb-6 flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('userHome') }}" class="hover:text-emerald-600">Shop</a>
            <span>/</span>
            @if ($data->category_name)
                <a href="{{ route('userHome', ['categoryId' => $data->category_id]) }}" class="hover:text-emerald-600">{{ $data->category_name }}</a>
                <span>/</span>
            @endif
            <span class="truncate font-medium text-slate-900">{{ $data->name }}</span>
        </nav>

        {{-- Product Main Card --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-slate-200/80">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <div class="bg-slate-100 p-6 lg:col-span-6 lg:p-8">
                    @php $productImageUrl = \App\Support\Media::url($data->photo, 'products'); @endphp
                    <button type="button" @click="imageOpen = true"
                        class="group relative block aspect-square w-full cursor-zoom-in overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-slate-200/70 transition hover:ring-emerald-400">
                        <img src="{{ $productImageUrl }}" alt="{{ $data->name }}"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                        <span class="pointer-events-none absolute right-3 bottom-3 inline-flex items-center gap-1 rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-slate-700 shadow-xs ring-1 ring-slate-200/80 transition group-hover:text-emerald-700">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                            Zoom
                        </span>
                    </button>
                </div>

                <div class="flex flex-col justify-between p-6 sm:p-8 lg:col-span-6">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80">
                                {{ $data->category_name ?? 'Product' }}
                            </span>
                            @if ($data->stock <= 0)
                                <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700 ring-1 ring-red-200/80">Out of Stock</span>
                            @elseif ($data->stock <= 3)
                                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-amber-200/80">Only {{ $data->stock }} left</span>
                            @else
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $data->stock }} in stock</span>
                            @endif
                        </div>

                        <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $data->name }}</h1>

                        <div class="mt-3 flex flex-wrap items-center gap-4 text-sm">
                            <div class="flex items-center gap-1">
                                @php $stars = (int) round($ratings); @endphp
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="h-4 w-4 {{ $i <= $stars ? 'text-amber-400 fill-amber-400' : 'text-slate-300 fill-slate-200' }}" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                @endfor
                                <span class="ml-1 font-semibold text-slate-700">{{ number_format($ratings, 1) }}</span>
                                <span class="text-slate-400">({{ $ratingCount }})</span>
                            </div>
                            <span class="text-slate-300">&middot;</span>
                            <span class="text-slate-500">{{ number_format($views) }} views</span>
                        </div>

                        <p class="mt-5 text-3xl font-bold text-emerald-600">{{ number_format($data->price) }} <span class="text-base font-medium text-slate-500">MMK</span></p>
                        <p class="mt-4 text-sm leading-relaxed text-slate-600">{{ $data->description }}</p>
                    </div>

                    <div class="mt-8 space-y-4 border-t border-slate-100 pt-6">
                        @if (Auth::check() && Auth::user()->role === 'user')
                            <form action="{{ route('addToCart') }}" method="POST" class="flex flex-wrap items-center gap-3">
                                @csrf
                                <input type="hidden" name="productId" value="{{ $data->id }}">

                                <div class="inline-flex items-center rounded-xl bg-slate-50 ring-1 ring-slate-200">
                                    <button type="button" @click="qty = Math.max(1, qty - 1)"
                                        class="cursor-pointer px-3.5 py-2.5 text-slate-600 hover:text-slate-900" aria-label="Decrease quantity">&minus;</button>
                                    <input type="number" name="quantity" x-model="qty" min="1" max="{{ max(1, $data->stock) }}"
                                        class="w-14 border-0 bg-transparent text-center text-sm font-semibold text-slate-900 focus:ring-0">
                                    <button type="button" @click="qty = Math.min({{ max(1, $data->stock) }}, qty + 1)"
                                        class="cursor-pointer px-3.5 py-2.5 text-slate-600 hover:text-slate-900" aria-label="Increase quantity">+</button>
                                </div>

                                <button type="submit" @disabled($data->stock <= 0)
                                    class="flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:bg-slate-300">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                    Add to Cart
                                </button>
                            </form>

                            <button type="button" @click="rateOpen = true"
                                class="inline-flex cursor-pointer items-center gap-1.5 text-sm font-medium text-slate-600 transition hover:text-emerald-600">
                                <svg class="h-4 w-4 text-amber-400 fill-amber-400" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                {{ $userRating ? 'Update your rating (' . $userRating . '/5)' : 'Rate this product' }}
                            </button>
                        @elseif (Auth::check())
                            <a href="{{ route('updatePage', $data->id) }}"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                                Edit in Admin Console
                            </a>
                        @else
                            @if ($data->stock <= 0)
                                <button type="button" disabled
                                    class="flex w-full cursor-not-allowed items-center justify-center rounded-xl bg-slate-200 px-6 py-3 text-sm font-semibold text-slate-500">
                                    Out of Stock
                                </button>
                            @else
                                <a href="{{ route('login') }}"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                    Sign in to Add to Cart
                                </a>
                            @endif

                            <a href="{{ route('login') }}"
                                class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 transition hover:text-emerald-600">
                                <svg class="h-4 w-4 text-amber-400 fill-amber-400" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                Sign in to rate this product
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Description & Reviews --}}
        <div class="mt-8 rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200/80 sm:p-8">
            <div class="flex gap-2 border-b border-slate-200">
                <button type="button" @click="tab = 'description'"
                    :class="tab === 'description' ? 'border-emerald-600 text-emerald-700' : 'border-transparent text-slate-500 hover:text-slate-800'"
                    class="cursor-pointer border-b-2 px-4 py-3 text-sm font-semibold transition">
                    Description
                </button>
                <button type="button" @click="tab = 'reviews'"
                    :class="tab === 'reviews' ? 'border-emerald-600 text-emerald-700' : 'border-transparent text-slate-500 hover:text-slate-800'"
                    class="cursor-pointer border-b-2 px-4 py-3 text-sm font-semibold transition">
                    Reviews ({{ count($comments) }})
                </button>
            </div>

            <div x-show="tab === 'description'" class="pt-6 text-sm leading-relaxed text-slate-600">
                {{ $data->description }}
            </div>

            <div x-show="tab === 'reviews'" x-cloak class="pt-6">
                <div class="space-y-4">
                    @forelse ($comments as $comment)
                        <div class="flex items-start justify-between gap-4 rounded-xl bg-slate-50/70 p-4 ring-1 ring-slate-200/60">
                            <div class="flex items-start gap-3.5">
                                <img src="{{ \App\Support\Media::url($comment->profile, 'profile', 'admin/img/undraw_profile.svg') }}"
                                    alt="{{ $comment->name }}" class="h-10 w-10 shrink-0 rounded-full object-cover ring-1 ring-slate-200">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="text-sm font-semibold text-slate-900">{{ $comment->name }}</p>
                                        <span class="text-xs text-slate-400">{{ $comment->created_at?->format('M j, Y') }}</span>
                                    </div>
                                    <p class="mt-1 text-sm text-slate-600">{{ $comment->message }}</p>
                                </div>
                            </div>
                            @if (Auth::check() && Auth::id() === $comment->user_id)
                                <a href="{{ route('comment#delete', $comment->comment_id) }}"
                                    data-pos-confirm="Delete your review? This cannot be undone."
                                    data-pos-confirm-title="Delete Review?"
                                    data-pos-confirm-label="Delete"
                                    class="shrink-0 rounded-lg px-2.5 py-1 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                                    Delete
                                </a>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No reviews yet. Be the first to share your thoughts!</p>
                    @endforelse
                </div>

                @if (Auth::check() && Auth::user()->role === 'user')
                    <form action="{{ route('post#comment') }}" method="POST" class="mt-6 border-t border-slate-100 pt-6">
                        @csrf
                        <input type="hidden" name="productID" value="{{ $data->id }}">
                        <label for="message" class="mb-2 block text-sm font-semibold text-slate-900">Write a Review</label>
                        <textarea id="message" name="message" rows="3" placeholder="Share your experience with this product..."
                            class="block w-full rounded-xl border-0 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('message') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                        <button type="submit"
                            class="mt-3 cursor-pointer rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                            Post Review
                        </button>
                    </form>
                @elseif (! Auth::check())
                    <div class="mt-6 rounded-xl bg-slate-50 p-4 text-sm text-slate-600 ring-1 ring-slate-200/80">
                        <a href="{{ route('login') }}" class="font-semibold text-emerald-600 hover:underline">Sign in</a>
                        or
                        <a href="{{ route('register') }}" class="font-semibold text-emerald-600 hover:underline">create an account</a>
                        to write a review.
                    </div>
                @else
                    <p class="mt-6 border-t border-slate-100 pt-4 text-xs text-slate-400">Reviews can be submitted from customer accounts.</p>
                @endif
            </div>
        </div>

        {{-- Related Products --}}
        @if ($productList->count() > 0)
            <section class="mt-12">
                <h2 class="mb-5 text-xl font-bold text-slate-900">Related Products</h2>
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($productList as $item)
                        <a href="{{ route('product#detail', $item->id) }}"
                            class="group overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-slate-200/80 transition hover:-translate-y-0.5 hover:shadow-md">
                            <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                                <img src="{{ \App\Support\Media::url($item->photo, 'products') }}" alt="{{ $item->name }}"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            </div>
                            <div class="p-4">
                                <p class="text-xs font-medium text-emerald-600">{{ $item->category_name }}</p>
                                <h3 class="mt-1 truncate text-sm font-bold text-slate-900">{{ $item->name }}</h3>
                                <p class="mt-2 text-sm font-bold text-slate-900">{{ number_format($item->price) }} MMK</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Product Image Lightbox Modal --}}
        <div x-show="imageOpen" x-transition.opacity x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-500/40 p-4 backdrop-blur-xs"
            @keydown.escape.window="imageOpen = false" role="dialog" aria-modal="true" aria-label="Product image zoom">
            <div @click.outside="imageOpen = false"
                class="pos-animate-in flex max-h-[92vh] w-full max-w-3xl flex-col overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-200">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
                    <h3 class="truncate text-sm font-bold text-slate-900">{{ $data->name }}</h3>
                    <button type="button" @click="imageOpen = false"
                        class="cursor-pointer rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Close zoom">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="flex-1 overflow-auto bg-slate-50 p-4">
                    <img src="{{ $productImageUrl }}" alt="{{ $data->name }}" class="mx-auto max-h-[75vh] w-auto rounded-xl object-contain shadow-xs ring-1 ring-slate-200">
                </div>
            </div>
        </div>

        @if (Auth::check() && Auth::user()->role === 'user')
        {{-- Rating Modal --}}
        <div x-show="rateOpen" x-transition.opacity x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-500/35 p-4 backdrop-blur-xs"
            @keydown.escape.window="rateOpen = false">
            <form action="{{ route('post#rating') }}" method="POST" @click.outside="rateOpen = false"
                class="pos-animate-in w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
                @csrf
                <input type="hidden" name="productID" value="{{ $data->id }}">
                <input type="hidden" name="productRating" :value="selectedRating">

                <h3 class="text-lg font-bold text-slate-900">Rate {{ $data->name }}</h3>
                <p class="mt-1 text-sm text-slate-500">Hover or tap a star to select your rating.</p>

                <div class="mt-6 flex items-center justify-center gap-2" @mouseleave="hoverRating = 0">
                    <template x-for="star in [1, 2, 3, 4, 5]" :key="star">
                        <button type="button" @mouseenter="hoverRating = star" @click="selectedRating = star"
                            class="cursor-pointer transition hover:scale-110" :aria-label="'Rate ' + star + ' stars'">
                            <svg class="h-9 w-9 transition-colors" :class="star <= (hoverRating || selectedRating) ? 'text-amber-400 fill-amber-400' : 'text-slate-300 fill-slate-100'" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        </button>
                    </template>
                </div>
                <p class="mt-2 mb-6 text-center text-xs font-semibold text-amber-600"
                    x-text="['', 'Poor', 'Fair', 'Good', 'Very Good', 'Excellent'][hoverRating || selectedRating]"></p>

                <div class="flex items-center justify-end gap-2.5">
                    <button type="button" @click="rateOpen = false" class="cursor-pointer rounded-xl bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200">
                        Cancel
                    </button>
                    <button type="submit" class="cursor-pointer rounded-xl bg-emerald-600 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                        Save Rating
                    </button>
                </div>
            </form>
        </div>
        @endif
    </div>
@endsection
