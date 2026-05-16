<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserBooster extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'shop_booster_id',
        'effect_type',
        'effect_value',
        'started_at',
        'expired_at',
        'is_active',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'expired_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function booster()
    {
        return $this->belongsTo(
            ShopBooster::class,
            'shop_booster_id'
        );
    }

    public function isExpired()
    {
        return now()->greaterThan($this->expired_at);
    }

    public function remainingMinutes()
    {
        return now()->diffInMinutes(
            $this->expired_at,
            false
        );
    }
}