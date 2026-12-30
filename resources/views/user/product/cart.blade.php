@extends('user.layouts.master')

@section('title', 'Shopping Cart')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Shopping Cart</h1>
                <p class="mt-1 text-sm text-slate-500">Review your items and adjust quantities before checkout.</p>
            </div>
            <a href="{{ route('userHome') }}" class="text-sm font-semibold text-emerald-600 hover:underline">&larr; Continue shopping</a>
        </div>

        @if ($products->count() > 0)
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                {{-- Cart Table --}}
                <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-slate-200/80 lg:col-span-8">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm" id="productTable">
                            <thead class="bg-slate-50/80 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                                <tr>
                                    <th class="px-6 py-3.5">Product</th>
                                    <th class="px-6 py-3.5">Price</th>
                                    <th class="px-6 py-3.5">Quantity</th>
                                    <th class="px-6 py-3.5">Total</th>
                                    <th class="px-6 py-3.5 text-right">Remove</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($products as $item)
                                    <tr data-product-id="{{ $item->product_id }}" data-cart-id="{{ $item->cart_id }}" data-price="{{ $item->price }}">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3.5">
                                                <img src="{{ \App\Support\Media::url($item->photo, 'products') }}" alt="{{ $item->name }}"
                                                    class="h-14 w-14 shrink-0 rounded-xl object-cover ring-1 ring-slate-200">
                                                <div>
                                                    <a href="{{ route('product#detail', $item->product_id) }}" class="font-semibold text-slate-900 hover:text-emerald-600">
                                                        {{ $item->name }}
                                                    </a>
                                                    <p class="text-xs text-slate-400">{{ $item->stock }} available</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-medium text-slate-700">{{ number_format($item->price) }} MMK</td>
                                        <td class="px-6 py-4">
                                            <div class="inline-flex items-center rounded-xl bg-slate-50 ring-1 ring-slate-200">
                                                <button type="button" class="btn-minus cursor-pointer px-3 py-1.5 text-slate-600 hover:text-slate-900">&minus;</button>
                                                <input type="number" min="1" max="{{ max(1, $item->stock) }}" value="{{ $item->qty }}"
                                                    class="qty w-12 border-0 bg-transparent text-center text-sm font-semibold text-slate-900 focus:ring-0">
                                                <button type="button" class="btn-plus cursor-pointer px-3 py-1.5 text-slate-600 hover:text-slate-900">+</button>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-bold text-slate-900 line-total">{{ number_format($item->price * $item->qty) }} MMK</td>
                                        <td class="px-6 py-4 text-right">
                                            <button type="button" class="btn-remove cursor-pointer rounded-lg p-2 text-slate-400 transition hover:bg-red-50 hover:text-red-600" aria-label="Remove item">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Summary --}}
                <div class="lg:col-span-4">
                    <div class="sticky top-24 rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200/80">
                        <h2 class="text-lg font-bold text-slate-900">Order Summary</h2>
                        <dl class="mt-5 space-y-3 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-slate-500">Subtotal</dt>
                                <dd class="font-semibold text-slate-900" id="subTotal">{{ number_format($total) }} MMK</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-slate-500">Delivery fee (flat rate)</dt>
                                <dd class="font-medium text-slate-700">2,500 MMK</dd>
                            </div>
                            <div class="flex justify-between border-t border-slate-100 pt-3 text-base">
                                <dt class="font-bold text-slate-900">Total</dt>
                                <dd class="font-bold text-emerald-600" id="finalTotal">{{ number_format($total + 2500) }} MMK</dd>
                            </div>
                        </dl>

                        <button type="button" id="btn-checkout"
                            class="mt-6 flex w-full cursor-pointer items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                            Proceed to Checkout
                        </button>
                        <p class="mt-3 text-center text-xs text-slate-400">Final totals are verified securely on checkout.</p>
                    </div>
                </div>
            </div>
        @else
            <div class="rounded-2xl bg-white px-6 py-16 text-center shadow-xs ring-1 ring-slate-200/80">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                </div>
                <h2 class="text-lg font-bold text-slate-900">Your cart is empty</h2>
                <p class="mt-1 text-sm text-slate-500">Explore our catalog and add items to place an order.</p>
                <a href="{{ route('userHome') }}" class="mt-6 inline-flex rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                    Browse Products
                </a>
            </div>
        @endif
    </div>
