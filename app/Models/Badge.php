<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    protected $table = 'badges';

    protected $fillable = [
        'nama_badge',
        'gambar',
        'deskripsi',
        'status',
        'tipe_badge',
        'syarat',
        'xp_reward',
        'icon'
    ];

    // relasi ke siswa yang punya badge
    public function siswa()
    {
        return $this->hasMany(BadgeSiswa::class, 'badge_id');
    }
}