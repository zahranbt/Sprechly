<?php

namespace App\Http\Controllers;

use App\Models\Language;
use App\Models\LearningMaterial;
use App\Models\User;
use App\Models\UserProgress;
use App\Services\AchievementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $query = LearningMaterial::with('language')
            ->where('is_published', true)
            ->orderByDesc('created_at');

        if ($request->filled('language')) {
            $query->whereHas('language', function ($languageQuery) use ($request) {
                $languageQuery->where('code', $request->string('language'));
            });
        }

        if ($request->filled('level')) {
            $query->where('level', $request->string('level'));
        }

        if ($request->filled('category')) {
            $query->where('category', $request->string('category'));
        }

        $materials = $query->paginate(12)->withQueryString();
        $languages = Language::where('is_active', true)->orderBy('id')->get();

        // Materi yang sudah dibaca diberi tanda centang
        $completedIds = UserProgress::where('user_id', Auth::id())
            ->where('status', 'Completed')
            ->whereNotNull('learning_material_id')
            ->pluck('learning_material_id');

        return view('materials.index', compact('materials', 'languages', 'completedIds'));
    }

    public function show(LearningMaterial $material)
    {
        abort_unless($material->is_published || Auth::user()?->isAdmin(), 404);

        $material->load('language');

        $relatedMaterials = LearningMaterial::where('language_id', $material->language_id)
            ->where('id', '!=', $material->id)
            ->where('level', $material->level)
            ->where('is_published', true)
            ->latest()
            ->limit(4)
            ->get();

        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();

            $user->activityLogs()->create([
                'action' => 'Opened Material',
                'metadata' => ['material_id' => $material->id],
            ]);

            $user->updateDailyStreak();

            // Mark material as completed/progress
            $progress = UserProgress::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'learning_material_id' => $material->id,
                ],
                [
                    'language_id' => $material->language_id,
                    'progress_percent' => 100,
                    'status' => 'Completed',
                    'xp_earned' => 5, // Small XP for reading material
                ]
            );

            // Only award XP if this is a new completion
            if ($progress->wasRecentlyCreated) {
                $user->increment('xp', 5);
                $user->app_level = (int) floor($user->xp / 250) + 1;
                $user->save();
            }

            // Update user learning preference progress
            $preference = $user->learningPreferences()
                ->where('language_id', $material->language_id)
                ->first();

            if ($preference) {
                $preference->updateProgress();
            }

            // Check and award achievements
            app(AchievementService::class)->checkActivityBasedAchievements($user, 'Opened Material');
        }

        return view('materials.show', compact('material', 'relatedMaterials'));
    }
}
