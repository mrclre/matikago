<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FruitBasket extends Model
{
    protected $fillable = [
        'game_id',
        'sub_materi_id',
        'level_order',
        'nama_level',
        'deskripsi',        // ← tambah
        'tipe_item',        // ← tambah
        'target_item',
        'target_jumlah',
        'items',
        'lives',
        'speed',
        'xp_reward',       
    ];

    protected $casts = [
        'items' => 'array',
    ];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function subMateri()
    {
        return $this->belongsTo(SubMateri::class);
    }
}