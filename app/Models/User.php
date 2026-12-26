<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'avatar',
        'password',
        'proficiency_level',
        'xp',
        'app_level',
        'daily_streak',
        'last_activity_at',
        'is_admin',
        'is_active',
        'role',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
            'last_activity_at' => 'datetime',
        ];
    }

    /**
     * Email selalu disimpan dengan huruf kecil, karena login mencarinya dengan huruf kecil.
     */
    public function setEmailAttribute(string $value): void
    {
        $this->attributes['email'] = strtolower(trim($value));
    }

    /**
     * Check if user can login
     */
    public function canLogin(): bool
    {
        if (isset($this->is_active) && !$this->is_active) {
            Log::warning('User inactive login attempt', [
                'user_id' => $this->id,
                'email' => $this->email,
            ]);
            return false;
        }

        if (is_null($this->email_verified_at)) {
            Log::warning('User unverified login attempt', [
                'user_id' => $this->id,
                'email' => $this->email,
            ]);
            return false;
        }

        return true;
    }

    /**
     * Check if user has admin privileges
     */
    public function isAdmin(): bool
    {
        return ($this->role === 'admin') || (bool) $this->is_admin;
    }

    /**
     * Update daily login/learning streak
     */
    public function updateDailyStreak(): void
    {
        $today = now()->startOfDay();

        if (! $this->last_activity_at) {
            $this->daily_streak = 1;
        } else {
            $lastActivity = \Carbon\Carbon::parse($this->last_activity_at)->startOfDay();
            if ($lastActivity->eq($today->copy()->subDay())) {
                $this->daily_streak = ($this->daily_streak ?? 0) + 1;
            } elseif ($lastActivity->lt($today->copy()->subDay())) {
                $this->daily_streak = 1;
            }
        }

        $this->last_activity_at = now();
        $this->save();
    }

    /**
     * Bahasa yang terakhir dipilih atau dipelajari.
     */
    public function activePreference(): ?UserLearningPreference
    {
        return $this->learningPreferences()->with('language')->latest('updated_at')->latest('id')->first();
    }

    /**
     * Streak yang masih berjalan. Nol kalau kemarin dan hari ini belum belajar.
     */
    public function currentStreak(): int
    {
        if (! $this->last_activity_at || Carbon::parse($this->last_activity_at)->lt(now()->subDay()->startOfDay())) {
            return 0;
        }

        return (int) $this->daily_streak;
    }

    /**
     * Tujuh hari terakhir untuk kalender streak, dari yang paling lama sampai hari ini.
     */
    public function lastSevenDays(): Collection
    {
        $studied = $this->activityLogs()
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->pluck('created_at')
            ->map(fn ($date) => $date->toDateString());

        return collect(range(6, 0))->map(function (int $daysAgo) use ($studied) {
            $date = now()->subDays($daysAgo);

            return [
                'label' => $date->translatedFormat('D'),
                'studied' => $studied->contains($date->toDateString()),
                'today' => $daysAgo === 0,
            ];
        });
    }

    /**
     * Calculate user app level based on XP
     */
    public function calculateLevel(): int
    {
        return (int) floor(($this->xp ?? 0) / 250) + 1;
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function learningPreferences()
    {
        return $this->hasMany(UserLearningPreference::class);
    }

    public function userProgress()
    {
        return $this->hasMany(UserProgress::class);
    }

    public function achievements()
    {
        return $this->belongsToMany(Achievement::class, 'user_achievements')
            ->withPivot('awarded_at')
            ->withTimestamps();
    }

    public function aiConversations()
    {
        return $this->hasMany(AiConversation::class);
    }

    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
}