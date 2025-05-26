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

}
