<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LearningMaterial;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Models\UserProgress;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'users' => User::where('is_admin', false)->count(),
            'materials' => LearningMaterial::count(),
            'quizzes' => \App\Models\Quiz::count(),
            'attempts' => QuizAttempt::whereHas('user', function($query) {
                $query->where('is_admin', false);
            })->count(),
            'avgScore' => (int) QuizAttempt::whereHas('user', function($query) {
                $query->where('is_admin', false);
            })->avg('score') ?: 0,
        ];

        $recentProgress = UserProgress::with(['user', 'learningMaterial'])
            ->whereHas('user', function($query) {
                $query->where('is_admin', false);
            })
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentProgress'));
    }
}
