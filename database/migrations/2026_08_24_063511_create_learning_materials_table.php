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
        Schema::create('learning_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('language_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('category', ['Vocabulary', 'Grammar', 'Reading', 'Listening', 'Conversation', 'Pronunciation']);
            $table->enum('level', ['Beginner', 'Intermediate', 'Advanced']);
            $table->longText('content');
            $table->text('sample_sentence')->nullable();
            $table->text('translation')->nullable();
            $table->string('audio_url')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['language_id', 'level', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learning_materials');
    }
};
