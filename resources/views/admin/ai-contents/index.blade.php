<x-app-layout>
    <x-slot name="header"><h2 class="font-display text-2xl font-bold">Kelola Konten AI</h2></x-slot>
    <div class="py-10"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="card-surface overflow-x-auto">
            <table class="w-full text-sm"><thead class="bg-brand-bg"><tr><th class="p-3 text-left">User</th><th class="p-3">Mode</th><th class="p-3">Prompt</th><th class="p-3">Aksi</th></tr></thead><tbody>
                @foreach($conversations as $conversation)
                    <tr class="border-t border-brand-border"><td class="p-3">{{ $conversation->user->name }}</td><td class="p-3 text-center">{{ $conversation->mode }}</td><td class="p-3">{{ \Illuminate\Support\Str::limit($conversation->prompt, 80) }}</td><td class="p-3 text-center flex gap-2 justify-center"><a href="{{ route('admin.ai-contents.show', $conversation) }}" class="text-brand-primary">Detail</a><a href="{{ route('admin.ai-contents.edit', $conversation) }}" class="text-sky-600">Edit</a><form method="POST" action="{{ route('admin.ai-contents.destroy', $conversation) }}">@csrf @method('DELETE')<button class="text-rose-600">Hapus</button></form></td></tr>
                @endforeach
            </tbody></table>
        </div>
        <div class="mt-4">{{ $conversations->links() }}</div>
    </div></div>
</x-app-layout>
