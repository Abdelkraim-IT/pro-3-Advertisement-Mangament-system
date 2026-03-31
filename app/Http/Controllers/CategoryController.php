<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Traits\GeneralTrait;
use Illuminate\Support\Str;
use App\Http\Resources\UserResource;
use App\Http\Resources\CategoryResource;

class CategoryController extends Controller
{
     use GeneralTrait;
    /**
     * Display a listing of the resource.
     */
      public function category()
{
    try {
        $cat = Category::latest()->get();

        
        if ($cat->isEmpty()) {
            return $this->apiResponse([], false, "No Categories found", 404);
        }

        
        $catResource = CategoryResource::collection($cat);

        return $this->apiResponse($catResource, true, null, 200);

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}


public function storeCategory(Request $request)
{
    try {
        $request->validate([
            'name'  => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $category = new Category();
        $category->uuid  = Str::uuid();
        $category->name  = $request->name;
        $category->title = $request->title;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            $category->image = $path;
        }

        $category->save();

        return $this->apiResponse($category, true, 'Category created successfully.', 201);
        
    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}

    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function storea(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        //
    }
}
