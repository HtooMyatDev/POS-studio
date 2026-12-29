<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class CategoryController extends Controller
{
    public function list()
    {
        $categories = Category::withCount('products')->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.category.list', compact('categories'));
    }

    public function create(Request $request)
    {
        $this->checkValidation($request);
        Category::create([
            'name' => $request->categoryName,
        ]);

        Alert::success('Category Created', 'Category created successfully.');

        return back();
    }

    public function updatePage($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.category.update', compact('category'));
    }

    public function delete($id)
    {
        Category::where('id', $id)->delete();
        Alert::success('Category Deleted', 'Category deleted successfully.');

        return back();
    }

    public function update(Request $request, $id)
    {
        $this->checkValidation($request);
        Category::where('id', $id)->update([
            'name' => $request->categoryName,
        ]);

        Alert::success('Category Updated', 'Category updated successfully.');

        return to_route('list');
    }

    private function checkValidation($request)
    {
        $request->validate([
            'categoryName' => 'required|string|max:100',
        ], [
            'categoryName.required' => 'Please enter a category name.',
        ]);
    }
}
