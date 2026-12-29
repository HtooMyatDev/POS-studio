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
                                <td class="px-6 py-4 font-mono font-semibold text-slate-900">{{ $item->order_code }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $item->payment_method ?? '—' }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ number_format((float) ($item->total_amt ?? 0)) }} MMK</td>
                                <td class="px-6 py-4">
                                    @if ($item->status == 0)
                                        <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-amber-200/80">Pending Review</span>
                                    @elseif ($item->status == 1)
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80">Confirmed</span>
                                            <span class="text-xs text-slate-500">Est. delivery: 3 days</span>
                                        </div>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-700 ring-1 ring-red-200/80">Rejected</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">
                                    You haven't placed any orders yet.
                                    <a href="{{ route('userHome') }}" class="font-semibold text-emerald-600 hover:underline">Start shopping</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
