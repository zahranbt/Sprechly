<x-guest-layout>
    <x-slot name="title">Konfirmasi password</x-slot>

    <h1 class="text-2xl font-extrabold tracking-tight">Konfirmasi password</h1>
    <p class="mt-1.5 text-slate-600">Bagian ini perlu memastikan bahwa ini benar kamu.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="password" class="form-label">Password</label>
            <x-password-input name="password" autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <button type="submit" class="btn-submit">Konfirmasi</button>
    </form>
</x-guest-layout>
