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
        Schema::create('sub_materi_progress', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->foreignId('sub_materi_id')
                ->constrained('sub_materis')
                ->onDelete('cascade');

            $table->boolean('is_read')->default(false);

            $table->boolean('game_completed')->default(false);

            $table->boolean('quiz_completed')->default(false);

            $table->integer('score_game')->default(0);

            $table->integer('score_quiz')->default(0);

            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_materi_progress');
    }
};
