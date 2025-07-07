<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ActionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{

    public function cart()
    {
        $products = Product::select('products.id as product_id', 'carts.id as cart_id', 'products.name', 'products.price', 'products.photo', 'carts.qty')
            ->leftJoin('carts', 'carts.product_id', 'products.id')
            ->where('carts.user_id', Auth::user()->id)
            ->get();

        $total = 0;


        foreach ($products as $product) {
            $total += $product['qty'] * $product['price'];
        }
        return view('user.product.cart', compact('products', 'total'));
    }
    public function addToCart(Request $request)
    {
        Cart::create([
            "user_id" => $request->userId,
            "product_id" => $request->productId,
            "qty" => $request->quantity,
        ]);
        $this->actionLog($request->productId, 'add to cart');
        return back();
    }

    public function delete(Request $request)
    {
        $cartId = $request->cartId;
        Cart::where('id', $cartId)->delete();
//
        return response()->json('success', 200);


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
