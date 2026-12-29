@extends('admin.layouts.master')

@section('title', 'Edit Payment Method')
@section('page_title', 'Edit Payment Method')

@section('content')
    <div class="mx-auto max-w-lg">
        <a href="{{ route('paymentPage') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 transition hover:text-emerald-600">
            &larr; Back to payment methods
        </a>

        <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200/80 sm:p-8">
            <h2 class="text-lg font-bold text-slate-900">Update Payment Information</h2>
            <p class="mt-1 text-sm text-slate-500">Modify the account details shown at checkout.</p>

            <form action="{{ route('editPayment', $data->id) }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="accountType" class="mb-1.5 block text-sm font-medium text-slate-700">Provider / Type</label>
                    <input id="accountType" type="text" name="accountType"
                        value="{{ old('accountType', $data->account_type) }}"
                        class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('accountType') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                    @error('accountType')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="accountName" class="mb-1.5 block text-sm font-medium text-slate-700">Account name</label>
                    <input id="accountName" type="text" name="accountName"
                        value="{{ old('accountName', $data->account_name) }}"
                        class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('accountName') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                    @error('accountName')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="accountNumber" class="mb-1.5 block text-sm font-medium text-slate-700">Account number</label>
                    <input id="accountNumber" type="text" name="accountNumber"
                        value="{{ old('accountNumber', $data->account_number) }}"
                        class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('accountNumber') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                    @error('accountNumber')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                        class="cursor-pointer rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                        Save Changes
                    </button>
                    <a href="{{ route('paymentPage') }}" class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-200">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
