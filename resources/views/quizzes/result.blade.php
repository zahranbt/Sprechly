<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold">Hasil Quiz</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">


            <div class="card-surface p-6">
                <p class="text-sm text-brand-text-secondary">{{ $attempt->quiz->title }} • {{ $attempt->quiz->language->name }}</p>
                <h3 class="font-display text-4xl font-bold mt-1">{{ $attempt->score }}%</h3>
                <p class="mt-2">Benar {{ $attempt->correct_answers }} dari {{ $attempt->total_questions }} soal.</p>
                <p class="mt-3 rounded-xl bg-brand-bg p-3 text-sm"><strong>Rekomendasi:</strong> {{ $attempt->recommendation }}</p>
            </div>

            <div class="card-surface p-6">
                <h3 class="font-display text-xl font-bold">Pembahasan</h3>
                <div class="mt-4 space-y-4">
                    @foreach($attempt->submitted_answers ?? [] as $row)
                        <div class="rounded-xl border border-brand-border p-4">
                            <p class="font-semibold">{{ $row['question'] ?? '-' }}</p>
                            <p class="text-sm mt-2">Jawaban Anda: <strong>{{ is_array($row['submitted'] ?? null) ? implode(', ', $row['submitted']) : ($row['submitted'] ?? '-') }}</strong></p>
                            <p class="text-sm">Jawaban Benar: <strong>{{ is_array($row['correct'] ?? null) ? implode(', ', $row['correct']) : ($row['correct'] ?? '-') }}</strong></p>
                            <p class="text-sm mt-1 {{ ($row['is_correct'] ?? false) ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ ($row['is_correct'] ?? false) ? 'Benar' : 'Salah' }}
                            </p>
                            @if(!empty($row['explanation']))
                                <p class="text-sm text-brand-text-secondary mt-1">{{ $row['explanation'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card-surface p-6">
                <h3 class="font-display text-xl font-bold">Materi Berikutnya</h3>
                <div class="grid md:grid-cols-3 gap-3 mt-4">
                    @forelse($nextRecommendations as $material)
                        <a href="{{ route('materials.show', $material->slug) }}" class="rounded-xl border border-brand-border p-4 block hover:border-brand-primary transition">
                            <p class="font-semibold">{{ $material->title }}</p>
                            <p class="text-sm text-brand-text-secondary">{{ $material->category }}</p>
                        </a>
                    @empty
                        <p class="text-brand-text-secondary">Belum ada rekomendasi materi.</p>
                    @endforelse
                </div>

                <div class="flex items-center gap-3 pt-6 mt-6 border-t border-brand-border">
                    <a href="{{ route('quizzes.index') }}" class="inline-flex items-center px-4 py-2 rounded-xl border border-brand-border text-sm font-medium text-brand-text-secondary hover:bg-brand-bg transition duration-150 ease-in-out">
                        Back to Quizzes
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
