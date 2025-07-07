@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid">
        <a href="{{route('productList')}}" class="btn btn-primary font-weight-bold rounded">Return</a>
        <div class="d-flex justify-content-center">
            <div class="card w-50 shadow-sm">
                <div class="card-header">
                    <h4 class="text-primary pt-2 font-weight-bold">UpdateProduct</h4>
                </div>
                <div class="card-body">
                    <form action=" {{ route('update') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="oldImage" value="{{ $products->photo }}">
                        <input type="hidden" name="productId" value="{{ $products->id }}">
                        <div class="mb-4 align-items-center d-flex flex-column">
                            <img src="{{ asset('products/' . $products->photo) }}" class="w-50 mb-2" id="output">
                            <input type="file" name="photo"
                                class="form-control @error('photo')
                                is-invalid
                            @enderror"
                                onchange="loadFile(event)">
                            @error('photo')
                                <small class="invalid-feedback">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <div class="row">
                                <div class="col-6"><span>Category</span>
                                    <select name="categoryId"
                                        class="form-control @error('categoryId')
                                is-invalid
                            @enderror">
                                        <option value="">Choose Category..</option>
                                        @foreach ($categories as $item)
                                            <option value="{{ $item->id }}"
                                                @if (old('categoryId', $products->category_id) == $item->id) selected @endif>{{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('categoryId')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-6"><span>Product Name</span>
                                    <input type="text" name="name" value="{{ old('name', $products->name) }}"
                                        class="form-control
                                        @error('name')
                                is-invalid
                            @enderror"
                                        placeholder="Enter Product Name...">

                                    @error('name')
                                        <small class=" invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="row">
                                <div class="col-6"><span>Price</span>
                                    <input type="text" name="price" value="{{ old('price', $products->price) }}"
                                        class="form-control @error('price')
                                        is-invalid
                                    @enderror"
                                        placeholder="Enter Price..">

                                    @error('price')
                                        <small class=" invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-6"><span>Stock</span>
                                    <input type="text" name="stock" value="{{ old('stock', $products->stock) }}"
                                        class="form-control @error('stock')
                                        is-invalid
                                    @enderror"
                                        placeholder="Enter Stock..">

                                    @error('stock')
                                        <small class=" invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <span>Description</span>
                            <textarea name="description" cols="30" rows="10"
                                class="form-control @error('description')
                                        is-invalid
                                    @enderror""
                                placeholder="Enter Description..">{{ old('description', $products->description) }}</textarea>

                            @error('description')
                                <small class=" invalid-feedback">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="">
                            <input type="submit" value="Update Product" class="shadow-sm btn btn-primary form-control">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
