<x-app-layout>
    <x-slot name="header"><h2 class="font-display text-2xl font-bold">Detail Konten AI</h2></x-slot>
    <div class="py-10"><div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
        <div class="card-surface p-6">
            <p class="text-sm text-brand-text-secondary">{{ $conversation->mode }} • {{ $conversation->created_at ? \Illuminate\Support\Carbon::parse($conversation->created_at)->diffForHumans() : '-' }}</p>
            <h3 class="font-semibold mt-2">Prompt</h3>
            <p class="mt-1 whitespace-pre-wrap">{{ $conversation->prompt }}</p>
        </div>
        <div class="card-surface p-6">
            <h3 class="font-semibold">Response</h3>
            <p class="mt-2 whitespace-pre-wrap">{{ $conversation->response }}</p>

            <div class="flex items-center gap-3 pt-6 mt-6 border-t border-brand-border">
                <a href="{{ route('admin.ai-contents.index') }}" class="inline-flex items-center px-4 py-2 rounded-xl border border-brand-border text-sm font-medium text-brand-text-secondary hover:bg-brand-bg transition duration-150 ease-in-out">
                    Back
                </a>
            </div>
        </div>
    </div></div>
</x-app-layout>
