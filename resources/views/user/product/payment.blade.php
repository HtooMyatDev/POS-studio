@extends('user.layouts.master')

@section('content')
    <div style="margin-top:250px;">
        <div class="container-fluid p-5">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mt-2">Payment Methods</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            @foreach ($payment as $info)
                                <div> <b>{{ $info->account_type }} </b>( Name : {{ $info->account_name }} )</div>
                                <span>Account : {{ $info->account_number }}</span>
                                <hr>
                            @endforeach
                        </div>
                        <div class="col-6">
                            <div class="card shadow-sm">
                                <div class="card-header">
                                    <h6 class="mt-2">Payment Information</h6>
                                </div>
                                <div class="card-body p-3">
                                    <form action="{{ route('product#order') }}" method="post"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row mt-3">
                                            <div class="col">
                                                <input type="text" name="userName"
                                                    class="form-control @error('userName')
                                                    is-invalid
                                                @enderror"
                                                    placeholder="User name..."  readonly value="{{ Auth::user()->name }}">
                                                @error('userName')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col">
                                                <input type="text" name="phone"
                                                    class="form-control @error('phone')
                                                    is-invalid
                                                @enderror"
                                                    placeholder="09xxxxxxxx" value="{{ old('phone', Auth::user()->phone) }}">
                                                @error('phone')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col">
                                                <input type="text" name="address"
                                                    class="form-control @error('address')
                                                    is-invalid
                                                @enderror"
                                                    placeholder="Address..." value="{{ old('address', Auth::user()->address) }}">
                                                @error('address')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row mt-3">
                                            <div class="col">
                                                <select name="paymentMethod"
                                                    class="form-select @error('paymentMethod')
                                                    is-invalid
                                                @enderror">
                                                    <option value="">Choose Payment...</option>
                                                    @foreach ($payment as $item)
                                                        <option
                                                            value="{{ $item->account_type }}" @if (old('paymentMethod') == $item->account_type) selected @endif">
                                                            {{ $item->account_type }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('paymentMethod')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col">
                                                <input type="file" name="payslip"
                                                    class="form-control @error('payslip')
                                                    is-invalid
                                                @enderror">
                                                @error('payslip')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row mt-3">
                                            <div class="col">
                                                <input type="hidden" name="orderCode"
                                                    value="{{ $orderCart[0]['order_code'] }}">
                                                <p>Order code : <span
                                                        class="text-success font-weight-bolder">{{ $orderCart[0]['order_code'] }}</span>
                                                </p>
                                            </div>
                                            <div class="col">
                                                <input type="hidden" name="totalAmount"
                                                    value="{{ $orderCart[0]['total_amt'] }}">
                                                <p>Total Amount : <span
                                                        class="text-dark font-weight-bolder">{{ $orderCart[0]['total_amt'] }}
                                                        mmk</span></p>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col">
                                                <button type="submit" class="btn btn-outline-success w-100"><i
                                                        class="fa-solid fa-cart-shopping me-2"></i>Order
                                                    Now</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
