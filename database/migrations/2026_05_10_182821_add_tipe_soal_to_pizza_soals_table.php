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
        Schema::table('pizza_soals', function (Blueprint $table) {
            $table->enum('tipe_soal', ['potong', 'sederhanakan'])->default('potong')->after('urutan');

            // Simpan jawaban simplified sebagai dua integer terpisah
            $table->unsignedInteger('jawaban_pembilang')->nullable()->after('jawaban_benar');
            $table->unsignedInteger('jawaban_penyebut')->nullable()->after('jawaban_pembilang');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pizza_soals', function (Blueprint $table) {
            //
        });
    }
};
