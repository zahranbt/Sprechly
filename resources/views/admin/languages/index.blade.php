<x-app-layout>
    <x-slot name="header"><h2 class="font-display text-2xl font-bold">Bahasa</h2></x-slot>
    <div class="py-10"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-4"><a href="{{ route('admin.languages.create') }}" class="btn-primary">Tambah bahasa</a></div>
        <div class="card-surface overflow-x-auto">
            <table class="w-full text-sm"><thead class="bg-brand-bg"><tr><th class="p-3 text-left">Kode</th><th class="p-3">Nama</th><th class="p-3">Nama asli</th><th class="p-3">Aksi</th></tr></thead><tbody>
                @foreach($languages as $language)
                    <tr class="border-t border-brand-border"><td class="p-3">{{ $language->code }}</td><td class="p-3 text-center">{{ $language->name }}</td><td class="p-3 text-center">{{ $language->native_name }}</td><td class="p-3 text-center flex justify-center gap-2"><a href="{{ route('admin.languages.show', $language) }}" class="text-brand-primary">Lihat</a><a href="{{ route('admin.languages.edit', $language) }}" class="text-navy">Ubah</a><form method="POST" action="{{ route('admin.languages.destroy', $language) }}">@csrf @method('DELETE')<button class="text-danger">Hapus</button></form></td></tr>
                @endforeach
            </tbody></table>
        </div>
        <div class="mt-4">{{ $languages->links() }}</div>
    </div></div>
</x-app-layout>
