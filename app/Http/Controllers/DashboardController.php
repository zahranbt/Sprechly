<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\DailyChallenge;
use App\Models\Language;
use App\Models\LearningMaterial;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Models\UserLearningPreference;
use App\Models\UserProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        /** @var User $user */
        $user = Auth::user();

        // Admin gets admin dashboard
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // --- Data Statistik & Rekapitulasi ---
        $completedMaterialsCount = UserProgress::where('user_id', $user->id)
            ->whereNotNull('learning_material_id')
            ->where('status', 'Completed')
            ->count();

        $totalMaterialsCount = LearningMaterial::count();

        $completedQuizzesCount = QuizAttempt::where('user_id', $user->id)
            ->whereNotNull('completed_at')
            ->distinct('quiz_id')
            ->count('quiz_id');

        $totalQuizzesCount = Quiz::count();

        $averageScore = round(
            QuizAttempt::where('user_id', $user->id)
                ->whereNotNull('completed_at')
                ->avg('score') ?? 0
        );

        $stats = [
            'xp' => $user->xp ?? 0,
            'appLevel' => method_exists($user, 'calculateLevel') ? $user->calculateLevel() : 1,
            'streak' => $user->daily_streak ?? 0,
            'averageScore' => $averageScore,
            'completedMaterialsCount' => $completedMaterialsCount,
            'totalMaterialsCount' => $totalMaterialsCount,
            'completedQuizzesCount' => $completedQuizzesCount,
            'totalQuizzesCount' => $totalQuizzesCount,
        ];

        // --- Preferensi & Bahasa ---
        $preferredLanguage = UserLearningPreference::where('user_id', $user->id)->first();
        $languages = Language::all();

        // --- Aktivitas Terakhir & Challenge ---
        $recentActivities = ActivityLog::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $activeChallenges = DailyChallenge::where('is_active', true)
            ->take(4)
            ->get();

        return view('dashboard', compact(
            'user',
            'stats',
            'preferredLanguage',
            'languages',
            'recentActivities',
            'activeChallenges'
        ));
    }

    public function updatePreferences(Request $request)
    {
        $validated = $request->validate([
            'language_id' => ['required', 'exists:languages,id'],
            'target_level' => ['required', 'in:Beginner,Intermediate,Advanced'],
        ]);

        $preference = UserLearningPreference::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'language_id' => $validated['language_id'],
            ],
            [
                'target_level' => $validated['target_level'],
            ]
        );

        // Update progress calculation
        if (method_exists($preference, 'updateProgress')) {
            $preference->updateProgress();
        }

        /** @var User $user */
        $user = Auth::user();
        $user->proficiency_level = $validated['target_level'];
        $user->save();

        return redirect()->route('dashboard')->with('status', 'Language preferences updated successfully.');
    }

    public function leaderboard()
    {
        $nonAdminQuery = User::where('is_admin', false)
            ->where(function ($query) {
                $query->whereNull('role')->orWhere('role', '!=', 'admin');
            });

        $topUsers = (clone $nonAdminQuery)
            ->orderByDesc('xp')
            ->withCount('quizAttempts')
            ->limit(50)
            ->get();

        $currentUserRank = (clone $nonAdminQuery)
            ->where('xp', '>', Auth::user()->xp)
            ->count() + 1;

        return view('leaderboard', compact('topUsers', 'currentUserRank'));
    }
}