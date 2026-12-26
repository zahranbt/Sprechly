<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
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

        // --- Bahasa yang sedang dipelajari ---
        $preference = $user->activePreference();
        $languages = Language::where('is_active', true)->orderBy('id')->get();
        $ofLanguage = fn ($query) => $query->where('is_published', true)
            ->when($preference, fn ($q) => $q->where('language_id', $preference->language_id));

        // --- Data Statistik & Rekapitulasi ---
        $completedMaterials = UserProgress::where('user_id', $user->id)
            ->whereNotNull('learning_material_id')
            ->where('status', 'Completed')
            ->pluck('learning_material_id');

        $attemptedQuizzes = QuizAttempt::where('user_id', $user->id)
            ->whereNotNull('completed_at')
            ->distinct()
            ->pluck('quiz_id');

        $averageScore = round(
            QuizAttempt::where('user_id', $user->id)
                ->whereNotNull('completed_at')
                ->avg('score') ?? 0
        );

        $stats = [
            'xp' => $user->xp ?? 0,
            'appLevel' => $user->calculateLevel(),
            'streak' => $user->currentStreak(),
            'averageScore' => $averageScore,
            'completedMaterialsCount' => $ofLanguage(LearningMaterial::whereIn('id', $completedMaterials))->count(),
            'totalMaterialsCount' => $ofLanguage(LearningMaterial::query())->count(),
            'completedQuizzesCount' => $ofLanguage(Quiz::whereIn('id', $attemptedQuizzes))->count(),
            'totalQuizzesCount' => $ofLanguage(Quiz::query())->count(),
        ];

        // --- Langkah berikutnya: materi dan kuis pertama yang belum dikerjakan di level ini ---
        $nextMaterial = $preference
            ? $ofLanguage(LearningMaterial::whereNotIn('id', $completedMaterials))->where('level', $preference->target_level)->oldest('id')->first()
            : null;
        $nextQuiz = $preference
            ? $ofLanguage(Quiz::whereNotIn('id', $attemptedQuizzes))->where('level', $preference->target_level)->withCount('questions')->oldest('id')->first()
            : null;

        // --- Bonus streak yang belum didapat ---
        $streakBonus = Achievement::where('is_active', true)
            ->whereNotIn('id', $user->achievements()->pluck('achievements.id'))
            ->get()
            ->first(fn (Achievement $achievement) => isset($achievement->criteria['streak_days']));

        // --- Aktivitas Terakhir & Challenge ---
        $recentActivities = ActivityLog::where('user_id', $user->id)
            ->latest()
            ->latest('id')
            ->take(5)
            ->get();

        $activeChallenges = DailyChallenge::where('is_active', true)
            ->when($preference, fn ($query) => $query->where('language_id', $preference->language_id))
            ->take(2)
            ->get();

        return view('dashboard', compact(
            'user',
            'stats',
            'preference',
            'languages',
            'nextMaterial',
            'nextQuiz',
            'streakBonus',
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

        // Bahasa yang terakhir disimpan jadi bahasa aktif di beranda
        $preference->touch();

        /** @var User $user */
        $user = Auth::user();
        $user->proficiency_level = $validated['target_level'];
        $user->avatar ??= config("sprechly.languages.{$preference->language->code}") ? $preference->language->code : null;
        $user->save();

        return redirect()->route('dashboard')->with('status', "Sekarang kamu belajar bahasa {$preference->language->label}, level ".config("sprechly.levels.{$preference->target_level}").'.');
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