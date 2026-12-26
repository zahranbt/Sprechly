<x-app-layout>
    <x-slot name="header"><h2 class="font-display text-2xl font-bold">Material Details</h2></x-slot>
    <div class="py-10"><div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
        <div class="card-surface p-6">
            <p class="text-sm text-brand-text-secondary">{{ $material->language->name }} • {{ $material->level }}</p>
            <h3 class="font-display text-2xl font-bold mt-1">{{ $material->title }}</h3>
            <p class="mt-4 whitespace-pre-wrap">{{ $material->content }}</p>
            
            <div class="flex items-center gap-3 pt-6 mt-6 border-t border-brand-border">
                <a href="{{ route('admin.materials.index') }}" class="inline-flex items-center px-4 py-2 rounded-xl border border-brand-border text-sm font-medium text-brand-text-secondary hover:bg-brand-bg transition duration-150 ease-in-out">
                    Back
                </a>
                <a href="{{ route('admin.materials.edit', $material) }}" class="btn-primary text-sm">
                    Edit Material
                </a>
            </div>
        </div>
    </div></div>
</x-app-layout>
