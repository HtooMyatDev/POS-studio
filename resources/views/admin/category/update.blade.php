@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="font-weight-bold text-primary">Update Category</h1>
        </div>
        <div class="row">
            <div class="col-3 offset-1">
                <a href="{{ route('list') }}" class="btn btn-primary rounded mb-3">Return</a>
                <form action="{{ route('updateCategory', $category->id) }}" method="post">
                    @csrf
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="p-3">
                                <input type="text" name="categoryName" value="{{ old('categoryName', $category->name) }}"
                                    placeholder="Category name.." class="form-control">
                                @error('categoryName')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                                <br>
                                <input type="submit" class="btn btn-outline-primary mt-1" value="Update">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
