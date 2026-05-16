<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket_soal', function (Blueprint $table) {
            $table->id('id_paket_soal');
            $table->string('nama_paket_soal');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->integer('xp')->default(0);
            $table->timestamps();
            
            // ✅ INDEX DI AKHIR
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_soal');
    }
};