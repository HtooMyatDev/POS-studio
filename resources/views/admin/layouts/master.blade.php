<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Console') — POS Studio</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased" x-data="{ sidebarOpen: false, inboxOpen: false, profileOpen: false }">
    @include('sweetalert::alert')

    <div class="flex min-h-screen">
        {{-- Mobile Sidebar Backdrop --}}
        <div x-show="sidebarOpen" x-transition.opacity x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-slate-500/30 backdrop-blur-xs lg:hidden"></div>

        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 flex-col border-r border-slate-200/80 bg-white text-slate-600 transition-transform duration-200 ease-out lg:static lg:translate-x-0">
            {{-- Brand --}}
            <div class="flex h-16 items-center justify-between border-b border-slate-200/80 px-5">
                <a href="{{ route('adminHome') }}" data-prefetch class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-xs">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                            <line x1="3" y1="6" x2="21" y2="6" />
                            <path d="M16 10a4 4 0 0 1-8 0" />
                        </svg>
                    </div>
                    <div>
                        <span class="block text-sm font-bold tracking-tight text-slate-900">POS Studio</span>
                        <span class="block text-[11px] font-medium text-emerald-600">Admin Console</span>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100 hover:text-slate-900 lg:hidden" aria-label="Close sidebar">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Nav --}}
            <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5 text-sm font-medium">
                <div class="space-y-1">
                    <p class="px-3 pb-1 text-[11px] font-semibold tracking-wider text-slate-400 uppercase">Overview</p>
                    <a href="{{ route('adminHome') }}" data-prefetch
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('adminHome') ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/80' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
                        <span>Dashboard</span>
                    </a>
                </div>

                <div class="space-y-1">
                    <p class="px-3 pb-1 text-[11px] font-semibold tracking-wider text-slate-400 uppercase">Catalog</p>
                    <a href="{{ route('list') }}" data-prefetch
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('list', 'updateCategoryPage') ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/80' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                        <span>Categories</span>
                    </a>
                    <a href="{{ route('createProductPage') }}" data-prefetch
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('createProductPage') ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/80' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                        <span>Add Product</span>
                    </a>
                    <a href="{{ route('productList') }}" data-prefetch
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('productList', 'productDetail', 'updatePage') ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/80' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                        <span>Products</span>
                    </a>
                </div>

                <div class="space-y-1">
                    <p class="px-3 pb-1 text-[11px] font-semibold tracking-wider text-slate-400 uppercase">Sales</p>
                    <a href="{{ route('orderList') }}" data-prefetch
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('orderList', 'orderDetail') ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/80' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        <span>Order Board</span>
                    </a>
                    <a href="{{ route('saleInfo') }}" data-prefetch
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('saleInfo') ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/80' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                        <span>Sale Information</span>
                    </a>
                </div>

                @if (Auth::user()->role === 'superadmin')
                    <div class="space-y-1">
                        <p class="px-3 pb-1 text-[11px] font-semibold tracking-wider text-slate-400 uppercase">Administration</p>
                        <a href="{{ route('paymentPage') }}" data-prefetch
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('paymentPage', 'editPaymentPage') ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/80' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                            <span>Payment Methods</span>
                        </a>
                        <a href="{{ route('adminList') }}" data-prefetch
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('adminList', 'addAdminPage') ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/80' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            <span>Admin Accounts</span>
                        </a>
                        <a href="{{ route('userList') }}" data-prefetch
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('userList') ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/80' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            <span>Customers</span>
                        </a>
                    </div>
                @endif

                <div class="space-y-1">
                    <p class="px-3 pb-1 text-[11px] font-semibold tracking-wider text-slate-400 uppercase">Account</p>
                    <a href="{{ route('accountProfile') }}" data-prefetch
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('accountProfile', 'editProfile') ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/80' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span>Profile</span>
                    </a>
                    <a href="{{ route('passwordChangePage') }}" data-prefetch
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('passwordChangePage') ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/80' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <span>Change Password</span>
                    </a>
                </div>
            </nav>

            {{-- Sidebar Footer --}}
            <div class="border-t border-slate-200/80 p-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-slate-50 px-3 py-2.5 text-sm font-medium text-slate-600 ring-1 ring-slate-200/80 transition hover:bg-red-50 hover:text-red-600 hover:ring-red-200">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        <span>Sign out</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Wrapper --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Topbar --}}
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200/80 bg-white/90 px-4 backdrop-blur-md sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true"
                        class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Open menu">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    </button>
                    <h1 class="truncate text-base font-semibold text-slate-900 sm:text-lg">@yield('page_title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-3">
                    {{-- View Storefront --}}
                    <a href="{{ route('userHome') }}" data-prefetch
                        class="hidden items-center gap-1.5 rounded-xl bg-white px-3 py-2 text-xs font-semibold text-slate-700 ring-1 ring-slate-200 transition hover:bg-slate-50 hover:text-emerald-700 md:inline-flex">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        <span>View Store</span>
                    </a>

                    {{-- Quick Action --}}
                    <a href="{{ route('createProductPage') }}" data-prefetch
                        class="hidden items-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700 sm:inline-flex">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        <span>Add Product</span>
                    </a>

                    {{-- Customer Messages Button --}}
                    <button type="button" @click="inboxOpen = true"
                        class="relative flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl text-slate-600 ring-1 ring-slate-200/80 transition hover:bg-slate-50 hover:text-slate-900"
                        aria-label="Customer messages">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                        @if (isset($contacts) && $contacts->count() > 0)
                            <span class="absolute -top-1 -right-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-emerald-600 px-1 text-[10px] font-bold text-white ring-2 ring-white">
                                {{ $contacts->count() > 99 ? '99+' : $contacts->count() }}
                            </span>
                        @endif
                    </button>

                    {{-- Profile Dropdown --}}
                    <div class="relative" @click.outside="profileOpen = false">
                        <button type="button" @click="profileOpen = !profileOpen"
                            class="flex cursor-pointer items-center gap-2.5 rounded-xl p-1.5 pr-3 ring-1 ring-slate-200/80 transition hover:bg-slate-50">
                            <img class="h-8 w-8 rounded-lg object-cover ring-1 ring-slate-200"
                                src="{{ \App\Support\Media::url(Auth::user()->profile, 'profile', 'admin/img/undraw_profile.svg') }}"
                                alt="{{ Auth::user()->name }}">
                            <div class="hidden text-left sm:block">
                                <span class="block text-xs font-semibold text-slate-900">{{ Auth::user()->name ?? Auth::user()->nickname }}</span>
                                <span class="block text-[10px] font-medium text-emerald-600 uppercase">{{ Auth::user()->role }}</span>
                            </div>
                            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>

                        <div x-show="profileOpen" x-transition x-cloak
                            class="absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl bg-white py-1.5 shadow-lg ring-1 ring-slate-200">
                            <div class="border-b border-slate-100 px-4 py-2.5">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ Auth::user()->name ?? Auth::user()->nickname }}</p>
                                <p class="truncate text-xs text-slate-500">{{ Auth::user()->email }}</p>
                            </div>
                            <a href="{{ route('accountProfile') }}" data-prefetch class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                <span>Account Profile</span>
                            </a>
                            @if (Auth::user()->role === 'superadmin')
                                <a href="{{ route('addAdminPage') }}" data-prefetch class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                    <span>Add Admin Account</span>
                                </a>
                                <a href="{{ route('adminList') }}" data-prefetch class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                    <span>Admin List</span>
                                </a>
                                <a href="{{ route('userList') }}" data-prefetch class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                    <span>Customer List</span>
                                </a>
                            @endif
                            <a href="{{ route('passwordChangePage') }}" data-prefetch class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                <span>Change Password</span>
                            </a>
                            <div class="my-1 border-t border-slate-100"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="flex w-full cursor-pointer items-center gap-2.5 px-4 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50">
                                    <span>Sign out</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Customer Messages Modal --}}
    <div x-show="inboxOpen" x-transition.opacity x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-500/35 p-4 backdrop-blur-xs"
        @keydown.escape.window="inboxOpen = false">
        <div @click.outside="inboxOpen = false" class="flex max-h-[85vh] w-full max-w-lg flex-col overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-base font-bold text-slate-900">Customer Messages</h2>
                        @if (isset($contacts) && $contacts->count() > 0)
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80">{{ $contacts->count() }}</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500">Inquiries and feedback sent via the storefront contact form.</p>
                </div>
                <button type="button" @click="inboxOpen = false" class="cursor-pointer rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Close">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="flex-1 space-y-3 overflow-y-auto p-6">
                @forelse ($contacts ?? [] as $contact)
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-sm font-semibold text-slate-900">{{ $contact->name ?? 'Customer' }}</p>
                            <span class="shrink-0 text-xs text-slate-400">{{ $contact->created_at?->format('M j, Y g:i A') }}</span>
                        </div>
                        <p class="mt-1 text-xs font-semibold text-emerald-700">{{ $contact->title }}</p>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $contact->message }}</p>
                    </div>
                @empty
                    <div class="py-10 text-center">
                        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
                        </div>
                        <p class="text-sm font-semibold text-slate-700">No customer messages yet</p>
                        <p class="mt-0.5 text-xs text-slate-400">Inquiries sent from the storefront will appear here.</p>
                    </div>
                @endforelse
            </div>
            <div class="border-t border-slate-100 px-6 py-3.5 text-right">
                <button type="button" @click="inboxOpen = false" class="cursor-pointer rounded-xl bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200">
                    Close
                </button>
            </div>
        </div>
    </div>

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
            reader.onload = function () {
                const output = document.getElementById('output');
                if (output) output.src = reader.result;
            };
            reader.readAsDataURL(file);
        }
    </script>
    @yield('scriptSourceCode')
</body>

</html>
