<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubMateri extends Model
{
    protected $table = 'sub_materis';

    protected $fillable = [
        'materi_id',
        'judul',
        'gambar',
        'deskripsi',
        'xp',
        'status'
    ];

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }
    public function paketSoal()
    {
        return $this->hasOne(PaketSoal::class, 'sub_materi_id');
    }
    public function games()
    {
        return $this->hasMany(Game::class);
    }
}