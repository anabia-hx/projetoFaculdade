<?php

namespace App\Http\Controllers;

use App\Traits\CategoryImageFileStorage;
use Exception;
use App\Models\Category;
use App\http\Requests\CategoryFormRequest;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;


class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use CategoryImageFileStorage;
    public function index()
    {
        $allCategories = Category::orderBy('name')->paginate(20);
        return view('categories.index', compact('allCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category = new Category();
        $categories = Category::all();
        return view('categories.create', compact('category', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryFormRequest $request)
    {
        $validated = $request->validated();

        // Cria a categoria sem imagem
        $category = Category::create([
            'name' => $validated['name'],
            // outros campos se existirem
        ]);

        // Se houver imagem, guarda-a
        if ($request->hasFile('image_file')) {
            $this->storeCategoryImage($category, $request->file('image_file'));
        } else {
            // Se não houver imagem, define a imagem default
            $category->image = 'category_no_image.png';
            $category->save();
        }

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
    public function update(CategoryFormRequest $request, Category $category)
    {
        $category->update($request->validated());
        if ($request->hasFile('image_file')) {
            $this->deleteCategoryImage($category);
            $this->storeCategoryImage($category, $request->file('image_file'));
        }
        return redirect()->route('categories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {

        $category->delete();
        $alertMsg = 'Category deleted successfully.';
        $alertType = 'success';
        return redirect()->back()
            ->with('alert-type', $alertType)
            ->with('alert-msg', $alertMsg);
    }
    public function destroyImage(Category $category)
    {
        if ($this->deleteCategoryImage($category)) {
            return redirect()->back()->with('alert-type', 'success')->with('alert-msg', 'Image deleted successfully.');
        }
        return redirect()->back()->with('alert-type', 'error')->with('alert-msg', 'Failed to delete image.');
    }
}
