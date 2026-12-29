@extends('admin.layouts.master')

@section('title', 'Sale Information')
@section('page_title', 'Confirmed Sales')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-500">All confirmed orders and verified payment details.</p>
            <form action="{{ route('saleInfo') }}" method="GET" class="flex items-center gap-2">
                <input type="text" name="searchKey" value="{{ request('searchKey') }}" placeholder="Search order, customer, payment..."
                    class="w-full rounded-xl border-0 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 ring-1 ring-slate-200 transition focus:ring-2 focus:ring-emerald-600 sm:w-72">
                <button type="submit" class="cursor-pointer rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Search
                </button>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-slate-200/80">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50/80 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th class="px-6 py-3.5">Order Code</th>
                            <th class="px-6 py-3.5">Total Amount</th>
                            <th class="px-6 py-3.5">Customer</th>
                            <th class="px-6 py-3.5">Address</th>
                            <th class="px-6 py-3.5">Phone</th>
                            <th class="px-6 py-3.5">Payment</th>
                            <th class="px-6 py-3.5">Confirmed By</th>
                            <th class="px-6 py-3.5">Confirmed At</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($information as $item)
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="px-6 py-3.5 font-semibold text-emerald-600">
                                    <a href="{{ route('orderDetail', $item->order_code) }}" class="hover:underline">{{ $item->order_code }}</a>
                                </td>
                                <td class="px-6 py-3.5 font-bold text-slate-900">{{ number_format((float) ($item->total_amt ?? 0)) }} MMK</td>
                                <td class="px-6 py-3.5 font-medium text-slate-900">{{ $item->user_name ?? '—' }}</td>
                                <td class="max-w-xs truncate px-6 py-3.5 text-slate-600">{{ $item->address ?? '—' }}</td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $item->phone ?? '—' }}</td>
                                <td class="px-6 py-3.5">
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80">{{ $item->payment_method ?? '—' }}</span>
                                </td>
                                <td class="px-6 py-3.5 text-slate-700">{{ $item->confirmed_by ?? '—' }}</td>
                                <td class="px-6 py-3.5 text-slate-500">{{ $item->updated_at->format('M j, Y g:i A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-sm text-slate-500">No confirmed sales yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
