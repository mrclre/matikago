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
        Schema::create('pizza_levels', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('game_id');
            $table->unsignedBigInteger('sub_materi_id')->nullable();
            $table->integer('level_order')->default(1);
            $table->string('nama_level');
            $table->integer('lives')->default(3);
            $table->integer('xp_reward')->default(10);
            $table->timestamps();

            $table->foreign('game_id')->references('id')->on('games')->onDelete('cascade');
            $table->foreign('sub_materi_id')->references('id')->on('sub_materis')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pizza_levels');
    }
};
