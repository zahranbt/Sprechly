<section>
    <h2 class="text-xl font-extrabold tracking-tight">Ganti password</h2>

    @if (session('status') === 'password-updated')
        <x-auth-session-status class="mt-4" status="Password baru sudah disimpan." />
    @endif

    <form method="post" action="{{ route('password.update') }}" class="mt-4 grid gap-4 lg:grid-cols-3">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" value="Password sekarang" />
            <input id="update_password_current_password" name="current_password" type="password" class="input-pill" autocomplete="current-password">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" />
        </div>

        <div>
            <x-input-label for="update_password_password" value="Password baru" />
            <input id="update_password_password" name="password" type="password" class="input-pill" autocomplete="new-password" placeholder="Minimal 8 karakter">
            <x-input-error :messages="$errors->updatePassword->get('password')" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" value="Ulangi password baru" />
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="input-pill" autocomplete="new-password">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
        </div>

        <button type="submit" class="btn-secondary lg:justify-self-start">Simpan password</button>
    </form>
</section>
