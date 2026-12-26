<x-guest-layout>
    <x-slot name="title">Daftar</x-slot>

    @php $language = $code ? config("sprechly.languages.$code") : null; @endphp

    @if ($language)
        <div class="mb-6 flex items-center gap-4 rounded-2xl bg-navy-tint/60 p-3">
            <x-avatar :code="$code" class="h-16 w-16" />
            <p class="min-w-0 text-sm leading-snug">
                <span lang="{{ $code }}" class="block text-lg font-extrabold text-navy">{{ $language['greeting'] }}</span>
                Kamu akan belajar bahasa {{ $language['name'] }} bersama {{ $language['character'] }}.
                <a href="{{ url('/#bahasa') }}" class="text-link whitespace-nowrap">Ganti bahasa</a>
            </p>
        </div>
    @endif

    <h1 class="text-2xl font-extrabold tracking-tight">Buat akun baru</h1>
    <p class="mt-1.5 text-slate-600">Gratis 7 hari, tanpa kartu kredit.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5">
        @csrf
        <input type="hidden" name="bahasa" value="{{ $code }}">

        <div>
            <label for="name" class="form-label">Nama lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-input" required autofocus autocomplete="name" placeholder="Nama kamu">
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-input" required autocomplete="username" placeholder="nama@email.com">
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <label for="password" class="form-label">Password</label>
            <x-password-input name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div>
            <label for="password_confirmation" class="form-label">Ulangi password</label>
            <x-password-input name="password_confirmation" autocomplete="new-password" placeholder="Tulis password yang sama" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <button type="submit" class="btn-submit">Daftar gratis</button>
    </form>

    <p class="mt-6 text-center text-sm">
        Sudah punya akun? <a href="{{ route('login') }}" class="text-link">Masuk</a>
    </p>
</x-guest-layout>
