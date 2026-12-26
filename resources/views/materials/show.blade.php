<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold">{{ $material->title }}</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex items-center">
                <a href="{{ route('materials.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-brand-border text-sm font-medium text-brand-text-secondary hover:bg-brand-bg hover:text-brand-text transition duration-150 ease-in-out">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Materials
                </a>
            </div>

            <article class="card-surface p-6">
                <p class="text-sm text-brand-text-secondary">{{ $material->language->name }} • {{ $material->level }} • {{ $material->category }}</p>
                <div class="prose max-w-none mt-4">{!! nl2br(e($material->content)) !!}</div>

                @if($material->sample_sentence)
                    <div class="mt-5 rounded-xl bg-brand-bg p-4">
                        <h4 class="font-semibold">Contoh Kalimat</h4>
                        <p class="mt-1">{{ $material->sample_sentence }}</p>
                    </div>
                @endif

                @if($material->translation)
                    <div class="mt-4 rounded-xl border border-brand-border p-4">
                        <h4 class="font-semibold">Terjemahan</h4>
                        <p class="mt-1">{{ $material->translation }}</p>
                    </div>
                @endif

                @if($material->audio_url)
                    <div class="mt-4">
                        <audio controls class="w-full">
                            <source src="{{ $material->audio_url }}">
                        </audio>
                    </div>
                @endif

                <div class="flex items-center gap-3 pt-6 mt-6 border-t border-brand-border">
                    <a href="{{ route('materials.index') }}" class="inline-flex items-center px-4 py-2 rounded-xl border border-brand-border text-sm font-medium text-brand-text-secondary hover:bg-brand-bg transition duration-150 ease-in-out">
                        Back
                    </a>
                </div>
            </article>

            <section class="mt-6">
                <h3 class="font-display text-xl font-bold">Rekomendasi Materi Berikutnya</h3>
                <div class="grid md:grid-cols-2 gap-4 mt-3">
                    @forelse($relatedMaterials as $related)
                        <a href="{{ route('materials.show', $related->slug) }}" class="card-surface p-4 block hover:border-brand-primary transition">
                            <p class="font-semibold">{{ $related->title }}</p>
                            <p class="text-sm text-brand-text-secondary">{{ $related->category }}</p>
                        </a>
                    @empty
                        <p class="text-brand-text-secondary">Belum ada rekomendasi.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
