<x-app-layout>
    <x-slot name="header"><h2 class="font-display text-2xl font-bold">Ubah bahasa</h2></x-slot>
    <div class="py-10"><div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.languages.update', $language) }}" class="card-surface p-6 space-y-3">@csrf @method('PUT')
            <input name="code" value="{{ $language->code }}" class="w-full rounded-xl border-brand-border" required>
            <input name="name" value="{{ $language->name }}" class="w-full rounded-xl border-brand-border" required>
            <input name="native_name" value="{{ $language->native_name }}" class="w-full rounded-xl border-brand-border" required>
            <input name="flag_emoji" value="{{ $language->flag_emoji }}" class="w-full rounded-xl border-brand-border">
            <div class="flex items-center gap-4 pt-2">
                <a href="{{ route('admin.languages.index') }}" class="btn-secondary">Kembali</a>
                <button class="btn-primary">Simpan</button>
                <label class="inline-flex items-center gap-2 text-sm font-medium text-brand-text cursor-pointer select-none">
                    <input type="checkbox" name="is_active" value="1" @checked($language->is_active) class="w-4 h-4 rounded border-brand-border text-navy focus:ring-navy/20 focus:ring-2">
                    <span>Aktif</span>
                </label>
            </div>
        </form>
    </div></div>
</x-app-layout>
