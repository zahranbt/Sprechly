<x-app-layout>
    <x-slot name="header"><h2 class="font-display text-2xl font-bold">Ubah materi</h2></x-slot>
    <div class="py-10"><div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.materials.update', $material) }}" class="card-surface p-6 space-y-3">@csrf @method('PUT')
            <select name="language_id" class="w-full rounded-xl border-brand-border" required>@foreach($languages as $language)<option value="{{ $language->id }}" @selected($material->language_id === $language->id)>{{ $language->name }}</option>@endforeach</select>
            <input name="title" value="{{ $material->title }}" class="w-full rounded-xl border-brand-border" required>
            <select name="category" class="w-full rounded-xl border-brand-border" required>@foreach(['Vocabulary','Grammar','Reading','Listening','Conversation','Pronunciation'] as $v)<option @selected($material->category === $v)>{{ $v }}</option>@endforeach</select>
            <select name="level" class="w-full rounded-xl border-brand-border" required>@foreach(['Beginner','Intermediate','Advanced'] as $v)<option @selected($material->level === $v)>{{ $v }}</option>@endforeach</select>
            <textarea name="content" rows="8" class="w-full rounded-xl border-brand-border" required>{{ $material->content }}</textarea>
            <input name="sample_sentence" value="{{ $material->sample_sentence }}" class="w-full rounded-xl border-brand-border">
            <input name="translation" value="{{ $material->translation }}" class="w-full rounded-xl border-brand-border">
            <input name="audio_url" value="{{ $material->audio_url }}" class="w-full rounded-xl border-brand-border">
            <div class="flex items-center gap-4 pt-2">
                <a href="{{ route('admin.materials.index') }}" class="btn-secondary">Kembali</a>
                <button class="btn-primary">Simpan</button>
                <label class="inline-flex items-center gap-2 text-sm font-medium text-brand-text cursor-pointer select-none">
                    <input type="checkbox" name="is_published" value="1" @checked($material->is_published) class="w-4 h-4 rounded border-brand-border text-navy focus:ring-navy/20 focus:ring-2">
                    <span>Terbitkan</span>
                </label>
            </div>
        </form>
    </div></div>
</x-app-layout>