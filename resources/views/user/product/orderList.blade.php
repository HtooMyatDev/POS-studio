@extends('user.layouts.master')

@section('content')
    <div class="container-fluid" style="margin-top: 150px;">
        <div class="card">
            <div class="card-header">
                <h4 class="text-dark font-weight-bold pt-2">Order List</h4>
            </div>
            <div class="card-body shadow-sm">
                <table class="table table-hover shadow-sm">
                    <thead class="thead">
                        <tr class="bg-primary text-white">
                            <th scope="col">Date</th>
                            <th scope="col">Order Code</th>
                            <th scope="col">Status</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order as $item)
                            <tr>
                                <th scope="row">{{ $item->created_at->format('j-F-Y') }}</th>
                                <td>{{ $item->order_code }}</td>
                                <td>
                                    @if ($item->status == 0)
                                        <span class="btn btn-sm btn-warning rounded text-white">Pending</span>
                                    @elseif ($item->status == 1)
                                        <span class="btn btn-sm btn-success rounded text-white">Confirm
                                        </span>
                                        <span class="text-danger mx-3"> <i class="fa-solid fa-hourglass-half mx-1"></i> Waiting time <b>3 days</b></span>
                                    @else
                                        <span class="btn btn-sm btn-danger rounded text-white">Reject</span>
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
