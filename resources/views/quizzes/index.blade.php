<x-app-layout>
    <x-slot name="title">Kuis</x-slot>

    <div class="mx-auto max-w-6xl px-4 pt-8 sm:px-6 sm:pt-12">
        <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">Kuis</h1>
        <p class="mt-1.5 text-lg text-slate-600">Setiap jawaban benar dapat 10 XP, dan setiap soal ada pembahasannya.</p>

        <x-filters class="mt-7" route="quizzes.index" icon="quiz" :languages="$languages" :categories="['Vocabulary Quiz', 'Grammar Quiz', 'Listening Question', 'Mixed']" />

        <ul class="mt-7 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($quizzes as $quiz)
                <li>
                    <a href="{{ route('quizzes.show', $quiz) }}" class="card-surface flex h-full gap-4 p-5">
                        <x-avatar :code="$quiz->language->code" class="h-12 w-12" />
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm text-slate-600">{{ $quiz->language->label }}, {{ config("sprechly.levels.{$quiz->level}") }}</span>
                            <span class="mt-0.5 block text-lg font-bold leading-snug text-slate-900">{{ $quiz->display_title }}</span>
                            <span class="mt-3 flex items-center justify-between gap-2 text-sm font-semibold text-navy">
                                {{ __($quiz->category) }}, {{ $quiz->questions->count() }} soal
                                @isset($bestScores[$quiz->id])
                                    <span class="rounded-full bg-gold-tint px-3 py-1">Nilai {{ $bestScores[$quiz->id] }}</span>
                                @endisset
                            </span>
                        </span>
                    </a>
                </li>
            @empty
                <li class="card-surface col-span-full p-8 text-center">
                    <p class="text-lg font-bold text-slate-900">Belum ada kuis untuk pilihan ini</p>
                    <a href="{{ route('quizzes.index') }}" class="btn-secondary mt-4">Tampilkan semua kuis</a>
                </li>
            @endforelse
        </ul>

        <div class="mt-7">{{ $quizzes->links() }}</div>
    </div>
</x-app-layout>
