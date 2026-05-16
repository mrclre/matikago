<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController; 
use App\Http\Controllers\UserController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\SoalController;
use App\Http\Controllers\PaketSoalController;
use App\Http\Controllers\FruitBasketController;
use App\Http\Controllers\QuestController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\BadgeController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\SettingsController;

// landing page //
Route::get('/', function () {

    if (Auth::check()) {

        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect('/admin/dashboard');
        }

        if ($user->role === 'guru') {
            return redirect('/guru/dashboard');
        }

        return redirect('/Siswa/mainmenu');
    }

    return view('Landingpage');
});

Route::get('/opening', function () {
    return view('opening');
});

Route::prefix('games')->group(function () {
    
    // GAMES PIZZAAAA PECAHAN
    Route::get('/pizza/{levelId}/play', [GameController::class, 'playPizza'])->name('pizza.play');
    Route::post('/pizza/{levelId}/complete', [GameController::class, 'completePizzaLevel'])->name('pizza.complete');
    Route::get('/pizza/{levelId}/quiz', [GameController::class, 'pizzaQuiz'])->name('pizza.quiz');
    Route::post('pizza/{levelId}/check-answer', [GameController::class, 'checkPizzaAnswer'])
    ->name('pizza.check');
    // BILANGAN CACAH
    Route::get('/fruit-basket/{levelId}', [GameController::class, 'playFruit'])
        ->name('fruit.play');
    Route::post('/fruit-basket/{levelId}/complete', [GameController::class, 'completeFruitLevel'])
        ->name('fruit.complete');
    // Route::get('/fruit-basket/{levelId}/quiz', [GameController::class, 'fruitQuiz'])
    // ->name('fruit.quiz');

    
});
// Route::prefix('auth')->group(function () {

//     /*
//     |--------------------------------------------------------------------------
//     | GUEST ONLY
//     |--------------------------------------------------------------------------
//     */

//     Route::middleware('guest')->group(function () {

//         Route::get('/login', function () {

//             return view('Autentikasi.Login');

//         })->name('login');

//         Route::post('/login', function (Request $request) {

//             $credentials = $request->only('email', 'password');

//             if (Auth::attempt($credentials, $request->remember)) {

//                 $request->session()->regenerate();

//                 $users = Auth::user();

//                 // redirect sesuai role
//                 if ($users->role == 'admin') {
//                     return redirect('/admin/dashboard');
//                 }

//                 if ($users->role == 'guru') {
//                     return redirect('/guru/dashboard');
//                 }

//                 return redirect('/Siswa/mainmenu');
//             }

//             return back()->with('error', 'Email atau password salah');

//         });

