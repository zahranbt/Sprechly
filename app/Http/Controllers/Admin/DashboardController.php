<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LearningMaterial;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Models\UserProgress;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'users' => User::where('is_admin', false)->count(),
            'verified' => User::where('is_admin', false)->whereNotNull('email_verified_at')->count(),
            'online' => $this->onlineLearners(),
            'activeToday' => User::where('is_admin', false)->where('last_activity_at', '>=', today())->count(),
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

    /**
     * Pelajar yang membuka halaman dalam 5 menit terakhir. Hanya bisa dihitung kalau sesi disimpan
     * di database (web online). Di laptop hasilnya null dan ditampilkan sebagai "-".
     */
    private function onlineLearners(): ?int
    {
        if (config('session.driver') !== 'database') {
            return null;
        }

        return User::where('is_admin', false)
            ->whereIn('id', DB::table('sessions')
                ->whereNotNull('user_id')
                ->where('last_activity', '>=', now()->subMinutes(5)->timestamp)
                ->select('user_id'))
            ->count();
    }
}
