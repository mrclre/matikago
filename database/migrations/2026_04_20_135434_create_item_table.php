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
        Schema::create('item', function (Blueprint $table) {
            $table->id();
            $table->string('nama_item');
            
            // ✅ FIX: nama tabel BENAR
            $table->foreignId('kategori_id')
                ->constrained('kategori_item')  // ← BUKAN 'kategoris'!
                ->onDelete('cascade');
            
            $table->longText('deskripsi');
            $table->string('gambar')->nullable();
            $table->integer('harga')->default(0); // Tambahan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item');
    }
};
