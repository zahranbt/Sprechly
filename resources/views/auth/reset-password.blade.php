<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-900 tracking-tight" style="font-family: 'Space Grotesk', sans-serif;">
            Atur Ulang Password
        </h1>
        <p class="text-xs text-slate-500 mt-1">
            Buat password baru yang aman untuk akun SprechlyID kamu.
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label for="email" class="form-label">Alamat Email</label>
            <input id="email" 
                   type="email" 
                   name="email" 
                   value="{{ old('email', $request->email) }}" 
                   class="form-input" 
                   required 
                   autofocus 
                   autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-rose-500" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="form-label">Password Baru</label>
            <input id="password" 
                   type="password" 
                   name="password" 
                   class="form-input" 
                   required 
                   autocomplete="new-password" 
                   placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-rose-500" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
            <input id="password_confirmation" 
                   type="password" 
                   name="password_confirmation" 
                   class="form-input" 
                   required 
                   autocomplete="new-password" 
                   placeholder="Ulangi password baru" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-xs text-rose-500" />
        </div>

        <div class="pt-2">
            <button type="submit" class="btn-submit">
                Simpan Password Baru
            </button>
        </div>
    </form>
</x-guest-layout>
