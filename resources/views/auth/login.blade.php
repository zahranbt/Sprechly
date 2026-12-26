<x-guest-layout>
    <x-slot name="title">Masuk</x-slot>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <h1 class="text-2xl font-extrabold tracking-tight">Masuk ke akunmu</h1>
    <p class="mt-1.5 text-slate-600">Selamat datang kembali. Lanjutkan belajarmu hari ini.</p>

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-input" required autofocus autocomplete="username" placeholder="nama@email.com">
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="form-label">Password</label>
                <a href="{{ route('password.request') }}" class="text-link mb-1.5 text-sm">Lupa password?</a>
            </div>
            <x-password-input name="password" autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <label for="remember_me" class="flex items-center gap-2.5 text-sm">
            <input id="remember_me" type="checkbox" name="remember" class="h-5 w-5 rounded border-slate-300 text-navy focus:ring-navy/30">
            Ingat saya di perangkat ini
        </label>

        <button type="submit" class="btn-submit">Masuk</button>
    </form>

    <p class="mt-6 text-center text-sm">
        Belum punya akun? <a href="{{ route('register') }}" class="text-link">Coba gratis 7 hari</a>
    </p>
</x-guest-layout>
