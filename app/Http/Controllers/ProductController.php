<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\ProductFormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Traits\ProductImageFileStorage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProductController extends \Illuminate\Routing\Controller
{
    use ProductImageFileStorage;
    use AuthorizesRequests;

    public function __construct()
    {
        $this->authorizeResource(Product::class);
    }

    // The index method version uses the method whereInntegerInRaw to filter
    public function index(Request $request): View
    {
        $filterByCategory = $request->query('category_id', null);
        $filterByName = $request->name;
        $filterByPriceMin = $request->priceMin;
        $filterByPriceMax = $request->priceMax;
        $filterByStockMin = $request->stockMin;
        $filterByStockMax = $request->stockMax;
        $productsQuery = Product::query();
        if ($filterByCategory !== null) {
            $productsQuery->where('category_id', $filterByCategory);
        }
        if ($filterByPriceMin !== null) {
            $productsQuery->where('price', '>=', $filterByPriceMin);
        }
        if ($filterByPriceMax !== null) {
            $productsQuery->where('price', '<=', $filterByPriceMax);
        }
        if ($filterByStockMin !== null) {
            $productsQuery->where('stock', '>=', $filterByStockMin);
        }
        if ($filterByStockMax !== null) {
            $productsQuery->where('stock', '<=', $filterByStockMax);
        }
        if ($filterByName !== null) {
            $productsQuery->where('name', 'LIKE', '%' . $filterByName . '%');
        }

        $products = $productsQuery
            ->with('category')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();
        $categories = Category::pluck('name', 'id')->toArray();    
        return view(
            'products.index',
            compact('products', 'categories', 'filterByCategory', 'filterByPriceMin', 'filterByPriceMax', 'filterByStockMin', 'filterByStockMax', 'filterByName')
        );
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $product = new Product();
        // $courses no longer required, because it is available through View::share
        // Check AppServiceProvider
        $categories = Category::all();
        return view('products.create')->with('product', $product)
            ->with('categories', $categories);
        //->with('courses', $courses);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductFormRequest $request): RedirectResponse
    {
        $NewProduct = Product::create($request->validated());
        $url = route('products.show', ['product' => $NewProduct]);
        $htmlMessage = "product <a href='$url'><u>{$NewProduct->name}</u></a> ({$NewProduct->abbreviation}) has been created successfully!";
        return redirect()->route('products.index')
            ->with('alert-type', 'success')
            ->with('alert-msg', $htmlMessage);
    }


    /**
     * Display the specified resource.
     */
    public function show(Product $product): View
    {
        $products = Product::orderBy('name')->get();
        return view('products.show')
            ->with('product', $product);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View
    {
        $categories = Category::all(); // ou pluck('name', 'id') se preferires
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductFormRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());
        if ($request->hasFile('photo')) {
            $product->deleteImage($product->photo);
            $product->photo = $this->storeProductImage($product, $request->file('photo'));
        }
        if ($request->hasFile('photo_file')) {
            $product->deleteImage($product->photo);
            $product->photo = $this->storeProductImage($product, $request->file('photo_file'));
            $product->save();
        }
        $url = route('products.show', ['product' => $product]);
        $htmlMessage = "product <a href='$url'><u>{$product->name}</u></a> ({$product->id}) has been updated successfully!";
        return redirect()->route('products.index')
            ->with('alert-type', 'success')
            ->with('alert-msg', $htmlMessage);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        $alertMsg = "Product {$product->name} ({$product->id}) deleted successfully.";
        $alertType = 'success';
        return redirect()->route('products.index')
            ->with('alert-type', $alertType)
            ->with('alert-msg', $alertMsg);
    }
    public function destroyPhoto(Product $product)
    {
        if ($this->deleteProductImage($product)) {
            return redirect()->back()->with('alert-type', 'success')->with('alert-msg', 'Photo deleted successfully.');
        }
        return redirect()->back()->with('alert-type', 'error')->with('alert-msg', 'Failed to delete photo.');
    }
}
