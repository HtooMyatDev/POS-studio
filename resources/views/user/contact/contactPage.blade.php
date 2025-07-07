@extends('user.layouts.master')
@section('content')
    <div class="container-fluid" style="margin-top: 200px;">



        <div class="row">
            <div class="col-4 offset-4">
                <h1 class="text-primary font-weight-bold">Contact Form</h1>
                <div class="card shadow-sm p-2">
                    <div class="card-body">

                        <form action="{{ route('contact') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col">
                                    <div class=" mb-3">
                                        <label for="Name" class="h4 font-weight-bold text-secondary">Name</label>
                                        <input readonly type="text" class="form-control" value="{{ Auth::user()->name }}"
                                            placeholder="Enter Name...">

                                    </div>

                                </div>
                                <div class="col">
                                    <div class=" mb-3">
                                        <label for="title" class="h4 font-weight-bold text-secondary">Title</label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ old('title') }}" placeholder="Enter Title...">
                                        @error('title')
                                            <small class="text-danger"> {{ $message }}</small>
                                        @enderror
                                    </div>

                                </div>
                            </div>


                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <div class="form-floating">
                                            <textarea class="form-control" placeholder="Enter message.." name="message">{{ old('message') }}</textarea>
                                            <label for="message">Message</label>
                                        </div>
                                        @error('message')
                                            <small class="text-danger"> {{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mx-1">
                                <button type="submit" class="btn btn-secondary text-white">Submit Form</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
