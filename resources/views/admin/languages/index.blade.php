<x-app-layout>
    <x-slot name="header"><h2 class="font-display text-2xl font-bold">Languages</h2></x-slot>
    <div class="py-10"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-4"><a href="{{ route('admin.languages.create') }}" class="btn-primary">Create Language</a></div>
        <div class="card-surface overflow-x-auto">
            <table class="w-full text-sm"><thead class="bg-brand-bg"><tr><th class="p-3 text-left">Code</th><th class="p-3">Name</th><th class="p-3">Native</th><th class="p-3">Actions</th></tr></thead><tbody>
                @foreach($languages as $language)
                    <tr class="border-t border-brand-border"><td class="p-3">{{ $language->code }}</td><td class="p-3 text-center">{{ $language->name }}</td><td class="p-3 text-center">{{ $language->native_name }}</td><td class="p-3 text-center flex justify-center gap-2"><a href="{{ route('admin.languages.show', $language) }}" class="text-brand-primary">View</a><a href="{{ route('admin.languages.edit', $language) }}" class="text-sky-600">Edit</a><form method="POST" action="{{ route('admin.languages.destroy', $language) }}">@csrf @method('DELETE')<button class="text-rose-600">Delete</button></form></td></tr>
                @endforeach
            </tbody></table>
        </div>
        <div class="mt-4">{{ $languages->links() }}</div>
    </div></div>
</x-app-layout>
