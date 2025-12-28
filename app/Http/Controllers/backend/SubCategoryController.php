<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::latest()->get();
        $subcategories = SubCategory::latest()->get();
        return view('backend.subcategory.all_sub_category', compact('subcategories', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::latest()->get();
        return view('backend.subcategory.add_sub_category', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required|unique:sub_categories|max:200',
            'status' => 'required',
            'category_id' => 'required'
        ]);

        SubCategory::insert([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'status' => $request->status,
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $notification = array(
            'message' => 'SubCategory Created Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('subcategories.index')->with($notification);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $subcategory = SubCategory::findOrFail($id);
        $categories = Category::latest()->get();
        return view('backend.subcategory.edit_sub_category', compact('subcategory', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        SubCategory::findOrFail($id)->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'status' => $request->status,
            'description' => $request->description,
        ]);

        $notification = array(
            'message' => 'SubCategory Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('subcategories.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(String $id)
    {
        SubCategory::findOrFail($id)->delete();

        $notification = array(
            'message' => 'SubCategory Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('subcategories.index')->with($notification);
    }
}
