@php
    $language = $preference?->language;
    $guide = $language ? config("sprechly.languages.{$language->code}") : null;
    $firstName = Str::before(trim($user->name), ' ');

    $streak = $stats['streak'];
    $studiedToday = $streak > 0 && Illuminate\Support\Carbon::parse($user->last_activity_at)->isToday();
    $bonusDays = $streakBonus ? max(1, $streakBonus->criteria['streak_days'] - $streak) : 0;

    $xpInLevel = $stats['xp'] % 250; // setiap level butuh 250 XP
@endphp

<x-app-layout>
    <x-slot name="title">Beranda</x-slot>

    {{-- ========== Sapaan dan pertanyaan hari ini ========== --}}
    <section class="bg-navy pb-24 pt-6 text-white sm:pt-10">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">Halo, {{ $firstName }}!</h1>

            @if (session('status'))
                <p class="mt-4 w-fit rounded-full bg-white/10 px-5 py-2.5 text-sm font-semibold" role="status">{{ session('status') }}</p>
            @endif

            @if ($guide)
                <div class="mt-5 flex items-end gap-3 sm:gap-6">
                    <x-character :code="$language->code" class="-mb-16 w-[104px] shrink-0 sm:-mb-24 sm:w-[220px]" />

                    <div class="speech-bubble mb-2 min-w-0 flex-1 sm:mb-8 sm:max-w-2xl">
                        <p class="text-sm font-medium text-slate-600">{{ $guide['character'] }} bertanya</p>
                        <p class="mt-1 text-xl font-extrabold leading-snug text-navy sm:text-3xl" lang="{{ $language->code }}">{{ $guide['mood'][0] }}</p>
                        @if ($guide['mood'][1])
                            <p class="mt-1 text-sm text-slate-600">{{ $guide['mood'][1] }}</p>
                        @endif
                        <p class="mt-1">{{ $guide['mood'][2] }}</p>

                        <form action="{{ route('ai.index') }}" class="mt-4 flex flex-col gap-2 sm:flex-row">
                            <input type="hidden" name="bahasa" value="{{ $language->code }}">
                            <label for="pesan" class="sr-only">Jawabanmu</label>
                            <input id="pesan" name="pesan" class="input-pill sm:flex-1" placeholder="Tulis jawabanmu di sini" maxlength="500" autocomplete="off">
                            <button class="btn-primary shrink-0">Jawab di chat</button>
                        </form>
                    </div>
                </div>
            @else
                <p class="mt-2 text-lg text-white/80">Pilih dulu bahasa yang mau kamu pelajari.</p>
                <div class="mt-6 grid items-end gap-10 lg:grid-cols-[576px_1fr]" x-data="{ code: '{{ $languages->first()?->code }}' }" @change="code = $event.target.dataset.code ?? code">
                    <div class="rounded-3xl bg-white p-5 text-slate-700 sm:p-7">
                        <x-language-form :languages="$languages" />
                    </div>

                    {{-- Karakter di kanan ikut berganti dengan bahasa yang dipilih --}}
                    @foreach ($languages as $language)
                        <div class="hidden" :class="code === '{{ $language->code }}' && 'items-end gap-6 lg:flex'" aria-hidden="true">
                            <x-character :code="$language->code" class="-mb-24 w-[250px] shrink-0" />
                            <div class="speech-bubble mb-36">
                                <p class="text-2xl font-extrabold leading-tight text-navy">{{ config("sprechly.languages.{$language->code}.greeting") }}</p>
                                <p class="mt-1">Aku {{ config("sprechly.languages.{$language->code}.character") }}, tutormu.</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <div @class(['relative mx-auto max-w-6xl space-y-5 px-4 sm:px-6', '-mt-14' => $guide, '-mt-10' => ! $guide])>
        <div class="grid gap-5 lg:grid-cols-[1.35fr_1fr]">
            {{-- ========== Streak ========== --}}
            <section class="card-surface flex flex-col p-5 sm:p-7">
                <div class="flex items-start gap-4">
                    <span @class(['flex h-16 w-16 shrink-0 items-center justify-center rounded-full', 'bg-gold text-navy' => $streak > 0, 'bg-slate-100 text-slate-500' => $streak === 0])>
                        <x-icon name="flame" class="h-9 w-9" />
                    </span>
                    <div>
                        <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Streak {{ $streak }} hari</h2>
                        <p class="mt-0.5 text-slate-600">
                            @if ($streak === 0)
                                Baca satu materi atau kerjakan satu kuis untuk memulai.
                            @elseif ($studiedToday)
                                Hari ini sudah belajar. Kembali lagi besok, ya.
                            @else
                                Belajar hari ini supaya streak-mu tidak putus.
                            @endif
                        </p>
                    </div>
                </div>

                <x-streak-week :user="$user" class="my-auto py-6" />

                @if ($streakBonus)
                    <p class="rounded-2xl bg-gold-tint px-4 py-3 text-sm font-semibold text-navy">
                        {{ $bonusDays }} hari lagi menuju streak {{ $streakBonus->criteria['streak_days'] }} hari, bonusnya {{ $streakBonus->xp_reward }} XP.
                    </p>
                @endif
            </section>

            {{-- ========== Level dan progres ========== --}}
            <section class="card-surface p-5 sm:p-7">
                <div class="flex items-baseline justify-between gap-3">
                    <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Level {{ $stats['appLevel'] }}</h2>
                    <p class="text-sm font-semibold text-slate-600">{{ number_format($stats['xp'], 0, ',', '.') }} XP</p>
                </div>
                <x-progress-bar class="mt-3" :value="$xpInLevel" :max="250" label="XP menuju level berikutnya" />
                <p class="mt-2 text-sm text-slate-600">{{ 250 - $xpInLevel }} XP lagi ke level {{ $stats['appLevel'] + 1 }}</p>

                <dl class="mt-6 space-y-3 border-t border-slate-200 pt-5">
                    @foreach ([
                        'Materi dibaca' => $stats['completedMaterialsCount'].' dari '.$stats['totalMaterialsCount'],
                        'Kuis dikerjakan' => $stats['completedQuizzesCount'].' dari '.$stats['totalQuizzesCount'],
                        'Rata-rata nilai kuis' => $stats['completedQuizzesCount'] ? $stats['averageScore'] : 'Belum ada',
                    ] as $label => $value)
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-600">{{ $label }}</dt>
                            <dd class="font-bold text-slate-900">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>

                <a href="{{ route('leaderboard') }}" class="text-link mt-5 inline-flex min-h-[44px] items-center">Lihat peringkat</a>
            </section>
        </div>

        {{-- ========== Langkah berikutnya ========== --}}
        @if ($guide)
            <section class="pt-4">
                <h2 class="text-2xl font-extrabold tracking-tight">Lanjut belajar bahasa {{ $guide['name'] }}</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    @if ($nextMaterial)
                        <a href="{{ route('materials.show', $nextMaterial->slug) }}" class="flex items-center gap-4 rounded-3xl bg-navy p-5 text-white transition-colors hover:bg-navy-dark sm:p-6">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-gold text-navy"><x-icon name="book" class="h-7 w-7" /></span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-sm text-white/75">Materi berikutnya</span>
                                <span class="block text-lg font-bold leading-snug">{{ $nextMaterial->title }}</span>
                                <span class="mt-0.5 block text-sm text-white/75">{{ __($nextMaterial->category) }}, 5 XP</span>
                            </span>
                            <x-icon name="chevron-right" class="h-6 w-6" />
                        </a>
                    @else
                        <p class="card-surface flex items-center p-6">Semua materi level {{ config("sprechly.levels.{$preference->target_level}") }} sudah kamu baca. Saatnya naik level di bagian bawah.</p>
                    @endif

                    @if ($nextQuiz)
                        <a href="{{ route('quizzes.show', $nextQuiz) }}" class="card-surface flex items-center gap-4 p-5 sm:p-6">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-navy-tint text-navy"><x-icon name="quiz" class="h-7 w-7" /></span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-sm text-slate-600">Kuis berikutnya</span>
                                <span class="block text-lg font-bold leading-snug text-slate-900">{{ $nextQuiz->display_title }}</span>
                                <span class="mt-0.5 block text-sm text-slate-600">{{ $nextQuiz->questions_count }} soal, 10 XP per jawaban benar</span>
                            </span>
                            <x-icon name="chevron-right" class="h-6 w-6 text-navy" />
                        </a>
                    @else
                        <p class="card-surface flex items-center p-6">Semua kuis level ini sudah kamu kerjakan. Ulangi yang nilainya masih rendah.</p>
                    @endif
                </div>
            </section>
        @endif

        <div class="grid items-start gap-5 pt-4 lg:grid-cols-2">
            {{-- ========== Tantangan dan aktivitas ========== --}}
            <section class="card-surface p-5 sm:p-7">
                @if ($guide && $activeChallenges->isNotEmpty())
                    <h2 class="text-xl font-extrabold tracking-tight">Tantangan</h2>
                    <ul class="mb-7 mt-3 space-y-3">
                        @foreach ($activeChallenges as $challenge)
                            <li class="flex gap-3">
                                <span class="mt-0.5 w-24 shrink-0 text-sm font-bold text-navy">{{ $challenge->challenge_type === 'Weekly' ? 'Minggu ini' : 'Hari ini' }}</span>
                                <span>{{ str_replace($language->name, $language->label, $challenge->description) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <h2 class="text-xl font-extrabold tracking-tight">Aktivitas terakhir</h2>
                <ul class="mt-2 divide-y divide-slate-200">
                    @forelse ($recentActivities as $activity)
                        <li class="flex items-baseline justify-between gap-4 py-3">
                            <span>
                                {{ __($activity->action) }}@isset($activity->metadata['score']), nilai {{ $activity->metadata['score'] }}@endisset
                                @isset($activity->metadata['achievement_name'])<strong class="text-slate-900">{{ $activity->metadata['achievement_name'] }}</strong>@endisset
                            </span>
                            <time class="shrink-0 text-sm text-slate-500">{{ $activity->created_at->diffForHumans() }}</time>
                        </li>
                    @empty
                        <li class="py-3 text-slate-600">Belum ada. Aktivitasmu muncul di sini setelah membaca materi pertama.</li>
                    @endforelse
                </ul>
            </section>

            {{-- ========== Ganti bahasa ========== --}}
            @if ($guide)
                <section class="card-surface p-5 sm:p-7">
                    <h2 class="text-xl font-extrabold tracking-tight">Bahasa yang kamu pelajari</h2>
                    <x-language-form :languages="$languages" :preference="$preference" class="mt-4" />
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
