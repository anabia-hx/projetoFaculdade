<?php

namespace App\Models;

use App\Traits\CategoryImageFileStorage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Category extends Model
{
    use SoftDeletes;
    use CategoryImageFileStorage;

    protected $fillable = [
        'name',
        'image',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
    /**
     * Get the products associated with the category.
     */

    public function getImageFullUrlAttribute()
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return Storage::url($this->image);
        }
        return null;
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}