//     });

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::prefix('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | GUEST ONLY
    |--------------------------------------------------------------------------
    */

    Route::middleware('guest')->group(function () {

        // LOGIN PAGE
        Route::get('/login', function () {

            return view('Autentikasi.Login');

        })->name('login');

        // LOGIN PROCESS
        Route::post('/login', function (Request $request) {

            $credentials = $request->only('email', 'password');

            if (Auth::attempt($credentials, $request->remember)) {

                $request->session()->regenerate();

                $user = Auth::user();

                // Redirect sesuai role
                if ($user->role === 'admin') {
                    return redirect('/admin/dashboard');
                }

                if ($user->role === 'guru') {
                    return redirect('/guru/dashboard');
                }

                return redirect('/Siswa/mainmenu');
            }

            return back()->with('error', 'Email atau password salah');

        })->name('auth.login.process');
    });

    /*
    |--------------------------------------------------------------------------
    | AUTH ONLY
    |--------------------------------------------------------------------------
    */

    Route::middleware('auth')->group(function () {

        // UPDATE PROFILE
        Route::put('/profil/update', [UserController::class, 'updateProfil'])
            ->name('profil.update');

        // LOGOUT
        Route::post('/logout', function (Request $request) {

            Auth::logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect('/auth/login');

        })->name('auth.logout');
    });
});

Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.')
    ->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // User Management (KEEP INI SAJA)
    Route::get('/kelola-user', [UserController::class, 'index'])->name('users.index');
    Route::get('/user/search', [UserController::class, 'search'])->name('users.search');
    Route::post('/user/store', [UserController::class, 'store'])->name('users.store');
    Route::post('/user/update/{id}', [UserController::class, 'update'])->name('users.update');
    Route::post('/user/delete/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    
    Route::get('/quest', function () {
        return view('admin.kelola-quest');
    });
    
    // gamess
    Route::get('/game', [GameController::class, 'index']);
    Route::post('/game/store', [GameController::class, 'store']);
    Route::put('/game/update/{id}', [GameController::class, 'update']);
    Route::delete('/game/delete/{id}', [GameController::class, 'destroy']);
    Route::post('/game/{id}/levels/store', [GameController::class, 'storeLevel']);
    Route::delete('/game/levels/delete/{id}', [GameController::class, 'destroyLevel']);
    Route::get('/game/{gameId}/levels/{levelId}/edit', [GameController::class, 'editLevel']); 
    Route::put('/level/update/{id}', [GameController::class, 'updateLevel']);

    Route::get('/game/{id}/levels', [FruitBasketController::class, 'index']);
    Route::post('/level/store', [FruitBasketController::class, 'store']);
    Route::delete('/level/delete/{id}', [FruitBasketController::class, 'destroy']);

    // INI GAMES YG KEDUANYA (PIZZA FREKSION AWOKWOK)
    Route::post('/game/{id}/pizza-levels/store', [GameController::class, 'storePizzaLevel']);
    Route::delete('/game/pizza-levels/delete/{id}', [GameController::class, 'destroyPizzaLevel']);
    Route::get('/game/{gameId}/pizza-levels/{levelId}/edit', [GameController::class, 'editPizzaLevel']);
    Route::put('/pizza-level/update/{id}', [GameController::class, 'updatePizzaLevel']);

    Route::post('/pizza-levels/{levelId}/soal/store', [GameController::class, 'storePizzaSoal']);
    Route::delete('/pizza-soal/delete/{id}', [GameController::class, 'destroyPizzaSoal']);

    // materiiiii
    Route::get('/materi', [MateriController::class, 'index']);
    Route::post('/materi/store', [MateriController::class, 'store']);
    Route::put('/materi/update/{id}', [MateriController::class, 'update']);
    // Route::delete('/materi/delete/{id}', [MateriController::class, 'destroy']);
    Route::delete('/sub-materi/delete/{id}', [MateriController::class, 'destroySub']);
    Route::post('/sub-materi/store', [MateriController::class, 'storeSub']);
    Route::put('/sub-materi/update/{id}', [MateriController::class, 'updateSub']);
    Route::get('/submateri/{id}', [MateriController::class, 'showSubMateri']);

    // PAKET SOAL
    Route::get('/kelola-soal', [SoalController::class, 'index'])->name('admin.paket.index');
    Route::post('/paket-soal', [SoalController::class, 'storePaket'])->name('paket.store');
    Route::get('/paket-soal/{id}/soal', [SoalController::class, 'getSoal']);        // ← TAMBAH INI
    Route::get('/paket-soal/{id}/json', [SoalController::class, 'getPaketJson'])->name('paket.json');
    Route::put('/paket-soal/update/{id}', [SoalController::class, 'updatePaket'])->name('admin.paket.update');
    Route::delete('/paket-soal/{id}', [SoalController::class, 'destroyPaket'])->name('paket.destroy');

    // SOAL — perhatikan urutan: /soal/store dan /soal/{id}/json SEBELUM /soal/{id}
    Route::post('/soal/store', [SoalController::class, 'storeSoal'])->name('soal.store');
    Route::get('/soal/{id}/json', [SoalController::class, 'getSoalJson'])->name('soal.json');  // ← TAMBAH INI
    Route::get('/soal/{id}', [SoalController::class, 'editSoal'])->name('admin.soal.edit');
    Route::put('/soal/update/{id}', [SoalController::class, 'updateSoal'])->name('admin.soal.update');
    Route::delete('/soal/delete/{id}', [SoalController::class, 'destroySoal'])->name('admin.soal.destroy');

    // QUEST
    Route::get('/kelola-quest', [QuestController::class, 'index']);
    Route::post('/quest/store', [QuestController::class, 'store'])->name('quest.store');
    Route::get('/quest/{id}/json', [QuestController::class, 'getJson'])->name('quest.json');
    Route::put('/quest/update/{id}', [QuestController::class, 'update'])->name('quest.update');
    Route::delete('/quest/delete/{id}', [QuestController::class, 'destroy'])->name('quest.destroy');

    // BADGES BOS
    Route::get('/kelola-badge',             [BadgeController::class, 'index']);
    Route::get('/kelola-badge/all',         [BadgeController::class, 'all']);
    Route::get('/kelola-badge/{id}/json',   [BadgeController::class, 'json']);
    Route::post('/kelola-badge/store',      [BadgeController::class, 'store']);
    Route::put('/kelola-badge/update/{id}', [BadgeController::class, 'update']);
    Route::delete('/kelola-badge/{id}',     [BadgeController::class, 'destroy']);

    // SHOP ADMIN
        // Halaman utama shop
    Route::get('/shop', [ShopController::class, 'index']);
    Route::post('shop/store', [ShopController::class, 'store'])
    ->name('shop.store');
    Route::post('/shop/update/{id}', [ShopController::class, 'update'])
    ->name('shop.update');
    
    // Ambil data item JSON
    Route::get('/shop/{id}/json', [ShopController::class, 'json']);

    // Hapus item
    Route::delete('/shop/{id}', [ShopController::class, 'destroy']);
});


