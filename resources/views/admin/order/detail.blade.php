@extends('admin.layouts.master')

@section('title', 'Order Details')
@section('page_title', 'Order ' . $data[0]->order_code)

@section('content')
    <div class="space-y-6" x-data="{ payslipOpen: false }">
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
                        <dd class="flex flex-wrap items-center justify-end gap-2 font-medium text-slate-900">
                            <span>
                                {{ $data[0]->user_phone ?: '—' }}
                                @if ($paymentHistory && $paymentHistory->phone && $paymentHistory->phone !== $data[0]->user_phone)
                                    <span class="text-slate-400">/</span> {{ $paymentHistory->phone }}
                                @endif
                            </span>
                            @php $copyPhone = $paymentHistory?->phone ?: $data[0]->user_phone; @endphp
                            @if ($copyPhone)
                                <button type="button" data-copy="{{ $copyPhone }}" data-copy-feedback="Phone number copied"
                                    class="inline-flex cursor-pointer items-center gap-1 rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700"
                                    title="Copy phone number">
                                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                    <span data-copy-label>Copy</span>
                                </button>
                            @endif
                        </dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Delivery Address</dt>
                        <dd class="text-right font-medium text-slate-900">{{ $paymentHistory->address ?? $data[0]->user_addr ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Order Code</dt>
                        <dd class="flex items-center gap-2">
                            <span class="font-mono font-semibold text-emerald-600" id="orderCode">{{ $data[0]->order_code }}</span>
                            <button type="button" data-copy="{{ $data[0]->order_code }}" data-copy-feedback="Order code copied"
                                class="inline-flex cursor-pointer items-center gap-1 rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700"
                                title="Copy order code">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                <span data-copy-label>Copy</span>
                            </button>
                        </dd>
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
                        @php $payslipUrl = \App\Support\Media::url($paymentHistory->payslip_image, 'payslip'); @endphp
                        <button type="button" @click="payslipOpen = true"
                            class="group relative block w-full cursor-zoom-in overflow-hidden rounded-xl ring-1 ring-slate-200 transition hover:ring-emerald-400">
                            <img src="{{ $payslipUrl }}" alt="Payslip"
                                class="max-h-64 w-full bg-slate-50 object-contain transition duration-200 group-hover:scale-[1.02]">
                            <span class="pointer-events-none absolute right-2.5 bottom-2.5 inline-flex items-center gap-1 rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-semibold text-slate-700 shadow-xs ring-1 ring-slate-200/80 transition group-hover:text-emerald-700">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                                Click to zoom
                            </span>
                        </button>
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

        @if ($paymentHistory)
            {{-- Light Payslip Lightbox Modal --}}
            <div x-show="payslipOpen" x-transition.opacity x-cloak
                class="fixed inset-0 z-50 flex items-center justify-center bg-slate-500/40 p-4 backdrop-blur-xs"
                @keydown.escape.window="payslipOpen = false" role="dialog" aria-modal="true" aria-label="Payslip preview">
                <div @click.outside="payslipOpen = false"
                    class="pos-animate-in flex max-h-[92vh] w-full max-w-3xl flex-col overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-200">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Payslip &mdash; {{ $data[0]->order_code }}</h3>
                            <p class="text-xs text-slate-500">{{ $paymentHistory->payment_method }} &middot; {{ number_format((float) ($paymentHistory->total_amt ?? 0)) }} MMK</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ $payslipUrl }}" target="_blank" rel="noopener"
                                class="inline-flex items-center gap-1 rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700">
                                Open in new tab
                            </a>
                            <button type="button" @click="payslipOpen = false"
                                class="cursor-pointer rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Close preview">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="flex-1 overflow-auto bg-slate-50 p-4">
                        <img src="{{ $payslipUrl }}" alt="Payslip full preview" class="mx-auto max-h-[75vh] w-auto rounded-xl object-contain shadow-xs ring-1 ring-slate-200">
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('scriptSourceCode')
    <script>
        const orderCode = document.getElementById('orderCode')?.textContent?.trim();
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        document.getElementById('btn-confirm')?.addEventListener('click', async function () {
            const origText = this.textContent;
            this.disabled = true;
            this.textContent = 'Confirming...';
            try {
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
                    window.posToast(err.message || 'Unable to confirm order.', 'error');
                    this.disabled = false;
                    this.textContent = origText;
                }
            } catch {
                window.posToast('Network error while confirming order.', 'error');
                this.disabled = false;
                this.textContent = origText;
            }
        });

        document.getElementById('btn-cancel')?.addEventListener('click', async function () {
            const confirmed = await window.posConfirm({
                title: 'Reject Order?',
                message: `Reject order ${orderCode}? The customer will see this order as rejected.`,
                confirmLabel: 'Reject Order',
                tone: 'danger',
            });
            if (!confirmed) return;

            const origText = this.textContent;
            this.disabled = true;
            this.textContent = 'Rejecting...';
            try {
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
                    window.posToast('Unable to reject order.', 'error');
                    this.disabled = false;
                    this.textContent = origText;
                }
            } catch {
                window.posToast('Network error while rejecting order.', 'error');
                this.disabled = false;
                this.textContent = origText;
            }
        });
    </script>
@endsection
