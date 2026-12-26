<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-900 tracking-tight" style="font-family: 'Space Grotesk', sans-serif;">
            Lupa Password
        </h1>
        <p class="text-xs text-slate-500 mt-1">
            Masukkan alamat email akunmu dan kami akan mengirimkan tautan untuk mengatur ulang password.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="form-label">Alamat Email</label>
            <input id="email" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   class="form-input" 
                   required 
                   autofocus 
                   placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-rose-500" />
        </div>

        <div class="pt-2">
            <button type="submit" class="btn-submit">
                Kirim Tautan Reset Password
            </button>
        </div>

        <div class="pt-3 text-center border-t border-slate-100">
            <p class="text-xs text-slate-500">
                Sudah ingat password?
                <a href="{{ route('login') }}" class="font-semibold text-[#1b3358] hover:text-[#e5ad41] transition ml-0.5">
                    Kembali masuk
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
