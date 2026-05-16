<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quest;
use App\Models\QuestSiswa;
use App\Models\Fruitbasket;
use App\Models\PizzaLevel;
use Illuminate\Support\Facades\Auth;
use App\Services\QuestService;

class QuestController extends Controller
{
    public function index()
    {
        return view('admin.kelola-quest', [
            'quests'        => Quest::latest()->get(),
            'totalQuest'    => Quest::count(),
            'questAktif'    => Quest::where('status', 'aktif')->count(),
            'questSelesai'  => Quest::where('status', 'selesai')->count(),
            'submateriList' => \App\Models\SubMateri::orderBy('judul')->get(),
            'gameList'      => \App\Models\Game::orderBy('name')->get(),
            'soalList'      => \App\Models\PaketSoal::orderBy('id_paket_soal')->get(),

            // Level lists untuk dropdown spesifik
            'fruitLevelList' => FruitBasket::with('game')
                ->orderBy('game_id')
                ->orderBy('level_order')
                ->get(),
            'pizzaLevelList' => PizzaLevel::with('game')
                ->orderBy('game_id')
                ->orderBy('level_order')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul_quest'    => 'required|string|max:255',
            'deskripsi'      => 'required|string',
            'xp'             => 'required|integer|min:0',
            'koin_reward'    => 'required|integer|min:0',
            'status'         => 'required|in:aktif,selesai,gagal',
            'quest_type'     => 'nullable|string',
            'target'         => 'required|integer|min:1',
            'target_ref'     => 'nullable|integer',
            'target_ref_type'=> 'nullable|string',
            'batas_waktu'    => 'nullable|date',
        ]);

        Quest::create($data);
        return response()->json(['success' => true]);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'judul_quest'    => 'required|string|max:255',
            'deskripsi'      => 'required|string',
            'xp'             => 'required|integer|min:0',
            'koin_reward'    => 'required|integer|min:0',
            'status'         => 'required|in:aktif,selesai,gagal',
            'quest_type'     => 'nullable|string',
            'target'         => 'required|integer|min:1',
            'target_ref'     => 'nullable|integer',
            'target_ref_type'=> 'nullable|string',
            'batas_waktu'    => 'nullable|date',
        ]);

        Quest::findOrFail($id)->update($data);
        return response()->json(['success' => true]);
    }

    public function indexSiswa()
    {
        $user   = auth()->user();
        $quests = Quest::where('status', 'aktif')->orderBy('id')->get();

        foreach ($quests as $quest) {
            QuestSiswa::firstOrCreate(
                ['user_id' => $user->id, 'quest_id' => $quest->id],
                ['progress' => 0, 'status' => 'pending', 'is_claimed' => false]
            );
        }

        QuestService::syncExistingProgress($user);

        $progress = QuestSiswa::where('user_id', $user->id)->get()->keyBy('quest_id');

        return view('Siswa.quest', compact('quests', 'progress'));
    }

    public function getJson($id)
    {
        $quest = Quest::findOrFail($id);
        return response()->json($quest);
    }

    public function destroy($id)
    {
        Quest::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

public function claimReward($id)
{
    $user  = auth()->user();
    $quest = Quest::findOrFail($id);

    $progress = QuestSiswa::where('user_id', $user->id)
        ->where('quest_id', $quest->id)
        ->first();

    if (!$progress) {
        return response()->json([
            'success' => false,
            'message' => 'Progress tidak ditemukan'
        ]);
    }

    // FIX penting: pakai progress, bukan status doang
    if ($progress->progress < $quest->target) {
        return response()->json([
            'success' => false,
            'message' => 'Quest belum selesai'
        ]);
    }

    if ($progress->is_claimed) {
        return response()->json([
            'success' => false,
            'message' => 'Reward sudah diklaim'
        ]);
    }

    // claim
    $progress->is_claimed = true;
    $progress->status = 'selesai'; // ⭐ PENTING TAMBAH INI
    $progress->save();

    $user->xp = ($user->xp ?? 0) + ($quest->xp ?? 0);
    $user->koin_user = ($user->koin_user ?? 0) + ($quest->koin_reward ?? 0);
    $user->save();

    return response()->json([
        'success'     => true,
        'reward_xp'   => $quest->xp,
        'reward_koin' => $quest->koin_reward,
        'total_xp'    => $user->xp,
        'total_koin'  => $user->koin_user,
        'level'       => $user->level,
        'progress'    => $user->progressLevel(),
    ]);
}
}