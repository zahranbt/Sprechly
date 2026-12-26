<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-900 tracking-tight" style="font-family: 'Space Grotesk', sans-serif;">
            Konfirmasi Password
        </h1>
        <p class="text-xs text-slate-500 mt-1">
            Ini adalah area aman. Harap masukkan password akunmu untuk melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <!-- Password -->
        <div>
            <label for="password" class="form-label">Password</label>
            <input id="password" 
                   type="password" 
                   name="password" 
                   class="form-input" 
                   required 
                   autocomplete="current-password" 
                   placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-rose-500" />
        </div>

        <div class="pt-2">
            <button type="submit" class="btn-submit">
                Konfirmasi
            </button>
        </div>
    </form>
</x-guest-layout>
