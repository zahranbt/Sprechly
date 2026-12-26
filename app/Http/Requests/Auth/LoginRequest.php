<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $email = trim(strtolower($this->string('email')->toString()));
        $password = $this->string('password')->toString();

        // Cari user berdasarkan email
        $user = User::where('email', $email)->first();

        // Cek apakah email terdaftar
        if (! $user) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        // Cek apakah user aktif
        if (isset($user->is_active) && ! $user->is_active) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => 'Akunmu dinonaktifkan. Silakan hubungi admin.',
            ]);
        }

        // Cek kecocokan password
        $isPasswordValid = false;
        $storedPassword = (string) $user->password;
        $algoInfo = password_get_info($storedPassword);

        if (! empty($algoInfo['algo'])) {
            try {
                $isPasswordValid = Hash::check($password, $storedPassword);
            } catch (\Throwable) {
                $isPasswordValid = false;
            }
        }

        // Password lama yang masih tersimpan sebagai teks biasa diterima sekali, lalu langsung di-hash.
        // Kalau yang tersimpan sudah berupa hash, hash itu sendiri tidak boleh dipakai untuk masuk.
        if (empty($algoInfo['algo']) && hash_equals($storedPassword, $password)) {
            $user->forceFill([
                'password' => Hash::make($password),
            ])->save();
            $isPasswordValid = true;
        }

        if (! $isPasswordValid) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        // Akun yang belum verifikasi boleh masuk, tapi middleware "verified" hanya memberinya halaman
        // verifikasi. Tanpa ini, tautan email yang dibuka di perangkat lain tidak bisa dipakai.
        Auth::login($user, $this->boolean('remember'));

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower(trim($this->input('email'))).'|'.$this->ip());
    }
}
