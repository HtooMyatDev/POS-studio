@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid">

        <h1 class="font-weight-bold text-primary">Order Board</h1>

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
                            <th scope="col">Date</th>
                            <th scope="col">Order Code</th>
                            <th scope="col">User Name</th>
                            <th scope="col">Action</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orderList as $item)
                            <tr>
                                <input type="hidden" class="orderCode" value="{{ $item->order_code }}">
                                <th scope="row">{{ $item->created_at->format('j-F-Y') }}</th>
                                <td class="font-weight-bold">
                                    <a href="{{ route('orderDetail', $item->order_code) }}">{{ $item->order_code }}</a>
                                </td>
                                <td>{{ $item->user_name }}</td>
                                <td>
                                    <select @if ($item->status == 1) disabled @endif name="orderStatus"
                                        class="form-control changeStatus">
                                        <option value="0" @if ($item->status == 0) selected @endif>Pending
                                        </option>
                                        <option value="1" @if ($item->status == 1) selected @endif>Confirm
                                        </option>
                                        <option value="2" @if ($item->status == 2) selected @endif>Reject
                                        </option>
                                    </select>
                                </td>
                                <td>
                                    @if ($item->status == 0)
                                        <div class="bg-warning rounded mt-2"
                                            style="width:15px; height: 15px; margin-left: 10px"></div>
                                    @elseif ($item->status == 1)
                                        <div class="bg-success rounded mt-2"
                                            style="width:15px; height: 15px; margin-left: 10px"></div>
                                    @else
                                        <div class="bg-danger rounded mt-2"
                                            style="width:15px; height: 15px; margin-left: 10px"></div>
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

@section('scriptSourceCode')
    <script>
        $(document).ready(function() {
            $('.changeStatus').change(function() {
                $changeStatus = $(this).val();
                $orderCode = $(this).parents('tr').find('.orderCode').val();
                $data = {
                    'status': $changeStatus,
                    'order_code': $orderCode
                };

                $.ajax({
                    type: 'GET',
                    url: '/admin/order/changeStatus',
                    data: $data,
                    dataType: 'text',
                    success: function(response) {
                        location.reload()

                    }
                })

            })
        })
    </script>
@endsection
