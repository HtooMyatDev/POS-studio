@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="font-weight-bold text-primary">Category</h1>
        </div>
        <div class="row">
            <div class="col-3 offset-1">
                <form action="{{ route('createCategory') }}" method="post">
                    @csrf
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="p-3">
                                <div class="mb-3">
                                    <input type="text" name="categoryName" placeholder="Category name.."
                                        class="form-control">
                                    @error('categoryName')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="">
                                    <input type="submit" class="btn btn-outline-primary mt-1" value="Create">
                                </div>
                            </div>
                        </div>
                    </div>
                </form>


            </div>
            <div class="col-5">
                <table class="table table-hover shadow-sm">
                    <thead class="thead">
                        <tr class="bg-primary text-white">
                            <th scope="col">ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Created at</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $item)
                            <tr>
                                <th scope="row">{{ $item->id }}</th>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->created_at->format('j-F-Y') }}</td>
                                <td>
                                    <a href="{{ route('updateCategoryPage', $item->id) }}"
                                        class=" btn btn-sm btn-outline-primary"><i
                                            class="fa-solid fa-pen-to-square"></i></a>
                                    <a href="{{ route('deleteCategory', $item->id) }}"
                                        class=" btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <span class=" d-flex justify-content-center"> {{ $categories->links() }}</span>
            </div>
        </div>
    </div>
@endsection
