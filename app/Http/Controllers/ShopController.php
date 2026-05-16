<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\Shop;
use App\Models\ShopBooster;
use App\Models\ShopHint;
use App\Models\UserBooster;
use App\Models\UserShopItem;

class ShopController extends Controller
{
    /**
     * =========================================================
     * ADMIN SHOP PAGE
     * =========================================================
     */
    public function index()
    {
        $shops = Shop::with([
            'booster',
            'hint'
        ])->latest()->get();

        $totalItem = Shop::count();

        $itemAktif = Shop::where(
            'status',
            'aktif'
        )->count();

        $rareItem = Shop::whereIn('rarity', [
            'rare',
            'epic',
            'legendary'
        ])->count();

        $avgHarga = (int) Shop::avg('harga');

        return view('admin.kelola-shop', compact(
            'shops',
            'totalItem',
            'itemAktif',
            'rareItem',
            'avgHarga'
        ));
    }

    /**
     * =========================================================
     * STORE ITEM
     * =========================================================
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_item' => 'required|string|max:255',
            'tipe'      => 'required',
            'harga'     => 'required|numeric|min:0',
        ]);

        $shop = Shop::create([
            'nama_item' => $request->nama_item,
            'deskripsi' => $request->deskripsi,
            'tipe'      => $request->tipe,
            'harga'     => $request->harga,
            'icon'      => $request->icon ?? '🎁',
            'rarity'    => $request->rarity ?? 'common',
            'efek'      => $request->efek,
            'stok'      => $request->stok ?: null,
            'status'    => $request->status ?? 'aktif',
        ]);

        /**
         * BOOSTER
         */
        if ($request->tipe === 'booster') {

            ShopBooster::create([
                'shop_id'          => $shop->id_shop,
                'effect_type'      => $request->effect_type,
                'effect_value'     => $request->effect_value,
                'duration_minutes' => $request->duration_minutes,
                'stackable'        => $request->stackable ?? false,
            ]);
        }

        /**
         * HINT
         */
        if ($request->tipe === 'hint') {

            ShopHint::create([
                'shop_id'       => $shop->id_shop,
                'game_mode'     => $request->game_mode,
                'level_id'      => $request->level_id,
                'paket_soal_id' => $request->paket_soal_id,
                'nomor_soal'    => $request->nomor_soal,
                'hint_text'     => $request->hint_text,
            ]);
        }

