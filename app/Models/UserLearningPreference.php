<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLearningPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'language_id',
        'target_level',
        'progress_percent',
    ];

    protected $casts = [
        'progress_percent' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    /**
     * Update progress percent based on completed materials
     */
    public function updateProgress(): void
    {
        $totalMaterials = \App\Models\LearningMaterial::where('language_id', $this->language_id)
            ->where('level', $this->target_level)
            ->where('is_published', true)
            ->count();

        if ($totalMaterials === 0) {
            $this->progress_percent = 0;
        } else {
            $completedMaterials = \App\Models\UserProgress::where('user_id', $this->user_id)
                ->where('language_id', $this->language_id)
                ->whereNotNull('learning_material_id')
                ->where('status', 'Completed')
                ->whereHas('learningMaterial', function ($query) {
                    $query->where('level', $this->target_level)
                        ->where('is_published', true);
                })
                ->count();

            $this->progress_percent = min(100, (int) round(($completedMaterials / $totalMaterials) * 100));
        }

        $this->save();
    }
}
