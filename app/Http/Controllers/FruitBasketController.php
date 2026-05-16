<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FruitBasket;
use App\Models\Game;
use App\Models\SubMateri;
use App\Models\PaketSoal;
use App\Models\Soal;
use App\Models\GameProgress;

class FruitBasketController extends Controller
{
    public function index($game_id)
    {
        $game = Game::findOrFail($game_id);
        $levels = FruitBasket::where('game_id', $game_id)->get();

        return view('admin.fruit-level', compact('game', 'levels'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        try {
            FruitBasket::create([
                'game_id' => $request->game_id,
                'nama_level' => $request->nama_level,
                'deskripsi' => $request->deskripsi,
                'target_item' => $request->target_item,
                'target_jumlah' => $request->target_jumlah,
                'items' => array_map('trim', explode(',', $request->items)),
                'lives' => $request->lives ?? 3,
                'speed' => $request->speed ?? 900,
            ]);

            return back()->with('success', 'Level berhasil ditambahkan');

        } catch (\Exception $e) {
            dd($e->getMessage()); // 🔥 ini bakal bongkar error asli
        }
    }

    public function update(Request $request, $id)
    {
        $level = FruitBasket::findOrFail($id);

        $level->update([
            'nama_level' => $request->nama_level,
            'deskripsi' => $request->deskripsi,
            'target_item' => $request->target_item,
            'target_jumlah' => $request->target_jumlah,
            'items' => explode(',', $request->items),
            'lives' => $request->lives,
            'speed' => $request->speed,
        ]);

        return back()->with('success', 'Level berhasil diupdate');
    }

    public function destroy($id)
    {
        FruitBasket::findOrFail($id)->delete();
        return back()->with('success', 'Level dihapus');
    }

}