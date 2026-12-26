<x-app-layout>
    <x-slot name="header"><h2 class="font-display text-2xl font-bold">Detail bahasa</h2></x-slot>
    <div class="py-10"><div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="card-surface p-6 space-y-4">
            <div class="space-y-2">
                <p><strong>Kode:</strong> {{ $language->code }}</p>
                <p><strong>Nama:</strong> {{ $language->name }}</p>
                <p><strong>Nama asli:</strong> {{ $language->native_name }}</p>
                <p><strong>Emoji bendera:</strong> {{ $language->flag_emoji }}</p>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-brand-border">
                <a href="{{ route('admin.languages.index') }}" class="btn-secondary">
                    Kembali
                </a>
                <a href="{{ route('admin.languages.edit', $language) }}" class="btn-primary">
                    Ubah bahasa
                </a>
            </div>
        </div>
    </div></div>
</x-app-layout>
