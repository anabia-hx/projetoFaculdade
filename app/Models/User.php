<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use App\Traits\UserImageFileStorage;
use App\Models\Card;


class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, UserImageFileStorage;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    public $timestamps = true;

   protected $fillable = [
    'name',
    'email',
    'password',
    'type',
    'blocked',
    'gender',
    'photo',
    'nif',
    'default_delivery_address',
    'default_payment_type',
    'default_payment_reference',
];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
            'created_at' => 'datetime',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }


    /**
     * Get the user's full name.
     */
    public function fullName(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn (string $name) => Str::of($name)->title())
            ->implode(' ');
    }
    public function firstLastInitial(): string
    {
        $allNames = Str::of($this->name)
            ->explode(' ');
        $firstName = $allNames->first();
        $lastName = $allNames->count() > 1 ? $allNames->last() : '';
        return Str::of($firstName)->substr(0, 1)
            ->append(' ')
            ->append(Str::of($lastName)->substr(0, 1));
    }

    public function firstLastName(): string
    {
        $allNames = Str::of($this->name)
            ->explode(' ');
        $firstName = $allNames->first();
        $lastName = $allNames->count() > 1 ? $allNames->last() : '';
        return Str::of($firstName)
            ->append(' ')
            ->append(Str::of($lastName));
    }
    public function getPhotoFullUrlAttribute()
    {
        if ($this->photo && Storage::disk('public')->exists("users/{$this->photo}")) {
            return Storage::url("users/{$this->photo}");
        }
        return asset("storage/users/anonymous.png");
    }
    
    public function card(): HasOne
    {
        return $this->hasOne(Card::class, 'id', 'id')->withTrashed();
    }
    public function supply_orders(): HasMany
    {
        return $this->hasMany(SupplyOrder::class, 'registered_by_user_id', 'id');
    }
    public function stock_adjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class, 'registered_by_user_id', 'id');
    }
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'member_id', 'id');
    }




    
}
