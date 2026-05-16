<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PizzaSoal extends Model
{
    protected $fillable = [
        'pizza_level_id',
        'urutan',
        'tipe_soal',          // ← tambah
        'deskripsi',
        'pembilang',
        'penyebut',
        'total_potongan',
        'jawaban_benar',
        'jawaban_pembilang',  // ← tambah
        'jawaban_penyebut',   // ← tambah
    ];

    public function level()
    {
        return $this->belongsTo(PizzaLevel::class, 'pizza_level_id');
    }

    // Helper: hitung GCD untuk simplifikasi
    public static function gcd(int $a, int $b): int
    {
        return $b === 0 ? abs($a) : self::gcd($b, $a % $b);
    }

}
