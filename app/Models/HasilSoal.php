<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilSoal extends Model
{
    protected $table    = 'hasil_soal';
    protected $fillable = [
        'user_id',
        'id_paket_soal',
        'score',
        'is_passed',
        'attempts',
        'completed_at',
    ];

    protected $casts = [
        'is_passed'    => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function paketSoal()
    {
        return $this->belongsTo(PaketSoal::class, 'id_paket_soal', 'id_paket_soal');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}