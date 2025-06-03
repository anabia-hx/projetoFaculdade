<?php

namespace App\Traits;

use App\Models\Category;
use Illuminate\Support\Facades\Storage;

trait CategoryImageFileStorage
{
    public function storeCategoryImage($category, $uploadedFile): ?string
    {
        if ($uploadedFile) {
            $path = basename(Storage::disk('public')->putFile('categories', $uploadedFile));
            $category->image = $path;
            $category->save();
            return $path;
        }
        return null;
    }

    public function deleteCategoryImage($category)
    {
        // Implement your logic to delete the image file here.
        // For example:
        if ($category->image && Storage::disk('public')->exists('categories/' . $category->image)) {
            Storage::disk('public')->delete('categories/' . $category->image);
            $category->image = null;
            $category->save();
            return true;
        }
        return false;
    }
    public function deletePhotoFile(?string $photo): bool
    {
        if ($photo !== null) {
            if (Storage::disk('public')->exists('categories/' . $photo)) {
                Storage::disk('public')->delete('categories/' . $photo);
                return true;
            }
        }
        return false;
    }

}