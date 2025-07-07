<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    // show product list
    public function show($amt = "default")
    {
        $data = Product::select('categories.name as categoryName', 'products.name', 'products.price', 'products.stock', 'products.photo', 'products.id')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->when(request('searchKey'), function ($query) {
                $query->whereAny(['products.name', 'categories.name'], 'like', '%' . request('searchKey') . '%');
            });

        // only low stock display
        if ($amt != 'default') {
            $data->where('products.stock', '<=', 3);
        }
        $data = $data->orderBy('products.created_at', 'desc')->get();
        return view('admin.product.list', compact('data'));
    }
    // product create page
    public function createPage()
    {
        $category = Category::get();
        return view('admin.product.create', compact('category'));
    }

    // create
    public function create(Request $request)
    {
        $this->productValidation($request, 'create');
        $data = $this->getProductData($request);

        if ($request->hasFile('photo')) {
            $filename = uniqid() . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path() . '/products/', $filename);
            $data['photo'] = $filename;
        }
        Product::create($data);
        Alert::success('Product Created', 'Product Created Successfully!');
        return back();
    }

    // update product data
    public function updatePage($id)
    {
        $categories = Category::get();
        $products = Product::where('id', $id)->first();
        return view('admin.product.update', compact('categories', 'products'));
    }

    public function update(Request $request)
    {
        $this->productValidation($request, 'update');
        $data = $this->getProductData($request);

        if ($request->hasFile('photo')) {
            if (file_exists(public_path('products/' . $request->oldImage))) {
                unlink(public_path('products/' . $request->oldImage));
            }
            $filename = uniqid() . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path() . '/products/', $filename);
            $data['photo'] = $filename;
        } else {
            $data['photo'] = $request->oldImage;
        }

        Product::where('id', $request->productId)->update($data);
        return to_route('productList');
    }
    public function delete($id)
    {
        $data = Product::select('photo')->where('id', $id)->first();
        $oldImage = $data->photo;
        unlink(public_path('products/' . $oldImage));

        Product::find($id)->delete();
        return back();
    }

    public function detail($id)
    {
        $data = Product::select('categories.name as categoryName', 'products.name', 'products.price', 'products.stock', 'products.photo', 'products.description')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->find($id);
        return view('admin.product.detail', compact('data'));
    }

    // get product data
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

    // validate product
    private function productValidation($request, $action)
    {
        $rules = [
            'name' => 'required|unique:products,name,' . $request->productId,
            'price' => 'required|numeric',
            'categoryId' => 'required',
            'description' => 'required|max:200',
            'stock' => 'required|numeric|max:999',
        ];

        $rules['photo'] = $action == "create" ? 'required|mimes:png,jpeg,jpg,svg,webp|file' : 'mimes:png,jpeg,jpg,svg,webp|file';

        $request->validate($rules);
    }

}
