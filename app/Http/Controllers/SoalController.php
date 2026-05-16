<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaketSoal;
use App\Models\Soal;
use App\Models\HasilSoal;
use App\Models\SubMateri;
use App\Models\SubMateriProgress;
use App\Services\QuestService;

class SoalController extends Controller
{
    public function index()
    {
        $paketSoal = PaketSoal::withCount('soal')->get();
        $subMateri = SubMateri::all();

        $totalPaket = $paketSoal->count();
        $totalSoal  = Soal::count();
        $paketAktif = $paketSoal->where('status', 'aktif')->count();
        $avgSoal    = $totalPaket ? round($totalSoal / $totalPaket) : 0;

        return view('admin.kelola-soal', compact(
            'paketSoal',
            'subMateri',
            'totalPaket',
            'totalSoal',
            'paketAktif',
            'avgSoal'
        ));
    }

    public function show($id)
    {
        $paket = PaketSoal::with('soal')->findOrFail($id);
        $soals = $paket->soal;

        return view('Siswa.soal', compact('paket', 'soals'));
    }

    public function play($subMateriId)
    {
        $paket = PaketSoal::where('sub_materi_id', $subMateriId)
            ->where('status', 'aktif')
            ->firstOrFail();

        $soals = Soal::where('id_paket_soal', $paket->id_paket_soal)
            ->orderBy('urutan')
            ->get();

        return view('siswa.soal', compact('paket', 'soals'));
    }

    public function getSoal($id)
    {
        $soal = Soal::where('id_paket_soal', $id)
            ->orderBy('urutan')
            ->get();

        return response()->json($soal);
    }

    public function storePaket(Request $request)
    {
        $data = $request->validate([
            'nama_paket_soal' => 'required',
            'status'          => 'required',
            'xp'              => 'required|integer',
            'passing_score'   => 'nullable|integer',
            'sub_materi_id'   => 'required|exists:sub_materis,id',
        ]);

        if ($request->id_paket_soal) {
            $paket = PaketSoal::find($request->id_paket_soal);

            if (!$paket) {
                return response()->json(['success' => false, 'message' => 'Paket tidak ditemukan']);
            }

            $paket->update($data);
        } else {
            PaketSoal::create($data);
        }

        return response()->json(['success' => true]);
    }

    public function storeSoal(Request $request)
    {
        $data = $request->validate([
            'id_paket_soal' => 'required',
            'pertanyaan'    => 'required',
            'tipe'          => 'required',
            'jawaban_benar' => 'required',
            'bobot'         => 'required|integer',
            'urutan'        => 'required|integer',
            'pilihan_a'     => 'nullable',
            'pilihan_b'     => 'nullable',
            'pilihan_c'     => 'nullable',
            'pilihan_d'     => 'nullable',
        ]);

        Soal::create($data);

        return response()->json(['success' => true]);
    }

    public function getPaketJson($id)
    {
        $paket = PaketSoal::findOrFail($id);
        return response()->json($paket);
    }

    public function getSoalJson($id)
    {
        $soal = Soal::findOrFail($id);
        return response()->json($soal);
    }

    public function destroyPaket($id)
    {
        $paket = PaketSoal::findOrFail($id);
        Soal::where('id_paket_soal', $id)->delete();
        $paket->delete();

        return response()->json(['success' => true]);
    }

    public function updateSoal(Request $request, $id)
    {
        $data = $request->validate([
            'pertanyaan'    => 'required',
            'tipe'          => 'required',
            'jawaban_benar' => 'required',
            'bobot'         => 'required|integer',
            'urutan'        => 'required|integer',
            'pilihan_a'     => 'nullable',
            'pilihan_b'     => 'nullable',
            'pilihan_c'     => 'nullable',
            'pilihan_d'     => 'nullable',
        ]);

        $soal = Soal::findOrFail($id);
        $soal->update($data);

        return response()->json(['success' => true]);
    }

public function simpanHasil(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json(['success' => false, 'msg' => 'unauthenticated'], 401);
        }

        try {
            $validated = $request->validate([
                'id_paket_soal' => 'required|integer',
                'nilai'         => 'required|integer',
                'is_lulus'      => 'required|boolean',
                'correct_count' => 'nullable|integer',
            ]);

            $correctCount = $validated['correct_count'] ?? 0;
            $paket        = PaketSoal::findOrFail($validated['id_paket_soal']);

            $existing     = HasilSoal::where('user_id', $user->id)
                ->where('id_paket_soal', $validated['id_paket_soal'])
                ->first();

            $alreadyPassed = $existing?->is_passed ?? false;

            // Simpan / update hasil
            if ($existing) {
                $existing->update([
                    'score'        => max($existing->score, $validated['nilai']),
                    'is_passed'    => $existing->is_passed || $validated['is_lulus'],
                    'attempts'     => $existing->attempts + 1,
                    'completed_at' => now(),
                ]);
            } else {
                HasilSoal::create([
                    'user_id'       => $user->id,
                    'id_paket_soal' => $validated['id_paket_soal'],
                    'score'         => $validated['nilai'],
                    'is_passed'     => $validated['is_lulus'],
                    'attempts'      => 1,
                    'completed_at'  => now(),
                ]);
            }

            // correct_answer dicatat setiap attempt
            if ($correctCount > 0) {
                QuestService::check($user, 'correct_answer', $correctCount);
            }

            // Reward XP + quest hanya saat lulus PERTAMA KALI
            if ($validated['is_lulus'] && !$alreadyPassed) {
                $user->increment('xp', $paket->xp);

                if ($validated['nilai'] >= 100) {
                    QuestService::check($user, 'streak');
                }

                QuestService::check($user, 'total_fragment', $user->fresh()->koin);
            }

            // Update SubMateriProgress saat lulus (✅ hanya satu kali, dengan try-catch)
            if ($paket->sub_materi_id && $validated['is_lulus']) {
                try {
                    SubMateriProgress::updateOrCreate(
                        ['user_id' => $user->id, 'sub_materi_id' => $paket->sub_materi_id],
                        ['quiz_completed' => true, 'score_quiz' => $validated['nilai'], 'is_completed' => true]
                    );

                    if (!$alreadyPassed) {
                        QuestService::check($user, 'complete_submateri', 1, $paket->sub_materi_id);
                    }
                } catch (\Exception $e) {
                    \Log::error('SubMateriProgress soal error: ' . $e->getMessage());
                }
            }

            // Hitung next URL
            $nextUrl = null;

            if ($validated['is_lulus'] && $paket->sub_materi_id) {
                $submateri = SubMateri::find($paket->sub_materi_id);

                if ($submateri) {
                    $nextSub = SubMateri::where('materi_id', $submateri->materi_id)
                        ->where('id', '>', $submateri->id)
                        ->orderBy('id')
                        ->first();

                    $nextUrl = $nextSub
                        ? route('submateri.detail', $nextSub->id)
                        : url('/Siswa/lobby');
                }
            }

            return response()->json([
                'success'  => true,
                'next_url' => $nextUrl,
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'msg'     => 'Validasi gagal',
                'errors'  => $e->errors(),
            ], 422);

        } catch (\Exception $e) {
            \Log::error('simpanHasil error: ' . $e->getMessage() . ' | ' . $e->getFile() . ':' . $e->getLine());
            return response()->json([
                'success' => false,
                'msg'     => $e->getMessage(), // ← tampil di response untuk debug
            ], 500);
        }
    }
    public function destroySoal($id)
    {
        $soal = Soal::findOrFail($id);
        $soal->delete();

        return response()->json(['success' => true]);
    }
}