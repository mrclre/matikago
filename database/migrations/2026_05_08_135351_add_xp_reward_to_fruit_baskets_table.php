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
            $table->integer('xp_reward')->default(10);
        });
    }

    public function down(): void
    {
        Schema::table('fruit_baskets', function (Blueprint $table) {
            $table->dropColumn('xp_reward');
        });
    }
};
