<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function allCategory(){

        $categories = Category::latest()->get();
        return view('backend.category.all_category', compact('categories'));

    } // end method

    public function addCategory(){

        return view('backend.category.add_category');
    } // end method

    public function storeCategory(Request $request){
        // Validation
        $request->validate([
            'name' => 'required|unique:categories|max:200',
            'status' => 'required'
        ]);

        Category::insert([
            'name' => $request->name,
            'status' => $request->status,
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $notification = array(
            'message' => 'Category Created Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.category')->with($notification);
    } // end method

    public function editCategory($id){
        $category = Category::findOrFail($id);
        return view('backend.category.edit_category', compact('category'));
    } // end method

    public function updateCategory(Request $request){

        $pid = $request->id;

        Category::findOrFail($pid)->update([
            'name' => $request->name,
            'status' => $request->status,
            'description' => $request->description,
        ]);

        $notification = array(
            'message' => 'Category Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.category')->with($notification);


    } // end method

    public function deleteCategory($id){

        Category::findOrFail($id)->delete();

        $notification = array(
            'message' => 'Category Deleted Successfully',
            'alert-type' => 'info'
        );

        return redirect()->back()->with($notification);

    } // end method

}
