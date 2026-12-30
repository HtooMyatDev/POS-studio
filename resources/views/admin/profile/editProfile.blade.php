@extends('admin.layouts.master')

@section('title', 'Edit Profile')
@section('page_title', 'Edit Profile')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('accountProfile') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 transition hover:text-emerald-600">
            &larr; Back to profile
        </a>

        <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200/80 sm:p-8">
            <h2 class="text-lg font-bold text-slate-900">Update Profile</h2>
            <p class="mt-1 text-sm text-slate-500">Manage your account information and avatar ({{ Auth::user()->role }}).</p>

            <form action="{{ route('updateProfile') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
                @csrf

                <div data-dropzone class="flex flex-col items-center gap-4 rounded-xl border border-dashed border-slate-300 bg-slate-50/50 p-5 transition sm:flex-row">
                    <img src="{{ \App\Support\Media::url(Auth::user()->profile, 'profile', 'admin/img/undraw_profile.svg') }}"
                        id="output" alt="Avatar"
                        class="h-20 w-20 shrink-0 rounded-2xl bg-white object-cover ring-1 ring-slate-200">
                    <div class="w-full space-y-1.5 text-center sm:text-left">
                        <label for="image" class="block text-sm font-semibold text-slate-700">Profile Photo</label>
                        <input id="image" type="file" name="image" accept="image/*" onchange="loadFile(event)"
                            class="block w-full text-sm text-slate-600 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100">
                        <p class="text-xs text-slate-400">Drag &amp; drop a photo here or browse.</p>
                        <p id="file-name-label" class="text-xs font-medium text-emerald-700"></p>
                        @error('image')
                            <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Full name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                            class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('name') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                        @error('name')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email address</label>
                        <input id="email" type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                            class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('email') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="mb-1.5 block text-sm font-medium text-slate-700">Phone number</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone', Auth::user()->phone) }}"
                            class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('phone') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                        @error('phone')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="address" class="mb-1.5 block text-sm font-medium text-slate-700">Address</label>
                        <input id="address" type="text" name="address" value="{{ old('address', Auth::user()->address) }}"
                            class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('address') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                        @error('address')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                        class="cursor-pointer rounded-xl bg-emerald-600 px-6 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                        Save Changes
                    </button>
                    <a href="{{ route('accountProfile') }}" class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-200">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
