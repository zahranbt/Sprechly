<?php

use App\Models\Language;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Dijalankan hosting setiap deploy: memperbarui tabel, lalu mengisi materi dan admin hanya kalau masih kosong.
Artisan::command('sprechly:setup', function () {
    $this->call('migrate', ['--force' => true]);

    // Membetulkan email lama yang terlanjur tersimpan dengan huruf besar, supaya bisa dipakai login
    foreach (User::whereRaw('email <> lower(email)')->get() as $user) {
        if (User::where('email', strtolower($user->email))->whereKeyNot($user->id)->exists()) {
            $this->warn("Akun #{$user->id} dilewati: emailnya sama dengan akun lain.");
        } else {
            $user->update(['email' => $user->email]);
        }
    }

    if (Language::exists()) {
        $this->info('Data sudah ada, tidak diisi ulang.');

        return 0;
    }

    if (app()->isProduction() && (! config('sprechly.admin.email') || strlen((string) config('sprechly.admin.password')) < 12)) {
        $this->error('Isi ADMIN_EMAIL dan ADMIN_PASSWORD (minimal 12 karakter) di pengaturan hosting dulu.');

        return 1;
    }

    DB::transaction(fn () => $this->call('db:seed', ['--force' => true]));

    return 0;
})->purpose('Menyiapkan database web online');
