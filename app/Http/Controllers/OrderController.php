<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentHistory;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function list()
    {
        $orderList = Order::select(
            'orders.created_at',
            'orders.order_code',
            'users.name as user_name',
            'orders.status',
            'payment_histories.total_amt',
            'payment_histories.payment_method'
        )
            ->leftJoin('users', 'users.id', '=', 'orders.user_id')
            ->leftJoin('payment_histories', 'payment_histories.order_code', '=', 'orders.order_code')
            ->whereIn('orders.id', function ($query) {
                $query->selectRaw('MIN(id)')
                    ->from('orders')
                    ->groupBy('order_code');
            })
            ->orderBy('orders.created_at', 'desc')
            ->when(request('searchKey'), function ($query) {
                $query->whereAny(['orders.order_code', 'users.name', 'payment_histories.payment_method'], 'like', '%' . request('searchKey') . '%');
            })
            ->get();

        return view('admin.order.list', compact('orderList'));
    }

    public function detail($order_code)
    {
        $data = Order::select(
            'users.name as user_name',
            'users.phone as user_phone',
            'users.address as user_addr',
            'orders.order_code',
            'orders.status',
            'orders.count as order_count',
            'orders.confirmed_by',
            'orders.decline_by',
            'orders.created_at',
            'products.id as product_id',
            'products.name as product_name',
            'products.stock',
            'products.price as product_price',
            'products.photo as product_photo'
        )
            ->where('orders.order_code', $order_code)
            ->leftJoin('users', 'users.id', '=', 'orders.user_id')
            ->leftJoin('products', 'products.id', '=', 'orders.product_id')
            ->get();

        abort_if($data->isEmpty(), 404);

        $confirmStatus = [];
        foreach ($data as $value) {
            $confirmStatus[] = ($value->stock !== null && $value->order_count <= $value->stock);
        }
        $finalStatus = in_array(false, $confirmStatus, true);
        $paymentHistory = PaymentHistory::where('order_code', $order_code)->first();

        return view('admin.order.detail', compact('data', 'paymentHistory', 'finalStatus'));
    }

    public function changeStatus(Request $request)
    {
        $validated = $request->validate([
            'order_code' => 'required|string|exists:orders,order_code',
            'status' => 'required|integer|in:0,1,2',
        ]);

        $status = (int) $validated['status'];
        $orderCode = $validated['order_code'];

        return DB::transaction(function () use ($orderCode, $status) {
            $orders = Order::where('order_code', $orderCode)->get();
            $currentStatus = (int) $orders->first()->status;

            if ($currentStatus === 1) {
                return response()->json(['status' => 'error', 'message' => 'Confirmed orders cannot be changed.'], 422);
            }

            if ($status === 1) {
                foreach ($orders as $order) {
                    $product = Product::find($order->product_id);
                    if (! $product || $product->stock < $order->count) {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Insufficient stock to confirm this order.',
                        ], 422);
                    }
                }

                foreach ($orders as $order) {
                    Product::where('id', $order->product_id)->decrement('stock', $order->count);
                }

                Order::where('order_code', $orderCode)->update([
                    'status' => 1,
                    'confirmed_by' => Auth::user()->name,
                    'decline_by' => null,
                ]);
            } elseif ($status === 2) {
                Order::where('order_code', $orderCode)->update([
                    'status' => 2,
                    'confirmed_by' => null,
                    'decline_by' => Auth::user()->name,
                ]);
            } else {
                Order::where('order_code', $orderCode)->update([
                    'status' => 0,
                    'confirmed_by' => null,
                    'decline_by' => null,
                ]);
            }

            return response()->json(['status' => 'success'], 200);
        });
    }

    public function orderConfirm(Request $request)
    {
        $orderCode = $request->input('order_code') ?? $request->input('0.order_code');
        abort_if(! $orderCode, 422, 'Order code is required.');

        return DB::transaction(function () use ($orderCode) {
            $orders = Order::where('order_code', $orderCode)->get();
            if ($orders->isEmpty()) {
                return response()->json(['status' => 'error', 'message' => 'Order not found.'], 404);
            }

            if ((int) $orders->first()->status === 1) {
                return response()->json(['status' => 'error', 'message' => 'Order already confirmed.'], 422);
            }

            foreach ($orders as $item) {
                $product = Product::find($item->product_id);
                if (! $product || $product->stock < $item->count) {
                    return response()->json(['status' => 'error', 'message' => 'Insufficient stock for one or more items.'], 422);
                }
            }

            Order::where('order_code', $orderCode)->update([
                'status' => 1,
                'confirmed_by' => Auth::user()->name,
                'decline_by' => null,
            ]);

            foreach ($orders as $item) {
                Product::where('id', $item->product_id)->decrement('stock', $item->count);
            }

            return response()->json(['status' => 'success'], 200);
        });
    }

    public function orderCancel(Request $request)
    {
        $validated = $request->validate([
            'orderCode' => 'required|string|exists:orders,order_code',
        ]);

        Order::where('order_code', $validated['orderCode'])
            ->where('status', '!=', 1)
            ->update([
                'status' => 2,
                'confirmed_by' => null,
                'decline_by' => Auth::user()->name,
            ]);

        return response()->json(['status' => 'success'], 200);
    }

    public function saleInfo()
    {
        $information = Order::select(
            'payment_histories.total_amt',
            'payment_histories.phone',
            'payment_histories.address',
            'payment_histories.payment_method',
            'payment_histories.user_name',
            'orders.order_code',
            'orders.confirmed_by',
            'orders.updated_at'
        )
            ->leftJoin('payment_histories', 'orders.order_code', '=', 'payment_histories.order_code')
            ->where('orders.status', 1)
            ->whereIn('orders.id', function ($query) {
                $query->selectRaw('MIN(id)')
                    ->from('orders')
                    ->groupBy('order_code');
            })
            ->when(request('searchKey'), function ($query) {
                $query->whereAny([
                    'orders.order_code',
                    'payment_histories.user_name',
                    'payment_histories.payment_method',
                    'orders.confirmed_by',
                ], 'like', '%' . request('searchKey') . '%');
            })
            ->orderBy('orders.updated_at', 'desc')
            ->get();

        return view('admin.order.salesInfo', compact('information'));
    }
}
