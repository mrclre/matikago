<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('shop_boosters', function (Blueprint $table) {

            $table->id();

            // relasi ke shops
            $table->unsignedBigInteger('shop_id');

            // tipe effect
            $table->enum('effect_type', [
                'xp_multiplier',
                'coin_multiplier',
                'extra_time',
                'shield_streak',
                'hint_discount',
            ]);

            // nilai effect
            $table->integer('effect_value')->default(1);

            // durasi dalam menit
            $table->integer('duration_minutes')->nullable();

            // bisa ditumpuk?
            $table->boolean('stackable')->default(false);

            $table->timestamps();

            // foreign key
            $table->foreign('shop_id')
                ->references('id_shop')
                ->on('shops')
                ->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_boosters');
    }
};