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
        Schema::create('quests', function (Blueprint $table) { // Plural
            $table->id();
            $table->string('judul_quest');
            $table->longText('deskripsi');
            $table->integer('xp')->default(50);
            $table->enum('status', ['aktif', 'selesai', 'gagal'])->default('aktif');
            $table->date('batas_waktu')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quest');
    }
};
