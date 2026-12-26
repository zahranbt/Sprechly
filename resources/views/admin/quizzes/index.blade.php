<x-app-layout>
    <x-slot name="header"><h2 class="font-display text-2xl font-bold">Kuis</h2></x-slot>
    <div class="py-10"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-4"><a href="{{ route('admin.quizzes.create') }}" class="btn-primary">Tambah kuis</a></div>
        <div class="card-surface overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-brand-bg"><tr><th class="p-3 text-left">Judul</th><th class="p-3">Bahasa</th><th class="p-3">Level</th><th class="p-3">Aksi</th></tr></thead>
                <tbody>
                    @foreach($quizzes as $quiz)
                        <tr class="border-t border-brand-border">
                            <td class="p-3">{{ $quiz->title }}</td><td class="p-3 text-center">{{ $quiz->language->name }}</td><td class="p-3 text-center">{{ $quiz->level }}</td>
                            <td class="p-3 text-center flex gap-2 justify-center"><a href="{{ route('admin.quizzes.show', $quiz) }}" class="text-brand-primary">Lihat</a><a href="{{ route('admin.quizzes.edit', $quiz) }}" class="text-navy">Ubah</a><form method="POST" action="{{ route('admin.quizzes.destroy', $quiz) }}">@csrf @method('DELETE')<button class="text-danger">Hapus</button></form></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $quizzes->links() }}</div>
    </div></div>
</x-app-layout>
