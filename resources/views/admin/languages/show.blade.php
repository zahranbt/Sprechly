<x-app-layout>
    <x-slot name="header"><h2 class="font-display text-2xl font-bold">Language Details</h2></x-slot>
    <div class="py-10"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="card-surface p-6 space-y-4">
            <div class="space-y-2">
                <p><strong>Code:</strong> {{ $language->code }}</p>
                <p><strong>Name:</strong> {{ $language->name }}</p>
                <p><strong>Native Name:</strong> {{ $language->native_name }}</p>
                <p><strong>Flag Emoji:</strong> {{ $language->flag_emoji }}</p>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-brand-border">
                <a href="{{ route('admin.languages.index') }}" class="inline-flex items-center px-4 py-2 rounded-xl border border-brand-border text-sm font-medium text-brand-text-secondary hover:bg-brand-bg transition duration-150 ease-in-out">
                    Back
                </a>
                <a href="{{ route('admin.languages.edit', $language) }}" class="btn-primary text-sm">
                    Edit Language
                </a>
            </div>
        </div>
    </div></div>
</x-app-layout>
