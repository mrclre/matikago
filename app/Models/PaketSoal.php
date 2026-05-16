<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketSoal extends Model
{
    protected $table      = 'paket_soal';
    protected $primaryKey = 'id_paket_soal';

    protected $fillable = [
        'sub_materi_id',
        'nama_paket_soal',
        'status',
        'xp',
        'passing_score',
    ];

   public function soals()
    {
        return $this->hasMany(
            Soal::class,
            'id_paket_soal', // FK di tabel soal
            'id_paket_soal'  // PK di tabel paket_soal
        );
    }

    public function soal()
    {
        return $this->hasMany(Soal::class, 'id_paket_soal', 'id_paket_soal')
                    ->orderBy('urutan');
    }

    public function subMateri()
    {
        return $this->belongsTo(SubMateri::class, 'sub_materi_id');
    }
    

}
