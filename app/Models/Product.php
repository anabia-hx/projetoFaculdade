<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use App\Traits\ProductImageFileStorage;
use Stichoza\GoogleTranslate\GoogleTranslate;

class Product extends Model
{
    use SoftDeletes;
    use ProductImageFileStorage;
    protected $fillable = [
        'name',
        'stock',
        'discount_min_qty',
        'discount',
        'description',
        'price',
        'category_id',
        'photo',
        'stock_upper_limit',
        'stock_lower_limit',
    ];
    protected $casts = [
        'price' => 'decimal:2',
        'deleted_at' => 'datetime',
    ];

    public function discountedPrice(int $quantity = null, int $decimals = 2): float
    {
        // Verifica se há desconto e se a quantidade mínima foi atingida
        $applyDiscount = $this->discount > 0 && 
                        ($quantity === null || $quantity >= $this->discount_min_qty);
        
        if (!$applyDiscount) {
            return round($this->price, $decimals);
        }
        
        // Cálculo do preço com desconto
        $discountAmount = $this->price * ($this->discount / 100);
        $finalPrice = $this->price - $discountAmount;
        
        return round(max(0, $discountAmount), $decimals);
    }

    public function descriptionInPortuguese()
    {
        return $this->description
            ? GoogleTranslate::trans($this->description, 'pt')
            : '';
    }

    /**
     * Get the category that owns the product.
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    /**
     * Get the stock adjustments for the product.
     */
    public function stockAdjustments()
    {
        return $this->hasMany(StockAdjustment::class, 'product_id');
    }
    /**
     * Get the supply orders for the product.
     */
    public function supplyOrders()
    {
        return $this->hasMany(SupplyOrder::class, 'product_id');
    }
    public function itemsOrders()
    {
        return $this->hasMany(ItemOrder::class, 'product_id');
    }
    /**
     * Get the photo URL for the product.
     */
    public function getPhotoFullUrlAttribute()
    {
        if ($this->photo && Storage::disk('public')->exists("products/{$this->photo}")) {
            return Storage::url("products/{$this->photo}");
        }
        return asset('storage/products/product_no_image.png');
    }

}
