<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sign In') — POS</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <div class="flex min-h-screen flex-col lg:grid lg:grid-cols-12">
        {{-- Left Branded POS Panel --}}
        <aside class="relative hidden overflow-hidden border-r border-emerald-100 bg-gradient-to-br from-emerald-50 via-teal-50/70 to-white text-slate-900 lg:col-span-5 lg:flex lg:flex-col lg:justify-between lg:p-12 xl:col-span-6 xl:p-16">
            {{-- Subtle decorative glow --}}
            <div class="pointer-events-none absolute -top-24 -left-24 h-96 w-96 rounded-full bg-emerald-200/40 blur-3xl"></div>
            <div class="pointer-events-none absolute -right-24 -bottom-24 h-96 w-96 rounded-full bg-teal-200/30 blur-3xl"></div>
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(rgba(16,185,129,0.12)_1px,transparent_1px)] [background-size:24px_24px]"></div>

            {{-- Brand mark --}}
            <a href="{{ route('userHome') }}" class="relative z-10 flex w-fit items-center gap-3 transition hover:opacity-85">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-xs">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                        <line x1="3" y1="6" x2="21" y2="6" />
                        <path d="M16 10a4 4 0 0 1-8 0" />
                    </svg>
                </div>
                <div>
                    <span class="block text-lg font-bold tracking-tight text-slate-900">POS Studio</span>
                    <span class="block text-xs font-medium text-emerald-700">Point of Sale & Storefront</span>
                </div>
            </a>

            {{-- Headline & Feature highlights --}}
            <div class="relative z-10 my-auto max-w-lg py-12">
                <div class="mb-5 inline-flex items-center gap-2 rounded-full bg-emerald-100/80 px-3 py-1 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-200/80">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Unified Sales & Inventory Workspace
                </div>
                <h1 class="text-4xl font-bold tracking-tight text-slate-900 xl:text-5xl">
                    Modern commerce, simplified.
                </h1>
                <p class="mt-4 text-base leading-relaxed text-slate-600">
                    Manage your catalog, process customer orders, verify payslips, and coordinate your team from one fast, reliable platform.
                </p>

                <ul class="mt-10 space-y-5">
                    <li class="flex items-start gap-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white text-emerald-600 shadow-xs ring-1 ring-emerald-200/70">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                                <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                                <line x1="12" y1="22.08" x2="12" y2="12" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">Inventory & Catalog Control</h2>
                            <p class="mt-0.5 text-sm text-slate-600">Keep products, categories, pricing, and stock levels organized in real time.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white text-emerald-600 shadow-xs ring-1 ring-emerald-200/70">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="5" width="20" height="14" rx="2" />
                                <line x1="2" y1="10" x2="22" y2="10" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">Streamlined Orders & Payslips</h2>
                            <p class="mt-0.5 text-sm text-slate-600">Review payment proofs, confirm or cancel orders, and track sales history effortlessly.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white text-emerald-600 shadow-xs ring-1 ring-emerald-200/70">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">Role-Based Staff & Customer Access</h2>
                            <p class="mt-0.5 text-sm text-slate-600">Dedicated workflows for super admins, store staff, and shopping customers.</p>
                        </div>
                    </li>
                </ul>
            </div>

            {{-- Footer --}}
            <div class="relative z-10 flex items-center justify-between border-t border-emerald-200/70 pt-6 text-xs text-slate-500">
                <span>&copy; {{ date('Y') }} POS Studio. All rights reserved.</span>
                <span class="font-medium text-emerald-700">Secure Access</span>
            </div>
        </aside>

        {{-- Right Form Panel --}}
        <main class="flex flex-1 flex-col items-center justify-center px-6 py-10 sm:px-10 lg:col-span-7 xl:col-span-6">
            {{-- Mobile Brand Header --}}
            <a href="{{ route('userHome') }}" class="mb-8 flex items-center gap-3 transition hover:opacity-85 lg:hidden">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                        <line x1="3" y1="6" x2="21" y2="6" />
                        <path d="M16 10a4 4 0 0 1-8 0" />
                    </svg>
                </div>
                <div>
                    <span class="block text-base font-bold tracking-tight text-slate-900">POS Studio</span>
                    <span class="block text-xs text-slate-500">Point of Sale & Storefront</span>
                </div>
            </a>

            <div class="w-full max-w-md">
                @yield('content')
                <p class="mt-5 text-center">
                    <a href="{{ route('userHome') }}" class="text-sm font-medium text-slate-500 transition hover:text-emerald-600">
                        &larr; Back to storefront
                    </a>
                </p>
            </div>

            <p class="mt-8 text-center text-xs text-slate-400 lg:hidden">
                &copy; {{ date('Y') }} POS Studio. All rights reserved.
            </p>
        </main>
    </div>
</body>

</html>
