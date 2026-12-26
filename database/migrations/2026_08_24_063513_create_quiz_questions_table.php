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
        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->cascadeOnDelete();
            $table->enum('question_type', [
                'Multiple Choice',
                'Fill in the Blank',
                'Matching Words',
                'Arrange Sentence',
                'True/False',
                'Translation',
                'Listening Question',
                'Vocabulary Quiz',
                'Grammar Quiz',
            ]);
            $table->text('question');
            $table->json('choices')->nullable();
            $table->json('correct_answer');
            $table->text('explanation')->nullable();
            $table->string('audio_url')->nullable();
            $table->unsignedTinyInteger('point')->default(10);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_questions');
    }
};
