<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold">{{ $quiz->title }}</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">


            <div class="card-surface p-6">
                <p class="text-sm text-brand-text-secondary">{{ $quiz->language->name }} • {{ $quiz->category }} • {{ $quiz->level }}</p>
                @if($quiz->description)
                    <p class="mt-2">{{ $quiz->description }}</p>
                @endif

                @if($errors->any())
                    <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if($quiz->questions->isEmpty())
                    <p class="mt-6 text-brand-text-secondary">Quiz ini belum memiliki soal.</p>
                    <div class="mt-6 pt-4 border-t border-brand-border">
                        <a href="{{ route('quizzes.index') }}" class="inline-flex items-center px-4 py-2 rounded-xl border border-brand-border text-sm font-medium text-brand-text-secondary hover:bg-brand-bg transition duration-150 ease-in-out">Back</a>
                    </div>
                @else
                    <form method="POST" action="{{ route('quizzes.submit', $quiz) }}" class="mt-6 space-y-5">
                        @csrf
                        @foreach($quiz->questions as $index => $question)
                            <div class="rounded-xl border border-brand-border p-4">
                                <p class="text-sm text-brand-text-secondary">Soal {{ $index + 1 }} • {{ $question->question_type }}</p>
                                <p class="font-semibold mt-1">{{ $question->question }}</p>

                                @if($question->choices)
                                    <div class="mt-3 space-y-2">
                                        @foreach($question->choices as $choice)
                                            <label class="flex items-center gap-2 text-sm cursor-pointer">
                                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $choice }}" class="rounded border-brand-border text-[#1b3358] focus:ring-[#1b3358]/20 focus:ring-2">
                                                <span>{{ $choice }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @else
                                    <input type="text" name="answers[{{ $question->id }}]" class="mt-3 w-full rounded-xl border-brand-border" placeholder="Jawaban Anda...">
                                @endif
                            </div>
                        @endforeach

                        <div class="flex items-center gap-3 pt-4 border-t border-brand-border">
                            <a href="{{ route('quizzes.index') }}" class="inline-flex items-center px-4 py-2 rounded-xl border border-brand-border text-sm font-medium text-brand-text-secondary hover:bg-brand-bg transition duration-150 ease-in-out">
                                Back
                            </a>
                            <button type="submit" class="btn-primary">
                                Kirim Jawaban
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
