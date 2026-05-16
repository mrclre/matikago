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
        Schema::create('soal', function (Blueprint $table) {
            $table->id('id_soal');
            $table->foreignId('id_paket_soal')->constrained('paket_soal', 'id_paket_soal')->cascadeOnDelete();
            $table->text('pertanyaan');
            $table->enum('tipe', ['pilgan', 'isian'])->default('pilgan');
            $table->string('pilihan_a')->nullable();
            $table->string('pilihan_b')->nullable();
            $table->string('pilihan_c')->nullable();
            $table->string('pilihan_d')->nullable();
            $table->string('jawaban_benar');  // 'a'/'b'/'c'/'d' atau teks untuk isian
            $table->integer('bobot')->default(10);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('soal');
    }
    
};
