<x-app-layout>
    <x-slot name="header"><h2 class="font-display text-2xl font-bold">Detail materi</h2></x-slot>
    <div class="py-10"><div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <div class="card-surface p-6">
            <p class="text-sm text-brand-text-secondary">{{ $material->language->name }} • {{ $material->level }}</p>
            <h3 class="font-display text-2xl font-bold mt-1">{{ $material->title }}</h3>
            <p class="mt-4 whitespace-pre-wrap">{{ $material->content }}</p>
            
            <div class="flex items-center gap-3 pt-6 mt-6 border-t border-brand-border">
                <a href="{{ route('admin.materials.index') }}" class="btn-secondary">
                    Kembali
                </a>
                <a href="{{ route('admin.materials.edit', $material) }}" class="btn-primary">
                    Ubah materi
                </a>
            </div>
        </div>
    </div></div>
</x-app-layout>
