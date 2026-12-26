<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold">Dashboard</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid md:grid-cols-3 xl:grid-cols-5 gap-4">
                <div class="card-surface p-4"><p class="text-sm text-brand-text-secondary">Users</p><p class="text-2xl font-bold">{{ $stats['users'] }}</p></div>
                <div class="card-surface p-4"><p class="text-sm text-brand-text-secondary">Materials</p><p class="text-2xl font-bold">{{ $stats['materials'] }}</p></div>
                <div class="card-surface p-4"><p class="text-sm text-brand-text-secondary">Quizzes</p><p class="text-2xl font-bold">{{ $stats['quizzes'] }}</p></div>
                <div class="card-surface p-4"><p class="text-sm text-brand-text-secondary">Attempts</p><p class="text-2xl font-bold">{{ $stats['attempts'] }}</p></div>
                <div class="card-surface p-4"><p class="text-sm text-brand-text-secondary">Avg Score</p><p class="text-2xl font-bold">{{ $stats['avgScore'] }}%</p></div>
            </div>

            <div class="card-surface p-5">
                <h3 class="font-display text-xl font-bold">Recent User Progress</h3>
                <div class="mt-3 space-y-2">
                    @forelse($recentProgress as $progress)
                        <div class="flex justify-between items-center text-sm border-b border-brand-border pb-2">
                            <div>
                                <p class="font-medium">{{ $progress->user->name }}</p>
                                <p class="text-brand-text-secondary text-xs">{{ $progress->learningMaterial->title ?? 'Unknown Material' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium">{{ $progress->progress_percent }}%</p>
                                <p class="text-brand-text-secondary text-xs">{{ $progress->status }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-brand-text-secondary">Belum ada progress user.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
