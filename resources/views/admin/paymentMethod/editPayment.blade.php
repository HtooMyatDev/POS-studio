@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Update Payment Information</h1>
        </div>
        <div class="row">
            <div class="col-6 offset-3">
                <a href="{{ route('paymentPage') }}" class="btn btn-primary rounded mb-3">Return</a>
                <form action="{{ route('editPayment', $data->id) }}" method="post">
                    @csrf
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="p-3">
                                <div class="mb-3">
                                    Account Number
                                    <input type="text" name="accountNumber" placeholder="Account number.."
                                        class="form-control" value="{{old('accountNumber', $data->account_number)}}">
                                    @error('accountNumber')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    Account Name
                                    <input type="text" name="accountName" placeholder="Account name.."
                                        class="form-control" value="{{old('accountName', $data->account_name)}}">
                                    @error('accountName')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    Account Type
                                    <input type="text" name="accountType" placeholder="Account type.."
                                        class="form-control" value="{{old('accountName', $data->account_type)}}">
                                    @error('accountType')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="">
                                    <input type="submit" class="btn btn-outline-primary mt-1" value="Update">
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
