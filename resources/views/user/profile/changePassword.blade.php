@extends('user.layouts.master')

@section('title', 'Change Password')

@section('content')
    <div class="mx-auto max-w-lg px-4 py-12 sm:px-6 lg:px-8">
        <a href="{{ route('profile#detail') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 transition hover:text-emerald-600">
            &larr; Back to profile
        </a>

        <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200/80 sm:p-8">
            <h1 class="text-lg font-bold text-slate-900">Change Password</h1>
            <p class="mt-1 text-sm text-slate-500">
                @if (Auth::user()->password === null)
                    Set a password for your social login account.
                @else
                    Update your password to keep your account secure.
                @endif
            </p>

            <form action="{{ route('profile#password#change') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                @if (Auth::user()->password !== null)
                    <div x-data="{ show: false }">
                        <label for="oldPassword" class="mb-1.5 block text-sm font-medium text-slate-700">Current password</label>
                        <div class="relative">
                            <input id="oldPassword" :type="show ? 'text' : 'password'" name="oldPassword" placeholder="Enter current password"
                                class="block w-full rounded-xl border-0 bg-slate-50/70 py-2.5 pr-11 pl-3.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('oldPassword') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                            <button type="button" @click="show = !show" :aria-label="show ? 'Hide password' : 'Show password'"
                                class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3.5 text-slate-400 transition hover:text-slate-600">
                                <svg x-show="!show" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg x-show="show" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                            </button>
                        </div>
                        @error('oldPassword')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <div x-data="{ show: false }" class="space-y-4">
                    <div>
                        <label for="newPassword" class="mb-1.5 block text-sm font-medium text-slate-700">New password</label>
                        <div class="relative">
                            <input id="newPassword" :type="show ? 'text' : 'password'" name="newPassword" placeholder="Minimum 6 characters"
                                class="block w-full rounded-xl border-0 bg-slate-50/70 py-2.5 pr-11 pl-3.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('newPassword') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                            <button type="button" @click="show = !show" :aria-label="show ? 'Hide passwords' : 'Show passwords'"
                                class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3.5 text-slate-400 transition hover:text-slate-600">
                                <svg x-show="!show" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg x-show="show" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                            </button>
                        </div>
                        @error('newPassword')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="confirmPassword" class="mb-1.5 block text-sm font-medium text-slate-700">Confirm new password</label>
                        <input id="confirmPassword" :type="show ? 'text' : 'password'" name="confirmPassword" placeholder="Repeat new password"
                            class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('confirmPassword') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                        @error('confirmPassword')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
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
