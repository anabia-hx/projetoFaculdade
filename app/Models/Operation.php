<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operation extends Model
{
    protected $fillable = [
        'card_id',
        'order_id',
        'type',
        'value',
        'date',
        'debit_type',
        'credit_type',
        'payment_type',
        'payment_reference',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    /**
     * Get the card associated with the operation.
     */
    public function card()
    {
        return $this->belongsTo(Card::class, 'card_id');
    }
    /**
     * Get the order associated with the operation.
     */
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
