<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Materi;
use App\Models\SubMateri;
use App\Models\Game;
use App\Models\FruitBasket; 
use App\Models\GameProgress;
use App\Services\QuestService;

class MateriController extends Controller
{
    // 📊 TAMPILKAN DATA
    public function index()
    {
        // Menggunakan with('subMateri') agar data sub_materi ikut terambil dalam satu query
        $materials = Materi::with('subMateri')->latest()->get();
        return view('admin.kelola-materi', compact('materials'));
    }

    // ➕ SIMPAN MATERI
    public function store(Request $request)
    {
        $data = $request->all();
    
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required'
        ]);
    
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('materi', 'public');
        }

        Materi::create($data);

        return back()->with('success', 'Materi berhasil ditambahkan');
    }

    // ✏️ UPDATE MATERI
    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('materi', 'public');
        }

        $materi->update($data);

        return back()->with('success', 'Materi berhasil diupdate');
    }

    public function storeSub(Request $request)
    {
        $data = $request->validate([
            'materi_id' => 'required',
            'judul' => 'required',
            'deskripsi' => 'required',
            'xp' => 'required',
            'status' => 'required'
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('sub-materi', 'public');
        }

        SubMateri::create($data);

        return back()->with('success', 'Sub materi berhasil ditambahkan');
    }

    public function updateSub(Request $request, $id)
    {
        $sub = SubMateri::findOrFail($id);

        $data = $request->validate([
            'materi_id' => 'required|exists:materis,id',
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'xp'        => 'required|integer',
            'status'    => 'required|in:aktif,nonaktif',
            'gambar'    => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada (opsional tapi disarankan)
            if ($sub->gambar) {
                Storage::disk('public')->delete($sub->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('sub-materi', 'public');
        }

        $sub->update($data);

        return back()->with('success', 'Sub Materi berhasil diperbarui!');
    }

    public function show($materi_id)
    {
        $levels = SubMateri::where('materi_id', $materi_id)
            ->where('status', 'aktif')
            ->orderBy('id', 'asc')
            ->get();

        $materi = Materi::findOrFail($materi_id);
        $stage1 = $levels->slice(0, 3)->values();
        $stage2 = $levels->slice(3, 3)->values();
     
        if (auth()->check()) {
            BadgeController::checkBadge(auth()->user());
        }

        // 🔥 PERBAIKAN: Ambil semua sub_materi yang sudah selesai
        // Cek dari 3 sumber: FruitBasket, PizzaLevel, dan HasilSoal
        $completedFromGame = \App\Models\GameProgress::where('user_id', auth()->id())
            ->where('is_completed', true)
            ->where('level_type', 'fruit_basket')
            ->join('fruit_baskets', 'game_progress.level_id', '=', 'fruit_baskets.id')
            ->pluck('fruit_baskets.sub_materi_id') // ✅ FIX DI SINI
            ->toArray();

        $completedFromPizza = \App\Models\GameProgress::where('user_id', auth()->id())
            ->where('is_completed', true)
            ->where('level_type', 'pizza_level')
            ->join('pizza_levels', 'game_progress.level_id', '=', 'pizza_levels.id')
            ->pluck('pizza_levels.sub_materi_id')
            ->toArray();

        $completedFromSoal = \App\Models\HasilSoal::where('user_id', auth()->id())
            ->where('is_passed', true)
            ->join('paket_soal', 'hasil_soal.id_paket_soal', '=', 'paket_soal.id_paket_soal')
            ->pluck('paket_soal.sub_materi_id')
            ->filter() // hapus null values
            ->toArray();

        // Gabungkan semua dan buat unique
        $allCompleted = array_unique(array_merge(
            $completedFromGame,
            $completedFromPizza,
            $completedFromSoal
        ));

        // Bentuk array [sub_materi_id => true]
        $progress = collect($allCompleted)->mapWithKeys(fn($id) => [$id => true])->toArray();

        return view('Siswa.Materi.Submateri', compact(
            'materi', 'levels', 'progress', 'stage1', 'stage2'
        ));
    }
    
    public function detail($id)
    {
        $submateri = SubMateri::findOrFail($id);

        // 🔥 AUTO XP SAAT PERTAMA KALI BACA
        if (auth()->check()) {

            $progress = \App\Models\SubMateriProgress::firstOrCreate(
                [
                    'user_id' => auth()->id(),
                    'sub_materi_id' => $id,
                ],
                [
                    'is_read' => false,
                ]
            );

            // kalau belum pernah baca
            if (!$progress->is_read) {
                $progress->update([
                    'is_read'      => true,
                    'completed_at' => now(),
                ]);
                auth()->user()->tambahXp($submateri->xp);
                QuestService::check(auth()->user(), 'complete_submateri', 1, refId: $id); // ← tambah refId
            }
        }

        // langsung cari fruit level berdasarkan sub materi
        $level = FruitBasket::where('sub_materi_id', $id)->first();

        $pizzaLevel = \App\Models\PizzaLevel::where('sub_materi_id', $id)->first();

        $progress = null;

        if (auth()->check()) {
            $progress = \App\Models\SubMateriProgress::where(
                'user_id',
                auth()->id()
            )
            ->where('sub_materi_id', $id)
            ->first();
        }

        $nextSub = SubMateri::where('materi_id', $submateri->materi_id)
            ->where('id', '>', $submateri->id)
            ->orderBy('id')
            ->first();

        return view('Siswa.Materi.Detail', compact(
            'submateri',
            'level',
            'pizzaLevel',
            'progress',
            'nextSub'
        ));
    }

    // 🗑️ HAPUS MATERI
    public function destroySub($id)
    {
        try {
            $sub = SubMateri::findOrFail($id);
            
            // Opsional: Hapus file gambar dari folder storage agar tidak menumpuk
            if ($sub->gambar) {
                \Storage::disk('public')->delete($sub->gambar);
            }

            $sub->delete();

            return back()->with('success', 'Sub Materi berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data.');
        }
    }

    // liat map kawan
    public function map($sub_materi_id)
    {
        $games = Game::where('sub_materi_id', $sub_materi_id)->pluck('id');

        $levels = FruitBasket::whereIn('game_id', $games)
            ->orderByRaw('CAST(nama_level as UNSIGNED) ASC')
            ->get();

        $stage1 = $levels->slice(0, 3); // level 1-3
        $stage2 = $levels->slice(3, 3); // level 4-6

        // 🔥 ambil progress user
        $progress = GameProgress::where('user_id', auth()->id())
            ->where('level_type', 'fruit_basket')
            ->pluck('is_completed', 'level_id');

        return view('siswa.map', compact('levels', 'progress', 'stage1', 'stage2'));
    }

    public function startGame($id)
    {
        $submateri = SubMateri::findOrFail($id);

        $progress = \App\Models\SubMateriProgress::firstOrCreate(
            [
                'user_id' => auth()->id(),
                'sub_materi_id' => $id,
            ],
            [
                'is_read' => false,
            ]
        );

        // cuma sekali kasih XP
        if (!$progress->is_read) {
            $progress->update([
                'is_read'      => true,
                'completed_at' => now(),
            ]);
            auth()->user()->tambahXp($submateri->xp);
            QuestService::check(auth()->user(), 'complete_submateri', 1, refId: $id); // ← tambah refId
        }
        

        // redirect ke game
        $pizzaLevel = \App\Models\PizzaLevel::where('sub_materi_id', $id)->first();

        if ($pizzaLevel) {
            return redirect()->route('pizza.play', $pizzaLevel->id);
        }

        // 🔥 FRUIT BASKET
        $level = FruitBasket::where('sub_materi_id', $id)->first();

        if ($level) {
            return redirect()->route('fruit.play', $level->id);
        }

        return back()->with('error', 'Game tidak ditemukan');
    }

}
