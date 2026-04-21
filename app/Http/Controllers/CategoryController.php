<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $category = category::orderBy('id','desc')->paginate(10);

        return View('category.index',compact('category'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return View('category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validatedData = $request->validate([
            'category_name' => 'required|unique:categories,category_name'
        ]);
        Category::create($validatedData);

        return redirect()->route('category.index')->with('succes','New Category added');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
         return view('category.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
         $validatedData =$request->validate([
            'category_name'=>'required|unique:categories,category_name'
        ]);

        $category->update($validatedData);

        return redirect()->route('category.index') ->with('success','update berhasil');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
          $category->delete();
        return redirect()->route('category.index')->with('success','berhasil menghapus');
    }
    
}
