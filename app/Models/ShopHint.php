<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopHint extends Model
{
    use HasFactory;

    protected $table = 'shop_hints';

    protected $fillable = [

        'shop_id',

        'game_mode',

        'level_id',

        'paket_soal_id',

        'nomor_soal',

        'hint_text',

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

    public function isGlobalHint()
    {
        return
            is_null($this->level_id)
            &&
            is_null($this->paket_soal_id)
            &&
            is_null($this->nomor_soal);
    }

    public function isSpecificQuestion()
    {
        return !is_null($this->nomor_soal);
    }
}