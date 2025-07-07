@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <h5 class="card-header text-primary">Account Information</h5>
            <div class="card-body">
                <div class="row">
                    <div class="col-2 offset-1">
                        <img src="{{ asset(Auth::user()->profile == null ? 'admin/img/undraw_profile.svg' : 'profile/' . Auth::user()->profile) }}"
                            class="img-profile img-thumbnail w-100" id="output">
                    </div>
                    <div class="col offset-1">
                        <div class="row mt-3">
                            <div class="col-1 h5">Name: </div>
                            <div class="col h5">{{ Auth::user() == null ? Auth::user()->nickname : Auth::user()->name }}
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-1 h5">Email: </div>
                            <div class="col h5">{{ Auth::user()->email }}</div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-1 h5">Phone: </div>
                            <div class="col h5">{{ Auth::user()->phone }}</div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-1 h5">Addr: </div>
                            <div class="col h5">{{ Auth::user()->address }}</div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-1 h5">Role: </div>
                            <div class="col h5 @if (Auth::user()->role == 'admin') text-success @else text-primary @endif">
                                {{ Auth::user()->role }}</div>
                        </div>

                        <div class="row mt-3">
                            <div class="">
                                <a href="{{ route('passwordChangePage') }}" class="btn btn-secondary h5">Change
                                    Password</a>
                                <a href="{{ route('editProfile') }}" class="btn btn-primary h5">Edit Profile</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
