<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Materi;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard-admin', [
            'stats' => [
                'siswa' => User::where('role', 'siswa')->count(),
                'guru' => User::where('role', 'guru')->count(),
                'materi' => Materi::count(),
                'games' => \App\Models\Game::count(),
                'xp' => User::sum('xp'),
                'siswa_aktif' => User::where('role', 'siswa')
                                    ->where('updated_at', '>=', now()->subDays(7))
                                    ->count(),
                'koin_total' => User::sum('koin_user'),
            ],
            'recent' => [
                ['message' => 'Siswa baru: Budi', 'time' => '2 menit'],
                ['message' => 'Materi baru: Aljabar', 'time' => '1 jam'],
            ]
        ]);
    }
}