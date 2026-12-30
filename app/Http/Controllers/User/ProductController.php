<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ActionLog;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentHistory;
use App\Models\Product;
use App\Models\Rating;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    public const SHIPPING_FEE = 2500;

    public function detail($id)
    {
        $categories = Category::withCount('products')->orderBy('name')->get();
        $data = Product::select(
            'products.id',
            'products.stock',
            'products.name',
            'products.price',
            'products.photo',
            'products.description',
            'products.category_id',
            'categories.name as category_name'
        )
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->where('products.id', $id)
            ->first();

        abort_if(! $data, 404);

        $productList = Product::select(
            'products.id',
            'products.name',
            'products.stock',
            'products.price',
            'products.photo',
            'products.description',
            'categories.name as category_name'
        )
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->where('products.id', '!=', $data->id)
            ->where('products.category_id', '=', $data->category_id)
            ->limit(4)
            ->get();

        $comments = Comment::select(
            'comments.message',
            'comments.id as comment_id',
            'users.name',
            'users.profile',
            'comments.created_at',
            'users.id as user_id'
        )
            ->leftJoin('users', 'users.id', '=', 'comments.user_id')
            ->where('comments.product_id', $id)
            ->orderBy('comments.created_at', 'desc')
            ->get();

        $ratings = (float) (Rating::where('product_id', $id)
            ->pluck('count')
            ->map(fn ($value) => (float) $value)
            ->avg() ?? 0);
        $ratingCount = Rating::where('product_id', $id)->count();
        $userRating = Auth::check()
            ? Rating::where('product_id', $id)->where('user_id', Auth::id())->value('count')
            : null;

        if (Auth::check()) {
            $this->actionLog($id, 'seen');
        }

        $views = ActionLog::where('product_id', $id)->where('action', 'seen')->count();

        return view('user.product.detail', compact(
            'data',
            'categories',
            'productList',
            'comments',
            'ratings',
            'ratingCount',
            'userRating',
            'views'
        ));
    }

    public function storeCart(Request $request)
    {
        $rawItems = $request->input('items', $request->all());
        if (! is_array($rawItems) || empty($rawItems)) {
            return response()->json(['status' => 'error', 'message' => 'Your cart is empty.'], 422);
        }

        $orderCode = 'POS-' . strtoupper(Str::random(8));
        $userId = Auth::id();
        $subtotal = 0;
        $orderArr = [];

        foreach ($rawItems as $item) {
            if (! is_array($item) || empty($item['product_id'])) {
                continue;
            }

            $product = Product::find($item['product_id']);
            if (! $product) {
                return response()->json(['status' => 'error', 'message' => 'One or more products are no longer available.'], 422);
            }

            $qty = max(1, (int) ($item['qty'] ?? 1));
            $subtotal += $product->price * $qty;

            Cart::where('user_id', $userId)
                ->where('product_id', $product->id)
                ->update(['qty' => $qty]);

            $orderArr[] = [
                'user_id' => $userId,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'unit_price' => $product->price,
                'count' => $qty,
                'order_code' => $orderCode,
                'status' => 0,
            ];
        }

        if (empty($orderArr)) {
            return response()->json(['status' => 'error', 'message' => 'No valid cart items found.'], 422);
        }

        $totalAmt = $subtotal + self::SHIPPING_FEE;
        foreach ($orderArr as &$entry) {
            $entry['subtotal'] = $subtotal;
            $entry['shipping'] = self::SHIPPING_FEE;
            $entry['total_amt'] = $totalAmt;
        }
        unset($entry);

        $request->session()->put('storeCart', $orderArr);

        return response()->json(['status' => 'success']);
    }

    public function payment(Request $request)
    {
        $orderCart = $request->session()->get('storeCart');
        if (empty($orderCart)) {
            Alert::info('Empty Cart', 'Please review your cart before proceeding to payment.');

            return to_route('cart');
        }

        $payment = Payment::orderBy('account_type', 'asc')->get();

        return view('user.product.payment', compact('payment', 'orderCart'));
    }

    public function order(Request $request)
    {
        $orderCart = Session::get('storeCart');
        if (empty($orderCart)) {
            Alert::info('Session Expired', 'Please add items to your cart and try again.');

            return to_route('cart');
        }

        $request->validate([
            'userName' => 'required|string|max:100',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:255',
            'paymentMethod' => 'required|string|max:50',
            'payslip' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $orderCode = $orderCart[0]['order_code'];
        $totalAmt = $orderCart[0]['total_amt'];

        $fileName = Media::upload($request->file('payslip'), 'payslip');

        DB::transaction(function () use ($request, $orderCart, $orderCode, $totalAmt, $fileName) {
            PaymentHistory::create([
                'user_name' => $request->userName,
                'phone' => $request->phone,
                'address' => $request->address,
                'payment_method' => $request->paymentMethod,
                'order_code' => $orderCode,
                'total_amt' => $totalAmt,
                'payslip_image' => $fileName,
            ]);

            foreach ($orderCart as $item) {
                Order::create([
                    'user_id' => Auth::id(),
                    'product_id' => $item['product_id'],
                    'count' => $item['count'],
                    'status' => 0,
                    'order_code' => $orderCode,
                    'confirmed_by' => null,
                    'decline_by' => null,
                ]);

                Cart::where('user_id', Auth::id())
                    ->where('product_id', $item['product_id'])
                    ->delete();
            }
        });

        Session::forget('storeCart');
        Cache::forget('cart_count_' . Auth::id());
        Alert::success('Order Placed', 'Your order has been submitted and is awaiting confirmation.');

        return to_route('product#orderList');
    }

    public function orderList()
    {
        $order = Order::select(
            'orders.order_code',
            'orders.status',
            'orders.created_at',
            'payment_histories.total_amt',
            'payment_histories.payment_method'
        )
            ->leftJoin('payment_histories', 'payment_histories.order_code', '=', 'orders.order_code')
            ->where('orders.user_id', Auth::id())
            ->whereIn('orders.id', function ($query) {
                $query->selectRaw('MIN(id)')
                    ->from('orders')
                    ->where('user_id', Auth::id())
                    ->groupBy('order_code');
            })
            ->orderBy('orders.created_at', 'desc')
            ->get();

        return view('user.product.orderList', compact('order'));
    }

    public function actionLog($product_id, $action)
    {
        ActionLog::create([
            'user_id' => Auth::id(),
            'product_id' => $product_id,
            'action' => $action,
        ]);
    }
}
