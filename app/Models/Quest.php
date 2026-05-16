<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quest extends Model
{
    protected $table = 'quests';
    protected $primaryKey = 'id';

    protected $fillable = [
        'judul_quest',
        'deskripsi',
        'xp',
        'status',
        'batas_waktu',
        'koin_reward',
        'quest_type',
        'target',
        'target_ref'
    ];

    protected $casts = [
        'batas_waktu' => 'date',
        'target_ref'  => 'integer',
    ];

    public function questSiswa()
    {
        return $this->hasMany(QuestSiswa::class, 'quest_id');
    }

    public function submateri()
    {
        return $this->belongsTo(\App\Models\Submateri::class, 'target_ref');
    }

}
