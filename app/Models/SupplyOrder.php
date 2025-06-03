<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class SupplyOrder extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'product_id',
        'registered_by_user_id',
        'quantity',
        'status',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'order_date' => 'datetime',
        'delivery_date' => 'datetime',
    ];

    /**
     * Get the supply associated with the order.
     */
    public function supply()
    {
        return $this->belongsTo(User::class, 'registered_by_user_id');
    }
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }   
}
