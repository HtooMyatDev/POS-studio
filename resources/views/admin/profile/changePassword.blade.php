@extends('admin.layouts.master')

@section('title', 'Change Password')
@section('page_title', 'Change Password')

@section('content')
    <div class="mx-auto max-w-lg">
        <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200/80 sm:p-8">
            <h2 class="text-lg font-bold text-slate-900">Update Password</h2>
            <p class="mt-1 text-sm text-slate-500">Choose a strong password to keep your account secure.</p>

            <form action="{{ route('passwordChange') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="oldPassword" class="mb-1.5 block text-sm font-medium text-slate-700">Current password</label>
                    <input id="oldPassword" type="password" name="oldPassword" placeholder="Enter current password"
                        class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('oldPassword') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                    @error('oldPassword')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="newPassword" class="mb-1.5 block text-sm font-medium text-slate-700">New password</label>
                    <input id="newPassword" type="password" name="newPassword" placeholder="Minimum 6 characters"
                        class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('newPassword') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                    @error('newPassword')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="confirmPassword" class="mb-1.5 block text-sm font-medium text-slate-700">Confirm new password</label>
                    <input id="confirmPassword" type="password" name="confirmPassword" placeholder="Repeat new password"
                        class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('confirmPassword') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                    @error('confirmPassword')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="cursor-pointer rounded-xl bg-emerald-600 px-6 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                        Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
