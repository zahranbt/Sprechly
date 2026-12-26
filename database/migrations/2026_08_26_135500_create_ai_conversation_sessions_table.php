<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_conversation_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('language_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('mode', ['AI Conversation', 'Grammar Correction', 'AI Writing Correction', 'AI Roleplay'])
                  ->default('AI Conversation');
            $table->string('title', 120)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'updated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_conversation_sessions');
    }
};
