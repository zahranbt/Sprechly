<?php

namespace App\Http\Controllers;

use App\Models\Language;
use App\Models\LearningMaterial;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Models\UserProgress;
use App\Services\AchievementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $query = Quiz::with(['language', 'questions'])
            ->where('is_published', true)
            ->latest();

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

        $quizzes = $query->paginate(12)->withQueryString();
        $languages = Language::where('is_active', true)->orderBy('id')->get();

        // Nilai terbaik setiap kuis yang pernah dikerjakan
        $bestScores = QuizAttempt::where('user_id', Auth::id())
            ->selectRaw('quiz_id, max(score) as best')
            ->groupBy('quiz_id')
            ->pluck('best', 'quiz_id');

        return view('quizzes.index', compact('quizzes', 'languages', 'bestScores'));
    }

    public function show(Quiz $quiz)
    {
        abort_unless($quiz->is_published || Auth::user()?->isAdmin(), 404);

        $quiz->load(['language', 'questions']);

        return view('quizzes.show', compact('quiz'));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        abort_unless($quiz->is_published || Auth::user()?->isAdmin(), 404);

        $quiz->load('questions');

        if ($quiz->questions->isEmpty()) {
            return back()->withErrors(['quiz' => 'Quiz ini belum memiliki soal.']);
        }

        $validated = $request->validate([
            'answers' => ['required', 'array'],
        ], [
            'answers.required' => 'Silakan jawab minimal satu soal sebelum mengirim.',
        ]);

        $answers = $validated['answers'];
        $correct = 0;
        $details = [];

        foreach ($quiz->questions as $question) {
            $submitted = $answers[$question->id] ?? null;
            $expected = $question->correct_answer;
            $isCorrect = $this->answersMatch($submitted, $expected);

            if ($isCorrect) {
                $correct++;
            }

            $details[] = [
                'question_id' => $question->id,
                'question' => $question->question,
                'submitted' => $submitted,
                'correct' => $expected,
                'is_correct' => $isCorrect,
                'explanation' => $question->explanation,
            ];
        }

        $total = max($quiz->questions->count(), 1);
        $score = (int) round(($correct / $total) * 100);

        $attempt = QuizAttempt::create([
            'user_id' => Auth::id(),
            'quiz_id' => $quiz->id,
            'score' => $score,
            'total_questions' => $total,
            'correct_answers' => $correct,
            'submitted_answers' => $details,
            'recommendation' => $score >= 75
                ? 'Lanjutkan ke level berikutnya pada kategori ini.'
                : 'Ulangi materi terkait dan fokus pada soal yang masih salah.',
            'started_at' => now(),
            'completed_at' => now(),
        ]);

        $xpEarned = max(10, $correct * 10);
        /** @var User $user */
        $user = Auth::user();
        $user->increment('xp', $xpEarned);
        $user->app_level = (int) floor($user->xp / 250) + 1;
        $user->updateDailyStreak();

        UserProgress::updateOrCreate(
            [
                'user_id' => $user->id,
                'quiz_id' => $quiz->id,
            ],
            [
                'language_id' => $quiz->language_id,
                'progress_percent' => $score,
                'status' => $score >= 75 ? 'Completed' : 'In Progress',
                'xp_earned' => $xpEarned,
            ]
        );

        $user->activityLogs()->create([
            'action' => 'Completed Quiz',
            'metadata' => [
                'quiz_id' => $quiz->id,
                'score' => $score,
            ],
        ]);

        // Check and award achievements
        app(AchievementService::class)->checkActivityBasedAchievements($user, 'Completed Quiz', ['score' => $score]);

        return redirect()->route('quizzes.result', $attempt);
    }

    public function result(QuizAttempt $attempt)
    {
        abort_unless($attempt->user_id === Auth::id(), 403);

        $attempt->load('quiz.language');

        $nextRecommendations = LearningMaterial::where('language_id', $attempt->quiz->language_id)
            ->where('level', $attempt->quiz->level)
            ->where('is_published', true)
            ->latest()
            ->limit(3)
            ->get();

        return view('quizzes.result', compact('attempt', 'nextRecommendations'));
    }

    private function answersMatch(mixed $submitted, mixed $expected): bool
    {
        $normalize = function (mixed $value) {
            if (is_string($value)) {
                return trim(mb_strtolower($value));
            }

            return $value;
        };

        $submitted = $normalize($submitted);
        $expected = is_array($expected)
            ? collect($expected)->map($normalize)->values()->all()
            : $normalize($expected);

        if (is_array($expected)) {
            if (is_array($submitted)) {
                return $expected === collect($submitted)->map($normalize)->values()->all();
            }

            return in_array($submitted, $expected, true);
        }

        return $submitted === $expected;
    }
}
