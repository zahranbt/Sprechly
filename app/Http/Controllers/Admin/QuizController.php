<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $quizzes = Quiz::with(['language', 'questions'])->latest()->paginate(12);

        return view('admin.quizzes.index', compact('quizzes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $languages = Language::where('is_active', true)->orderBy('name')->get();

        return view('admin.quizzes.create', compact('languages'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'language_id' => ['required', 'exists:languages,id'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:Vocabulary Quiz,Grammar Quiz,Listening Question,Mixed'],
            'level' => ['required', 'in:Beginner,Intermediate,Advanced'],
            'description' => ['nullable', 'string'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $validated['created_by'] = Auth::id();
        $validated['is_published'] = $request->boolean('is_published');

        DB::transaction(function () use ($validated, $request) {
            $quiz = Quiz::create($validated);
            $this->syncQuestions($quiz, $request->input('questions', []));
        });

        return redirect()->route('admin.quizzes.index')->with('status', 'Quiz berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Quiz $quiz)
    {
        $quiz->load(['language', 'questions']);

        return view('admin.quizzes.show', compact('quiz'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Quiz $quiz)
    {
        $languages = Language::where('is_active', true)->orderBy('name')->get();
        $quiz->load('questions');

        return view('admin.quizzes.edit', compact('quiz', 'languages'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'language_id' => ['required', 'exists:languages,id'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:Vocabulary Quiz,Grammar Quiz,Listening Question,Mixed'],
            'level' => ['required', 'in:Beginner,Intermediate,Advanced'],
            'description' => ['nullable', 'string'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $validated['is_published'] = (bool) ($validated['is_published'] ?? false);

        DB::transaction(function () use ($quiz, $validated, $request) {
            $quiz->update($validated);
            $this->syncQuestions($quiz, $request->input('questions', []));
        });

        return redirect()->route('admin.quizzes.index')->with('status', 'Quiz berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quiz $quiz)
    {
        $quiz->delete();

        return redirect()->route('admin.quizzes.index')->with('status', 'Quiz berhasil dihapus.');
    }

    private function syncQuestions(Quiz $quiz, array $questions): void
    {
        $quiz->questions()->delete();

        foreach ($questions as $question) {
            $text = trim((string) ($question['question'] ?? ''));
            $answer = trim((string) ($question['correct_answer'] ?? ''));

            if ($text === '' || $answer === '') {
                continue;
            }

            $choices = collect(explode(',', (string) ($question['choices'] ?? '')))
                ->map(fn ($choice) => trim($choice))
                ->filter()
                ->values()
                ->all();

            $audioUrl = trim((string) ($question['audio_url'] ?? ''));
            $point = max(1, min(255, (int) ($question['point'] ?? 10)));

            $quiz->questions()->create([
                'question_type' => $question['question_type'] ?? 'Multiple Choice',
                'question' => $text,
                'choices' => $choices ?: null,
                'correct_answer' => [$answer],
                'explanation' => $question['explanation'] ?? null,
                'audio_url' => $audioUrl !== '' ? $audioUrl : null,
                'point' => $point,
            ]);
        }
    }
}
