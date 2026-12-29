@extends('admin.layouts.master')

@section('title', 'Customers')
@section('page_title', 'Customers')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-2">
                <a href="{{ route('adminList') }}"
                    class="rounded-xl bg-white px-3.5 py-2 text-sm font-medium text-slate-700 ring-1 ring-slate-200 transition hover:bg-slate-50">
                    View Admin List
                </a>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $user->total() }} customers</span>
            </div>

            <form action="{{ route('userList') }}" method="GET" class="flex items-center gap-2">
                <input type="text" name="searchKey" value="{{ request('searchKey') }}" placeholder="Search customers..."
                    class="w-full rounded-xl border-0 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 ring-1 ring-slate-200 transition focus:ring-2 focus:ring-emerald-600 sm:w-64">
                <button type="submit" class="cursor-pointer rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Search
                </button>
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
                            <th class="px-6 py-3.5">Address</th>
                            <th class="px-6 py-3.5">Platform</th>
                            <th class="px-6 py-3.5">Joined</th>
                            <th class="px-6 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($user as $item)
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="px-6 py-3.5 text-slate-400">#{{ $item->id }}</td>
                                <td class="px-6 py-3.5 font-semibold text-slate-900">{{ $item->name }}</td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $item->email }}</td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $item->phone ?: '—' }}</td>
                                <td class="max-w-xs truncate px-6 py-3.5 text-slate-600">{{ $item->address ?: '—' }}</td>
                                <td class="px-6 py-3.5 text-xs font-medium text-slate-500 uppercase">{{ $item->provider }}</td>
                                <td class="px-6 py-3.5 text-slate-500">{{ $item->created_at?->format('M j, Y') }}</td>
                                <td class="px-6 py-3.5 text-right">
                                    <a href="{{ route('adminDelete', $item->id) }}"
                                        onclick="return confirm('Delete this customer account?')"
                                        class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-red-700 ring-1 ring-red-200 transition hover:bg-red-50">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-10 text-center text-sm text-slate-500">No customers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($user->hasPages())
                <div class="border-t border-slate-100 px-6 py-4">
                    {{ $user->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
