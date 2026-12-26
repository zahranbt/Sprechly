@php
    $quiz = $attempt->quiz;
    $passed = $attempt->score >= 75;
    $heading = match (true) {
        $passed => 'Bagus, kamu lulus!',
        $attempt->score >= 50 => 'Sedikit lagi, ayo ulangi',
        default => 'Belum lulus, ayo ulangi',
    };
    $write = fn ($answer) => is_array($answer) ? implode(', ', $answer) : ($answer ?? '');
@endphp

<x-app-layout>
    <x-slot name="title">Hasil kuis</x-slot>

    <div class="mx-auto max-w-3xl px-4 pt-6 sm:px-6 sm:pt-10">
        <section class="flex items-end gap-4 overflow-hidden rounded-[28px] bg-navy px-5 pt-6 text-white sm:px-9 sm:pt-9">
            <div class="min-w-0 flex-1 pb-6 sm:pb-9">
                <p class="text-sm text-white/75">{{ $quiz->display_title }}</p>
                <h1 class="mt-1 text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl">{{ $heading }}</h1>
                <p class="mt-4 text-6xl font-extrabold tracking-tight text-gold sm:text-7xl">{{ $attempt->score }}</p>
                <p class="mt-1 text-white/80">Benar {{ $attempt->correct_answers }} dari {{ $attempt->total_questions }} soal</p>
            </div>
            <x-character :code="$quiz->language->code" @class(['w-28 shrink-0 sm:w-52', 'is-talking' => $passed]) />
        </section>

        <p class="mt-5 rounded-2xl bg-gold-tint px-5 py-4 font-medium text-navy">{{ $attempt->recommendation }}</p>

        <div class="mt-5 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('quizzes.index', ['language' => $quiz->language->code]) }}" class="btn-primary">Kuis lainnya</a>
            <a href="{{ route('quizzes.show', $quiz) }}" class="btn-secondary">Ulangi kuis ini</a>
        </div>

        <section class="mt-10">
            <h2 class="text-xl font-extrabold tracking-tight">Pembahasan</h2>
            <ol class="mt-4 space-y-4">
                @foreach ($attempt->submitted_answers ?? [] as $row)
                    @php $correct = $row['is_correct'] ?? false; @endphp
                    <li class="card-surface flex gap-4 p-5 sm:p-6">
                        <span @class(['flex h-10 w-10 shrink-0 items-center justify-center rounded-full', 'bg-gold text-navy' => $correct, 'bg-danger-tint text-danger' => ! $correct])>
                            <x-icon :name="$correct ? 'check' : 'close'" />
                            <span class="sr-only">{{ $correct ? 'Benar' : 'Salah' }}</span>
                        </span>
                        <div class="min-w-0">
                            <p class="font-bold leading-snug text-slate-900">{{ $row['question'] ?? '' }}</p>
                            @unless ($correct)
                                <p class="mt-2">Jawabanmu: {{ $write($row['submitted'] ?? null) ?: 'tidak dijawab' }}</p>
                            @endunless
                            <p class="mt-1">Jawaban benar: <strong class="text-navy">{{ $write($row['correct'] ?? null) }}</strong></p>
                            @if (! empty($row['explanation']))
                                <p class="mt-2 text-slate-600">{{ $row['explanation'] }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        @if ($nextRecommendations->isNotEmpty())
            <section class="mt-10">
                <h2 class="text-xl font-extrabold tracking-tight">Baca materi ini</h2>
                <ul class="mt-3 grid gap-3 sm:grid-cols-3">
                    @foreach ($nextRecommendations as $material)
                        <li>
                            <a href="{{ route('materials.show', $material->slug) }}" class="card-surface block h-full p-4">
                                <span class="block font-bold leading-snug text-slate-900">{{ $material->title }}</span>
                                <span class="text-sm text-slate-600">{{ __($material->category) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</x-app-layout>
