@extends('admin.layouts.master')

@section('content')
    <div class="container mt-4">
        <div class="row">
            <div class="col d-flex flex-column align-items-center">
                <img src="{{ asset('products/' . $data->photo) }}" class="img-thumbnail w-50">
                <h1 class="mt-4 text-success">Description</h1>
                <p>{{ $data->description }}</p>

            </div>
        </div>
        <div class="row mt-4 text-primary font-weight-bold">
            <div class="col-2 offset-3">
                <h2>Price</h2>
                <p class="text-muted">{{ $data->price }}mmk</p>
            </div>
            <div class="col-2 offset-2 text-end">
                <h2>Category</h2>
                <p class="text-muted">{{ $data->categoryName }}</p>
            </div>
        </div>
        <div class="row mt-4">
            <div class="offset-3">

                <a href="{{ route('productList') }}" class="btn btn-outline-primary ">Return</a>
            </div>
        </div>
    </div>
@endsection
