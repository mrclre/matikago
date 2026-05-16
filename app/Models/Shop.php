<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    protected $table = 'shops';

    protected $primaryKey = 'id_shop';

    protected $fillable = [
        'nama_item',
        'deskripsi',
        'tipe',
        'harga',
        'icon',
        'rarity',
        'efek',
        'stok',
        'status'
    ];

    public function userItems()
    {
        return $this->hasMany(
            UserShopItem::class,
            'shop_id',
            'id_shop'
        );
    }

    // 🔥 DETAIL BOOSTER
    public function booster()
    {
        return $this->hasOne(
            ShopBooster::class,
            'shop_id',
            'id_shop'
        );
    }

    // 💡 DETAIL HINT
    public function hint()
    {
        return $this->hasOne(
            ShopHint::class,
            'shop_id',
            'id_shop'
        );
    }

}