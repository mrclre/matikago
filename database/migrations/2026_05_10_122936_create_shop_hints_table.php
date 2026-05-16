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
        Schema::create('shop_hints', function (Blueprint $table) {

            $table->id();

            // relasi ke shops
            $table->unsignedBigInteger('shop_id');

            // target hint
            $table->string('game_mode')->nullable();

            $table->unsignedBigInteger('level_id')->nullable();

            $table->unsignedBigInteger('paket_soal_id')->nullable();

            // soal nomor berapa
            $table->integer('nomor_soal')->nullable();

            // isi hint
            $table->text('hint_text');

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
        Schema::dropIfExists('shop_hints');
    }
};