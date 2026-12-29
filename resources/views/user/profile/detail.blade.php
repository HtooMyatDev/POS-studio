@extends('user.layouts.master')

@section('title', 'My Profile')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-slate-200/80">
            <div class="h-24 bg-gradient-to-r from-emerald-100 via-teal-50 to-emerald-50"></div>
            <div class="px-6 pb-8 sm:px-8">
                <div class="-mt-12 flex flex-col items-start gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="flex items-end gap-4">
                        <img src="{{ asset(Auth::user()->profile ? 'profile/' . Auth::user()->profile : 'admin/img/undraw_profile.svg') }}"
                            alt="{{ Auth::user()->name }}"
                            class="h-24 w-24 rounded-2xl bg-white object-cover shadow-md ring-4 ring-white">
                        <div class="pb-1">
                            <h1 class="text-xl font-bold text-slate-900">{{ Auth::user()->name ?? Auth::user()->nickname }}</h1>
                            <span class="mt-1 inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80 uppercase">
                                {{ Auth::user()->role }}
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('profile#password#changePage') }}"
                            class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-200">
                            Change Password
                        </a>
                        <a href="{{ route('profile#editPage') }}"
                            class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                            Edit Profile
                        </a>
                    </div>
                </div>

                <dl class="mt-8 grid grid-cols-1 gap-5 border-t border-slate-100 pt-6 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold tracking-wider text-slate-400 uppercase">Email Address</dt>
                        <dd class="mt-1 text-sm font-medium text-slate-900">{{ Auth::user()->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold tracking-wider text-slate-400 uppercase">Phone Number</dt>
                        <dd class="mt-1 text-sm font-medium text-slate-900">{{ Auth::user()->phone ?: 'Not set' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-semibold tracking-wider text-slate-400 uppercase">Default Address</dt>
                        <dd class="mt-1 text-sm font-medium text-slate-900">{{ Auth::user()->address ?: 'Not set' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
@endsection
