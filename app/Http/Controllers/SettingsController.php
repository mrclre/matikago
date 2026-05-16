<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    // Ambil preferensi dari session
    public function index()
    {
        return response()->json([
            'volume'   => session('pref_volume', 70),
            'music'    => session('pref_music', 50),
            'notif'    => session('pref_notif', true),
            'tooltips' => session('pref_tooltips', false),
        ]);
    }

    // Simpan preferensi ke session
    public function save(Request $request)
    {
        $request->validate([
            'volume'   => 'required|integer|min:0|max:100',
            'music'    => 'required|integer|min:0|max:100',
            'notif'    => 'required|in:0,1',
            'tooltips' => 'required|in:0,1',
        ]);

        session([
            'pref_volume'   => (int) $request->volume,
            'pref_music'    => (int) $request->music,
            'pref_notif'    => (bool) $request->notif,
            'pref_tooltips' => (bool) $request->tooltips,
        ]);

        return response()->json(['success' => true]);
    }
}