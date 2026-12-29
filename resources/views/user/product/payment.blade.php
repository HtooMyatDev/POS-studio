@extends('user.layouts.master')

@section('title', 'Checkout & Payment')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8">
            <a href="{{ route('cart') }}" class="text-sm font-medium text-slate-600 hover:text-emerald-600">&larr; Back to cart</a>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Checkout & Payment</h1>
            <p class="mt-1 text-sm text-slate-500">Transfer to one of the accounts below and upload your payslip screenshot.</p>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- Payment Accounts & Order Summary --}}
            <div class="space-y-6 lg:col-span-5">
                <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200/80">
                    <h2 class="text-base font-bold text-slate-900">Accepted Payment Accounts</h2>
                    <div class="mt-4 space-y-3">
                        @forelse ($payment as $info)
                            <div class="rounded-xl bg-slate-50/80 p-4 ring-1 ring-slate-200/70">
                                <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80">
                                    {{ $info->account_type }}
                                </span>
                                <p class="mt-2 text-sm font-semibold text-slate-900">{{ $info->account_name }}</p>
                                <p class="font-mono text-sm text-slate-600">{{ $info->account_number }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">No payment accounts configured yet. Please contact the store.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200/80">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-bold text-slate-900">Order Summary</h2>
                        <span class="rounded-lg bg-slate-100 px-2.5 py-1 font-mono text-xs font-semibold text-slate-700">{{ $orderCart[0]['order_code'] }}</span>
                    </div>
                    <ul class="mt-4 divide-y divide-slate-100 text-sm">
                        @foreach ($orderCart as $item)
                            <li class="flex justify-between py-2.5">
                                <span class="text-slate-700">{{ $item['product_name'] }} <span class="text-slate-400">&times; {{ $item['count'] }}</span></span>
                                <span class="font-medium text-slate-900">{{ number_format($item['unit_price'] * $item['count']) }} MMK</span>
                            </li>
                        @endforeach
                    </ul>
                    <dl class="mt-3 space-y-2 border-t border-slate-100 pt-3 text-sm">
                        <div class="flex justify-between text-slate-500">
                            <dt>Delivery fee</dt>
                            <dd>{{ number_format($orderCart[0]['shipping']) }} MMK</dd>
                        </div>
                        <div class="flex justify-between text-base font-bold">
                            <dt class="text-slate-900">Total Amount</dt>
                            <dd class="text-emerald-600">{{ number_format($orderCart[0]['total_amt']) }} MMK</dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Checkout Form --}}
            <div class="lg:col-span-7">
                <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200/80 sm:p-8">
                    <h2 class="text-lg font-bold text-slate-900">Delivery & Payment Proof</h2>

                    <form action="{{ route('product#order') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="userName" class="mb-1.5 block text-sm font-medium text-slate-700">Customer name</label>
                                <input id="userName" type="text" name="userName" readonly value="{{ Auth::user()->name }}"
                                    class="block w-full rounded-xl border-0 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-700 ring-1 ring-slate-200">
                                @error('userName')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="mb-1.5 block text-sm font-medium text-slate-700">Phone number</label>
                                <input id="phone" type="text" name="phone" value="{{ old('phone', Auth::user()->phone) }}" placeholder="09xxxxxxxx"
                                    class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('phone') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                                @error('phone')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="address" class="mb-1.5 block text-sm font-medium text-slate-700">Delivery address</label>
                            <input id="address" type="text" name="address" value="{{ old('address', Auth::user()->address) }}" placeholder="Street, township, city"
                                class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('address') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                            @error('address')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="paymentMethod" class="mb-1.5 block text-sm font-medium text-slate-700">Payment method</label>
                            <select id="paymentMethod" name="paymentMethod"
                                class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('paymentMethod') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                                <option value="">Choose payment method...</option>
                                @foreach ($payment as $item)
                                    <option value="{{ $item->account_type }}" @selected(old('paymentMethod') === $item->account_type)>
                                        {{ $item->account_type }} ({{ $item->account_name }})
                                    </option>
                                @endforeach
                            </select>
                            @error('paymentMethod')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="payslip" class="mb-1.5 block text-sm font-medium text-slate-700">Upload payslip screenshot</label>
                            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50/60 p-4">
                                <input id="payslip" type="file" name="payslip" accept="image/*" onchange="loadFile(event)"
                                    class="block w-full text-sm text-slate-600 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100">
                                <img id="output" alt="" class="mt-3 hidden max-h-48 rounded-xl object-contain ring-1 ring-slate-200" onload="this.classList.remove('hidden')">
                            </div>
                            @error('payslip')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                            class="flex w-full cursor-pointer items-center justify-center rounded-xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                            Place Order &middot; {{ number_format($orderCart[0]['total_amt']) }} MMK
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
