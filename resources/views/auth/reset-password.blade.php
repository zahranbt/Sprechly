<x-guest-layout>
    <x-slot name="title">Password baru</x-slot>

    <h1 class="text-2xl font-extrabold tracking-tight">Buat password baru</h1>
    <p class="mt-1.5 text-slate-600">Setelah disimpan, masuk lagi memakai password ini.</p>

    <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" class="form-input" required autocomplete="username">
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <label for="password" class="form-label">Password baru</label>
            <x-password-input name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div>
            <label for="password_confirmation" class="form-label">Ulangi password baru</label>
            <x-password-input name="password_confirmation" autocomplete="new-password" placeholder="Tulis password yang sama" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <button type="submit" class="btn-submit">Simpan password baru</button>
    </form>
</x-guest-layout>
