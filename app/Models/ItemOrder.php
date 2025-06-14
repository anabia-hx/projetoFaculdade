<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemOrder extends Model
{

    protected $table = 'items_orders';
    protected $fillable = [
        'product_id',
        'order_id',
        'quantity',
        'unit_price',
        'discount',
        'subtotal',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'discount' => 'decimal:2',
    ];

    /**
     * Get the product associated with the item order.
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Get the order that owns the item order.
     */
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
    
}
