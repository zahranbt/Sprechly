<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold">Materi Pembelajaran</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="GET" class="card-surface p-4 grid md:grid-cols-4 gap-3">
                <select name="language" class="rounded-xl border-brand-border">
                    <option value="">Semua Bahasa</option>
                    @foreach($languages as $language)
                        <option value="{{ $language->code }}" @selected(request('language') === $language->code)>
                            {{ $language->name }} ({{ $languageCounts[$language->id] ?? 0 }})
                        </option>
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
                    @foreach(['Vocabulary','Grammar','Reading','Listening','Conversation','Pronunciation'] as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
                <button class="btn-primary">Filter</button>
            </form>

            <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4 mt-6">
                @forelse($materials as $material)
                    <a href="{{ route('materials.show', $material->slug) }}" class="card-surface p-5 block hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-xs text-brand-text-secondary">{{ $material->language->name }} • {{ $material->level }}</p>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-brand-primary/10 text-brand-primary">
                                {{ $material->category }}
                            </span>
                        </div>
                        <h3 class="font-display text-xl font-bold mt-2">{{ $material->title }}</h3>
                        <p class="text-sm text-brand-text-secondary mt-2 line-clamp-2">{{ \Illuminate\Support\Str::limit($material->content, 100) }}</p>
                    </a>
                @empty
                    <div class="col-span-full text-center py-12">
                        <svg class="w-16 h-16 mx-auto text-brand-border mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        <p class="text-brand-text-secondary">Materi belum tersedia untuk filter yang dipilih.</p>
                        <a href="{{ route('materials.index') }}" class="btn-secondary text-sm mt-4">Reset Filter</a>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">{{ $materials->links() }}</div>
        </div>
    </div>
</x-app-layout>
