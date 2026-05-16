<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'name',
        'sub_materi_id',
        'type',
        'xp_reward',
        'is_active'
    ];

    public function subMateri()
    {
        return $this->belongsTo(SubMateri::class);
    }

    public function fruitBaskets()
    {
        return $this->hasMany(FruitBasket::class, 'game_id');
    }
    public function levels()
    {
        return $this->hasMany(FruitBasket::class, 'game_id');
    }
    public function pizzaLevels()
    {
        return $this->hasMany(PizzaLevel::class, 'game_id');
    }
}