@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid">
        <form action="{{ route('updateProfile') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="card shadow-sm">
                <h5 class="card-header text-primary font-weight-bold">Admin Profile <span class="text-success">(
                        {{ Auth::user()->role }}
                        role )</span> </h5>
                <div class="card-body">
                    <div class="row">
                        <div class="col-3 offset-1">
                            <img style=""
                                src="{{ old('profile', asset(Auth::user()->profile == null ? 'admin/img/undraw_profile.svg' : 'profile/' . Auth::user()->profile)) }}"
                                id="output" class="w-100 img-profile img-thumbnail">
                            <input class="form-control mt-3" type="file" name="image" onchange="loadFile(event)">

                        </div>
                        <div class="col m-5">
                            <div class="row">
                                <div class="col-4">
                                    <div class="mb-4">
                                        <h5>Name</h5>
                                        <input type="text" name="name"
                                            class="form-control @error('name')
                                            is-invalid
                                        @enderror"
                                            value="{{ old('name', Auth::user()->name) }}">
                                        @error('name')
                                            <small class=" invalid-feedback"> {{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="mb-4">
                                        <h5>Phone</h5>
                                        <input type="text" name="phone"
                                            class="form-control @error('phone')
                                            is-invalid
                                        @enderror"
                                            value="{{ old('phone', Auth::user()->phone) }}">
                                        @error('phone')
                                            <small class=" invalid-feedback"> {{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="mb-4">
                                        <h5>Email</h5>
                                        <input type="text" name="email"
                                            class="form-control @error('email')
                                            is-invalid
                                        @enderror"
                                            value="{{ old('email', Auth::user()->email) }}">
                                        @error('email')
                                            <small class=" invalid-feedback"> {{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="mb-4">
                                        <h5>Address</h5>
                                        <input type="text" name="address"
                                            class="form-control @error('address')
                                            is-invalid
                                        @enderror"
                                            value="{{ old('address', Auth::user()->address) }}">
                                        @error('address')
                                            <small class=" invalid-feedback"> {{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <input type="submit" value="Update" class="btn btn-primary rounded">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
@endsection
