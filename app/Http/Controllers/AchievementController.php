<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Badge;
use App\Models\BadgeSiswa;
use Illuminate\Support\Facades\Auth;

class AchievementController extends Controller
{
    public function index()
    {
        $topXP = User::where('role', 'siswa')
            ->orderByDesc('xp')->take(10)->get();

        $topKoin = User::where('role', 'siswa')
            ->orderByDesc('koin_user')->take(10)->get();

        $myXPRank = $myKoinRank = null;
        $myBadges = collect();
        $allBadges = collect();

        if (Auth::check() && Auth::user()->role === 'siswa') {
            $me = Auth::user();

            $myXPRank = User::where('role', 'siswa')
                ->where('xp', '>', $me->xp)->count() + 1;

            $myKoinRank = User::where('role', 'siswa')
                ->where('koin_user', '>', $me->koin_user)->count() + 1;

            // Badge milik user ini, key by badge_id biar gampang dicek
            $myBadges = BadgeSiswa::where('user_id', $me->id)
                ->with('badge')
                ->get()
                ->keyBy('badge_id');

            // Semua master badge yang aktif
            $allBadges = Badge::where('status', 'aktif')
                ->orderBy('id')
                ->get();
        }

        return view('Siswa.achievement', compact(
            'topXP', 'topKoin',
            'myXPRank', 'myKoinRank',
            'myBadges', 'allBadges'
        ));
    }
    public function realtime()
    {
            if (!auth()->check()) {
                return response()->json([
                    'error' => 'Unauthorized'
                ], 401);
            }

            $user = auth()->user();

        $allBadges = \App\Models\Badge::where('status', 'aktif')->get();

        $myBadges = \App\Models\BadgeSiswa::where('user_id', $user->id)
            ->get()
            ->keyBy('badge_id');

        return response()->json([
            'xp' => $user->xp,
            'koin' => $user->koin_user,

            'badges' => $allBadges->map(function ($badge) use ($myBadges) {

                $userBadge = $myBadges->get($badge->id);

                return [
                    'id' => $badge->id,
                    'nama' => $badge->nama_badge,
                    'icon' => $badge->icon,
                    'gambar' => $badge->gambar,
                    'earned' => $userBadge && $userBadge->diterima_at !== null,
                    'progress' => $userBadge ? $userBadge->progress : 0,
                ];
            }),

            'earned_count' => $myBadges
                ->where('diterima_at', '!=', null)
                ->count(),

            'total_badges' => $allBadges->count(),
        ]);
    }
}