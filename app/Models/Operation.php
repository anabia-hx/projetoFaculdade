<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operation extends Model
{
    public $timestamps = false;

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
        'value' => 'decimal:2',
    ];

    public function card()
    {
        return $this->belongsTo(Card::class, 'card_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
