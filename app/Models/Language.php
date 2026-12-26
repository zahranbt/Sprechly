<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'native_name',
        'flag_emoji',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Nama bahasa dalam bahasa Indonesia. Bahasa di luar config/sprechly.php memakai nama aslinya.
     */
    public function getLabelAttribute(): string
    {
        return config("sprechly.languages.{$this->code}.name", $this->name);
    }

    public function materials()
    {
        return $this->hasMany(LearningMaterial::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function preferences()
    {
        return $this->hasMany(UserLearningPreference::class);
    }
}
