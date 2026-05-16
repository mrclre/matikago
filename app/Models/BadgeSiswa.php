<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BadgeSiswa extends Model
{
    protected $table = 'badges_siswa';

    protected $fillable = [
        'user_id',
        'badge_id',
        'progress',
        'is_claimed',
        'claimed_at',
        'diterima_at'
    ];

    public function badge()
    {
        return $this->belongsTo(Badge::class);
    }
}
