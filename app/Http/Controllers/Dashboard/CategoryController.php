<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    
    
    
    public function index()
    {
        $categories = Category::with('parent')->latest()->get();
        $mainCategories = Category::whereNull('parent_id')->get();

        return view('dashboard.categories.index', compact('categories', 'mainCategories'));
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */



    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'parent_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('uploads/categories', 'public');
            $imagePath = 'storage/' . $imagePath;
        }

        Category::create([
            'name' => $request->name,
            'parent_id' => $request->parent_id,
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('dashboard.categories.index')
            ->with('success', 'Category created successfully');
    }



    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    


    public function edit(Category $category)
    {
        $mainCategories = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->get();

        return view('dashboard.categories.edit', compact('category', 'mainCategories'));
    }



    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */



    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'parent_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = $category->image;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('uploads/categories', 'public');
            $imagePath = 'storage/' . $imagePath;
        }

        $category->update([
            'name' => $request->name,
            'parent_id' => $request->parent_id,
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('dashboard.categories.index')
            ->with('success', 'Category updated successfully');
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request)
    {
        $category = Category::findOrFail($request->id);

        if ($category->products()->count() > 0) {
            return redirect()
                ->route('dashboard.categories.index')
                ->withErrors('لا يمكن حذف قسم يحتوي على منتجات.');
        }

        if ($category->child()->count() > 0) {
            return redirect()
                ->route('dashboard.categories.index')
                ->withErrors('لا يمكن حذف قسم يحتوي على أقسام فرعية.');
        }

        $category->delete();

        return redirect()
            ->route('dashboard.categories.index')
            ->with('success', 'Category deleted successfully');
    }
}
