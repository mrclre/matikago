<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class QuestSiswa extends Model
{
    protected $table = 'quest_siswa';

    protected $fillable = [
        'user_id',
        'quest_id',
        'status',
        'progress',
        'is_claimed'
    ];

    public function quest()
    {
        return $this->belongsTo(Quest::class);
    }
}