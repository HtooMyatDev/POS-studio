@extends('admin.layouts.master')

@section('title', 'Order Board')
@section('page_title', 'Order Board')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-500">Review incoming orders, verify payslips, and update fulfillment status.</p>
            <form action="{{ route('orderList') }}" method="GET" class="flex items-center gap-2">
                <div class="relative flex-1 sm:flex-initial">
                    <input type="text" data-search-input name="searchKey" value="{{ request('searchKey') }}" placeholder="Search order code or customer..."
                        class="w-full rounded-xl border-0 bg-white py-2 pr-9 pl-3.5 text-sm text-slate-900 placeholder:text-slate-400 ring-1 ring-slate-200 transition focus:ring-2 focus:ring-emerald-600 sm:w-64">
                    <kbd class="pointer-events-none absolute top-1/2 right-2.5 hidden -translate-y-1/2 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-400 ring-1 ring-slate-200 sm:inline-block">/</kbd>
                </div>
                <button type="submit" class="cursor-pointer rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Search
                </button>
                @if (request('searchKey'))
                    <a href="{{ route('orderList') }}" class="rounded-xl bg-slate-100 px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-200 hover:text-slate-900">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-slate-200/80">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50/80 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th class="px-6 py-3.5">Date</th>
                            <th class="px-6 py-3.5">Order Code</th>
                            <th class="px-6 py-3.5">Customer</th>
                            <th class="px-6 py-3.5">Payment</th>
                            <th class="px-6 py-3.5">Total</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($orderList as $item)
                            <tr class="transition hover:bg-slate-50/60" data-order-code="{{ $item->order_code }}">
                                <td class="px-6 py-3.5 text-slate-500">{{ $item->created_at->format('M j, Y') }}</td>
                                <td class="px-6 py-3.5 font-semibold text-emerald-600">
                                    <a href="{{ route('orderDetail', $item->order_code) }}" class="hover:underline">{{ $item->order_code }}</a>
                                </td>
                                <td class="px-6 py-3.5 font-medium text-slate-900">{{ $item->user_name ?? 'Guest' }}</td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $item->payment_method ?? '—' }}</td>
                                <td class="px-6 py-3.5 font-semibold text-slate-900">{{ number_format((float) ($item->total_amt ?? 0)) }} MMK</td>
                                <td class="px-6 py-3.5">
                                    <select @disabled($item->status == 1)
                                        onchange="updateOrderStatus('{{ $item->order_code }}', this.value, this)"
                                        class="rounded-lg border-0 py-1.5 pr-8 pl-2.5 text-xs font-semibold ring-1 ring-inset transition focus:ring-2
                                        @if ($item->status == 0) bg-amber-50 text-amber-700 ring-amber-200 focus:ring-amber-500
                                        @elseif ($item->status == 1) bg-emerald-50 text-emerald-700 ring-emerald-200 cursor-not-allowed
                                        @else bg-red-50 text-red-700 ring-red-200 focus:ring-red-500 @endif">
                                        <option value="0" @selected($item->status == 0)>Pending</option>
                                        <option value="1" @selected($item->status == 1)>Confirmed</option>
                                        <option value="2" @selected($item->status == 2)>Rejected</option>
                                    </select>
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    <a href="{{ route('orderDetail', $item->order_code) }}"
                                        class="rounded-lg px-3 py-1.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200 transition hover:bg-emerald-50">
                                        Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="mx-auto mb-2.5 flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                    </div>
                                    <p class="text-sm font-semibold text-slate-700">No orders found</p>
                                    <p class="mt-0.5 text-xs text-slate-400">
                                        @if (request('searchKey'))
                                            No orders match "{{ request('searchKey') }}".
                                            <a href="{{ route('orderList') }}" class="font-semibold text-emerald-600 hover:underline">Clear search</a>
                                        @else
                                            New customer orders will appear here.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scriptSourceCode')
    <script>
        async function updateOrderStatus(orderCode, status, selectEl) {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            selectEl.disabled = true;

            try {
                const res = await fetch('{{ route('changeStatus') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                    body: JSON.stringify({ order_code: orderCode, status: Number(status) }),
                });

                if (!res.ok) {
                    const data = await res.json().catch(() => ({}));
                    window.posToast(data.message || 'Could not update order status.', 'error');
                    selectEl.disabled = false;
                    setTimeout(() => location.reload(), 1200);
                    return;
                }
                location.reload();
            } catch (e) {
                window.posToast('Network error while updating order status.', 'error');
                selectEl.disabled = false;
            }
        }
    </script>
@endsection
