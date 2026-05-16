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
        Schema::table('fruit_baskets', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->after('nama_level');
            $table->enum('tipe_item', ['emoji', 'angka'])->default('emoji')->after('deskripsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fruit_baskets', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'tipe_item']);
        });
    }
};
