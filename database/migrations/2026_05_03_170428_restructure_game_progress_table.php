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
        Schema::table('game_progress', function (Blueprint $table) {
            $table->dropForeign(['fruit_basket_id']);
            $table->dropColumn('fruit_basket_id');
            
            $table->foreignId('game_id')->constrained()->onDelete('cascade')->after('user_id');
            $table->unsignedBigInteger('level_id')->after('game_id');
            $table->string('level_type')->after('level_id');
            $table->integer('score')->default(0)->after('level_type');
            
            $table->unique(['user_id', 'level_id', 'level_type']);
        });
    }

    public function down(): void
    {
        Schema::table('game_progress', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'level_id', 'level_type']);
            $table->dropForeign(['game_id']);
            $table->dropColumn(['game_id', 'level_id', 'level_type', 'score']);
            $table->foreignId('fruit_basket_id')->constrained()->onDelete('cascade');
        });
    }
};
