@extends('user.layouts.master')

@section('title', 'Contact Us')

@section('content')
    <div class="mx-auto max-w-2xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-8 text-center">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Contact Support</h1>
            <p class="mt-2 text-sm text-slate-500">Have a question about an order or product? Send a message directly to our team.</p>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200/80 sm:p-8">
            <form action="{{ route('contact') }}" method="POST" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="senderName" class="mb-1.5 block text-sm font-medium text-slate-700">Your name</label>
                        <input id="senderName" type="text" readonly value="{{ Auth::user()->name }}"
                            class="block w-full rounded-xl border-0 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-600 ring-1 ring-slate-200">
                    </div>

                    <div>
                        <label for="title" class="mb-1.5 block text-sm font-medium text-slate-700">Subject</label>
                        <input id="title" type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Order inquiry"
                            class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('title') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">
                        @error('title')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="message" class="mb-1.5 block text-sm font-medium text-slate-700">Message</label>
                    <textarea id="message" name="message" rows="5" placeholder="Write your message here..."
                        class="block w-full rounded-xl border-0 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 ring-1 ring-inset transition focus:bg-white focus:ring-2 focus:ring-inset @error('message') ring-red-400 focus:ring-red-500 @else ring-slate-200 focus:ring-emerald-600 @enderror">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="flex w-full cursor-pointer items-center justify-center rounded-xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                    Send Message
                </button>
            </form>
        </div>
    </div>
@endsection
