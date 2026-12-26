<x-app-layout>
    <x-slot name="title">{{ $quiz->display_title }}</x-slot>

    <div class="mx-auto max-w-3xl px-4 pt-6 sm:px-6 sm:pt-10">
        <a href="{{ route('quizzes.index', ['language' => $quiz->language->code]) }}" class="inline-flex min-h-[44px] items-center gap-2 text-sm font-semibold text-slate-600 hover:text-navy">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kuis bahasa {{ $quiz->language->label }}
        </a>

        <header class="mt-2 flex items-center gap-4">
            <x-avatar :code="$quiz->language->code" class="h-16 w-16 sm:h-20 sm:w-20" />
            <div class="min-w-0">
                <p class="text-sm text-slate-600">{{ __($quiz->category) }}, level {{ config("sprechly.levels.{$quiz->level}") }}</p>
                <h1 class="text-2xl font-extrabold leading-tight tracking-tight sm:text-4xl">{{ $quiz->display_title }}</h1>
            </div>
        </header>

        @if ($quiz->description)
            <p class="mt-4 text-lg text-slate-600">{{ $quiz->display_description }}</p>
        @endif

        @if ($errors->any())
            <p class="mt-5 rounded-2xl bg-danger-tint px-5 py-3 font-medium text-danger" role="alert">{{ $errors->first() }}</p>
        @endif

        @if ($quiz->questions->isEmpty())
            <div class="card-surface mt-6 p-8 text-center">
                <p class="text-lg font-bold text-slate-900">Kuis ini belum punya soal</p>
                <a href="{{ route('quizzes.index') }}" class="btn-secondary mt-4">Pilih kuis lain</a>
            </div>
        @else
            <form method="POST" action="{{ route('quizzes.submit', $quiz) }}" class="mt-6 space-y-5">
                @csrf
                @foreach ($quiz->questions as $question)
                    <fieldset class="card-surface p-5 sm:p-7">
                        <legend class="sr-only">Soal {{ $loop->iteration }}</legend>
                        <p class="text-sm text-slate-600">Soal {{ $loop->iteration }} dari {{ $loop->count }}, {{ mb_strtolower(__($question->question_type)) }}</p>
                        <p class="mt-1 text-lg font-bold leading-snug text-slate-900">{{ $question->question }}</p>

                        @if ($question->choices)
                            <div class="mt-4 space-y-2.5">
                                @foreach ($question->choices as $choice)
                                    <label class="choice">
                                        <input type="radio" name="answers[{{ $question->id }}]" value="{{ $choice }}" class="h-5 w-5 border-slate-300 text-navy focus:ring-0 focus:ring-offset-0">
                                        <span>{{ $choice }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <label for="answer-{{ $question->id }}" class="sr-only">Jawaban soal {{ $loop->iteration }}</label>
                            <input id="answer-{{ $question->id }}" type="text" name="answers[{{ $question->id }}]" class="input-pill mt-4" placeholder="Tulis jawabanmu" autocomplete="off">
                        @endif
                    </fieldset>
                @endforeach

                <button type="submit" class="btn-primary w-full text-lg">Lihat hasilnya</button>
            </form>
        @endif
    </div>
</x-app-layout>
