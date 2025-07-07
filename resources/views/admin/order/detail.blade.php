@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid">
        <div class="mb-2">
            <a href="{{ route('orderList') }}" class="text-primary font-weight-bold h6 text-decoration-none">
                <span><i class="fa-solid fa-arrow-left-long"></i> Back</span>
            </a>
        </div>
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <h5 class="font-weight-bold text-primary mt-2">
                            User Order Information
                        </h5>
                    </div>
                    <div class="card-body shadow-sm">
                        <div class="row mt-4">
                            <div class=" h5 col">Name:</div>
                            <div class=" h5 col">{{ $data[0]->user_name }}</div>
                        </div>

                        <div class="row mt-4">
                            <div class=" h5 col">Phone:</div>
                            <div class=" h5 col">
                                @if ($data[0]->user_phone)
                                    {{ $data[0]->user_phone }}
                                @endif
                                /
                                {{ $paymentHistory->phone }}
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class=" h5 col">Addr:</div>
                            <div class=" h5 col">{{ $paymentHistory->address }}</div>
                        </div>

                        <div class="row mt-4">
                            <div class=" h5 col">Order Code:</div>
                            <div class=" h5 col" id="orderCode">{{ $data[0]->order_code }}</div>
                        </div>

                        <div class="row mt-4">
                            <div class=" h5 col">Order Date:</div>
                            <div class=" h5 col">{{ $data[0]->created_at->format('j-F-Y') }}</div>
                        </div>

                        <div class="row mt-4">
                            <div class=" h5 col">Total Price:</div>
                            <div class=" h5 col">
                                {{ $paymentHistory->total_amt }} mmk
                                <div class="h6 text-danger mt-2">( Contain Delivery Charges )</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class=" h5 col">
                <div class="card">
                    <div class="card-header" <h5 class="font-weight-bold text-primary mt-2">
                        Paid Detail
                        </h5>
                    </div>
                    <div class="card-body shadow-sm">
                        <div class="row mt-4">
                            <div class=" h5 col">Contact Phone:</div>
                            <div class=" h5 col">{{ $paymentHistory->phone }}</div>
                        </div>
                        <div class="row mt-4">
                            <div class=" h5 col">Payment Method:</div>
                            <div class=" h5 col">{{ $paymentHistory->payment_method }}</div>
                        </div>
                        <div class="row mt-4">
                            <div class=" h5 col">Purchase Date:</div>
                            <div class=" h5 col">{{ $paymentHistory->created_at }}</div>
                        </div>
                        <div class="row mt-4">
                            <div class=" h5 col-12">
                                PaySlip Image:
                            </div>
                            <div class="col-12">
                                <img src="{{ asset('payslip/' . $paymentHistory->payslip_image) }}"
                                    class='img-profile img-thumbnail w-50'>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm mt-5">
                    <div class="card-header">
                        <h4 class="text-primary font-weight-bold pt-2">Order Board</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover shadow-sm" id="productTable">
                            <thead class="thead">
                                <tr class="bg-primary text-white">
                                    <th scope="col">Image</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Count</th>
                                    <th scope="col">Avaliable Stock</th>
                                    <th scope="col">Product Price (each)</th>
                                    <th scope="col">Total Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <input type="hidden" value="{{ Auth::user()->name }}" id="confirmedBy">
                                @foreach ($data as $item)
                                    <tr>

                                        <input type="hidden" value="{{ $item->product_id }}" class="productId">
                                        <input type="hidden" value="{{ $item->order_count }}" class="orderCount">
                                        <td>
                                            <img src="{{ asset('products/' . $item->product_photo) }}"
                                                class="img-thumbnail img-profile shadow-sm" style="width:75px;">
                                        </td>
                                        <td>{{ $item->product_name }}</td>
                                        <td>{{ $item->order_count }} @if ($item->order_count > $item->stock)
                                                <span class="text-danger font-weight-bold">( Low Stock )</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->stock }}</td>
                                        <td>{{ $item->product_price }} mmk</td>
                                        <td>{{ $item->product_price * $item->order_count }} mmk</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="d-flex justify-content-end p-3">
                            <button @if ($finalStatus) disabled @endif
                                class="btn btn-success rounded mx-1 font-weight-bold " id="btn-confirm">Confirm</button>
                            <button class="btn btn-danger rounded mx-1 font-weight-bold " id="btn-cancel">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scriptSourceCode')
    <script>
        $(document).ready(function() {
            $('#btn-confirm').click(function() {
                $confirmList = [];
                $('#productTable tbody tr').each(function(index, row) {
                    $product_id = $(row).find('.productId').val();
                    $order_count = $(row).find('.orderCount').val();
                    $order_code = $('#orderCode').text();
                    $confirmed_by = $('#confirmedBy').val();

                    $confirmList.push({
                        'product_id': $product_id,
                        'order_count': $order_count,
                        'order_code': $order_code,
                        'confirmed_by': $confirmed_by,
                    })
                })
                $.ajax({
                    type: "GET",
                    url: '/admin/order/orderConfirm',
                    data: Object.assign({}, $confirmList),
                    dataType: 'text',
                    success: function(response) {
                        location.href = '/admin/order/list'
                    }
                })

            })


            $('#btn-cancel').click(function() {
                $data = {
                    'orderCode': $('#orderCode').text()
                };

                $.ajax({
                    type: "GET",
                    url: "/admin/order/orderCancel",
                    data: $data,
                    dataType: 'text',
                    success: function(response) {
                        location.href = '/admin/order/list'
                    }
                })

            })
        })
    </script>
@endsection
