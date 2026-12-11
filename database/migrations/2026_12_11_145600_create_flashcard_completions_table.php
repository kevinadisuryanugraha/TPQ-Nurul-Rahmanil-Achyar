<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flashcard_completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('flashcard_deck_id')->constrained('flashcard_decks')->cascadeOnDelete();
            $table->date('completed_at')->comment('Tanggal selesai (unique per user+deck+hari untuk anti-farming XP)');
            $table->timestamps();

            $table->unique(['user_id', 'flashcard_deck_id', 'completed_at'], 'fcard_completion_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flashcard_completions');
    }
};
