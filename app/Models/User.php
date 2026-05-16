<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'email_verified_at',
        'password',
        'role',

        // progression
        'xp',
        'koin_user',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * =========================================================
     * CASTS
     * =========================================================
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * =========================================================
     * RELATION
     * =========================================================
     */

    public function shopItems()
    {
        return $this->hasMany(UserShopItem::class);
    }

    public function boosters()
    {
        return $this->hasMany(UserBooster::class);
    }

    /**
     * =========================================================
     * ACTIVE BOOSTER
     * =========================================================
     */

    /**
     * Booster XP aktif
     */
    public function activeXpBooster()
    {
        return $this->boosters()
            ->where('effect_type', 'xp_multiplier')
            ->where('is_active', true)
            ->where('expired_at', '>', now())
            ->latest()
            ->first();
    }

    /**
     * Booster Fragment aktif
     */
    public function activeCoinBooster()
    {
        return $this->boosters()
            ->where('effect_type', 'coin_multiplier')
            ->where('is_active', true)
            ->where('expired_at', '>', now())
            ->latest()
            ->first();
    }

    /**
     * =========================================================
     * XP SYSTEM
     * =========================================================
     */

    /**
     * Tambah XP + booster otomatis
     */
    public function tambahXp(int $xp): void
    {
        $finalXp = $xp;

        /**
         * CEK BOOSTER XP
         */
        $booster = $this->activeXpBooster();

        if ($booster) {

            $finalXp *= (int) $booster->effect_value;
        }

        /**
         * TAMBAH XP
         */
        $this->xp = ($this->xp ?? 0) + $finalXp;

        $this->save();

        /**
         * CHECK BADGE
         */
        \App\Http\Controllers\BadgeController::checkBadge($this);
    }

    /**
     * Kurangi XP
     */
    public function kurangiXp(int $xp): void
    {
        $this->xp = max(
            0,
            ($this->xp ?? 0) - $xp
        );

        $this->save();
    }

    /**
     * =========================================================
     * FRAGMENT / COIN SYSTEM
     * =========================================================
     */

    /**
     * Tambah fragment + booster otomatis
     */
    public function tambahFragment(int $fragment): void
    {
        $finalFragment = $fragment;

        /**
         * CEK BOOSTER FRAGMENT
         */
        $booster = $this->activeCoinBooster();

        if ($booster) {

            $finalFragment *= (int) $booster->effect_value;
        }

        /**
         * TAMBAH FRAGMENT
         */
        $this->koin_user =
            ($this->koin_user ?? 0)
            + $finalFragment;

        $this->save();
    }

    /**
     * Kurangi fragment
     */
    public function kurangiFragment(int $fragment): void
    {
        $this->koin_user = max(
            0,
            ($this->koin_user ?? 0) - $fragment
        );

        $this->save();
    }

    /**
     * =========================================================
     * LEVEL SYSTEM
     * =========================================================
     */

    /**
     * Level otomatis dari XP
     */
    public function getLevelAttribute(): int
    {
        if (($this->xp ?? 0) < 5) {

            return 0;
        }

        return floor($this->xp / 5);
    }

    /**
     * Progress level %
     */
    public function progressLevel(): int
    {
        return (($this->xp ?? 0) % 5) * 20;
    }

    /**
     * XP menuju level berikutnya
     */
    public function xpKeLevel(): int
    {
        $xpSekarang = $this->xp ?? 0;

        $targetXp = (
            floor($xpSekarang / 5) + 1
        ) * 5;

        return $targetXp - $xpSekarang;
    }

    /**
     * =========================================================
     * HELPER STATUS
     * =========================================================
     */

    /**
     * Apakah user punya booster XP aktif
     */
    public function hasXpBooster(): bool
    {
        return $this->activeXpBooster() !== null;
    }

    /**
     * Apakah user punya booster fragment aktif
     */
    public function hasCoinBooster(): bool
    {
        return $this->activeCoinBooster() !== null;
    }

    /**
     * Ambil multiplier XP
     */
    public function xpMultiplier(): int
    {
        $booster = $this->activeXpBooster();

        return $booster
            ? (int) $booster->effect_value
            : 1;
    }

    /**
     * Ambil multiplier fragment
     */
    public function coinMultiplier(): int
    {
        $booster = $this->activeCoinBooster();

        return $booster
            ? (int) $booster->effect_value
            : 1;
    }
}