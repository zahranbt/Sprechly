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
        Schema::create('ai_conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('language_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('mode', ['AI Conversation', 'Grammar Correction', 'AI Writing Correction', 'AI Roleplay']);
            $table->text('prompt');
            $table->longText('response');
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'mode']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_conversations');
    }
};
