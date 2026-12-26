<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold text-brand-text leading-tight">
            {{ __('Learning Progress Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('status'))
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Ringkasan Statistik Utama -->
            <div class="grid grid-cols-2 xl:grid-cols-4 gap-3">
                <div class="card-surface p-4">
                    <p class="text-xs text-brand-text-secondary">Total XP</p>
                    <p class="mt-0.5 text-2xl font-display font-bold">{{ $stats['xp'] ?? 0 }}</p>
                </div>
                <div class="card-surface p-4">
                    <p class="text-xs text-brand-text-secondary">Level Anda</p>
                    <p class="mt-0.5 text-2xl font-display font-bold">{{ $stats['appLevel'] ?? 1 }}</p>
                </div>
                <div class="card-surface p-4">
                    <p class="text-xs text-brand-text-secondary">Daily Streak</p>
                    <p class="mt-0.5 text-2xl font-display font-bold">{{ $stats['streak'] ?? 0 }} hari</p>
                </div>
                <div class="card-surface p-4">
                    <p class="text-xs text-brand-text-secondary">Rata-Rata Nilai Quiz</p>
                    <p class="mt-0.5 text-2xl font-display font-bold">{{ $stats['averageScore'] ?? 0 }}%</p>
                </div>
            </div>

            <!-- Rekapitulasi Materials & Quizzes + Shortcut -->
            <div class="grid md:grid-cols-2 gap-4 mt-4">
                <!-- Rekapitulasi Materials -->
                <div class="card-surface p-4 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <h3 class="font-display text-xl font-bold flex items-center gap-2">
                                📚 Rekapitulasi Materi
                            </h3>
                            <span class="text-xs font-semibold px-2.5 py-1 bg-brand-primary/10 text-brand-primary rounded-full">
                                {{ $stats['completedMaterialsCount'] ?? 0 }} / {{ $stats['totalMaterialsCount'] ?? 0 }} Selesai
                            </span>
                        </div>
                        <p class="text-sm text-brand-text-secondary mt-2">
                            Pantau sejauh mana kamu telah membaca dan mempelajari materi pembelajaran bahasa.
                        </p>

                        <!-- Progress Bar Materials -->
                        <div class="mt-4">
                            @php
                                $matPercent = ($stats['totalMaterialsCount'] ?? 0) > 0
                                    ? round((($stats['completedMaterialsCount'] ?? 0) / $stats['totalMaterialsCount']) * 100)
                                    : 0;
                            @endphp
                            <div class="flex justify-between text-xs text-brand-text-secondary mb-1">
                                <span>Progres Materi</span>
                                <span>{{ $matPercent }}%</span>
                            </div>
                            <div class="w-full bg-brand-border/40 rounded-full h-2.5">
                                <div class="bg-[#1b3358] h-2.5 rounded-full" style="width: {{ $matPercent }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-brand-border flex items-center justify-between">
                        <span class="text-sm text-brand-text-secondary">Ingin lanjut belajar?</span>
                        <a href="{{ route('materials.index') }}" class="btn-primary text-sm inline-flex items-center gap-2">
                            Buka Materials
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Rekapitulasi Quizzes -->
                <div class="card-surface p-4 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <h3 class="font-display text-xl font-bold flex items-center gap-2">
                                📝 Rekapitulasi Quizzes
                            </h3>
                            <span class="text-xs font-semibold px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-full">
                                {{ $stats['completedQuizzesCount'] ?? 0 }} / {{ $stats['totalQuizzesCount'] ?? 0 }} Dikerjakan
                            </span>
                        </div>
                        <p class="text-sm text-brand-text-secondary mt-2">
                            Hasil evaluasi pemahaman materi dari quiz yang telah kamu selesaikan.
                        </p>

                        <!-- Progress Bar Quizzes -->
                        <div class="mt-4">
                            @php
                                $quizPercent = ($stats['totalQuizzesCount'] ?? 0) > 0
                                    ? round((($stats['completedQuizzesCount'] ?? 0) / $stats['totalQuizzesCount']) * 100)
                                    : 0;
                            @endphp
                            <div class="flex justify-between text-xs text-brand-text-secondary mb-1">
                                <span>Progres Quiz</span>
                                <span>{{ $quizPercent }}%</span>
                            </div>
                            <div class="w-full bg-brand-border/40 rounded-full h-2.5">
                                <div class="bg-[#1b3358] h-2.5 rounded-full" style="width: {{ $quizPercent }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-brand-border flex items-center justify-between">
                        <span class="text-sm text-brand-text-secondary">Uji kemampuanmu!</span>
                        <a href="{{ route('quizzes.index') }}" class="btn-primary text-sm inline-flex items-center gap-2">
                            Buka Quizzes
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Aktivitas Terakhir & Quick Access -->
            <div class="grid lg:grid-cols-3 gap-4 mt-4">
                <div class="lg:col-span-2 card-surface p-4">
                    <h3 class="font-display text-xl font-bold">Aktivitas Terakhir</h3>
                    <div class="mt-4 divide-y divide-brand-border">
                        @forelse($recentActivities as $activity)
                            <div class="py-3 flex items-center justify-between text-sm">
                                <span>{{ $activity->action }}</span>
                                <span class="text-brand-text-secondary">{{ $activity->created_at->diffForHumans() }}</span>
                            </div>
                        @empty
                            <p class="text-brand-text-secondary">Belum ada aktivitas.</p>
                        @endforelse
                    </div>
                </div>

                <div class="card-surface p-4">
                    <h3 class="font-display text-xl font-bold">Quick Access</h3>
                    <div class="mt-4 grid gap-3">
                        <a href="{{ route('leaderboard') }}" class="inline-flex justify-center rounded-xl border border-brand-border px-4 py-2 text-sm font-semibold hover:bg-brand-bg">
                            🏆 Lihat Leaderboard
                        </a>
                        <a href="{{ route('ai.index') }}" class="inline-flex justify-center rounded-xl border border-brand-border px-4 py-2 text-sm font-semibold hover:bg-brand-bg">
                            🤖 Buka AI Assistant
                        </a>
                    </div>

                    <form method="POST" action="{{ route('dashboard.preferences') }}" class="mt-6 space-y-3 border-t border-brand-border pt-4">
                        @csrf
                        <h4 class="font-semibold">Pengaturan Bahasa Dipelajari</h4>
                        <select name="language_id" class="w-full rounded-xl border-brand-border" required>
                            <option value="">Pilih bahasa target</option>
                            @foreach($languages as $language)
                                <option value="{{ $language->id }}" @if($preferredLanguage && $preferredLanguage->language_id === $language->id) selected @endif>{{ $language->name }}</option>
                            @endforeach
                        </select>
                        <select name="target_level" class="w-full rounded-xl border-brand-border" required>
                            @foreach(['Beginner','Intermediate','Advanced'] as $level)
                                <option value="{{ $level }}" @selected($user->proficiency_level === $level)>{{ $level }}</option>
                            @endforeach
                        </select>
                        <button class="btn-primary w-full text-sm">Simpan Preferensi</button>
                    </form>
                </div>
            </div>

            <!-- Daily & Weekly Challenge -->
            <div class="card-surface p-4 mt-4">
                <h3 class="font-display text-xl font-bold">Daily & Weekly Challenge</h3>
                <div class="grid md:grid-cols-2 gap-4 mt-4">
                    @forelse($activeChallenges as $challenge)
                        <div class="rounded-xl border border-brand-border p-4">
                            <p class="text-xs uppercase tracking-wide text-brand-text-secondary">{{ $challenge->challenge_type }}</p>
                            <p class="font-semibold mt-1">{{ $challenge->title }}</p>
                            <p class="text-sm text-brand-text-secondary mt-1">{{ $challenge->description }}</p>
                            <p class="text-sm mt-2">XP Reward: <strong>{{ $challenge->xp_reward }}</strong></p>
                        </div>
                    @empty
                        <p class="text-brand-text-secondary">Belum ada challenge aktif.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>