        return redirect()->back()->with(
            'success',
            'Item berhasil ditambahkan'
        );
    }

    /**
     * =========================================================
     * UPDATE ITEM
     * =========================================================
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_item' => 'required|string|max:255',
            'tipe'      => 'required',
            'harga'     => 'required|numeric|min:0',
        ]);

        $shop = Shop::findOrFail($id);

        $shop->update([
            'nama_item' => $request->nama_item,
            'deskripsi' => $request->deskripsi,
            'tipe'      => $request->tipe,
            'harga'     => $request->harga,
            'icon'      => $request->icon ?? '🎁',
            'rarity'    => $request->rarity ?? 'common',
            'stok'      => $request->stok ?: null,
            'status'    => $request->status ?? 'aktif',
        ]);

        /**
         * HAPUS RELASI JIKA TIPE BERUBAH
         */
        if ($request->tipe !== 'booster') {

            ShopBooster::where(
                'shop_id',
                $shop->id_shop
            )->delete();
        }

        if ($request->tipe !== 'hint') {

            ShopHint::where(
                'shop_id',
                $shop->id_shop
            )->delete();
        }

        /**
         * UPDATE BOOSTER
         */
        if ($request->tipe === 'booster') {

            ShopBooster::updateOrCreate(

                [
                    'shop_id' => $shop->id_shop
                ],

                [
                    'effect_type'      => $request->effect_type,
                    'effect_value'     => $request->effect_value,
                    'duration_minutes' => $request->duration_minutes,
                    'stackable'        => $request->stackable ?? false,
                ]
            );
        }

        /**
         * UPDATE HINT
         */
        if ($request->tipe === 'hint') {

            ShopHint::updateOrCreate(

                [
                    'shop_id' => $shop->id_shop
                ],

                [
                    'game_mode'     => $request->game_mode,
                    'level_id'      => $request->level_id,
                    'paket_soal_id' => $request->paket_soal_id,
                    'nomor_soal'    => $request->nomor_soal,
                    'hint_text'     => $request->hint_text,
                ]
            );
        }

        return redirect()->back()->with(
            'success',
            'Item berhasil diupdate'
        );
    }

    /**
     * =========================================================
     * JSON ITEM
     * =========================================================
     */
    public function json($id)
    {
        return response()->json(

            Shop::with([
                'booster',
                'hint'
            ])->findOrFail($id)

        );
    }

    /**
     * =========================================================
     * DELETE ITEM
     * =========================================================
     */
    public function destroy($id)
    {
        $shop = Shop::findOrFail($id);

        /**
         * HAPUS RELASI
         */
        ShopBooster::where(
            'shop_id',
            $shop->id_shop
        )->delete();

        ShopHint::where(
            'shop_id',
            $shop->id_shop
        )->delete();

        /**
         * HAPUS INVENTORY USER
         */
        UserShopItem::where(
            'shop_id',
            $shop->id_shop
        )->delete();

        /**
         * HAPUS SHOP
         */
        $shop->delete();

        return response()->json([
            'success' => true
        ]);
    }

    /**
     * =========================================================
     * INVENTORY USER
     * =========================================================
     */
    public function inventory()
    {
        $items = UserShopItem::with('shop')
            ->where(
                'user_id',
                auth()->id()
            )
            ->get();

        return view(
            'Siswa.inventory',
            compact('items')
        );
    }

    /**
     * =========================================================
     * BELI ITEM
     * =========================================================
     */
    public function buy($id)
    {
        $userId = Auth::id();

        return DB::transaction(function () use ($id, $userId) {

            /**
             * LOCK USER
             */
            $user = \App\Models\User::where('id', $userId)
                ->lockForUpdate()
                ->first();

            /**
             * LOCK ITEM
             */
            $item = Shop::with('booster')
                ->where('id_shop', $id)
                ->lockForUpdate()
                ->first();

            /**
             * VALIDASI ITEM
             */
            if (!$item) {

                return response()->json([
                    'success' => false,
                    'message' => 'Item tidak ditemukan'
                ]);
            }

            if ($item->status !== 'aktif') {

                return response()->json([
                    'success' => false,
                    'message' => 'Item tidak tersedia'
                ]);
            }

            if (
                $item->stok !== null
                &&
                $item->stok <= 0
            ) {

                return response()->json([
                    'success' => false,
                    'message' => 'Stok habis'
                ]);
            }

            /**
             * VALIDASI KOIN
             */
            if ((int) $user->koin_user < (int) $item->harga) {

                return response()->json([
                    'success' => false,
                    'message' => 'Fragment tidak cukup'
                ]);
            }

            /**
             * VALIDASI BOOSTER SEBELUM KOIN DIKURANGI
             */
            if ($item->tipe === 'booster' && $item->booster) {

                $booster = $item->booster;

                $existingBooster = UserBooster::where('user_id', $user->id)
                    ->where('effect_type', $booster->effect_type)
                    ->where('is_active', true)
                    ->where('expired_at', '>', now())
                    ->first();

                /**
                 * Kalau booster tidak stackable
                 */
                if ($existingBooster && !$booster->stackable) {

                    return response()->json([
                        'success' => false,
                        'message' => 'Booster masih aktif'
                    ]);
                }
            }

            /**
             * KURANGI KOIN
             */
            $user->koin_user -= (int) $item->harga;
            $user->save();

            /**
             * KURANGI STOK
             */
            if ($item->stok !== null) {

                $item->decrement('stok');
            }

            /**
             * MASUK INVENTORY
             */
            $inventory = UserShopItem::firstOrCreate(

                [
                    'user_id' => $user->id,
                    'shop_id' => $item->id_shop,
                ],

                [
                    'jumlah' => 0
                ]
            );

            $inventory->increment('jumlah');

            /**
             * =====================================================
             * AKTIFKAN BOOSTER
             * =====================================================
             */
            if (
                $item->tipe === 'booster'
                &&
                $item->booster
            ) {

                $booster = $item->booster;

                UserBooster::create([

                    'user_id' => $user->id,

                    'shop_booster_id' => $booster->id,

                    'effect_type' => $booster->effect_type,

                    'effect_value' => $booster->effect_value,

                    'started_at' => now(),

                    'expired_at' => now()->addMinutes(
                        $booster->duration_minutes
                    ),

                    'is_active' => true,
                ]);
            }

            /**
             * REFRESH USER
             */
            $user->refresh();

            return response()->json([

                'success' => true,

                'message' => $item->tipe === 'booster'
                    ? 'Booster berhasil diaktifkan'
                    : 'Item berhasil dibeli',

                'koin_sisa' => (int) $user->koin_user
            ]);
        });
    }

    /**
     * =========================================================
     * SHOP SISWA
     * =========================================================
     */
    public function shop()
    {
        $items = Shop::with('booster')
            ->where('status', 'aktif')
            ->get();

        return view(
            'Siswa.Shop',
            compact('items')
        );
    }
}