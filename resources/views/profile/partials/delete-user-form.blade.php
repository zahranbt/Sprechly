<section class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-xl font-extrabold tracking-tight">Hapus akun</h2>
        <p class="mt-1 text-slate-600">Semua progres dan streak ikut terhapus.</p>
    </div>

    <button type="button" class="shrink-0 self-start font-bold text-danger underline underline-offset-4 hover:text-danger-dark sm:self-auto" style="min-height: 44px"
            x-data @click="$dispatch('open-modal', 'confirm-user-deletion')">Hapus akun</button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" max-width="md" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 sm:p-8">
            @csrf
            @method('delete')

            <h2 class="text-xl font-extrabold tracking-tight">Yakin mau menghapus akun?</h2>
            <p class="mt-2 text-slate-600">Akunmu tidak bisa dikembalikan. Tulis password untuk melanjutkan.</p>

            <label for="delete_password" class="sr-only">Password</label>
            <input id="delete_password" name="password" type="password" class="input-pill mt-5" placeholder="Password" autocomplete="current-password">
            <x-input-error :messages="$errors->userDeletion->get('password')" />

            <div class="mt-5 grid grid-cols-2 gap-3">
                <button type="button" class="btn-secondary" @click="$dispatch('close')">Batal</button>
                <button type="submit" class="btn-danger">Hapus akun</button>
            </div>
        </form>
    </x-modal>
</section>
