<x-app-layout>
    <x-slot name="header"><h2 class="font-display text-2xl font-bold">Materi</h2></x-slot>
    <div class="py-10"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-4"><a href="{{ route('admin.materials.create') }}" class="btn-primary">Tambah materi</a></div>
        <div class="card-surface overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-brand-bg"><tr><th class="p-3 text-left">Judul</th><th class="p-3">Bahasa</th><th class="p-3">Level</th><th class="p-3">Aksi</th></tr></thead>
                <tbody>
                    @foreach($materials as $material)
                        <tr class="border-t border-brand-border">
                            <td class="p-3">{{ $material->title }}</td><td class="p-3 text-center">{{ $material->language->name }}</td><td class="p-3 text-center">{{ $material->level }}</td>
                            <td class="p-3 text-center flex gap-2 justify-center">
                                <a href="{{ route('admin.materials.show', $material) }}" class="text-brand-primary">Lihat</a>
                                <a href="{{ route('admin.materials.edit', $material) }}" class="text-navy">Ubah</a>
                                <form method="POST" action="{{ route('admin.materials.destroy', $material) }}">@csrf @method('DELETE')<button class="text-danger">Hapus</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $materials->links() }}</div>
    </div></div>
</x-app-layout>
