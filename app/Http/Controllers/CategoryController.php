<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Category;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allcategories = Category::validate();
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $category = Category::create($request->all());
        return redirect()->route('categories.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $category->update($request->validated());
        if ($request->hasFile('image')) {
            $category->deleteImage($category->image);
            $category->createImage($request->file('image'));

        }
        return redirect()->route('categories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        try {
            $category->delete();
            return back()->with('message', 'Category #' . $category->id . ' deleted successfully')->with('message_type', 'message_success');

        } catch (Exception $e) {
           return back()
                ->with('message', "Failed to delete category #{$category->id}.")
                ->with('message_type', "message_error");
        }
        return redirect()->route('categories.index');
    }
    public function destroyImage(Category $category)
    {
        $category->deleteImage($category->image);
        return redirect()->route('categories.index');
    }
}
