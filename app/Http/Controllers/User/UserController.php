<?php

namespace App\Http\Controllers\User;

use App\Models\Cart;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function userHome()
    {
        $categories = Category::all();
        $products = Product::select('products.photo', 'products.id', 'products.description', 'products.name', 'products.price', 'categories.name as category_name', )
            ->leftJoin('categories', 'categories.id', 'products.category_id')
            ->when(request('searchKey'), function ($query) {
                $query->where('products.name', 'like', '%' . request('searchKey') . '%');
            })
            ->when(request('sortingRule'), function ($query) {
                $sortRule = explode(',', request('sortingRule'));
                $sortName = 'products.' . $sortRule[0];
                $sortBy = $sortRule[1];
                $query->orderBy($sortName, $sortBy);
            })
            ->when(request('categoryId'), function ($query) {
                $query->where('products.category_id', request('categoryId'));
            })
            ->when(request('minVal') && request('maxVal'), function ($query) {
                $query->whereBetween('products.price', [request('minVal'), request('maxVal')]);
            })
            ->when(request('minVal'), function ($query) {
                $query->where('products.price', '>=', request('minVal'));
            })
            ->when(request('maxVal'), function ($query) {
                $query->where('products.price', '<=', request('maxVal'));
            })
            ->get();
        return view('user.list', compact('products', 'categories'));
    }

//     public function masterHome()
//     {
//         $quantity = Cart::select('qty')->get();
//         $totalQty = 0;
// i
//         }
}
