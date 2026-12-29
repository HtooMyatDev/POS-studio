<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    public function show($amt = 'default')
    {
        $data = Product::select('categories.name as categoryName', 'products.name', 'products.price', 'products.stock', 'products.photo', 'products.id')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->when(request('searchKey'), function ($query) {
                $query->whereAny(['products.name', 'categories.name'], 'like', '%' . request('searchKey') . '%');
            });

        if ($amt !== 'default') {
            $data->where('products.stock', '<=', 3);
        }

        $data = $data->orderBy('products.created_at', 'desc')->get();

        return view('admin.product.list', compact('data'));
    }

    public function createPage()
    {
        $category = Category::orderBy('name')->get();

        return view('admin.product.create', compact('category'));
    }

    public function create(Request $request)
    {
        $this->productValidation($request, 'create');
        $data = $this->getProductData($request);

        if ($request->hasFile('photo')) {
            $filename = uniqid() . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path('products'), $filename);
            $data['photo'] = $filename;
        }

        Product::create($data);
        Alert::success('Product Created', 'Product created successfully.');

        return to_route('productList');
    }

    public function updatePage($id)
    {
        $categories = Category::orderBy('name')->get();
        $products = Product::find($id);
        abort_if(! $products, 404);

        return view('admin.product.update', compact('categories', 'products'));
    }

    public function update(Request $request)
    {
        $this->productValidation($request, 'update');
        $product = Product::findOrFail($request->productId);
        $data = $this->getProductData($request);

        if ($request->hasFile('photo')) {
            if (! empty($request->oldImage) && file_exists(public_path('products/' . $request->oldImage))) {
                unlink(public_path('products/' . $request->oldImage));
            }
            $filename = uniqid() . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path('products'), $filename);
            $data['photo'] = $filename;
        } else {
            $data['photo'] = $product->photo;
        }

        $product->update($data);
        Alert::success('Product Updated', 'Product updated successfully.');

        return to_route('productList');
    }

    public function delete($id)
    {
        $data = Product::find($id);
        if (! $data) {
            return back();
        }

        if ($data->photo && file_exists(public_path('products/' . $data->photo))) {
            unlink(public_path('products/' . $data->photo));
        }

        $data->delete();
        Alert::success('Product Deleted', 'Product deleted successfully.');

        return back();
    }

    public function detail($id)
    {
        $data = Product::select('products.id', 'categories.name as categoryName', 'products.name', 'products.price', 'products.stock', 'products.photo', 'products.description')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->find($id);
        abort_if(! $data, 404);

        return view('admin.product.detail', compact('data'));
    }

    private function getProductData($request)
    {
        return [
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'stock' => $request->stock,
            'category_id' => $request->categoryId,
        ];
    }

    private function productValidation($request, $action)
    {
        $rules = [
            'name' => 'required|string|max:150|unique:products,name,' . $request->productId,
            'price' => 'required|numeric|min:0',
            'categoryId' => 'required|exists:categories,id',
            'description' => 'required|string|max:2000',
            'stock' => 'required|integer|min:0|max:99999',
        ];

        $rules['photo'] = $action === 'create'
            ? 'required|image|mimes:png,jpeg,jpg,webp|max:4096'
            : 'nullable|image|mimes:png,jpeg,jpg,webp|max:4096';

        $request->validate($rules);
    }
}
