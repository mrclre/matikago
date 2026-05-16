<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubMateri;
use App\Models\FruitBasket;

class IslandController extends Controller
{
    public function show($subMateriId)
    {
        $subMateri = SubMateri::findOrFail($subMateriId);

        $levels = \App\Models\FruitBasket::whereHas('game', function($q) use ($subMateriId) {
            $q->where('sub_materi_id', $subMateriId);
        })->get();

        return view('siswa.island', compact('levels', 'subMateri'));
    }
}
