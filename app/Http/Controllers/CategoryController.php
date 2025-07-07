<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Category;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class CategoryController extends Controller
{
    public function list()
    {
        $categories = Category::orderBy('created_at', 'desc')->paginate(4);
        return view('admin.category.list', compact('categories'));
    }

    public function create(Request $request)
    {
        $this->checkValidation($request);
        $data = [
            'name' => $request->categoryName,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
        Category::create($data);

        Alert::success('Category Created', 'Category Created Successfully!');
        return back();
    }

    public function updatePage($id)
    {
        $category = Category::find($id);
        return view('admin.category.update', compact('category'));
    }
    public function delete($id)
    {
        Category::where("id", $id)->delete();
        Alert::success("Category Delete", "Category Deleted Successfully!");
        return back();
    }

    public function update(Request $request, $id)
    {
        $this->checkValidation($request);
        Category::where("id", $id)->update([
            'name' => $request->categoryName,
            'updated_at' => Carbon::now(),
        ]);
        return to_route('list');
    }
    private function checkValidation($request)
    {
        $validationRules = [
            'categoryName' => 'required'
        ];

        $validationMessage = [
            'categoryName.required' => 'please fill the category name'
        ];

        $request->validate($validationRules, $validationMessage);
    }
}
