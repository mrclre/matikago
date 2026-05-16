<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserShopItem extends Model
{
     protected $fillable = [
        'user_id',
        'shop_id',
        'jumlah',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shop()
    {
        return $this->belongsTo(
            Shop::class,
            'shop_id',
            'id_shop'
        );
    }
}
