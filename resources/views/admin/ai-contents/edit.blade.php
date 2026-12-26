<x-app-layout>
    <x-slot name="header"><h2 class="font-display text-2xl font-bold">Ubah konten AI</h2></x-slot>
    <div class="py-10"><div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.ai-contents.update', $conversation) }}" class="card-surface p-6 space-y-3">@csrf @method('PUT')
            <p class="text-sm text-brand-text-secondary">Prompt</p>
            <p class="rounded-xl bg-brand-bg p-3">{{ $conversation->prompt }}</p>
            <textarea name="response" rows="9" class="w-full rounded-xl border-brand-border" required>{{ $conversation->response }}</textarea>
            <button class="btn-primary">Simpan</button>
        </form>
    </div></div>
</x-app-layout>
