<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProgress extends Model
{
    use HasFactory;

    protected $table = 'user_progresses';

    protected $fillable = [
        'user_id',
        'language_id',
        'learning_material_id',
        'quiz_id',
        'progress_percent',
        'status',
        'xp_earned',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public function material()
    {
        return $this->belongsTo(LearningMaterial::class, 'learning_material_id');
    }

    public function learningMaterial()
    {
        return $this->belongsTo(LearningMaterial::class, 'learning_material_id');
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
}
