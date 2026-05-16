<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use App\Models\BadgeSiswa;
use App\Models\User;
use Illuminate\Http\Request;

class BadgeController extends Controller
{
    // ── View utama ──────────────────────────────────────────
    public function index()
    {
        $totalBadge   = Badge::count();
        $badgeAktif   = Badge::where('status', 'aktif')->count();
        $badgePerTipe = Badge::selectRaw('tipe_badge, count(*) as total')
                            ->groupBy('tipe_badge')
                            ->pluck('total', 'tipe_badge');

        // Statistik penerima badge
        $totalClaimed = BadgeSiswa::where('is_claimed', 1)->count();

        return view('admin.kelola-badge', compact(
            'totalBadge',
            'badgeAktif',
            'badgePerTipe',
            'totalClaimed'
        ));
    }

    // ── Ambil semua badge (JSON untuk JS) ───────────────────
    public function all(Request $request)
    {
        $query = Badge::withCount(['siswa as total_penerima']);

        if ($request->tipe && $request->tipe !== 'semua') {
            $query->where('tipe_badge', $request->tipe);
        }

        $badges = $query->orderBy('id', 'asc')->get();

        return response()->json($badges);
    }

    // ── Ambil satu badge (JSON untuk modal edit) ────────────
    public function json($id)
    {
        $badge = Badge::findOrFail($id);
        return response()->json($badge);
    }

