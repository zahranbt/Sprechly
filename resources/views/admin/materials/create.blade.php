<x-app-layout>
    <x-slot name="header"><h2 class="font-display text-2xl font-bold">Tambah materi</h2></x-slot>
    <div class="py-10"><div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.materials.store') }}" class="card-surface p-6 space-y-3">@csrf
            <select name="language_id" class="w-full rounded-xl border-brand-border" required>@foreach($languages as $language)<option value="{{ $language->id }}">{{ $language->name }}</option>@endforeach</select>
            <input name="title" class="w-full rounded-xl border-brand-border" placeholder="Judul" required>
            <select name="category" class="w-full rounded-xl border-brand-border" required>@foreach(['Vocabulary','Grammar','Reading','Listening','Conversation','Pronunciation'] as $v)<option>{{ $v }}</option>@endforeach</select>
            <select name="level" class="w-full rounded-xl border-brand-border" required>@foreach(['Beginner','Intermediate','Advanced'] as $v)<option>{{ $v }}</option>@endforeach</select>
            <textarea name="content" rows="8" class="w-full rounded-xl border-brand-border" placeholder="Isi materi" required></textarea>
            <input name="sample_sentence" class="w-full rounded-xl border-brand-border" placeholder="Contoh kalimat">
            <input name="translation" class="w-full rounded-xl border-brand-border" placeholder="Terjemahan">
            <input name="audio_url" class="w-full rounded-xl border-brand-border" placeholder="Alamat audio (URL)">
            <div class="flex items-center gap-4 pt-2">
                <a href="{{ route('admin.materials.index') }}" class="btn-secondary">Kembali</a>
                <button class="btn-primary">Simpan</button>
                <label class="inline-flex items-center gap-2 text-sm font-medium text-brand-text cursor-pointer select-none">
                    <input type="checkbox" name="is_published" value="1" checked class="w-4 h-4 rounded border-brand-border text-navy focus:ring-navy/20 focus:ring-2">
                    <span>Terbitkan</span>
                </label>
            </div>
        </form>
    </div></div>
</x-app-layout>