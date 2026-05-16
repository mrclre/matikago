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
        Schema::create('shops', function (Blueprint $table) {

            $table->id('id_shop');

            // Basic info
            $table->string('nama_item');
            $table->text('deskripsi')->nullable();

            // Jenis item
            $table->enum('tipe', [
                'avatar',
                'booster',
                'hint',
                'ticket',
                'theme',
                'special'
            ])->default('special');

            // Harga
            $table->integer('harga')->default(0);

            // Emoji / icon / image
            $table->string('icon')->nullable();

            // Kelangkaan
            $table->enum('rarity', [
                'common',
                'rare',
                'epic',
                'legendary'
            ])->default('common');

            // Efek item
            $table->string('efek')->nullable();

            // Stock item
            $table->integer('stok')->nullable();

            // Status aktif
            $table->enum('status', [
                'aktif',
                'nonaktif'
            ])->default('aktif');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};