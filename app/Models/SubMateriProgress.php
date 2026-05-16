<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubMateriProgress extends Model
{
    protected $fillable = [
        'user_id',
        'sub_materi_id',
        'is_read',
        'game_completed',
        'quiz_completed',
        'score_game',
        'score_quiz',
        'completed_at'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'game_completed' => 'boolean',
        'quiz_completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function subMateri()
    {
        // return $this->belongsTo(SubMateri::class);
        return $this->belongsTo(\App\Models\SubMateri::class, 'sub_materi_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}