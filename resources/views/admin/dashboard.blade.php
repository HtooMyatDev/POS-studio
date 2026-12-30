@extends('admin.layouts.master')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')
    <div class="space-y-6">
        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl bg-white p-5 shadow-xs ring-1 ring-slate-200/80 transition hover:-translate-y-0.5 hover:shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Confirmed Revenue</p>
                        <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900">{{ number_format($totalEarning) }} <span class="text-sm font-medium text-slate-500">MMK</span></p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                </div>
                <a href="{{ route('saleInfo') }}" class="mt-4 inline-flex items-center text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                    View sales report &rarr;
                </a>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-xs ring-1 ring-slate-200/80 transition hover:-translate-y-0.5 hover:shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Total Products</p>
                        <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900">{{ number_format($productsCount) }}</p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                    </div>
                </div>
                <a href="{{ route('productList') }}" class="mt-4 inline-flex items-center text-xs font-semibold text-sky-600 hover:text-sky-700">
                    Manage catalog &rarr;
                </a>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-xs ring-1 ring-slate-200/80 transition hover:-translate-y-0.5 hover:shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Customers</p>
                        <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900">{{ number_format($usersCount) }}</p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                    </div>
                </div>
                @if (Auth::user()->role === 'superadmin')
                    <a href="{{ route('userList') }}" class="mt-4 inline-flex items-center text-xs font-semibold text-violet-600 hover:text-violet-700">
                        View customers &rarr;
                    </a>
                @else
                    <p class="mt-4 text-xs text-slate-400">Registered shoppers</p>
                @endif
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-xs ring-1 ring-slate-200/80 transition hover:-translate-y-0.5 hover:shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Pending Orders</p>
                        <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900">{{ number_format($requests) }}</p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                </div>
                <a href="{{ route('orderList') }}" class="mt-4 inline-flex items-center text-xs font-semibold text-amber-600 hover:text-amber-700">
                    Review order board &rarr;
                </a>
            </div>
        </div>

        {{-- Main Panels --}}
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            {{-- Recent Orders --}}
            <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-slate-200/80 xl:col-span-2">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Recent Orders</h2>
                        <p class="text-xs text-slate-500">Latest checkout activity across your storefront.</p>
                    </div>
                    <a href="{{ route('orderList') }}" class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-200">
                        View All
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50/80 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                            <tr>
                                <th class="px-6 py-3">Order Code</th>
                                <th class="px-6 py-3">Customer</th>
                                <th class="px-6 py-3">Amount</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentOrders as $order)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="px-6 py-3.5 font-semibold text-emerald-600">
                                        <a href="{{ route('orderDetail', $order->order_code) }}" class="hover:underline">{{ $order->order_code }}</a>
                                    </td>
                                    <td class="px-6 py-3.5 text-slate-700">{{ $order->user_name ?? 'Guest' }}</td>
                                    <td class="px-6 py-3.5 font-medium text-slate-900">{{ number_format((float) ($order->total_amt ?? 0)) }} MMK</td>
                                    <td class="px-6 py-3.5">
                                        @if ($order->status == 0)
                                            <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-amber-200/80">Pending</span>
                                        @elseif ($order->status == 1)
                                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80">Confirmed</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-700 ring-1 ring-red-200/80">Rejected</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 text-slate-500">{{ $order->created_at->format('M j, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="mx-auto mb-2.5 flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                        </div>
                                        <p class="text-sm font-semibold text-slate-700">No orders placed yet</p>
                                        <p class="mt-0.5 text-xs text-slate-400">Recent storefront orders will show up here.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Low Stock Alerts --}}
            <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-slate-200/80">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Low Stock Alerts</h2>
                        <p class="text-xs text-slate-500">Products with 3 or fewer units left.</p>
                    </div>
                    <a href="{{ route('productList', 'amt') }}" class="text-xs font-semibold text-emerald-600 hover:underline">See all</a>
                </div>
                <div class="divide-y divide-slate-100 p-4">
                    @forelse ($lowStockProducts as $product)
                        <div class="flex items-center gap-3 py-3 first:pt-1 last:pb-1">
                            <img src="{{ \App\Support\Media::url($product->photo, 'products') }}" alt="{{ $product->name }}"
                                class="h-11 w-11 shrink-0 rounded-xl object-cover ring-1 ring-slate-200">
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('updatePage', $product->id) }}" class="block truncate text-sm font-semibold text-slate-900 hover:text-emerald-600">
                                    {{ $product->name }}
                                </a>
                                <p class="truncate text-xs text-slate-500">{{ $product->category_name ?? 'Uncategorized' }} &middot; {{ number_format($product->price) }} MMK</p>
                            </div>
                            <span class="shrink-0 rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-bold text-red-700 ring-1 ring-red-200/80">
                                {{ $product->stock }} left
                            </span>
                        </div>
                    @empty
                        <div class="py-10 text-center">
                            <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            </div>
                            <p class="text-sm font-medium text-slate-700">All products well stocked</p>
                            <p class="mt-0.5 text-xs text-slate-400">No items are at or below 3 units.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
