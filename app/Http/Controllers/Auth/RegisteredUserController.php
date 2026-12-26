<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        // Bahasa dari kartu di halaman depan, contoh: /register?bahasa=ja
        $code = old('bahasa', $request->query('bahasa'));

        return view('auth.register', [
            'code' => is_string($code) && config("sprechly.languages.$code") ? $code : null,
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'bahasa' => ['nullable', Rule::in(array_keys(config('sprechly.languages')))],
        ]);

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'avatar' => $request->bahasa,
                'password' => Hash::make($request->password),
                // 'is_active' => true, // Jika ada kolom is_active
                // 'email_verified_at' => null, // Jangan langsung verify
            ]);

            // Bahasa yang dipilih di halaman depan langsung jadi bahasa belajarnya
            $language = Language::where('code', $request->bahasa)->first();
            if ($language) {
                $user->learningPreferences()->create(['language_id' => $language->id, 'target_level' => 'Beginner']);
            }

            // Kirim email verifikasi. Kalau layanan emailnya sedang bermasalah, akunnya tetap jadi
            // dan tautannya bisa dikirim ulang dari halaman verifikasi.
            $status = 'registration-success';
            try {
                event(new Registered($user));
            } catch (\Throwable $e) {
                Log::error('Verification email failed', ['user_id' => $user->id, 'error' => $e->getMessage()]);
                $status = 'verification-email-failed';
            }

            // Login-kan user setelah registrasi, agar bisa mengakses
            // halaman verification.notice yang dilindungi middleware auth
            Auth::login($user);

            Log::info('User registered', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
            ]);

            // Tampilkan pesan sukses dan arahkan ke halaman verifikasi
            return redirect()->route('verification.notice')->with('status', $status);

        } catch (\Exception $e) {
            Log::error('Registration failed', [
                'email' => $request->email,
                'error' => $e->getMessage(),
            ]);

            return back()->withInput()->withErrors([
                'email' => 'Terjadi kesalahan saat pendaftaran. Silakan coba lagi.',
            ]);
        }
    }
}