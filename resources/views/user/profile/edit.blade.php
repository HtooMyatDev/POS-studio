@extends('user.layouts.master')

@section('content')
    <div class="mt-5 p-5">
        <div class="contaier-fluid mt-5 p-5">
            <div class="card">
                <div class="card-header">
                    <h5>User Profile
                        <span class="text-primary">( {{ Auth::user()->role }} role )</span>
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile#edit') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-2 offset-2">
                                <img src="{{ old('profile', asset(Auth::user()->profile == null ? 'admin/img/undraw_profile.svg' : 'profile/' . Auth::user()->profile)) }}"
                                    class="img-thumbnail img-profile w-100 mb-3" id="output">
                                <input type="file" class="form-control" name="image" onchange="loadFile(event)">
                                @error('image')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-5">
                                <div class="row mb-3 mt-1">
                                    <div class="col">
                                        Username
                                        <input type="text" name="name" class="form-control"
                                            value="{{ old('name', Auth::user()->name) }}">
                                        @error('name')
                                            <small class="text-danger"> {{ $message }} </small>
                                        @enderror
                                    </div>
                                    <div class="col">
                                        Email
                                        <input type="email" name="email" class="form-control"
                                            value="{{ old('email', Auth::user()->email) }}">
                                        @error('email')
                                            <small class="text-danger"> {{ $message }} </small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Phone
                                        <input type="text" name="phone" class="form-control"
                                            value="{{ old('phone', Auth::user()->phone) }}">
                                        @error('phone')
                                            <small class="text-danger"> {{ $message }} </small>
                                        @enderror
                                    </div>
                                    <div class="col">
                                        Address
                                        <input type="text" name="address" class="form-control"
                                            value="{{ old('address', Auth::user()->address) }}">
                                        @error('address')
                                            <small class="text-danger"> {{ $message }} </small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col">
                                        <input type="submit" value="Update" class="btn btn-primary text-white">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
