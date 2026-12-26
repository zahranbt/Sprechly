<x-app-layout>
    <x-slot name="header"><h2 class="font-display text-2xl font-bold">Detail kuis</h2></x-slot>
    <div class="py-10"><div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <div class="card-surface p-6">
            <p class="text-sm text-brand-text-secondary">{{ $quiz->language->name }} • {{ $quiz->level }}</p>
            <h3 class="font-display text-2xl font-bold mt-1">{{ $quiz->title }}</h3>
            <p class="mt-2">{{ $quiz->description }}</p>
        </div>
        <div class="card-surface p-6">
            <h4 class="font-display text-xl font-bold">Soal</h4>
            <div class="mt-3 space-y-3">
                @forelse($quiz->questions as $question)
                    <div class="rounded-xl border border-brand-border p-3">
                        <p class="font-semibold">{{ $question->question }}</p>
                        <p class="text-sm text-brand-text-secondary">{{ $question->question_type }}</p>
                    </div>
                @empty
                    <p class="text-brand-text-secondary">Kuis ini belum punya soal.</p>
                @endforelse
            </div>

            <div class="flex items-center gap-3 pt-6 mt-6 border-t border-brand-border">
                <a href="{{ route('admin.quizzes.index') }}" class="btn-secondary">
                    Kembali
                </a>
                <a href="{{ route('admin.quizzes.edit', $quiz) }}" class="btn-primary">
                    Ubah kuis
                </a>
            </div>
        </div>
    </div></div>
</x-app-layout>
