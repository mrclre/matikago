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
        Schema::create('questions', function (Blueprint $table) { // Nama tabel diperbaiki
            $table->id(); // Ganti jadi id biasa
            $table->foreignId('paket_soal_id') // Nama field standar
                ->constrained('paket_soal', 'id_paket_soal') // Reference ke primary key
                ->onDelete('cascade');
            $table->integer('no');
            $table->enum('bentuk_soal', ['PG', 'uraian'])->default('PG');
            $table->string('jawaban');
            $table->text('pertanyaan'); // TAMBAH field soal!
            $table->timestamps();
            
            $table->index(['paket_soal_id', 'bentuk_soal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
