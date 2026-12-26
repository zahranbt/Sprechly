<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-900 tracking-tight" style="font-family: 'Space Grotesk', sans-serif;">
            Verifikasi Email
        </h1>
        <p class="text-xs text-slate-500 mt-1">
            Terima kasih telah mendaftar! Sebelum mulai, silakan verifikasi alamat email kamu dengan mengklik tautan yang baru saja kami kirimkan ke emailmu.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200/80 rounded-xl p-3">
            Tautan verifikasi baru telah berhasil dikirim ke alamat email kamu.
        </div>
    @endif

    <div class="space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-submit">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-xs text-slate-500 hover:text-slate-700 underline transition">
                Keluar (Log Out)
            </button>
        </form>
    </div>
</x-guest-layout>
