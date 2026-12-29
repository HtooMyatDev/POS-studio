@extends('admin.layouts.master')

@section('title', 'Order Details')
@section('page_title', 'Order ' . $data[0]->order_code)

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('orderList') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 transition hover:text-emerald-600">
                &larr; Back to order board
            </a>

            <div>
                @if ($data[0]->status == 0)
                    <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-amber-200/80">Pending Review</span>
                @elseif ($data[0]->status == 1)
                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80">
                        Confirmed{{ $data[0]->confirmed_by ? ' by ' . $data[0]->confirmed_by : '' }}
                    </span>
                @else
                    <span class="inline-flex items-center rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700 ring-1 ring-red-200/80">
                        Rejected{{ $data[0]->decline_by ? ' by ' . $data[0]->decline_by : '' }}
                    </span>
                @endif
            </div>
        </div>

        {{-- Info Cards --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200/80">
                <h2 class="text-base font-bold text-slate-900">Customer & Delivery Information</h2>
                <dl class="mt-4 divide-y divide-slate-100 text-sm">
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Customer</dt>
                        <dd class="font-semibold text-slate-900">{{ $data[0]->user_name ?? 'Guest' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Phone</dt>
                        <dd class="font-medium text-slate-900">
                            {{ $data[0]->user_phone ?: '—' }}
                            @if ($paymentHistory && $paymentHistory->phone && $paymentHistory->phone !== $data[0]->user_phone)
                                <span class="text-slate-400">/</span> {{ $paymentHistory->phone }}
                            @endif
                        </dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Delivery Address</dt>
                        <dd class="text-right font-medium text-slate-900">{{ $paymentHistory->address ?? $data[0]->user_addr ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Order Code</dt>
                        <dd class="font-mono font-semibold text-emerald-600" id="orderCode">{{ $data[0]->order_code }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Order Date</dt>
                        <dd class="font-medium text-slate-900">{{ $data[0]->created_at->format('M j, Y g:i A') }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Total Amount</dt>
                        <dd class="text-right">
                            <span class="text-base font-bold text-slate-900">{{ number_format((float) ($paymentHistory->total_amt ?? 0)) }} MMK</span>
                            <span class="block text-xs text-slate-400">Includes 2,500 MMK delivery fee</span>
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200/80">
                <h2 class="text-base font-bold text-slate-900">Payment Proof</h2>
                @if ($paymentHistory)
                    <dl class="mt-4 divide-y divide-slate-100 text-sm">
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-slate-500">Method</dt>
                            <dd class="font-semibold text-emerald-700">{{ $paymentHistory->payment_method }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-slate-500">Submitted</dt>
                            <dd class="font-medium text-slate-900">{{ $paymentHistory->created_at?->format('M j, Y g:i A') }}</dd>
                        </div>
                    </dl>
                    <div class="mt-4">
                        <p class="mb-2 text-xs font-semibold tracking-wider text-slate-500 uppercase">Payslip Image</p>
                        <a href="{{ \App\Support\Media::url($paymentHistory->payslip_image, 'payslip') }}" target="_blank" class="block overflow-hidden rounded-xl ring-1 ring-slate-200">
                            <img src="{{ \App\Support\Media::url($paymentHistory->payslip_image, 'payslip') }}" alt="Payslip"
                                class="max-h-64 w-full bg-slate-50 object-contain">
                        </a>
                    </div>
                @else
                    <p class="mt-6 text-sm text-slate-500">No payment history recorded for this order.</p>
                @endif
            </div>
        </div>

        {{-- Items Table --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-slate-200/80">
            <div class="border-b border-slate-100 px-6 py-4">
                <h2 class="text-base font-bold text-slate-900">Order Items</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50/80 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th class="px-6 py-3.5">Product</th>
                            <th class="px-6 py-3.5">Qty</th>
                            <th class="px-6 py-3.5">Available Stock</th>
                            <th class="px-6 py-3.5">Unit Price</th>
                            <th class="px-6 py-3.5 text-right">Line Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($data as $item)
                            <tr>
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ \App\Support\Media::url($item->product_photo, 'products', 'master/images.png') }}" alt="{{ $item->product_name ?? 'Deleted product' }}"
                                            class="h-12 w-12 shrink-0 rounded-xl object-cover ring-1 ring-slate-200">
                                        <span class="font-semibold text-slate-900">{{ $item->product_name ?? 'Deleted product' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5 font-medium text-slate-900">
                                    {{ $item->order_count }}
                                    @if ($item->stock === null || $item->order_count > $item->stock)
                                        <span class="ml-1.5 rounded-full bg-red-50 px-2 py-0.5 text-xs font-semibold text-red-700 ring-1 ring-red-200">Insufficient</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $item->stock ?? 0 }}</td>
                                <td class="px-6 py-3.5 text-slate-600">{{ number_format((float) ($item->product_price ?? 0)) }} MMK</td>
                                <td class="px-6 py-3.5 text-right font-semibold text-slate-900">{{ number_format((float) (($item->product_price ?? 0) * $item->order_count)) }} MMK</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($data[0]->status != 1)
                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 bg-slate-50/50 px-6 py-4">
                    @if ($finalStatus)
                        <p class="mr-auto text-xs font-medium text-red-600">Cannot confirm: one or more items exceed available stock.</p>
                    @endif
                    <button type="button" id="btn-cancel"
                        class="cursor-pointer rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-red-600 ring-1 ring-red-200 transition hover:bg-red-50">
                        Reject Order
                    </button>
                    <button type="button" id="btn-confirm" @disabled($finalStatus)
                        class="cursor-pointer rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50">
                        Confirm Order
                    </button>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('scriptSourceCode')
    <script>
        const orderCode = document.getElementById('orderCode')?.textContent?.trim();
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        document.getElementById('btn-confirm')?.addEventListener('click', async function () {
            this.disabled = true;
            const res = await fetch('{{ route('orderConfirm') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ order_code: orderCode }),
            });

            if (res.ok) {
                location.href = '{{ route('orderList') }}';
            } else {
                const err = await res.json().catch(() => ({}));
                alert(err.message || 'Unable to confirm order.');
                this.disabled = false;
            }
        });

        document.getElementById('btn-cancel')?.addEventListener('click', async function () {
            if (!confirm('Reject this order?')) return;
            this.disabled = true;
            const res = await fetch('{{ route('orderCancel') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ orderCode: orderCode }),
            });

            if (res.ok) {
                location.href = '{{ route('orderList') }}';
            } else {
                alert('Unable to reject order.');
                this.disabled = false;
            }
        });
    </script>
@endsection
