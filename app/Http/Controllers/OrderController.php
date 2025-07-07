<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\PaymentHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    public function list()
    {
        $orderList = Order::select('orders.created_at', 'orders.order_code', 'users.name as user_name', 'orders.status')
            ->leftJoin('users', 'users.id', 'orders.user_id')
            ->groupBy('orders.order_code')
            ->orderBy('orders.created_at', 'desc')
            ->when(request('searchKey'), function ($query) {
                $query->whereAny(['orders.order_code', 'users.name'], 'like', '%' . request('searchKey') . '%');
            })
            ->get();
        return view('admin.order.list', compact('orderList'));
    }

    public function detail($order_code)
    {
        // $data = Order::select('users.name','users.phone', 'users.address', 'orders.order_code', 'orders.created_at')
        $data = Order::select('users.name as user_name', 'users.phone as user_phone', 'users.address as user_addr', 'orders.order_code', 'orders.status', 'orders.count as order_count', 'orders.created_at', 'products.id as product_id', 'products.name as product_name', 'products.stock', 'products.price as product_price', 'products.photo as product_photo')
            ->where('orders.order_code', $order_code)
            ->leftJoin('users', 'users.id', 'orders.user_id')
            ->leftJoin('products', 'products.id', 'orders.product_id')
            ->get();

        $confirmStatus = [];

        foreach ($data as $value) {
            array_push($confirmStatus, $value->order_count <= $value->stock ? true : false);
        }
        $finalStatus = in_array(false, $confirmStatus);
        $paymentHistory = PaymentHistory::where('order_code', $order_code)->first();
        return view('admin.order.detail', compact('data', 'paymentHistory', 'finalStatus'));
    }

    public function changeStatus(Request $request)
    {
        $data = [
            'status' => $request->status,
        ];
        if ($request->status == 1) {
            $data['confirmed_by'] = Auth::user()->name;
            $data['declined_by'] = "";
        } elseif ($request->status == 2) {
            $data['declined_by'] = Auth::user()->name;
            $data['confirmed_by'] = "";
        }
        Order::where('order_code', $request->order_code)->update(
            $data,
        );

        return response()->json('success', 200);
    }

    public function orderConfirm(Request $request)
    {


        Order::where('order_code', $request[0]['order_code'])->update([
            'status' => 1,
            'confirmed_by' => Auth::user()->name,
            'declined_by' => "",
        ]);

        foreach ($request->all() as $item) {
            Product::where('id', $item['product_id'])->decrement('stock', $item['order_count']);
        }
        return response()->json('success', 200);
    }

    public function orderCancel(Request $request)
    {
        Order::where("order_code", $request->orderCode)->update([
            'status' => 2,
            'confirmed_by' => "",
            'declined_by' => Auth::user()->name,
        ]);

        return response()->json('success', 200);
    }
    public function saleInfo()
    {
        $information = Order::select('payment_histories.total_amt', 'payment_histories.phone', 'payment_histories.address', 'payment_histories.payment_method', 'payment_histories.user_name', 'orders.order_code', 'orders.confirmed_by', 'orders.updated_at')
            ->leftJoin('payment_histories', 'orders.order_code', 'payment_histories.order_code')
            ->groupBy('orders.order_code')
            ->where('orders.status', '1')
            ->get();
        return view('admin.order.salesInfo', compact('information'));
    }
}
