<x-guest-layout>
    <x-slot name="title">Lupa password</x-slot>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <h1 class="text-2xl font-extrabold tracking-tight">Lupa password</h1>
    <p class="mt-1.5 text-slate-600">Tulis email akunmu. Kami kirim tautan untuk membuat password baru.</p>

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-input" required autofocus autocomplete="username" placeholder="nama@email.com">
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <button type="submit" class="btn-submit">Kirim tautan</button>
    </form>

    <p class="mt-6 text-center text-sm">
        Sudah ingat? <a href="{{ route('login') }}" class="text-link">Masuk</a>
    </p>
</x-guest-layout>
