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
        Schema::create('fruit_baskets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('game_id')->constrained()->onDelete('cascade');

            $table->string('nama_level');
            $table->string('target_item');
            $table->integer('target_jumlah');
            $table->json('items');

            $table->integer('lives')->default(3);
            $table->integer('speed')->default(900);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fruit_baskets');
    }
};
