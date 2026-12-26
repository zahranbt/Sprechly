<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'language_id',
        'created_by',
        'title',
        'category',
        'level',
        'description',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    /** Judul dan deskripsi untuk pelajar. Terjemahan kuis bawaan ada di lang/id/quizzes.php. */
    public function getDisplayTitleAttribute(): string
    {
        return $this->translated($this->title);
    }

    public function getDisplayDescriptionAttribute(): string
    {
        return $this->translated($this->description);
    }

    private function translated(?string $text): string
    {
        return ((array) trans('quizzes'))[$text ?? ''] ?? (string) $text;
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function questions()
    {
        return $this->hasMany(QuizQuestion::class);
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
}
