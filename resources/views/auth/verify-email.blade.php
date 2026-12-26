<x-guest-layout>
    <x-slot name="title">Cek emailmu</x-slot>

    @if (session('status') === 'verification-link-sent')
        <x-auth-session-status class="mb-5" status="Tautan baru sudah kami kirim ke emailmu." />
    @elseif (session('status') === 'verification-email-failed')
        <p class="mb-5 rounded-2xl bg-danger-tint px-4 py-3 text-sm font-medium text-danger" role="alert">
            Akunmu sudah jadi, tapi emailnya belum terkirim. Tunggu sebentar, lalu tekan “Kirim ulang email”.
        </p>
    @endif

    @if (Auth::user()->avatar)
        <x-avatar :user="Auth::user()" class="mb-4 h-20 w-20" />
    @endif

    <h1 class="text-2xl font-extrabold tracking-tight">Satu langkah lagi, cek emailmu</h1>
    <p class="mt-1.5 text-slate-600">
        Kami mengirim tautan ke <strong class="break-words text-slate-900">{{ Auth::user()->email }}</strong>. Klik tautannya untuk mulai belajar. Kalau tidak ada, cek folder spam.
    </p>

    <form method="POST" action="{{ route('verification.send') }}" class="mt-6">
        @csrf
        <button type="submit" class="btn-submit">Kirim ulang email</button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
        @csrf
        <button type="submit" class="text-link min-h-[44px] text-sm">Keluar</button>
    </form>
</x-guest-layout>
