<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold">Users Management</h2>
    </x-slot>

    <div class="py-10" x-data="{
        deleteModalOpen: false,
        cannotDeleteModalOpen: false,
        targetUserName: '',
        targetUserEmail: '',
        deleteActionUrl: '',
        totalAdmins: {{ $totalAdmins ?? 1 }},

        promptDelete(userId, userName, userEmail, isAdmin) {
            this.targetUserName = userName;
            this.targetUserEmail = userEmail;
            this.deleteActionUrl = '{{ url('admin/users') }}/' + userId;

            if (isAdmin && this.totalAdmins <= 1) {
                this.cannotDeleteModalOpen = true;
            } else {
                this.deleteModalOpen = true;
            }
        }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            {{-- Status Alert --}}
            @if (session('status'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Actions Row --}}
            <div class="flex justify-between items-center">
                <a href="{{ route('admin.users.create') }}" class="btn-primary">
                    Create User
                </a>
            </div>

            {{-- Users Table --}}
            <div class="card-surface overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-brand-bg">
                        <tr>
                            <th class="p-3 text-left">Name</th>
                            <th class="p-3 text-left">Email</th>
                            <th class="p-3 text-center">Role</th>
                            <th class="p-3 text-center">Level</th>
                            <th class="p-3 text-center">Status</th>
                            <th class="p-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr class="border-t border-brand-border hover:bg-slate-50/50 transition">
                                <td class="p-3 font-medium">{{ $user->name }}</td>
                                <td class="p-3 text-brand-text-secondary">{{ $user->email }}</td>
                                <td class="p-3 text-center">
                                    @if($user->isAdmin())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#1b3358]/10 text-[#1b3358]">
                                            Admin
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                            User
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3 text-center">{{ $user->proficiency_level ?? 'Beginner' }}</td>
                                <td class="p-3 text-center">
                                    @if($user->is_active ?? true)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-800">
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3 text-center flex gap-3 justify-center items-center">
                                    <a href="{{ route('admin.users.show', $user) }}" class="text-brand-primary font-medium hover:underline">View</a>
                                    <a href="{{ route('admin.users.edit', $user) }}" class="text-sky-600 font-medium hover:underline">Edit</a>
                                    <button type="button" 
                                            @click="promptDelete({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ addslashes($user->email) }}', {{ $user->isAdmin() ? 'true' : 'false' }})"
                                            class="text-rose-600 font-medium hover:underline cursor-pointer">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-brand-text-secondary">Tidak ada data user.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $users->links() }}</div>
        </div>

        {{-- Modal Popup Konfirmasi Hapus (Template x-if avoids any flashing on navigation/load) --}}
        <template x-if="deleteModalOpen">
            <div x-cloak
                 class="fixed inset-0 z-50 overflow-y-auto" 
                 aria-labelledby="modal-title" 
                 role="dialog" 
                 aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div @click="deleteModalOpen = false"
                         class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" 
                         aria-hidden="true"></div>

                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                    <div class="inline-block align-bottom bg-white rounded-2xl p-6 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-brand-border relative z-10">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-xl bg-rose-100 text-rose-600 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg font-bold font-display text-slate-900" id="modal-title">
                                    Konfirmasi Hapus User
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-slate-600">
                                        Apakah Anda yakin ingin menghapus user <strong class="text-slate-900" x-text="targetUserName"></strong> (<span x-text="targetUserEmail"></span>)?
                                    </p>
                                    <p class="text-xs text-rose-600 mt-2">
                                        Tindakan ini permanen dan tidak dapat dibatalkan.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 sm:flex sm:flex-row-reverse gap-3">
                            <form :action="deleteActionUrl" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="w-full sm:w-auto inline-flex justify-center items-center rounded-xl px-5 py-2.5 text-sm font-semibold text-white transition bg-[#1b3358] hover:bg-[#12223c]">
                                    Hapus User
                                </button>
                            </form>
                            <button type="button" 
                                    @click="deleteModalOpen = false"
                                    class="mt-3 sm:mt-0 w-full sm:w-auto inline-flex justify-center items-center rounded-xl px-4 py-2.5 border border-brand-border text-sm font-medium text-brand-text-secondary hover:bg-brand-bg transition">
                                Batal
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        {{-- Modal Popup Notifikasi Admin Satu-satunya Tidak Dapat Dihapus --}}
        <template x-if="cannotDeleteModalOpen">
            <div x-cloak
                 class="fixed inset-0 z-50 overflow-y-auto" 
                 role="dialog" 
                 aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div @click="cannotDeleteModalOpen = false"
                         class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" 
                         aria-hidden="true"></div>

                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                    <div class="inline-block align-bottom bg-white rounded-2xl p-6 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-brand-border relative z-10">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-xl bg-amber-100 text-amber-600 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg font-bold font-display text-slate-900">
                                    Tidak Dapat Dihapus
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-slate-600">
                                        User <strong class="text-slate-900" x-text="targetUserName"></strong> tidak dapat dihapus karena merupakan <strong>satu-satunya akun Admin</strong> di dalam sistem.
                                    </p>
                                    <p class="text-xs text-amber-700 bg-amber-50 p-2.5 rounded-lg border border-amber-200 mt-3">
                                        Sistem membutuhkan setidaknya 1 akun Admin aktif. Tambahkan akun Admin baru terlebih dahulu jika ingin menghapus akun ini.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 sm:flex sm:flex-row-reverse">
                            <button type="button" 
                                    @click="cannotDeleteModalOpen = false"
                                    class="w-full inline-flex justify-center items-center rounded-xl px-5 py-2.5 text-sm font-semibold text-white transition bg-[#1b3358] hover:bg-[#12223c]">
                                Mengerti
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</x-app-layout>
