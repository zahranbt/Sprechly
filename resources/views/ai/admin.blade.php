<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold flex items-center gap-2">
            <svg class="w-5 h-5 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
            </svg>
            User Progress Dashboard
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            {{-- Admin Stats --}}
            <div class="grid md:grid-cols-4 gap-4">
                <div class="card-surface p-5">
                    <p class="text-sm text-brand-text-secondary">Total Users</p>
                    <p class="mt-1 text-3xl font-display font-bold">{{ $stats['total_users'] }}</p>
                </div>
                <div class="card-surface p-5">
                    <p class="text-sm text-brand-text-secondary">Active Users (7d)</p>
                    <p class="mt-1 text-3xl font-display font-bold">{{ $stats['active_users'] }}</p>
                </div>
                <div class="card-surface p-5">
                    <p class="text-sm text-brand-text-secondary">Total Progress</p>
                    <p class="mt-1 text-3xl font-display font-bold">{{ $stats['total_progress'] }}</p>
                </div>
                <div class="card-surface p-5">
                    <p class="text-sm text-brand-text-secondary">Completed Modules</p>
                    <p class="mt-1 text-3xl font-display font-bold">{{ $stats['completed_modules'] }}</p>
                </div>
            </div>

            <div class="grid lg:grid-cols-2 gap-6">
                {{-- Material Management Quick Access --}}
                <div class="card-surface p-6">
                    <h3 class="font-display text-xl font-bold mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        Manajemen Materi
                    </h3>
                    <div class="grid gap-3">
                        <a href="{{ route('admin.materials.index') }}" class="btn-primary text-sm flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Tambah Materi Baru
                        </a>
                        <a href="{{ route('admin.materials.index') }}" class="btn-secondary text-sm flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            Lihat Semua Materi
                        </a>
                        <a href="{{ route('admin.quizzes.index') }}" class="inline-flex justify-center rounded-xl border border-brand-border px-4 py-2 text-sm font-semibold hover:bg-brand-bg flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            Manajemen Quiz
                        </a>
                    </div>
                </div>

                {{-- Content Statistics per Language --}}
                <div class="card-surface p-6">
                    <h3 class="font-display text-xl font-bold mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
                        </svg>
                        Statistik Konten per Bahasa
                    </h3>
                    <div class="space-y-3">
                        @foreach($languages as $language)
                            <div class="flex items-center justify-between p-3 rounded-lg border border-brand-border">
                                <div class="flex items-center gap-2">
                                    <span class="text-2xl">{{ $language->flag_emoji }}</span>
                                    <span class="font-medium">{{ $language->name }}</span>
                                </div>
                                <div class="text-sm text-brand-text-secondary">
                                    <a href="{{ route('admin.materials.index', ['language' => $language->code]) }}" class="hover:text-brand-primary">
                                        Manage
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- User Progress Table --}}
            <div class="card-surface p-6">
                <h3 class="font-display text-xl font-bold mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Progress User (Non-Admin)
                </h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-brand-border">
                        <thead class="bg-brand-bg/50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-brand-text-secondary uppercase tracking-wider">User</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-brand-text-secondary uppercase tracking-wider">Bahasa</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-brand-text-secondary uppercase tracking-wider">Materi</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-brand-text-secondary uppercase tracking-wider">Progress</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-brand-text-secondary uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-brand-text-secondary uppercase tracking-wider">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-border">
                            @forelse($userProgress as $progress)
                                <tr class="hover:bg-brand-bg/50">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center">
                                            <div class="h-8 w-8 rounded-full bg-brand-primary text-white flex items-center justify-center font-bold text-sm">
                                                {{ strtoupper(substr($progress->user->name, 0, 1)) }}
                                            </div>
                                            <div class="ml-3">
                                                <p class="text-sm font-medium text-brand-text">{{ $progress->user->name }}</p>
                                                <p class="text-xs text-brand-text-secondary">{{ $progress->user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-brand-text">
                                        {{ $progress->language->name ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-brand-text">
                                        {{ $progress->learningMaterial->title ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-brand-text">
                                        <div class="flex items-center">
                                            <div class="w-24 bg-brand-bg rounded-full h-2 mr-2">
                                                <div class="bg-brand-primary h-2 rounded-full" style="width: {{ $progress->progress_percent }}%"></div>
                                            </div>
                                            <span class="text-xs">{{ $progress->progress_percent }}%</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($progress->status === 'Completed')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-700">
                                                Completed
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-700">
                                                In Progress
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-brand-text-secondary">
                                        {{ $progress->updated_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-brand-text-secondary">
                                        Belum ada progress user.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>