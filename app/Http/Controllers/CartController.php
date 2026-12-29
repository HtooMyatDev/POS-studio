<?php

namespace App\Http\Controllers;

use App\Models\ActionLog;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use RealRashid\SweetAlert\Facades\Alert;

class CartController extends Controller
{
    public function cart()
    {
        $products = Product::select(
            'products.id as product_id',
            'carts.id as cart_id',
            'products.name',
            'products.price',
            'products.stock',
            'products.photo',
            'carts.qty'
        )
            ->join('carts', 'carts.product_id', '=', 'products.id')
            ->where('carts.user_id', Auth::id())
            ->get();

        $total = 0;
        foreach ($products as $product) {
            $total += $product->qty * $product->price;
        }

        return view('user.product.cart', compact('products', 'total'));
    }

    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'productId' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $existing = Cart::where('user_id', Auth::id())
            ->where('product_id', $validated['productId'])
            ->first();

        if ($existing) {
            $existing->increment('qty', (int) $validated['quantity']);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $validated['productId'],
                'qty' => (int) $validated['quantity'],
            ]);
        }

        $this->actionLog($validated['productId'], 'add to cart');
        Cache::forget('cart_count_' . Auth::id());
        Alert::success('Added to Cart', 'Item added to your shopping cart.');

        return back();
    }

    public function delete(Request $request)
    {
        $validated = $request->validate([
            'cartId' => 'required|integer',
        ]);

        Cart::where('id', $validated['cartId'])
            ->where('user_id', Auth::id())
            ->delete();

        Cache::forget('cart_count_' . Auth::id());

        return response()->json(['status' => 'success'], 200);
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