@endsection

@section('jQuery')
    <script>
        const SHIPPING_FEE = 2500;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function formatMmk(amount) {
            return Number(amount).toLocaleString('en-US') + ' MMK';
        }

        function recalcTotals() {
            let subtotal = 0;
            document.querySelectorAll('#productTable tbody tr').forEach((row) => {
                const price = Number(row.dataset.price);
                const qtyInput = row.querySelector('.qty');
                const max = parseInt(qtyInput.max, 10) || 999;
                let qty = parseInt(qtyInput.value, 10) || 1;
                if (qty > max) {
                    qty = max;
                    window.posToast(`Only ${max} available in stock.`, 'info');
                }
                qty = Math.max(1, qty);
                qtyInput.value = qty;
                const line = price * qty;
                row.querySelector('.line-total').textContent = formatMmk(line);
                subtotal += line;
            });
            document.getElementById('subTotal').textContent = formatMmk(subtotal);
            document.getElementById('finalTotal').textContent = formatMmk(subtotal + SHIPPING_FEE);
        }

        document.querySelectorAll('#productTable tbody tr').forEach((row) => {
            const qtyInput = row.querySelector('.qty');
            row.querySelector('.btn-plus')?.addEventListener('click', () => {
                const max = parseInt(qtyInput.max, 10) || 999;
                const current = parseInt(qtyInput.value, 10) || 1;
                if (current >= max) {
                    window.posToast(`Only ${max} available in stock.`, 'info');
                    return;
                }
                qtyInput.value = current + 1;
                recalcTotals();
            });
            row.querySelector('.btn-minus')?.addEventListener('click', () => {
                qtyInput.value = Math.max(1, (parseInt(qtyInput.value, 10) || 1) - 1);
                recalcTotals();
            });
            qtyInput?.addEventListener('change', recalcTotals);

            row.querySelector('.btn-remove')?.addEventListener('click', async function () {
                this.disabled = true;
                row.classList.add('opacity-50');
                try {
                    const res = await fetch('{{ route('deleteCart') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ cartId: Number(row.dataset.cartId) }),
                    });
                    if (res.ok) {
                        location.reload();
                    } else {
                        row.classList.remove('opacity-50');
                        this.disabled = false;
                        window.posToast('Could not remove item. Please try again.', 'error');
                    }
                } catch {
                    row.classList.remove('opacity-50');
                    this.disabled = false;
                    window.posToast('Network error while removing item.', 'error');
                }
            });
        });

        document.getElementById('btn-checkout')?.addEventListener('click', async function () {
            const items = [];
            document.querySelectorAll('#productTable tbody tr').forEach((row) => {
                items.push({
                    product_id: Number(row.dataset.productId),
                    qty: Math.max(1, parseInt(row.querySelector('.qty').value, 10) || 1),
                });
            });

            const origHtml = this.innerHTML;
            this.disabled = true;
            this.classList.add('opacity-80', 'cursor-wait');
            this.innerHTML = '<span class="inline-flex items-center gap-2"><svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle class="opacity-30" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"/><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4z"/></svg><span>Preparing checkout...</span></span>';

            try {
                const res = await fetch('{{ route('product#store#cart') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ items }),
                });

                if (res.ok) {
                    location.href = '{{ route('product#payment') }}';
                } else {
                    const err = await res.json().catch(() => ({}));
                    window.posToast(err.message || 'Unable to proceed to checkout.', 'error');
                    this.disabled = false;
                    this.classList.remove('opacity-80', 'cursor-wait');
                    this.innerHTML = origHtml;
                }
            } catch {
                window.posToast('Network error while preparing checkout.', 'error');
                this.disabled = false;
                this.classList.remove('opacity-80', 'cursor-wait');
                this.innerHTML = origHtml;
            }
        });
    </script>
@endsection
