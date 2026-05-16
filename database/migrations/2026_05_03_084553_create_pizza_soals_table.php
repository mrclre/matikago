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
        Schema::create('pizza_soals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pizza_level_id');
            $table->integer('urutan')->default(1);
            $table->string('deskripsi');        // "Susun 1/2 bagian pizza"
            $table->integer('pembilang');       // 1
            $table->integer('penyebut');        // 2
            $table->integer('total_potongan');  // pizza dibagi berapa (misal 8)
            $table->integer('jawaban_benar');   // harus naruh berapa potong (otomatis = total_potongan * pembilang / penyebut)
            $table->timestamps();

            $table->foreign('pizza_level_id')->references('id')->on('pizza_levels')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pizza_soals');
    }
};
