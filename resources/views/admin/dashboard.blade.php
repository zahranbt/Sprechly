<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold">Beranda admin</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="grid md:grid-cols-3 xl:grid-cols-5 gap-4">
                <div class="card-surface p-4"><p class="text-sm text-brand-text-secondary">Pengguna</p><p class="text-2xl font-bold">{{ $stats['users'] }}</p></div>
                <div class="card-surface p-4"><p class="text-sm text-brand-text-secondary">Materi</p><p class="text-2xl font-bold">{{ $stats['materials'] }}</p></div>
                <div class="card-surface p-4"><p class="text-sm text-brand-text-secondary">Kuis</p><p class="text-2xl font-bold">{{ $stats['quizzes'] }}</p></div>
                <div class="card-surface p-4"><p class="text-sm text-brand-text-secondary">Kuis dikerjakan</p><p class="text-2xl font-bold">{{ $stats['attempts'] }}</p></div>
                <div class="card-surface p-4"><p class="text-sm text-brand-text-secondary">Rata-rata nilai</p><p class="text-2xl font-bold">{{ $stats['avgScore'] }}%</p></div>
            </div>

            <div class="card-surface p-5">
                <h3 class="font-display text-xl font-bold">Progres terbaru</h3>
                <div class="mt-3 space-y-2">
                    @forelse($recentProgress as $progress)
                        <div class="flex justify-between items-center text-sm border-b border-brand-border pb-2">
                            <div>
                                <p class="font-medium">{{ $progress->user->name }}</p>
                                <p class="text-brand-text-secondary text-xs">{{ $progress->learningMaterial->title ?? $progress->quiz->title ?? 'Sudah dihapus' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium">{{ $progress->progress_percent }}%</p>
                                <p class="text-brand-text-secondary text-xs">{{ $progress->status === 'Completed' ? 'Selesai' : 'Belum selesai' }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-brand-text-secondary">Belum ada progres.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
