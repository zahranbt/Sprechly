<x-app-layout>
    <x-slot name="header"><h2 class="font-display text-2xl font-bold">Create Language</h2></x-slot>
    <div class="py-10"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.languages.store') }}" class="card-surface p-6 space-y-3">@csrf
            <input name="code" class="w-full rounded-xl border-brand-border" placeholder="Code (en, zh, ja)" required>
            <input name="name" class="w-full rounded-xl border-brand-border" placeholder="Name" required>
            <input name="native_name" class="w-full rounded-xl border-brand-border" placeholder="Native Name" required>
            <input name="flag_emoji" class="w-full rounded-xl border-brand-border" placeholder="Flag emoji">
            <div class="flex items-center gap-4 pt-2">
                <a href="{{ route('admin.languages.index') }}" class="inline-flex items-center px-4 py-2 rounded-xl border border-brand-border text-sm font-medium text-brand-text-secondary hover:bg-brand-bg transition duration-150 ease-in-out">Back</a>
                <button class="btn-primary">Save</button>
                <label class="inline-flex items-center gap-2 text-sm font-medium text-brand-text cursor-pointer select-none">
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded border-brand-border text-[#1b3358] focus:ring-[#1b3358]/20 focus:ring-2">
                    <span>Active</span>
                </label>
            </div>
        </form>
    </div></div>
</x-app-layout>
