@php $language = config("sprechly.languages.{$material->language->code}"); @endphp

<x-app-layout>
    <x-slot name="title">{{ $material->title }}</x-slot>

    <div class="mx-auto max-w-3xl px-4 pt-6 sm:px-6 sm:pt-10">
        <a href="{{ route('materials.index', ['language' => $material->language->code]) }}" class="inline-flex min-h-[44px] items-center gap-2 text-sm font-semibold text-slate-600 hover:text-navy">
            <x-icon name="arrow-left" class="h-4 w-4" /> Materi bahasa {{ $material->language->label }}
        </a>

        <article class="card-surface mt-2 overflow-hidden">
            <header class="flex items-end gap-4 bg-navy px-5 pt-6 sm:px-8 sm:pt-8">
                <div class="min-w-0 flex-1 pb-6 sm:pb-8">
                    <p class="text-sm font-medium text-white/75">{{ __($material->category) }}, level {{ config("sprechly.levels.{$material->level}") }}</p>
                    <h1 class="mt-1 text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl">{{ $material->title }}</h1>
                </div>
                @if ($language)
                    <x-character :code="$material->language->code" class="w-24 shrink-0 sm:w-36" />
                @endif
            </header>

            <div class="space-y-6 p-5 text-[1.0625rem] leading-relaxed sm:p-8">
                <div>{!! nl2br(e(str_replace('->', '→', $material->content))) !!}</div>

                @if ($material->sample_sentence)
                    <div class="rounded-2xl bg-navy-tint/50 p-5" x-data="speaker(@js($material->sample_sentence), @js($language['speech'] ?? ''))">
                        <h2 class="text-sm font-semibold text-slate-600">Contoh kalimat</h2>
                        <p class="mt-1 text-xl font-bold leading-snug text-navy" lang="{{ $material->language->code }}">{{ $material->sample_sentence }}</p>
                        @if ($material->translation)
                            <p class="mt-1.5">{{ $material->translation }}</p>
                        @endif
                        <button type="button" class="mt-2 inline-flex min-h-[44px] items-center gap-2 font-bold text-navy hover:underline" x-show="hasVoice" x-cloak @click="speak()">
                            <x-icon name="volume" /> Dengarkan
                        </button>
                    </div>
                @elseif ($material->translation)
                    <div class="rounded-2xl bg-navy-tint/50 p-5">
                        <h2 class="text-sm font-semibold text-slate-600">Terjemahan</h2>
                        <p class="mt-1">{{ $material->translation }}</p>
                    </div>
                @endif

                @if ($material->audio_url)
                    <audio controls class="w-full"><source src="{{ $material->audio_url }}"></audio>
                @endif

                <div class="flex flex-col gap-3 border-t border-slate-200 pt-6 sm:flex-row">
                    <a href="{{ route('quizzes.index', ['language' => $material->language->code, 'level' => $material->level]) }}" class="btn-primary">Kerjakan kuis</a>
                    <a href="{{ route('ai.index', ['bahasa' => $material->language->code]) }}" class="btn-secondary">Praktikkan di Chat AI</a>
                </div>
            </div>
        </article>

        <section class="mt-9">
            <h2 class="text-xl font-extrabold tracking-tight">Baca juga</h2>
            <ul class="mt-3 grid gap-3 sm:grid-cols-2">
                @forelse ($relatedMaterials as $related)
                    <li>
                        <a href="{{ route('materials.show', $related->slug) }}" class="card-surface flex h-full items-center justify-between gap-3 p-4">
                            <span>
                                <span class="block font-bold leading-snug text-slate-900">{{ $related->title }}</span>
                                <span class="text-sm text-slate-600">{{ __($related->category) }}</span>
                            </span>
                            <x-icon name="chevron-right" class="h-5 w-5 text-navy" />
                        </a>
                    </li>
                @empty
                    <li class="text-slate-600">Belum ada materi lain di level ini.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-app-layout>
