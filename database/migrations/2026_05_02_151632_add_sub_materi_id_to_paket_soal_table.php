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
        Schema::table('paket_soal', function (Blueprint $table) {
            $table->foreignId('sub_materi_id')->nullable()->after('id_paket_soal')
                ->constrained('sub_materis')->nullOnDelete();
            $table->integer('passing_score')->default(70)->after('xp'); // ✅ tambah ini
        });
    }

    public function down(): void
    {
        Schema::table('paket_soal', function (Blueprint $table) {
            $table->dropForeign(['sub_materi_id']);
            $table->dropColumn('sub_materi_id');
            $table->dropColumn('passing_score');
        });
    }
};
