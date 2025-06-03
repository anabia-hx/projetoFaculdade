<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use function Livewire\Volt\protect;

class Card extends Model
{
    use SoftDeletes;

    public $incrementing = false;
    protected $fillable = ['card_number', 'balance'];

    public function user()
    {
        return $this->hasOne(User::class, 'id','id');
    }
    public function operations()
    {
        return $this->hasMany(Operation::class, 'card_id');
    }
}
