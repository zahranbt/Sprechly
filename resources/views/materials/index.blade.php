<x-app-layout>
    <x-slot name="title">Materi</x-slot>

    <div class="mx-auto max-w-6xl px-4 pt-8 sm:px-6 sm:pt-12">
        <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">Materi</h1>
        <p class="mt-1.5 text-lg text-slate-600">Baca satu materi, dapat 5 XP dan streak hari ini aman.</p>

        <x-filters class="mt-7" route="materials.index" :languages="$languages" :categories="['Vocabulary', 'Grammar', 'Reading', 'Listening', 'Conversation', 'Pronunciation']" />

        <ul class="mt-7 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($materials as $material)
                <li>
                    <a href="{{ route('materials.show', $material->slug) }}" class="card-surface flex h-full gap-4 p-5">
                        <x-avatar :code="$material->language->code" class="h-12 w-12" />
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm text-slate-600">{{ $material->language->label }}, {{ config("sprechly.levels.{$material->level}") }}</span>
                            <span class="mt-0.5 block text-lg font-bold leading-snug text-slate-900">{{ $material->title }}</span>
                            <span class="mt-1.5 line-clamp-2 text-sm text-slate-600">{{ str_replace('->', '→', $material->content) }}</span>
                            <span class="mt-3 flex items-center justify-between gap-2 text-sm font-semibold text-navy">
                                {{ __($material->category) }}
                                @if ($completedIds->contains($material->id))
                                    <span class="inline-flex items-center gap-1"><x-icon name="check" class="h-4 w-4" /> Sudah dibaca</span>
                                @endif
                            </span>
                        </span>
                    </a>
                </li>
            @empty
                <li class="card-surface col-span-full p-8 text-center">
                    <p class="text-lg font-bold text-slate-900">Belum ada materi untuk pilihan ini</p>
                    <a href="{{ route('materials.index') }}" class="btn-secondary mt-4">Tampilkan semua materi</a>
                </li>
            @endforelse
        </ul>

        <div class="mt-7">{{ $materials->links() }}</div>
    </div>
</x-app-layout>
