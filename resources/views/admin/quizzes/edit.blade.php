<x-app-layout>
    <x-slot name="header"><h2 class="font-display text-2xl font-bold">Ubah kuis</h2></x-slot>
    <div class="py-10"><div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.quizzes.update', $quiz) }}" class="card-surface p-6 space-y-3">
            @csrf @method('PUT')
            <select name="language_id" class="w-full rounded-xl border-brand-border" required>
                @foreach($languages as $language)
                    <option value="{{ $language->id }}" @selected($quiz->language_id === $language->id)>{{ $language->name }}</option>
                @endforeach
            </select>
            <input name="title" value="{{ $quiz->title }}" class="w-full rounded-xl border-brand-border" required>
            <select name="category" class="w-full rounded-xl border-brand-border">
                @foreach(['Vocabulary Quiz','Grammar Quiz','Listening Question','Mixed'] as $v)
                    <option @selected($quiz->category === $v)>{{ $v }}</option>
                @endforeach
            </select>
            <select name="level" class="w-full rounded-xl border-brand-border">
                @foreach(['Beginner','Intermediate','Advanced'] as $v)
                    <option @selected($quiz->level === $v)>{{ $v }}</option>
                @endforeach
            </select>
            <textarea name="description" rows="4" class="w-full rounded-xl border-brand-border">{{ $quiz->description }}</textarea>

            @php
                $existingQuestions = $quiz->questions->values();
                $questionSlotCount = max(4, $existingQuestions->count());
            @endphp
            <div class="border-t border-brand-border pt-4 space-y-4">
                <h3 class="font-display text-lg font-bold">Soal kuis</h3>
                @for($i = 0; $i < $questionSlotCount; $i++)
                    @php $question = $existingQuestions->get($i); @endphp
                    <div class="rounded-xl border border-brand-border p-4 space-y-2">
                        <p class="text-sm font-semibold">Question {{ $i + 1 }}</p>
                        <input name="questions[{{ $i }}][question]" value="{{ $question->question ?? '' }}" class="w-full rounded-xl border-brand-border" placeholder="Soal">
                        <select name="questions[{{ $i }}][question_type]" class="w-full rounded-xl border-brand-border">
                            @foreach(['Multiple Choice','Fill in the Blank','True/False','Translation','Grammar Quiz','Vocabulary Quiz'] as $type)
                                <option @selected(($question->question_type ?? 'Multiple Choice') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                        <input name="questions[{{ $i }}][choices]" value="{{ $question && is_array($question->choices) ? implode(', ', $question->choices) : '' }}" class="w-full rounded-xl border-brand-border" placeholder="Pilihan jawaban, pisahkan dengan koma">
                        <input name="questions[{{ $i }}][correct_answer]" value="{{ $question ? (is_array($question->correct_answer) ? implode(', ', $question->correct_answer) : $question->correct_answer) : '' }}" class="w-full rounded-xl border-brand-border" placeholder="Jawaban benar">
                        <input name="questions[{{ $i }}][explanation]" value="{{ $question->explanation ?? '' }}" class="w-full rounded-xl border-brand-border" placeholder="Pembahasan (opsional)">
                        <input name="questions[{{ $i }}][audio_url]" value="{{ $question->audio_url ?? '' }}" class="w-full rounded-xl border-brand-border" placeholder="Alamat audio (opsional)">
                        <input type="number" name="questions[{{ $i }}][point]" min="1" max="255" value="{{ $question->point ?? 10 }}" class="w-full rounded-xl border-brand-border" placeholder="Poin">
                    </div>
                @endfor
            </div>

            <div class="flex items-center gap-4 pt-2">
                <a href="{{ route('admin.quizzes.index') }}" class="btn-secondary">Kembali</a>
                <button class="btn-primary">Simpan</button>
                <label class="inline-flex items-center gap-2 text-sm font-medium text-brand-text cursor-pointer select-none">
                    <input type="checkbox" name="is_published" value="1" @checked($quiz->is_published) class="w-4 h-4 rounded border-brand-border text-navy focus:ring-navy/20 focus:ring-2">
                    <span>Terbitkan</span>
                </label>
            </div>
        </form>
    </div></div>
</x-app-layout>