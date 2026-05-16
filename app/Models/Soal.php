<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    protected $table = 'soal';
    protected $primaryKey = 'id_soal';
    public $timestamps = true;

    protected $fillable = [
        'id_paket_soal',
        'pertanyaan',
        'tipe',
        'pilihan_a',
        'pilihan_b',
        'pilihan_c',
        'pilihan_d',
        'jawaban_benar',
        'bobot',
        'urutan'
    ];

    protected $casts = [
        'jawaban_benar' => 'string',
        'bobot' => 'integer',
        'urutan' => 'integer',
    ];

    // 🔗 Relasi ke paket soal
    public function paketSoal()
    {
        return $this->belongsTo(PaketSoal::class, 'id_paket_soal');
    }

    // 🔄 Scope urutan
    public function scopeUrut($query)
    {
        return $query->orderBy('urutan');
    }
    
}