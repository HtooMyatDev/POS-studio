@extends('admin.layouts.master')

@section('title', 'Admin Accounts')
@section('page_title', 'Admin Accounts')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('addAdminPage') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Admin
                </a>
                <a href="{{ route('userList') }}"
                    class="rounded-xl bg-white px-3.5 py-2 text-sm font-medium text-slate-700 ring-1 ring-slate-200 transition hover:bg-slate-50">
                    View Customers
                </a>
            </div>

            <form action="{{ route('adminList') }}" method="GET" class="flex items-center gap-2">
                <div class="relative flex-1 sm:flex-initial">
                    <input type="text" data-search-input name="searchKey" value="{{ request('searchKey') }}" placeholder="Search admins..."
                        class="w-full rounded-xl border-0 bg-white py-2 pr-9 pl-3.5 text-sm text-slate-900 placeholder:text-slate-400 ring-1 ring-slate-200 transition focus:ring-2 focus:ring-emerald-600 sm:w-64">
                    <kbd class="pointer-events-none absolute top-1/2 right-2.5 hidden -translate-y-1/2 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-400 ring-1 ring-slate-200 sm:inline-block">/</kbd>
                </div>
                <button type="submit" class="cursor-pointer rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Search
                </button>
                @if (request('searchKey'))
                    <a href="{{ route('adminList') }}" class="rounded-xl bg-slate-100 px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-200 hover:text-slate-900">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-slate-200/80">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50/80 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th class="px-6 py-3.5">ID</th>
                            <th class="px-6 py-3.5">Name</th>
                            <th class="px-6 py-3.5">Email</th>
                            <th class="px-6 py-3.5">Phone</th>
                            <th class="px-6 py-3.5">Role</th>
                            <th class="px-6 py-3.5">Platform</th>
                            <th class="px-6 py-3.5">Joined</th>
                            <th class="px-6 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($admin as $item)
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="px-6 py-3.5 text-slate-400">#{{ $item->id }}</td>
                                <td class="px-6 py-3.5 font-semibold text-slate-900">{{ $item->name }}</td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $item->email }}</td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $item->phone ?: '—' }}</td>
                                <td class="px-6 py-3.5">
                                    @if ($item->role === 'superadmin')
                                        <span class="inline-flex rounded-full bg-violet-50 px-2.5 py-0.5 text-xs font-semibold text-violet-700 ring-1 ring-violet-200/80">Super Admin</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80">Admin</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-xs font-medium text-slate-500 uppercase">{{ $item->provider }}</td>
                                <td class="px-6 py-3.5 text-slate-500">{{ $item->created_at?->format('M j, Y') }}</td>
                                <td class="px-6 py-3.5 text-right">
                                    @if ($item->role === 'admin')
                                        <a href="{{ route('adminDelete', $item->id) }}"
                                            data-pos-confirm="Delete admin account '{{ $item->name }}' ({{ $item->email }})? This action cannot be undone."
                                            data-pos-confirm-title="Delete Admin Account?"
                                            data-pos-confirm-label="Delete"
                                            class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-red-700 ring-1 ring-red-200 transition hover:bg-red-50">
                                            Delete
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400">Protected</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center">
                                    <div class="mx-auto mb-2.5 flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                    </div>
                                    <p class="text-sm font-semibold text-slate-700">No admin accounts found</p>
                                    @if (request('searchKey'))
                                        <p class="mt-0.5 text-xs text-slate-400">
                                            No admins match "{{ request('searchKey') }}".
                                            <a href="{{ route('adminList') }}" class="font-semibold text-emerald-600 hover:underline">Clear search</a>
                                        </p>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($admin->hasPages())
                <div class="border-t border-slate-100 px-6 py-4">
                    {{ $admin->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
