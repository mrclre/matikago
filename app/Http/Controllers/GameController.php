<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\SubMateri;
use App\Models\GameProgress;
use App\Models\FruitBasket;
use App\Models\PizzaLevel;
use App\Models\PizzaSoal;
use App\Models\PaketSoal;
use App\Models\SubMateriProgress;
use App\Services\QuestService;

class GameController extends Controller
{
    // =========================
    // ADMIN GAME
    // =========================

    public function index()
    {
        $games = Game::with([
            'fruitBaskets.subMateri',
            'pizzaLevels.subMateri',
            'pizzaLevels.soals'
        ])->latest()->get();

        $materials = SubMateri::all();

        return view('admin.kelola-game', compact('games', 'materials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required',
            'type'      => 'required',
            'xp_reward' => 'required|numeric'
        ]);

        Game::create([
            'name'      => $request->name,
            'type'      => $request->type,
            'xp_reward' => $request->xp_reward,
            'is_active' => true
        ]);

        return back()->with('success', 'Game berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $game = Game::findOrFail($id);

        $request->validate([
            'name'      => 'required',
            'type'      => 'required',
            'xp_reward' => 'required|numeric'
        ]);

        $game->update([
            'name'      => $request->name,
            'type'      => $request->type,
            'xp_reward' => $request->xp_reward,
        ]);

        return back()->with('success', 'Game berhasil diupdate');
    }

    public function destroy($id)
    {
        Game::findOrFail($id)->delete();

        return back()->with('success', 'Game berhasil dihapus');
    }

    // =========================
    // FRUIT BASKET ADMIN
    // =========================

    public function storeLevel(Request $request, $gameId)
    {
        $request->validate([
            'sub_materi_id' => 'required|exists:sub_materis,id',
            'level_order'   => 'required|integer',
            'nama_level'    => 'required|string',
            'deskripsi'     => 'nullable|string',
            'tipe_item'     => 'required|in:emoji,angka',
            'target_item'   => 'required',
            'target_jumlah' => 'required|integer',
            'items'         => 'required',
            'lives'         => 'required|integer',
            'speed'         => 'required|numeric',
            'xp_reward'     => 'required|integer',
        ]);

        $level = FruitBasket::create([
            'game_id'       => $gameId,
            'sub_materi_id' => $request->sub_materi_id,
            'level_order'   => $request->level_order,
            'nama_level'    => $request->nama_level,
            'deskripsi'     => $request->deskripsi,
            'tipe_item'     => $request->tipe_item,
            'target_item'   => $request->target_item,
            'target_jumlah' => $request->target_jumlah,
            'items'         => explode(',', str_replace(' ', '', $request->items)),
            'lives'         => $request->lives,
            'speed'         => $request->speed,
            'xp_reward'     => $request->xp_reward,
        ]);

        return redirect("/admin/game/{$gameId}/levels/{$level->id}/edit")
            ->with('success', 'Level berhasil ditambahkan!');
    }

    public function editLevel($gameId, $levelId)
    {
        $game      = Game::findOrFail($gameId);
        $level     = FruitBasket::findOrFail($levelId);
        $levels    = FruitBasket::where('game_id', $gameId)->orderBy('level_order')->get();
        $materials = SubMateri::all();

        return view('admin.fruit-level', compact('game', 'level', 'levels', 'materials'));
    }

    public function updateLevel(Request $request, $id)
    {
        $level = FruitBasket::findOrFail($id);

        $request->validate([
            'nama_level'    => 'required|string',
            'deskripsi'     => 'nullable|string',
            'tipe_item'     => 'required|in:emoji,angka',
            'target_item'   => 'required',
            'target_jumlah' => 'required|integer',
            'items'         => 'required',
            'lives'         => 'required|integer',
            'speed'         => 'required|numeric',
            'xp_reward'     => 'required|integer',
        ]);

        $level->update([
            'sub_materi_id' => $request->sub_materi_id,
            'nama_level'    => $request->nama_level,
            'deskripsi'     => $request->deskripsi,
            'tipe_item'     => $request->tipe_item,
            'target_item'   => $request->target_item,
            'target_jumlah' => $request->target_jumlah,
            'items'         => explode(',', str_replace(' ', '', $request->items)),
            'lives'         => $request->lives,
            'speed'         => $request->speed,
            'xp_reward'     => $request->xp_reward,
        ]);

        return back()->with('success', 'Level berhasil diupdate');
    }

    public function destroyLevel($id)
    {
        FruitBasket::findOrFail($id)->delete();

        return back()->with('success', 'Level berhasil dihapus');
    }

    // =========================
    // FRUIT BASKET GAMEPLAY
    // =========================

    public function playFruit($levelId)
    {
        $level = FruitBasket::findOrFail($levelId);
        $sub   = SubMateri::findOrFail($level->sub_materi_id);

        $nextSub = SubMateri::where('materi_id', $sub->materi_id)
            ->where('id', '>', $sub->id)
            ->orderBy('id')
            ->first();

        $paketSoal = PaketSoal::where('sub_materi_id', $level->sub_materi_id)
            ->where('status', 'aktif')
            ->first();

        return view('game.fruit-basket', compact('level', 'nextSub', 'paketSoal'));
    }

    public function completeFruitLevel(Request $request, $levelId)
    {
        $user = auth()->user();
        if (!$user) return response()->json(['success' => false], 401);

        $level = FruitBasket::findOrFail($levelId);

        $existingProgress = GameProgress::where([
            'user_id'    => $user->id,
            'level_id'   => $level->id,
            'level_type' => 'fruit_basket',
        ])->first();

        GameProgress::updateOrCreate(
            ['user_id' => $user->id, 'level_id' => $level->id, 'level_type' => 'fruit_basket'],
            ['game_id' => $level->game_id, 'is_completed' => true, 'score' => $request->score ?? 0]
        );

        if (!$existingProgress) {
            QuestService::check($user, 'play_game', 1, $level->id, 'fruit_basket');
        }

        if (!$existingProgress || !$existingProgress->is_completed) {
            $user->increment('xp', $level->xp_reward);
            QuestService::check($user, 'finish_game', 1, $level->id, 'fruit_basket');
            QuestService::check($user, 'total_fragment', $user->fresh()->koin);
        }

        // ✅ TAMBAH INI
        $paket = \App\Models\PaketSoal::where('sub_materi_id', $level->sub_materi_id)
            ->where('status', 'aktif')
            ->first();

        return response()->json([
            'success'       => true,
            'sub_materi_id' => $level->sub_materi_id,
            'paket_id'      => $paket?->id_paket_soal, // ← tambah ini
        ]);
    }

    // =========================
    // PIZZA ADMIN
    // =========================

    public function storePizzaLevel(Request $request, $gameId)
    {
        $request->validate([
            'sub_materi_id' => 'required|exists:sub_materis,id',
            'level_order'   => 'required|integer',
            'nama_level'    => 'required|string',
            'lives'         => 'required|integer',
            'xp_reward'     => 'required|integer',
        ]);

        $level = PizzaLevel::create([
            'game_id'       => $gameId,
            'sub_materi_id' => $request->sub_materi_id,
            'level_order'   => $request->level_order,
            'nama_level'    => $request->nama_level,
            'lives'         => $request->lives,
            'xp_reward'     => $request->xp_reward,
        ]);

        return redirect("/admin/game/{$gameId}/pizza-levels/{$level->id}/edit")
            ->with('success', 'Level pizza berhasil ditambahkan');
    }

    public function editPizzaLevel($gameId, $levelId)
    {
        $game  = Game::findOrFail($gameId);
        $level = PizzaLevel::with('soals')->findOrFail($levelId);

        return view('admin.kelola-pizza-level', compact('game', 'level'));
    }

    public function updatePizzaLevel(Request $request, $id)
    {
        $level = PizzaLevel::findOrFail($id);
        $level->update($request->only(['nama_level', 'lives', 'xp_reward']));

        return back()->with('success', 'Level berhasil diupdate');
    }

    public function destroyPizzaLevel($id)
    {
        $level = PizzaLevel::with('soals')->findOrFail($id);

        // hapus semua soal dulu
        $level->soals()->delete();

        // baru hapus level
        $level->delete();

        return back()->with('success', 'Level pizza berhasil dihapus');
    }

    // =========================
    // PIZZA SOAL
    // =========================

    public function storePizzaSoal(Request $request, $levelId)
    {
        $request->validate([
            'tipe_soal'      => 'required|in:potong,sederhanakan',
            'deskripsi'      => 'required',
            'pembilang'      => 'required|integer|min:1',
            'penyebut'       => 'required|integer|min:1',
            // ← Hanya required kalau tipe potong
            'total_potongan' => 'required_if:tipe_soal,potong|nullable|integer|min:1',
        ]);

        $pembilang = (int) $request->pembilang;
        $penyebut  = (int) $request->penyebut;

        if ($request->tipe_soal === 'sederhanakan') {
            $gcd               = self::gcd($pembilang, $penyebut); // ← static call
            $jawaban_pembilang = $pembilang / $gcd;
            $jawaban_penyebut  = $penyebut  / $gcd;
             $jawaban_benar     = $jawaban_pembilang; // ← tidak dipakai, set null saja
            $total_potongan    = 1;    // ← default biar kolom tidak null
        } else {
            $jawaban_pembilang = null;
            $jawaban_penyebut  = null;
            $jawaban_benar     = ($request->total_potongan / $penyebut) * $pembilang;
            $total_potongan    = $request->total_potongan;
        }

        PizzaSoal::create([
            'pizza_level_id'    => $levelId,
            'urutan'            => PizzaSoal::where('pizza_level_id', $levelId)->count() + 1,
            'tipe_soal'         => $request->tipe_soal,
            'deskripsi'         => $request->deskripsi,
            'pembilang'         => $pembilang,
            'penyebut'          => $penyebut,
            'total_potongan'    => $total_potongan,
            'jawaban_benar'     => $jawaban_benar,
            'jawaban_pembilang' => $jawaban_pembilang,
            'jawaban_penyebut'  => $jawaban_penyebut,
        ]);

        return back()->with('success', 'Soal berhasil ditambahkan');
    }

    // Tambahkan helper ini di dalam class GameController
    private static function gcd(int $a, int $b): int
    {
        while ($b !== 0) {
            [$a, $b] = [$b, $a % $b];
        }
        return $a;
    }

    public function destroyPizzaSoal($id)
    {
        PizzaSoal::findOrFail($id)->delete();

        return back()->with('success', 'Soal berhasil dihapus');
    }

    // =========================
    // PIZZA GAMEPLAY
    // =========================

    public function playPizza($levelId)
    {
        $level = PizzaLevel::with('soals')->findOrFail($levelId);
        $game  = Game::findOrFail($level->game_id);
        $sub   = SubMateri::findOrFail($level->sub_materi_id);

        $nextSub = SubMateri::where('materi_id', $sub->materi_id)
            ->where('id', '>', $sub->id)
            ->orderBy('id')
            ->first();

        $levelData = [
            'id'         => $level->id,
            'nama_level' => $level->nama_level,
            'lives'      => $level->lives,
            'xp_reward'  => $level->xp_reward,
            'soals' => $level->soals
                ->sortBy('urutan')
                ->values()
                ->map(fn($s) => [
                    'id'               => $s->id,
                    'urutan'           => $s->urutan,
                    'tipe_soal'        => $s->tipe_soal,           // ← tambah
                    'deskripsi'        => $s->deskripsi,
                    'pembilang'        => $s->pembilang,
                    'penyebut'         => $s->penyebut,
                    'total_potongan'   => $s->total_potongan,
                    // 'jawaban_benar'    => (int) round($s->jawaban_benar),
                    // 'jawaban_pembilang' => $s->jawaban_pembilang,  // ← tambah
                    // 'jawaban_penyebut'  => $s->jawaban_penyebut,   // ← tambah
                ])
                ->values(),
        ];

        return view('game.pizza-game', compact('level', 'game', 'levelData', 'nextSub'));
    }

public function completePizzaLevel(Request $request, $levelId)
    {
        \Log::info('Pizza complete hit', [
            'levelId' => $levelId,
            'body'    => $request->all(),
            'user'    => auth()->id(),
        ]);

        $user = auth()->user();
        if (!$user) return response()->json(['success' => false, 'msg' => 'unauthenticated'], 401);

        $level = PizzaLevel::findOrFail($levelId);

        $validated = $request->validate([
            'is_completed' => 'required|boolean',
            'score'        => 'required|integer',
            'total'        => 'required|integer',
        ]);

        $existingProgress = GameProgress::where([
            'user_id'    => $user->id,
            'level_id'   => $levelId,
            'level_type' => 'pizza_level',
        ])->first();

        GameProgress::updateOrCreate(
            [
                'user_id'    => $user->id,
                'level_id'   => $levelId,
                'level_type' => 'pizza_level',
            ],
            [
                'game_id'      => $level->game_id,
                'is_completed' => $validated['is_completed'],
                'score'        => $validated['score'],
            ]
        );

        if (!$existingProgress) {
            QuestService::check($user, 'play_game', 1, $levelId, 'pizza_level');
        }

        if ($validated['is_completed'] && (!$existingProgress || !$existingProgress->is_completed)) {
            $user->increment('xp', $level->xp_reward);
            QuestService::check($user, 'finish_game', 1, $levelId, 'pizza_level');

            if ($validated['score'] > 0) {
                QuestService::check($user, 'correct_answer', $validated['score']);
            }

            if ($validated['score'] === $validated['total'] && $validated['total'] > 0) {
                QuestService::check($user, 'streak');
            }

            QuestService::check($user, 'total_fragment', $user->fresh()->koin);
        }

        // ✅ Wrap dalam try-catch supaya error di sini tidak merusak response
        try {
            SubMateriProgress::updateOrCreate(
                ['user_id' => $user->id, 'sub_materi_id' => $level->sub_materi_id],
                ['game_completed' => true, 'score_game' => $validated['score']]
            );
            $this->checkCompletedMateri($user, $level->sub_materi_id);
        } catch (\Exception $e) {
            \Log::error('SubMateriProgress error: ' . $e->getMessage());
        }

        $paket = PaketSoal::where('sub_materi_id', $level->sub_materi_id)
            ->where('status', 'aktif')
            ->first();

        return response()->json([
            'success'       => true,
            'message'       => 'Progress tersimpan',
            'paket_id'      => $paket?->id_paket_soal,
            'sub_materi_id' => $level->sub_materi_id,
        ]);
    }

        // GameController.php
public function checkPizzaAnswer(Request $request, $levelId)
{
    $soalId = $request->soal_id;
    
    // ✅ Gunakan firstOrFail, bukan findOrFail
    $soal = PizzaSoal::where('pizza_level_id', $levelId)
                ->where('id', $soalId)
                ->firstOrFail();

    if ($soal->tipe_soal === 'sederhanakan') {
        $isRight = $request->jawaban_pembilang == $soal->jawaban_pembilang
                && $request->jawaban_penyebut  == $soal->jawaban_penyebut;
    } else {
        $isRight = $request->placed == $soal->jawaban_benar;
    }

    return response()->json(['correct' => $isRight]);
}
    // =========================
    // LIST LEVEL PIZZA
    // =========================

    public function showPizzaLevels($gameId)
    {
        $game   = Game::findOrFail($gameId);
        $levels = PizzaLevel::where('game_id', $gameId)
            ->with('soals', 'subMateri')
            ->orderBy('level_order')
            ->get();

        $userProgress = [];
        if (auth()->check()) {
            $userProgress = GameProgress::where('user_id', auth()->id())
                ->where('game_id', $gameId)
                ->where('level_type', 'pizza_level')
                ->get()
                ->keyBy('level_id');
        }

        return view('game.pizza-levels', compact('game', 'levels', 'userProgress'));
    }

    public function pizzaQuiz($levelId)
    {
        $level = PizzaLevel::with('soals')->findOrFail($levelId);

        return view('game.pizza-quiz', compact('level'));
    }

    private function checkCompletedMateri($user, $subMateriId)
    {
        $sub = SubMateri::find($subMateriId);
        if (!$sub) return;

        $allSubIds = SubMateri::where('materi_id', $sub->materi_id)->pluck('id');

        $completedSubIds = SubMateriProgress::where('user_id', $user->id)
            ->where('game_completed', true)
            ->whereIn('sub_materi_id', $allSubIds)
            ->pluck('sub_materi_id');

        if ($allSubIds->count() !== $completedSubIds->count()) return;

        $bonusGameId = match($sub->materi_id) {
            1 => 2,
            2 => 5,
            default => null
        };

        if (!$bonusGameId) return;

        $bonusGame = Game::find($bonusGameId);
        if (!$bonusGame) return;

        $alreadyClaimed = GameProgress::where([
            'user_id'    => $user->id,
            'game_id'    => $bonusGameId,
            'level_id'   => 0,
            'level_type' => 'materi_bonus',
        ])->exists();

        if ($alreadyClaimed) return;

        $user->increment('xp', $bonusGame->xp_reward);

        // Bonus materi tidak punya level spesifik, jadi tidak kirim refId/refType
        QuestService::check($user, 'finish_game');
        QuestService::check($user, 'total_fragment', $user->fresh()->koin);

        GameProgress::create([
            'user_id'      => $user->id,
            'game_id'      => $bonusGameId,
            'level_id'     => 0,
            'level_type'   => 'materi_bonus',
            'is_completed' => true,
            'score'        => 0,
        ]);
    }
    
}