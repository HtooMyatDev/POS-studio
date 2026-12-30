@extends('user.layouts.master')

@section('title', 'My Orders')

@section('content')
    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">My Orders</h1>
                <p class="mt-1 text-sm text-slate-500">Track the status of your recent purchases.</p>
            </div>
            <a href="{{ route('userHome') }}" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                Shop More
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-slate-200/80">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50/80 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th class="px-6 py-3.5">Date</th>
                            <th class="px-6 py-3.5">Order Code</th>
                            <th class="px-6 py-3.5">Payment</th>
                            <th class="px-6 py-3.5">Total</th>
                            <th class="px-6 py-3.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($order as $item)
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="px-6 py-4 text-slate-600">{{ $item->created_at->format('M j, Y') }}</td>
                                <td class="px-6 py-4">
                                    <div class="inline-flex items-center gap-2">
                                        <span class="font-mono font-semibold text-slate-900">{{ $item->order_code }}</span>
                                        <button type="button" data-copy="{{ $item->order_code }}" data-copy-feedback="Order code copied"
                                            class="inline-flex cursor-pointer items-center gap-1 rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700"
                                            title="Copy order code">
                                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                            <span data-copy-label>Copy</span>
                                        </button>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $item->payment_method ?? '—' }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ number_format((float) ($item->total_amt ?? 0)) }} MMK</td>
                                <td class="px-6 py-4">
                                    @if ($item->status == 0)
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-amber-200/80">
                                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                Pending Review
                                            </span>
                                            <span class="text-xs text-slate-400">Awaiting verification</span>
                                        </div>
                                    @elseif ($item->status == 1)
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Confirmed
                                            </span>
                                            <span class="text-xs text-slate-500">Est. delivery: 3 days</span>
                                        </div>
                                    @else
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-700 ring-1 ring-red-200/80">
                                                <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                                Rejected
                                            </span>
                                            <span class="text-xs text-slate-400">Declined &mdash; contact support</span>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-14 text-center">
                                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                    </div>
                                    <p class="text-sm font-semibold text-slate-700">You haven't placed any orders yet</p>
                                    <p class="mt-0.5 text-xs text-slate-400">Once you check out, your orders will appear here.</p>
                                    <a href="{{ route('userHome') }}" class="mt-4 inline-flex rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700">
                                        Start shopping
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
