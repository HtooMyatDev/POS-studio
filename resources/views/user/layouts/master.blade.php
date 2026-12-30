<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Shop') — POS Studio</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-slate-900 antialiased" x-data="{ mobileOpen: false, profileOpen: false }" @keydown.escape.window="profileOpen = false; mobileOpen = false">
    @include('sweetalert::alert')

    @php
        $cartCount = $cartCount ?? 0;
        $isCustomer = Auth::check() && Auth::user()->role === 'user';
        $isStaff = Auth::check() && in_array(Auth::user()->role, ['admin', 'superadmin'], true);
    @endphp

    {{-- Navbar --}}
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            {{-- Brand --}}
            <a href="{{ route('userHome') }}" data-prefetch class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-xs">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                        <line x1="3" y1="6" x2="21" y2="6" />
                        <path d="M16 10a4 4 0 0 1-8 0" />
                    </svg>
                </div>
                <div class="leading-tight">
                    <span class="block text-sm font-bold tracking-tight text-slate-900">POS Studio</span>
                    <span class="block text-[10px] font-medium text-emerald-600 uppercase">Storefront</span>
                </div>
            </a>

            {{-- Desktop Nav --}}
            <nav class="hidden items-center gap-1 md:flex">
                <a href="{{ route('userHome') }}" data-prefetch
                    class="rounded-xl px-3.5 py-2 text-sm font-medium transition {{ request()->routeIs('userHome', 'shop', 'product#detail') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Shop
                </a>
                @if ($isCustomer)
                    <a href="{{ route('cart') }}" data-prefetch
                        class="rounded-xl px-3.5 py-2 text-sm font-medium transition {{ request()->routeIs('cart', 'product#payment') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Cart
                    </a>
                    <a href="{{ route('product#orderList') }}" data-prefetch
                        class="rounded-xl px-3.5 py-2 text-sm font-medium transition {{ request()->routeIs('product#orderList') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Orders
                    </a>
                    <a href="{{ route('contact#page') }}" data-prefetch
                        class="rounded-xl px-3.5 py-2 text-sm font-medium transition {{ request()->routeIs('contact#page') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Contact
                    </a>
                @elseif ($isStaff)
                    <a href="{{ route('adminHome') }}" data-prefetch
                        class="rounded-xl px-3.5 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                        Admin Console
                    </a>
                @endif
            </nav>

            {{-- Right Actions --}}
            <div class="flex items-center gap-2.5">
                @guest
                    <a href="{{ route('login') }}" data-prefetch
                        class="hidden rounded-xl bg-white px-4 py-2 text-sm font-semibold text-slate-700 ring-1 ring-slate-200 transition hover:bg-slate-50 hover:text-slate-900 sm:inline-flex">
                        Sign in
                    </a>
                    <a href="{{ route('register') }}" data-prefetch
                        class="inline-flex items-center rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                        Create account
                    </a>
                @elseif ($isCustomer)
                    {{-- Cart Icon --}}
                    <a href="{{ route('cart') }}" data-prefetch
                        class="relative flex h-10 w-10 items-center justify-center rounded-xl text-slate-600 ring-1 ring-slate-200/80 transition hover:bg-slate-50 hover:text-slate-900"
                        aria-label="Shopping cart">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        @if ($cartCount > 0)
                            <span class="absolute -top-1 -right-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-emerald-600 px-1 text-[10px] font-bold text-white ring-2 ring-white">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    {{-- User Dropdown --}}
                    <div class="relative hidden md:block" @click.outside="profileOpen = false">
                        <button type="button" @click="profileOpen = !profileOpen"
                            class="flex cursor-pointer items-center gap-2 rounded-xl p-1 pr-2.5 ring-1 ring-slate-200/80 transition hover:bg-slate-50">
                            <img class="h-8 w-8 rounded-lg object-cover ring-1 ring-slate-200"
                                src="{{ \App\Support\Media::url(Auth::user()->profile, 'profile', 'admin/img/undraw_profile.svg') }}"
                                alt="{{ Auth::user()->name }}">
                            <span class="max-w-28 truncate text-sm font-medium text-slate-800">{{ Auth::user()->name ?? Auth::user()->nickname }}</span>
                            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>

                        <div x-show="profileOpen" x-transition x-cloak
                            class="absolute right-0 mt-2 w-52 overflow-hidden rounded-2xl bg-white py-1.5 shadow-lg ring-1 ring-slate-200">
                            <div class="border-b border-slate-100 px-4 py-2">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ Auth::user()->name ?? Auth::user()->nickname }}</p>
                                <p class="truncate text-xs text-slate-500">{{ Auth::user()->email }}</p>
                            </div>
                            <a href="{{ route('profile#detail') }}" data-prefetch class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">My Profile</a>
                            <a href="{{ route('product#orderList') }}" data-prefetch class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">My Orders</a>
                            <a href="{{ route('profile#password#changePage') }}" data-prefetch class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Change Password</a>
                            <div class="my-1 border-t border-slate-100"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full cursor-pointer px-4 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50">
                                    Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                @elseif ($isStaff)
                    <a href="{{ route('adminHome') }}" data-prefetch
                        class="hidden items-center rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700 sm:inline-flex">
                        Admin Console
                    </a>

                    {{-- Staff Dropdown --}}
                    <div class="relative hidden md:block" @click.outside="profileOpen = false">
                        <button type="button" @click="profileOpen = !profileOpen"
                            class="flex cursor-pointer items-center gap-2 rounded-xl p-1 pr-2.5 ring-1 ring-slate-200/80 transition hover:bg-slate-50">
                            <img class="h-8 w-8 rounded-lg object-cover ring-1 ring-slate-200"
                                src="{{ \App\Support\Media::url(Auth::user()->profile, 'profile', 'admin/img/undraw_profile.svg') }}"
                                alt="{{ Auth::user()->name }}">
                            <span class="max-w-28 truncate text-sm font-medium text-slate-800">{{ Auth::user()->name ?? Auth::user()->nickname }}</span>
                            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>

                        <div x-show="profileOpen" x-transition x-cloak
                            class="absolute right-0 mt-2 w-52 overflow-hidden rounded-2xl bg-white py-1.5 shadow-lg ring-1 ring-slate-200">
                            <div class="border-b border-slate-100 px-4 py-2">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ Auth::user()->name ?? Auth::user()->nickname }}</p>
                                <p class="truncate text-xs text-emerald-600 uppercase">{{ Auth::user()->role }}</p>
                            </div>
                            <a href="{{ route('adminHome') }}" data-prefetch class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Admin Console</a>
                            <a href="{{ route('accountProfile') }}" data-prefetch class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Account Profile</a>
                            <div class="my-1 border-t border-slate-100"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full cursor-pointer px-4 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50">
                                    Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest

                {{-- Mobile Menu Toggle --}}
                <button type="button" @click="mobileOpen = !mobileOpen"
                    class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl text-slate-600 ring-1 ring-slate-200/80 md:hidden"
                    aria-label="Toggle navigation">
                    <svg x-show="!mobileOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    <svg x-show="mobileOpen" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileOpen" x-transition x-cloak class="border-t border-slate-200 bg-white px-4 py-4 md:hidden">
            <div class="space-y-1">
                <a href="{{ route('userHome') }}" class="block rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('userHome', 'shop') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-700 hover:bg-slate-50' }}">Shop</a>
                @if ($isCustomer)
                    <a href="{{ route('cart') }}" class="block rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('cart') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-700 hover:bg-slate-50' }}">Cart ({{ $cartCount }})</a>
                    <a href="{{ route('product#orderList') }}" class="block rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('product#orderList') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-700 hover:bg-slate-50' }}">Orders</a>
                    <a href="{{ route('contact#page') }}" class="block rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('contact#page') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-700 hover:bg-slate-50' }}">Contact</a>
                    <a href="{{ route('profile#detail') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Profile</a>
                    <a href="{{ route('profile#password#changePage') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Change Password</a>
                @elseif ($isStaff)
                    <a href="{{ route('adminHome') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Admin Console</a>
                    <a href="{{ route('accountProfile') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Account Profile</a>
                @else
                    <a href="{{ route('login') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Sign in</a>
                    <a href="{{ route('register') }}" class="block rounded-xl bg-emerald-50 px-3 py-2 text-sm font-semibold text-emerald-700">Create account</a>
                @endif
            </div>
            @auth
                <form action="{{ route('logout') }}" method="POST" class="mt-3 border-t border-slate-100 pt-3">
                    @csrf
                    <button type="submit" class="w-full cursor-pointer rounded-xl bg-red-50 px-3 py-2 text-left text-sm font-medium text-red-600">
                        Sign out
                    </button>
                </form>
            @endauth
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-16 border-t border-slate-200/80 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-8 text-sm text-slate-500 sm:flex-row sm:px-6 lg:px-8">
            <div class="flex items-center gap-2.5">
                <span class="font-bold text-slate-900">POS Studio</span>
                <span class="text-slate-300">|</span>
                <span>&copy; {{ date('Y') }} All rights reserved.</span>
            </div>
            <div class="flex items-center gap-5 text-xs font-medium">
                <a href="{{ route('userHome') }}" class="hover:text-emerald-600">Shop</a>
                @if ($isCustomer)
                    <a href="{{ route('cart') }}" class="hover:text-emerald-600">Cart</a>
                    <a href="{{ route('product#orderList') }}" class="hover:text-emerald-600">Orders</a>
                    <a href="{{ route('contact#page') }}" class="hover:text-emerald-600">Contact</a>
                @elseif ($isStaff)
                    <a href="{{ route('adminHome') }}" class="hover:text-emerald-600">Admin Console</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-emerald-600">Sign in</a>
                    <a href="{{ route('register') }}" class="hover:text-emerald-600">Create account</a>
                @endif
            </div>
        </div>
    </footer>

    <script>
        function loadFile(event) {
            const file = event.target.files?.[0];
            if (!file) return;
            const label = document.getElementById('file-name-label');
            if (label) {
                const sizeText = file.size >= 1048576
                    ? `${(file.size / 1048576).toFixed(1)} MB`
                    : `${Math.max(1, Math.round(file.size / 1024))} KB`;
                label.textContent = `Selected: ${file.name} (${sizeText})`;
            }
            const reader = new FileReader();
            reader.onload = () => {
                const output = document.getElementById('output');
                if (output) output.src = reader.result;
            };
            reader.readAsDataURL(file);
        }
    </script>
    @yield('jQuery')
</body>

</html>
