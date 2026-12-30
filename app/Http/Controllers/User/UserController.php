<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class UserController extends Controller
{
    public function userHome()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();

        $allowedSortColumns = ['name', 'price', 'created_at'];
        $allowedSortDirections = ['asc', 'desc'];

        $products = Product::select(
            'products.id',
            'products.photo',
            'products.description',
            'products.name',
            'products.price',
            'products.stock',
            'products.category_id',
            'categories.name as category_name'
        )
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->when(request('searchKey'), function ($query) {
                $query->where('products.name', 'like', '%' . request('searchKey') . '%');
            })
            ->when(request('categoryId'), function ($query) {
                $query->where('products.category_id', request('categoryId'));
            })
            ->when(request('minVal') !== null && request('minVal') !== '' && is_numeric(request('minVal')), function ($query) {
                $query->where('products.price', '>=', (float) request('minVal'));
            })
            ->when(request('maxVal') !== null && request('maxVal') !== '' && is_numeric(request('maxVal')), function ($query) {
                $query->where('products.price', '<=', (float) request('maxVal'));
            })
            ->when(request('sortingRule'), function ($query) use ($allowedSortColumns, $allowedSortDirections) {
                $parts = explode(',', request('sortingRule'));
                $col = $parts[0] ?? '';
                $dir = strtolower($parts[1] ?? '');

                if (in_array($col, $allowedSortColumns, true) && in_array($dir, $allowedSortDirections, true)) {
                    $query->orderBy('products.' . $col, $dir);
                } else {
                    $query->orderBy('products.created_at', 'desc');
                }
            }, function ($query) {
                $query->orderBy('products.created_at', 'desc');
            })
            ->get();

        $hasAnyProducts = $products->isNotEmpty() || Product::exists();

        return view('user.list', compact('products', 'categories', 'hasAnyProducts'));
    }
}
