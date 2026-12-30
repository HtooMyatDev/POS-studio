@extends('admin.layouts.master')

@section('title', 'Payment Methods')
@section('page_title', 'Payment Methods')

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Create Form --}}
        <div class="lg:col-span-4">
            <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200/80">
                <h2 class="text-base font-bold text-slate-900">Add Payment Method</h2>
                <p class="mt-1 text-xs text-slate-500">Customers will see these accounts during checkout.</p>

                <form action="{{ route('createPayment') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="accountType" class="mb-1.5 block text-sm font-medium text-slate-700">Provider / Type</label>
                        <input id="accountType" type="text" name="accountType" value="{{ old('accountType') }}"
                            placeholder="e.g. KBZPay, WavePay, Bank"
                            class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('accountType') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                        @error('accountType')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="accountName" class="mb-1.5 block text-sm font-medium text-slate-700">Account name</label>
                        <input id="accountName" type="text" name="accountName" value="{{ old('accountName') }}"
                            placeholder="Account holder name"
                            class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('accountName') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                        @error('accountName')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="accountNumber" class="mb-1.5 block text-sm font-medium text-slate-700">Account number</label>
                        <input id="accountNumber" type="text" name="accountNumber" value="{{ old('accountNumber') }}"
                            placeholder="09xxxxxxxx or account number"
                            class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('accountNumber') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                        @error('accountNumber')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="inline-flex w-full cursor-pointer items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                        Add Method
                    </button>
                </form>
            </div>
        </div>

        {{-- Table --}}
        <div class="lg:col-span-8">
            <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-slate-200/80">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <h2 class="text-base font-bold text-slate-900">Configured Accounts</h2>
                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">{{ $accounts->total() }} total</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50/80 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                            <tr>
                                <th class="px-6 py-3">Type</th>
                                <th class="px-6 py-3">Account Name</th>
                                <th class="px-6 py-3">Account Number</th>
                                <th class="px-6 py-3">Created</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($accounts as $item)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="px-6 py-3.5">
                                        <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80">{{ $item->account_type }}</span>
                                    </td>
                                    <td class="px-6 py-3.5 font-semibold text-slate-900">{{ $item->account_name }}</td>
                                    <td class="px-6 py-3.5">
                                        <div class="inline-flex items-center gap-2">
                                            <span class="font-mono text-slate-600">{{ $item->account_number }}</span>
                                            <button type="button" data-copy="{{ $item->account_number }}" data-copy-feedback="Account number copied"
                                                class="inline-flex cursor-pointer items-center gap-1 rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700"
                                                title="Copy account number">
                                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                                <span data-copy-label>Copy</span>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3.5 text-slate-500">{{ $item->created_at?->format('M j, Y') }}</td>
                                    <td class="px-6 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('editPaymentPage', $item->id) }}"
                                                class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200 transition hover:bg-emerald-50">
                                                Edit
                                            </a>
                                            <a href="{{ route('deletePayment', $item->id) }}"
                                                data-pos-confirm="Delete payment method '{{ $item->account_type }} ({{ $item->account_name }})'?"
                                                data-pos-confirm-title="Delete Payment Method?"
                                                data-pos-confirm-label="Delete"
                                                class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-red-700 ring-1 ring-red-200 transition hover:bg-red-50">
                                                Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="mx-auto mb-2.5 flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                                        </div>
                                        <p class="text-sm font-semibold text-slate-700">No payment methods configured</p>
                                        <p class="mt-0.5 text-xs text-slate-400">Add a bank or wallet account on the left for customer checkout.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($accounts->hasPages())
                    <div class="border-t border-slate-100 px-6 py-4">
                        {{ $accounts->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
