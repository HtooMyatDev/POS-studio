@extends('admin.layouts.master')

@section('title', 'Create Admin Account')
@section('page_title', 'Create Admin Account')

@section('content')
    <div class="mx-auto max-w-lg">
        <a href="{{ route('adminList') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 transition hover:text-emerald-600">
            &larr; Back to admin list
        </a>

        <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200/80 sm:p-8">
            <h2 class="text-lg font-bold text-slate-900">New Admin Account</h2>
            <p class="mt-1 text-sm text-slate-500">Grant store staff access to manage products and orders.</p>

            <form action="{{ route('addAdmin') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Full name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Staff member name"
                        class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('name') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                    @error('name')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="staff@example.com"
                        class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('email') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                    <input id="password" type="password" name="password" placeholder="Minimum 6 characters"
                        class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('password') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="confirmPassword" class="mb-1.5 block text-sm font-medium text-slate-700">Confirm password</label>
                    <input id="confirmPassword" type="password" name="confirmPassword" placeholder="Repeat password"
                        class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('confirmPassword') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                    @error('confirmPassword')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                        class="cursor-pointer rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                        Create Admin Account
                    </button>
                    <a href="{{ route('adminList') }}" class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-200">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
