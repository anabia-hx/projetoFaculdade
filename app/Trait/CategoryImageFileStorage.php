<?php

use App\Models\Category;
use Illuminate\Support\Facades\Storage;

trait CategoryImageFileStorage
{
    public function getImageUrlAttribute(): string
    {
        return $this->image ? Storage::url($this->image) : asset('images/default.png');
    }

    public function getImagePathAttribute(): string
    {
        return $this->image ? Storage::path($this->image) : asset('images/default.png');
    }

    public function getImageNameAttribute(): string
    {
        return $this->image ? basename($this->image) : 'default.png';
    }
    public function getImageExtensionAttribute(): string
    {
        return $this->image ? pathinfo($this->image, PATHINFO_EXTENSION) : 'png';
    }
    public function getImageSizeAttribute(): int
    {
        return $this->image ? Storage::size($this->image) : 0;
    }
    public function deleteImage(string $imagePath): void
    {
        if ($imagePath && Storage::exists($imagePath)) {
            Storage::delete($imagePath);
        }
    }
}