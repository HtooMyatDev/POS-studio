@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid ">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Change Password</h1>
        </div>
        <div class="row">
            <div class="col-4 offset-4">

                <div class="card shadow-sm">
                    <div class="card-body">
                        <form action="{{ route('passwordChange') }}" method="post">
                            @csrf
                            <div class="mb-3">
                                Old Password:
                                <input type="password" name="oldPassword" id="" class="form-control"
                                    placeholder="Enter Old Password...">
                                @error('oldPassword')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                New Password:
                                <input type="password" name="newPassword" id="" class="form-control"
                                    placeholder="Enter New Password...">
                                @error('newPassword')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                Confirm Password:
                                <input type="password" name="confirmPassword" id="" class="form-control"
                                    placeholder="Enter Confirm Password...">
                                @error('confirmPassword')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="">
                                <input type="submit" value="Change" class="btn btn-primary rounded">
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
