@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid">
        <form action="{{ route('adminList') }}" method="get">
            <div class="d-flex justify-content-between mb-3">
                <div class="">
                    <a href="{{ route('userList') }}" class="btn bg-primary text-white">User List</a>
                </div>
                <div class="d-flex">
                    <input type="text" name="searchKey" class="form-control">
                    <button class="btn btn-secondary"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>

            </div>
        </form>
        <div class="card">
            <div class="card-header">
                <h4 class="text-primary font-weight-bold pt-2">Admin List</h4>
            </div>
            <div class="card-body">
                <table class="table table-hover shadow-sm">
                    <thead class="thead">
                        <tr class="bg-primary text-white">
                            <th scope="col">ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Address</th>
                            <th scope="col">Role</th>
                            <th scope="col">Platform</th>
                            <th scope="col">Created at</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($admin as $item)
                            <tr>
                                <th scope="row">{{ $item->id }}</th>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->phone }}</td>
                                <td>{{ $item->address }}</td>
                                <td class="btn btn-sm text-white bg-primary rounded shadow-sm">{{ $item->role }}</td>
                                <td>
                                    @if ($item->provider == 'google')
                                        <i class="fa-brands fa-google text-primary"></i>
                                    @endif
                                    @if ($item->provider == 'github')
                                        <i class="fa-brands fa-github text-primary"></i>
                                    @endif
                                    @if ($item->provider == 'simple')
                                        <i class="fa-solid fa-right-to-bracket text-primary"></i>
                                    @endif
                                </td>
                                <td>{{ $item->created_at->format('j-F-Y') }}</td>
                                @if ($item->role == 'admin')
                                    <td> <a href="{{ route('adminDelete', $item->id) }}"
                                            class=" btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></a>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <span class=" d-flex justify-content-center"> {{ $admin->links() }}</span>
            </div>
        </div>
    </div>
@endsection
