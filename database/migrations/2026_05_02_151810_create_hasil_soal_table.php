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
        Schema::create('hasil_soal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('id_paket_soal')->constrained('paket_soal', 'id_paket_soal')->cascadeOnDelete();
            $table->integer('score')->default(0);
            $table->boolean('is_passed')->default(false);
            $table->integer('attempts')->default(1);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'id_paket_soal']); // 1 record per user per paket
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_soal');
    }
};
