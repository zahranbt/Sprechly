<?php

namespace App\Services;

use App\Models\Achievement;
use App\Models\User;
use App\Models\UserAchievement;
use App\Models\UserProgress;
use App\Models\QuizAttempt;

class AchievementService
{
    /**
     * Check and award achievements for a user
     */
    public function checkAndAwardAchievements(User $user): void
    {
        $achievements = Achievement::where('is_active', true)->get();

        foreach ($achievements as $achievement) {
            $this->checkSingleAchievement($user, $achievement);
        }
    }

    /**
     * Check if user meets criteria for a specific achievement
     */
    private function checkSingleAchievement(User $user, Achievement $achievement): void
    {
        // Check if user already has this achievement
        $existing = UserAchievement::where('user_id', $user->id)
            ->where('achievement_id', $achievement->id)
            ->first();

        if ($existing) {
            return; // Already awarded
        }

        $criteria = $achievement->criteria;
        if (empty($criteria) || ! is_array($criteria)) {
            return;
        }

        $hasCondition = false;

        if (isset($criteria['completed_materials'])) {
            $hasCondition = true;
            $completedCount = UserProgress::where('user_id', $user->id)
                ->whereNotNull('learning_material_id')
                ->where('status', 'Completed')
                ->count();

            if ($completedCount < $criteria['completed_materials']) {
                return;
            }
        }

        if (isset($criteria['quiz_attempts'])) {
            $hasCondition = true;
            $attemptCount = QuizAttempt::where('user_id', $user->id)->count();
            if ($attemptCount < $criteria['quiz_attempts']) {
                return;
            }
        }

        if (isset($criteria['perfect_quiz_score'])) {
            $hasCondition = true;
            $perfectScores = QuizAttempt::where('user_id', $user->id)
                ->where('score', 100)
                ->count();

            if ($perfectScores < $criteria['perfect_quiz_score']) {
                return;
            }
        }

        if (isset($criteria['xp_threshold'])) {
            $hasCondition = true;
            if ($user->xp < $criteria['xp_threshold']) {
                return;
            }
        }

        if (isset($criteria['streak_days'])) {
            $hasCondition = true;
            if ($user->daily_streak < $criteria['streak_days']) {
                return;
            }
        }

        $met = $hasCondition;

        // Award achievement if criteria met
        if ($met) {
            UserAchievement::create([
                'user_id' => $user->id,
                'achievement_id' => $achievement->id,
                'awarded_at' => now(),
            ]);

            // Award XP
            $user->increment('xp', $achievement->xp_reward);
            $user->app_level = (int) floor($user->xp / 250) + 1;
            $user->save();

            // Log activity
            $user->activityLogs()->create([
                'action' => 'Achievement Unlocked',
                'metadata' => [
                    'achievement_name' => $achievement->name,
                    'xp_reward' => $achievement->xp_reward,
                ],
            ]);
        }
    }

    /**
     * Check specific achievement types based on user activity
     */
    public function checkActivityBasedAchievements(User $user, string $activity, array $metadata = []): void
    {
        match ($activity) {
            'Completed Quiz' => $this->checkQuizAchievements($user, $metadata),
            'Opened Material' => $this->checkMaterialAchievements($user),
            default => $this->checkAndAwardAchievements($user),
        };
    }

    private function checkQuizAchievements(User $user, array $metadata): void
    {
        $this->checkAndAwardAchievements($user);
    }

    private function checkMaterialAchievements(User $user): void
    {
        $this->checkAndAwardAchievements($user);
    }
}