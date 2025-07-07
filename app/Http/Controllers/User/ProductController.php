<?php

namespace App\Http\Controllers\User;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Rating;
use App\Models\Comment;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\PaymentHistory;
use App\Http\Controllers\Controller;
use App\Models\ActionLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Response;

class ProductController extends Controller
{
    public function detail($id)
    {
        $categories = Category::get();
        $data = Product::select('products.id', 'products.stock', 'products.name', 'products.price', 'products.photo', 'products.description', 'products.category_id', 'categories.name as category_name')
            ->leftJoin('categories', 'categories.id', 'products.category_id')
            ->where('products.id', $id)
            ->first();


        $productList = Product::select('products.name', 'products.stock', 'products.price', 'products.photo', 'products.description', 'categories.name as category_name')
            ->leftJoin('categories', 'categories.id', 'products.category_id')
            ->where('products.id', "!=", $data->id)
            ->where('categories.id', '=', $data->category_id)
            ->get();

        $comments = Comment::select('comments.message','comments.id as comment_id', 'users.name', 'users.profile', 'comments.created_at', 'users.id as user_id')
            ->leftJoin('users', 'users.id', 'comments.user_id')
            ->where('product_id', $id)
            ->get();
        $ratings = Rating::select('count')
            ->where('product_id', $id)
            ->avg('count');

        $this->actionLog($id, 'seen');

        $views = ActionLog::where('product_id', $id)->where('action', 'seen')->get();
        $views = count($views);

        return view('user.product.detail', compact('data', 'categories', 'productList', 'comments', 'ratings', 'views'));
    }

    public function storeCart(Request $request)
    {


        $orderArr = [];

        foreach ($request->all() as $item) {
            array_push($orderArr, [
                'user_id' => $item['user_id'],
                'product_id' => $item['product_id'],
                'count' => $item['qty'],
                'order_code' => $item['order_code'],
                'total_amt' => $item['total_amt'],
                'status' => 0, // 0 => pending || 1 => confirm || 2 => reject
            ]);
        }

        $request->session()->put('storeCart', $orderArr);
        return response()->json(['status' => 'success']);
    }

    public function payment(Request $request)
    {
        $orderCart = $request->session()->get('storeCart');
        $payment = Payment::orderBy('account_type', 'asc')->get();

        return view('user.product.payment', compact('payment', 'orderCart'));
    }

    public function order(Request $request)
    {
        $request->validate([
            'userName' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'paymentMethod' => 'required',
            'payslip' => 'required',
        ]);

        // payment history
        $paymentHistoryData = [
            'user_name' => $request->userName,
            'phone' => $request->phone,
            'address' => $request->address,
            'payment_method' => $request->paymentMethod,
            'order_code' => $request->orderCode,
            'total_amt' => $request->totalAmount
        ];

        if ($request->hasFile('payslip')) {
            $fileName = uniqid() . $request->file('payslip')->getClientOriginalName();
            $request->file('payslip')->move(public_path() . '/payslip/', $fileName);
            $paymentHistoryData['payslip_image'] = $fileName;
        }
        PaymentHistory::create($paymentHistoryData);

        // order and clear cart
        $orderCart = Session::get('storeCart');

        foreach ($orderCart as $item) {
            Order::create([
                'user_id' => $item['user_id'],
                'product_id' => $item['product_id'],
                'count' => $item['count'],
                'status' => $item['status'],
                'order_code' => $item['order_code'],
            ]);

            Cart::where('user_id', $item['user_id'])->where('product_id', $item['product_id'])->delete();

        }


        return to_route('product#orderList');
    }

    public function orderList()
    {
        $order = Order::where('user_id', Auth::user()->id)
            ->groupBy('order_code')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('user.product.orderList', compact('order'));
    }

    public function actionLog($product_id, $action)
    {
        ActionLog::create([
            'user_id' => Auth::user()->id,
            'product_id' => $product_id,
            'action' => $action,
        ]);
    }
}
