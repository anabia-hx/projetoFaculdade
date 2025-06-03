<?php
namespace App\Traits;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

trait ProductImageFileStorage
{
    public function deleteImage(string $imagePath): void
    {
        if ($imagePath && Storage::exists($imagePath)) {
            Storage::delete($imagePath);
        }
    }
    public function deleteProductImage(Product $product): bool
    {
        if ($product->photo && Storage::disk('public')->exists("product/{$product->photo}")) {
            Storage::disk('public')->delete("product/{$product->photo}");
            $product->photo = null;
            $product->save();
            return true;
        }
        return false;
    }   
    public function storeProductImage(Product $product, $image): bool
    {
        if ($image) {
            $path = $image->store('product', 'public');
            $product->photo = $path;
            return $product->save();
        }
        return false;
    }
}
