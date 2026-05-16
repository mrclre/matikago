<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopBooster extends Model
{
    use HasFactory;

    protected $table = 'shop_boosters';

    protected $fillable = [

        'shop_id',

        'effect_type',
        'effect_value',

        'duration_minutes',

        'stackable',

    ];

    protected $casts = [

        'stackable' => 'boolean',

    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION
    |--------------------------------------------------------------------------
    */

    public function shop()
    {
        return $this->belongsTo(
            Shop::class,
            'shop_id',
            'id_shop'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER
    |--------------------------------------------------------------------------
    */

    public function isMultiplier()
    {
        return in_array($this->effect_type, [
            'xp_multiplier',
            'coin_multiplier'
        ]);
    }

    public function isTimed()
    {
        return !is_null($this->duration_minutes);
    }
}