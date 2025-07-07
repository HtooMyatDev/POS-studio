@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid">

        <h1 class="font-weight-bold text-primary">Confirmed Sales Information</h1>

        <form action="{{ route('orderList') }}" method="get">
            <div class="d-flex justify-content-end mb-3">
                <div class="d-flex">
                    <input type="text" name="searchKey" class="form-control">
                    <button class="btn btn-secondary"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
            </div>
        </form>


        <div class="card">
            <div class="card-body">
                <table class="table table-hover shadow-sm">
                    <thead class="thead">
                        <tr class="bg-primary text-white">
                            <th scope="col">Order Code</th>
                            <th scope="col">Total Amount</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Deliver to</th>
                            <th scope="col">Contact to</th>
                            <th scope="col">Paid with</th>
                            <th scope="col">Confirmed by</th>
                            <th scope="col">Confirmed at</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($information as $item)
                            <tr>
                                <td class="text-primary font-weight-bold">{{ $item->order_code }}</td>
                                <td><b>{{ $item->total_amt }}</b> mmk</td>
                                <td><b>{{ $item->user_name }}</b></td>
                                <td>{{ $item->address }}</td>
                                <td>{{ $item->phone }}</td>
                                <td>{{ $item->payment_method }}</td>
                                <td>{{ $item->confirmed_by }}</td>
                                <td scope="row" class="font-weight-bold text-primary">{{ $item->updated_at->format('j-F-Y / h:m') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