    // ── Simpan (create & update) ─────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'nama_badge' => 'required|string|max:255',
            'tipe_badge' => 'required|string',
            'syarat'     => 'nullable|string',
            'status'     => 'required|in:aktif,nonaktif',
            'xp_reward'  => 'nullable|integer|min:0',
        ]);

        $badge = new Badge();
        $this->fillBadge($badge, $request);
        $badge->save();

        return response()->json(['success' => true, 'data' => $badge]);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_badge' => 'required|string|max:255',
            'tipe_badge' => 'required|string',
            'syarat'     => 'nullable|string',
            'status'     => 'required|in:aktif,nonaktif',
            'xp_reward'  => 'nullable|integer|min:0',
        ]);

        $badge = Badge::findOrFail($id);
        $this->fillBadge($badge, $request);
        $badge->save();

        return response()->json(['success' => true, 'data' => $badge]);
    }

    // ── Hapus ────────────────────────────────────────────────
    public function destroy($id)
    {
        $badge = Badge::findOrFail($id);

        // Hapus relasi BadgeSiswa terlebih dahulu
        BadgeSiswa::where('badge_id', $id)->delete();

        $badge->delete();

        return response()->json(['success' => true]);
    }

    // ── Private helper ───────────────────────────────────────
    private function fillBadge(Badge $badge, Request $request): void
    {
        $badge->nama_badge = $request->nama_badge;
        $badge->deskripsi  = $request->deskripsi;
        $badge->icon       = $request->icon ?? '🏅';
        $badge->tipe_badge = $request->tipe_badge;
        $badge->syarat     = $request->syarat;
        $badge->xp_reward  = $request->xp_reward ?? 0;
        $badge->status     = $request->status;

        // Handle upload gambar (opsional)
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('badges', 'public');
            $badge->gambar = $path;
        } elseif ($request->gambar) {
            $badge->gambar = $request->gambar;
        }
    }

    // LOGIC SISWA DAPET BADGE
    public static function checkBadge($siswa)
    {
        $badges = Badge::where('status', 'aktif')->get();

        foreach ($badges as $badge) {

            // skip kalau sudah punya
            $sudahPunya = BadgeSiswa::where('user_id', $siswa->id)
                ->where('badge_id', $badge->id)
                ->exists();

            if ($sudahPunya) continue;

            $lolos = false;

    switch ($badge->syarat) {

        // ── Syarat Level ─────────────────────────────────────
        case 'level_1':
            $progress = min(100, ($siswa->level / 1) * 100);
            $lolos    = $siswa->level >= 1;
            break;

        case 'level_5':
            $progress = min(100, ($siswa->level / 5) * 100);
            $lolos    = $siswa->level >= 5;
            break;

        case 'level_10':
            $progress = min(100, ($siswa->level / 10) * 100);
            $lolos    = $siswa->level >= 10;
            break;

        case 'level_15':
            $progress = min(100, ($siswa->level / 15) * 100);
            $lolos    = $siswa->level >= 15;
            break;

        case 'level_20':
            $progress = min(100, ($siswa->level / 20) * 100);
            $lolos    = $siswa->level >= 20;
            break;

        // ── Unlock Pecahan (sudah buka/mulai materi pecahan) ──
        case 'unlock_pecahan':
        // Cek apakah user sudah pernah buka submateri apapun dari materi pecahan
        $sudahBuka = \App\Models\SubMateriProgress::where('user_id', $siswa->id)
            ->whereHas('subMateri', fn($q) =>
                $q->whereHas('materi', fn($q2) =>
                    $q2->where('judul', 'like', '%pecahan%')
                )
            )
            ->exists();

        $lolos    = $sudahBuka;
        $progress = $sudahBuka ? 100 : 0;
        break;

        // ── Tamat Materi ─────────────────────────────────────
        case 'tamat_pecahan':
            [$lolos, $progress] = self::cekTamatMateri($siswa->id, 'pecahan');
            break;

        case 'tamat_pecahan_dan_cacah':
            [$lolosPecahan, $pctPecahan] = self::cekTamatMateri($siswa->id, 'pecahan');
            [$lolosCacah,   $pctCacah]   = self::cekTamatMateri($siswa->id, 'bilangan cacah');
            $lolos    = $lolosPecahan && $lolosCacah;
            $progress = (int) (($pctPecahan + $pctCacah) / 2);
            break;

        // ── Tamat Semua Materi — Pertama ──────────────────────
        // Badge ini hanya untuk 1 orang: siapa yang pertama tamat semua materi
        case 'tamat_semua_pertama':
            // Cek apakah user ini sudah tamat semua materi
            [$lolosPecahan2]  = self::cekTamatMateri($siswa->id, 'pecahan');
            [$lolosCacah2]    = self::cekTamatMateri($siswa->id, 'bilangan cacah');
            $tamatSemua       = $lolosPecahan2 && $lolosCacah2;

            if ($tamatSemua) {
                // Cek apakah sudah ada orang lain yang dapat badge ini duluan
                $sudahAdaYangDapat = BadgeSiswa::where('badge_id', $badge->id)
                    ->whereNotNull('diterima_at')
                    ->where('user_id', '!=', $siswa->id)
                    ->exists();

                $lolos    = !$sudahAdaYangDapat; // hanya lolos kalau belum ada yang dapat
                $progress = 100;
            } else {
                // Belum tamat semua — hitung progress gabungan
                [, $pctP] = self::cekTamatMateri($siswa->id, 'pecahan');
                [, $pctC] = self::cekTamatMateri($siswa->id, 'bilangan cacah');
                $progress = (int) (($pctP + $pctC) / 2);
                $lolos    = false;
            }
            break;

        // ── Top 3 Leaderboard XP ─────────────────────────────
        case 'top_3':
            $rankIds  = User::where('role', 'siswa')
                ->orderByDesc('xp')
                ->pluck('id')
                ->toArray();
            $posisi   = array_search($siswa->id, $rankIds);
            $lolos    = $posisi !== false && $posisi < 3;
            $progress = $lolos ? 100 : 0;
            break;
    }

            // xixixi klo menang ada pop up nya
            if ($lolos) {
                BadgeSiswa::updateOrCreate(
                    ['user_id' => $siswa->id, 'badge_id' => $badge->id],
                    ['progress' => 100, 'is_claimed' => 1, 'diterima_at' => now(), 'claimed_at' => now()]
                );

                // ── Tambah XP reward dari badge (langsung, tanpa tambahXp() biar ga loop) ──
                if (($badge->xp_reward ?? 0) > 0) {
                    $siswa->xp = ($siswa->xp ?? 0) + $badge->xp_reward;
                    $siswa->save();
                }

                // ── Push ke session untuk popup ──
                $pending   = session('badge_popup', []);
                $pending[] = [
                    'nama_badge' => $badge->nama_badge,
                    'icon'       => $badge->icon,
                    'gambar'     => $badge->gambar,
                    'deskripsi'  => $badge->deskripsi,
                    'xp_reward'  => $badge->xp_reward,   // ← kirim ke popup juga biar bisa ditampilkan
                ];
                session(['badge_popup' => $pending]);
            }
        }
    }

    private static function cekTamatMateri(int $userId, string $materiNama): array
    {
        // Cari materi berdasarkan judul
        $materi = \App\Models\Materi::where('judul', 'like', '%' . $materiNama . '%')->first();

        if (!$materi) return [false, 0];

        // Total submateri aktif di materi ini
        $totalSub = \App\Models\SubMateri::where('materi_id', $materi->id)
            ->where('status', 'aktif')
            ->count();

        if ($totalSub === 0) return [false, 0];

        // Submateri yang sudah dibaca user (is_read = true di SubMateriProgress)
        $selesai = \App\Models\SubMateriProgress::where('user_id', $userId)
            ->where('is_read', true)
            ->whereHas('subMateri', fn($q) => $q->where('materi_id', $materi->id))
            ->count();

        $pct   = (int) min(100, ($selesai / $totalSub) * 100);
        $lolos = $selesai >= $totalSub;

        return [$lolos, $pct];
    }    
}