@extends('user.layouts.master')

@section('content')
    <div class="mt-5 row">
        <div class="col-4 offset-4">
            <div class="contaier-fluid mt-5 p-5">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mt-2">
                            <span class="text-primary">Change Password</span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('profile#password#change') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col">
                                    <div class="row mb-3 mt-1">

                                        <div class="col">
                                            Old Password
                                            <input @if (Auth::user()->password == null) readonly @endif type="password"
                                                name="oldPassword" class="form-control @error('oldPassword')
                                                    is-invalid
                                                @enderror">
                                            @error('oldPassword')
                                                <small class="invalid-feedback"> {{ $message }} </small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mb-3 mt-1">
                                        <div class="col">
                                            New Password
                                            <input type="password" name="newPassword" class="form-control @error('newPassword')
                                                is-invalid
                                            @enderror">
                                            @error('newPassword')
                                                <small class="invalid-feedback"> {{ $message }} </small>
                                            @enderror
                                        </div>

                                    </div>
                                    <div class="row mb-3 mt-1">
                                        <div class="col">
                                            Confirm Password
                                            <input type="password" name="confirmPassword" class="form-control @error('confirmPassword')
                                                is-invalid
                                            @enderror">
                                            @error('confirmPassword')
                                                <small class="invalid-feedback"> {{ $message }} </small>
                                            @enderror
                                        </div>

                                    </div>
                                    <div class="row mt-3 mx-1">

                                            <input type="submit" value="Confirm" class="btn btn-primary text-white">

                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
