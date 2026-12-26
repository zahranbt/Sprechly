<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LearningMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'language_id',
        'created_by',
        'title',
        'slug',
        'category',
        'level',
        'content',
        'sample_sentence',
        'translation',
        'audio_url',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function progresses()
    {
        return $this->hasMany(UserProgress::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
