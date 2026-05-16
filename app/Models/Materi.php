<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $table = 'materis'; // Sesuai nama tabel
    
    protected $fillable = [
        'judul',
        'gambar',
        'deskripsi',
        'status'
    ];

    // Relasi ke Sub Materi
    public function subMateri()
    {
        return $this->hasMany(SubMateri::class, 'materi_id');
    }

    // Scope untuk filter
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}