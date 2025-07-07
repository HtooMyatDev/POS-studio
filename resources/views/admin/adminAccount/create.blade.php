@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid d-flex justify-content-center">
        <div class="card w-50 shadow-sm">
            <div class="card-header">
                <h4 class="text-primary pt-2 font-weight-bold">Create Admin Account</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('addAdmin') }}" method="post">
                    @csrf

                    <div class="mb-4">
                        <span>Name</span>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-control @error('name')
                            is-invalid
                        @enderror">

                        @error('name')
                            <small class=" invalid-feedback">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <span>Email</span>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="form-control @error('email')
                            is-invalid
                        @enderror">

                        @error('email')
                            <small class=" invalid-feedback">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <span>Password</span>
                        <input type="password" name="password" value="{{ old('password') }}"
                            class="form-control @error('password')
                            is-invalid
                        @enderror">

                        @error('password')
                            <small class=" invalid-feedback">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <span>Confirm Password</span>
                        <input type="password" name="confirmPassword" value="{{ old('confirmPassword') }}"
                            class="form-control @error('confirmPassword')
                            is-invalid
                        @enderror">

                        @error('confirmPassword')
                            <small class=" invalid-feedback">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="">
                        <input type="submit" value="Create New Admin Account"
                            class="shadow-sm btn btn-primary form-control">
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
