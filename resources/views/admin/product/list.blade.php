@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid p-5">
        <form action="" method="get">
            <div class="d-flex justify-content-between mb-3">
                <div class="">
                    <a class="btn rounded bg-primary text-white font-weight-bold"> <i class="fa-solid fa-hashtag"></i> Product
                        Count <span>( {{ count($data) }} )</span> </a>

                    <a class="btn rounded btn-outline-primary font-weight-bold" href="{{ route('productList') }}">All
                        Products</a>

                    <a class="btn rounded btn-outline-danger font-weight-bold" href="{{ route('productList', 'amt') }}">Low
                        Instock
                        Products</a>
                </div>
                <div class="d-flex">
                    <input type="text" name="searchKey" class="form-control">
                    <button class="btn btn-secondary"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>

            </div>
        </form>
        <div class="card">
            <div class="card-header">
                <h4 class="text-primary font-weight-bold pt-2">Product List</h4>
            </div>
            <div class="card-body">
                <table class="table table-hover shadow-sm">
                    <thead class="thead">
                        <tr class="bg-primary text-white">
                            <th scope="col">Image</th>
                            <th scope="col">Name</th>
                            <th scope="col">Price</th>
                            <th scope="col">Stock</th>
                            <th scope="col">Category</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <td scope="row">
                                    <img class=" shadow-sm img-thumbnail img-profile" style="width:150px;"
                                        src="{{ asset('products/' . $item->photo) }}" alt="">
                                </td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->price }}mmk</td>
                                <td>
                                    <button type="button" class="btn btn-secondary position-relative">
                                        {{ $item->stock }}
                                        @if ($item->stock <= 3)
                                            <span
                                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                                Low Stock
                                            </span>
                                        @endif
                                    </button>
                                </td>
                                <td>{{ $item->categoryName }}</td>
                                <td>
                                    <a href="{{ route('productDetail', $item->id) }}"
                                        class="btn btn-primary rounded btn-sm"><i class="fa-solid fa-eye"></i></a>
                                    <a href="{{ route('updatePage', $item->id) }}" class="btn btn-success rounded btn-sm"><i
                                            class="fa-solid fa-pen-to-square"></i></a>
                                    <a href="{{ route('productDelete', $item->id) }}"
                                        class="btn btn-danger rounded btn-sm"><i class="fa-solid fa-trash"></i></a>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