// SISWA //
Route::prefix('Siswa')
    ->middleware(['auth', 'role:siswa'])
    ->group(function () {

    Route::get('/lobby', function () {
        return view('Siswa.Materi.Lobby');
    });

    // LIST SUB MATERI
    
    Route::get('/materi/{materi_id}/submateri', [MateriController::class, 'show'])
        ->name('materi.submateri');

    // DETAIL SUB MATERI
    Route::get('/submateri/{id}/detail', [MateriController::class, 'detail'])
        ->name('submateri.detail');
    Route::get('/submateri/{id}/start-game', [MateriController::class, 'startGame'])
        ->name('submateri.startGame');

    Route::get('/mainmenu', function () {
        return view('Siswa.Mainmenu');
    })->name('siswa.mainmenu');

    // ACHIEVEMENT SISWA
    Route::get('/achievement', [AchievementController::class, 'index'])->name('siswa.achievement');
    Route::get('/achievement/realtime', [AchievementController::class, 'realtime'])
    ->name('achievement.realtime');

    // SHOP
    Route::get('/shop', [ShopController::class, 'shop'])
        ->name('shop.index');
    Route::post('/shop/buy/{id}', [ShopController::class, 'buy'])
        ->name('shop.buy');

    Route::get('/inventory', [ShopController::class, 'inventory'])
        ->name('shop.inventory');

    // QUEST        
    Route::get('/quest', [QuestController::class, 'indexSiswa']);
    // Route::post('/quest/{id}/complete', [QuestController::class, 'completeQuest']);
    Route::post('/quest/{id}/claim', [QuestController::class, 'claimReward'])->middleware('auth');

    Route::get('/forum', function () {
        return view('Siswa.Forum');
    });

    Route::get('/event', function () {
        return view('Siswa.Event');
    });

    // EDIT PROPIL
    Route::get('/edit-profile', function () {
        return view('Siswa.Editprofil');
    });
    
    // GAMESNYA NIH (PRUT BASKET)
    Route::get('/game/{id}', function($id) {

        $game = \App\Models\Game::findOrFail($id);

        if ($game->type == 'fruit_basket') {

            $level = \App\Models\FruitBasket::where('game_id', $game->id)
                ->orderBy('level_order')
                ->first();

            if (!$level) {
                abort(404, 'Level tidak ditemukan');
            }

            return redirect('/games/fruit-basket/' . $level->id);
        }

        if ($game->type == 'pizza_fraction') {
            $level = \App\Models\PizzaLevel::where('game_id', $game->id)
                ->orderBy('level_order')
                ->first();

            if (!$level) {
                abort(404, 'Level pizza tidak ditemukan');
            }

            return redirect('/games/pizza/' . $level->id . '/play');
        }

        abort(404);

    })->name('game.redirect');
  

    // SOAL
    Route::get('/soal/play/{subMateriId}', [SoalController::class, 'play'])
        ->name('soal.play');

    Route::get('/soal/{id}', [SoalController::class, 'show'])
        ->name('siswa.soal.show');

    Route::post('/soal/{paket_id}/submit', [SoalController::class, 'submit'])
        ->name('soal.submit');

    Route::post('/soal/simpan-hasil', [SoalController::class, 'simpanHasil'])
        ->name('soal.simpanHasil');

    Route::get('/settings',      [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/save',[SettingsController::class, 'save']) ->name('settings.save');
});

// GURU //
Route::prefix('guru')
    ->middleware(['auth', 'role:guru'])
    ->group(function () {

    Route::get('/dashboard', function () {
        return view('guru.dashboard-guru');
    });
    Route::get('/lihatsiswa', function () {
        return view('guru.lihatsiswa');
    });
    Route::get('/kelola-materi', function () {
        return view('guru.kelola-materi');
    });
    Route::get('/kelola-soal', function () {
        return view('guru.kelola-soal');
    });
    Route::get('/kelola-quest', function () {
        return view('guru.kelola-quest');
    });
    Route::get('/kelola-game', function () {
        return view('guru.kelola-game');
    });
    Route::get('/kelola-shop', function () {
        return view('guru.kelola-shop');
    });
    Route::get('/kelola-event', function () {
        return view('guru.kelola-event');
    });
    Route::get('/laporan', function () {
        return view('guru.laporan');
    });

});
