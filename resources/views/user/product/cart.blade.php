@extends('user.layouts.master')

@section('content')
    <!-- Modal Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content rounded-0">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Search by keyword</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex align-items-center">
                    <div class="input-group w-75 mx-auto d-flex">
                        <input type="search" class="form-control p-3" placeholder="keywords"
                            aria-describedby="search-icon-1">
                        <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Search End -->


    <!-- Single Page Header start -->
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Cart</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('userHome') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-white">Cart</li>
        </ol>
    </div>
    <!-- Single Page Header End -->


    <!-- Cart Page Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="table-responsive">
                <table class="table shadow-sm " id="productTable">
                    <thead>
                        <tr>
                            <th scope="col">Products</th>
                            <th scope="col">Name</th>
                            <th scope="col">Price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Total</th>
                            <th scope="col">Handle</th>
                        </tr>
                    </thead>
                    <tbody>

                        <input type="hidden" id="userId" value="{{ Auth::user()->id }}">
                        @foreach ($products as $item)
                            <tr>
                                <th scope="row">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('products/' . $item->photo) }}"
                                            class="img-fluid me-5 rounded-circle" style="width: 80px; height: 80px;"
                                            alt="">
                                    </div>
                                </th>
                                <td>
                                    <p class="mb-0 mt-4">{{ $item->name }}</p>
                                </td>
                                <td>
                                    <p class="mb-0 mt-4 price">{{ $item->price }} mmk</p>
                                </td>
                                <td>
                                    <div class="input-group quantity mt-4" style="width: 100px;">
                                        <div class="input-group-btn">
                                            <button class="btn btn-sm btn-minus rounded-circle bg-light border">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </div>
                                        <input type="text" class="form-control form-control-sm qty text-center border-0"
                                            value="{{ $item->qty }}">
                                        <div class="input-group-btn">
                                            <button class="btn btn-sm btn-plus rounded-circle bg-light border">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="mb-0 mt-4 total">{{ $item->price * $item->qty }} mmk</p>
                                </td>
                                <td>
                                    <input type="hidden" class="cartId" value="{{ $item->cart_id }}">
                                    <input type="hidden" class="productId" value="{{ $item->product_id }}">
                                    <button class="btn btn-md rounded-circle bg-light border mt-4 btn-remove">
                                        <i class="fa fa-times text-danger"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
            <div class="mt-5">
                <input type="text" class="border-0 border-bottom rounded me-5 py-3 mb-4" placeholder="Coupon Code">
                <button class="btn border-secondary rounded-pill px-4 py-3 text-primary" type="button">Apply
                    Coupon</button>
            </div>
            <div class="row g-4 justify-content-end">
                <div class="col-8"></div>
                <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">
                    <div class="bg-light rounded">
                        <div class="p-4">
                            <h1 class="display-6 mb-4">Cart <span class="fw-normal">Total</span></h1>
                            <div class="d-flex justify-content-between mb-4">
                                <h5 class="mb-0 me-4">Subtotal:</h5>
                                <p class="mb-0" id="subTotal">{{ $total }} mmk</p>
                            </div>
                            <div class="d-flex justify-content-between">
                                <h5 class="mb-0 me-4">Shipping</h5>
                                <div class="">
                                    <p class="mb-0">Flat rate: 2500 mmk</p>
                                </div>
                            </div>
                            {{-- <p class="mb-0 text-end">Shipping to Ukraine.</p> --}}
                        </div>
                        <div class="py-4 mb-4 border-top border-bottom d-flex justify-content-between">
                            <h5 class="mb-0 ps-4 me-4">Total</h5>
                            <p class="mb-0 pe-4" id="finalTotal"> {{ $total + 2500 }} mmk</p>
                        </div>
                        <button @if (count($products) == 0) disabled @endif id="btn-checkout"
                            class="btn border-secondary rounded-pill px-4 py-3 text-primary text-uppercase mb-4 ms-4"
                            type="button">Proceed Checkout</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Cart Page End -->
@endsection

@section('jQuery')
    <script>
        $(document).ready(function() {
            $('.btn-plus').click(function() {
                $parentNode = $(this).parents('tr');
                $price = $parentNode.find('.price').text().replace("mmk", "");
                $quantity = $parentNode.find('.qty').val();
                $totalAmt = $price * $quantity;
                $parentNode.find('.total').text($totalAmt + " mmk");

                $subTotal = $parentNode.find('#subTotal').text();
                finalCalculation();


            })

            $('.btn-minus').click(function() {
                $parentNode = $(this).parents('tr');
                $price = $parentNode.find('.price').text().replace("mmk", "");
                $quantity = $parentNode.find('.qty').val();
                $totalAmt = $price * $quantity;
                $parentNode.find('.total').text($totalAmt + " mmk");
                finalCalculation();
            })

            function finalCalculation() {
                $total = 0;
                $('#productTable tbody tr').each(function(index, item) {
                    $total += Number($(item).find('.total').text().replace("mmk", ""));
                })
                $('#subTotal').html(` ${$total} mmk`);
                $('#finalTotal').html(` ${$total + 2500} mmk`);
            }

            $('.btn-remove').click(function() {
                $parentNode = $(this).parents('tr');
                $cartId = $parentNode.find('.cartId').val();

                $data = {
                    'cartId': $cartId,
                };

                $.ajax({
                    type: 'get',
                    data: $data,
                    url: '/user/cart/delete',
                    dataType: 'text',
                    success: function(result) {
                        location.reload();
                    }
                })
            })

            $('#btn-checkout').click(function() {
                $orderList = [];
                $userId = $('#userId').val();
                $orderCode = "CL-POS-" + Math.floor(Math.random() * 100000000);
                $finalTotal = $('#finalTotal').text().replace('mmk', '') * 1

                $('#productTable tbody tr').each(function(index, row) {
                    $productId = $(row).find('.productId').val();
                    $qty = $(row).find('.qty').val();

                    $orderList.push({
                        'user_id': $userId,
                        'product_id': $productId,
                        'qty': $qty,
                        'order_code': $orderCode,
                        'total_amt': $finalTotal
                    })
                })
                $.ajax({
                    type: 'GET',
                    url: '/user/product/store',
                    data: Object.assign({}, $orderList),
                    dataType: 'text',
                    success: function(response) {
                        console.log(response);

                        if (response.status == undefined) {

                            location.href = '/user/product/payment'
                        }
                    }
                })

            })
        })
    </script>
@endsection
