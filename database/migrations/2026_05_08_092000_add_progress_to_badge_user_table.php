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
        Schema::table('badges_siswa', function (Blueprint $table) {
            $table->integer('progress')->default(0);
            $table->boolean('is_claimed')->default(false);
            $table->timestamp('claimed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('badges_siswa', function (Blueprint $table) {
            $table->dropColumn([
                'progress',
                'is_claimed',
                'claimed_at'
            ]);
        });
    }
};
