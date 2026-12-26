<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold">Latihan & Quiz</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="GET" class="card-surface p-4 grid md:grid-cols-4 gap-3">
                <select name="language" class="rounded-xl border-brand-border">
                    <option value="">Semua Bahasa</option>
                    @foreach($languages as $language)
                        <option value="{{ $language->code }}" @selected(request('language') === $language->code)>{{ $language->name }}</option>
                    @endforeach
                </select>
                <select name="level" class="rounded-xl border-brand-border">
                    <option value="">Semua Level</option>
                    @foreach(['Beginner','Intermediate','Advanced'] as $level)
                        <option value="{{ $level }}" @selected(request('level') === $level)>{{ $level }}</option>
                    @endforeach
                </select>
                <select name="category" class="rounded-xl border-brand-border">
                    <option value="">Semua Kategori</option>
                    @foreach(['Vocabulary Quiz','Grammar Quiz','Listening Question','Mixed'] as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
                <button class="btn-primary">Filter</button>
            </form>

            <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-4 mt-6">
                @forelse($quizzes as $quiz)
                    <a href="{{ route('quizzes.show', $quiz) }}" class="card-surface p-4 block">
                        <p class="text-xs text-brand-text-secondary">{{ $quiz->language->name }} • {{ $quiz->level }}</p>
                        <h3 class="font-display font-bold text-lg mt-2">{{ $quiz->title }}</h3>
                        <p class="text-sm text-brand-text-secondary mt-1">{{ $quiz->category }}</p>
                        <p class="text-sm mt-2">{{ $quiz->questions->count() }} soal</p>
                    </a>
                @empty
                    <p class="text-brand-text-secondary">Quiz belum tersedia.</p>
                @endforelse
            </div>

            <div class="mt-6">{{ $quizzes->links() }}</div>
        </div>
    </div>
</x-app-layout>
