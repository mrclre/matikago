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
            $table->integer('level_order')->default(1)->after('game_id');
            $table->unsignedBigInteger('sub_materi_id')->nullable()->after('level_order');
            $table->foreign('sub_materi_id')->references('id')->on('sub_materis')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fruit_baskets', function (Blueprint $table) {
            $table->dropForeign(['sub_materi_id']);
            $table->dropColumn(['level_order', 'sub_materi_id']);
        });
    }
};
