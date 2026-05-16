<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PizzaLevel extends Model
{
     protected $fillable = [
        'game_id',
        'sub_materi_id',
        'level_order',
        'nama_level',
        'lives',
        'xp_reward',
    ];

    public function soals()
    {
        return $this->hasMany(PizzaSoal::class, 'pizza_level_id');
    }

    public function subMateri()
    {
        return $this->belongsTo(SubMateri::class, 'sub_materi_id');
    }

    public function game()
    {
        return $this->belongsTo(Game::class, 'game_id');
    }
}