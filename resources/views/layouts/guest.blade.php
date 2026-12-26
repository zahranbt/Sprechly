<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.head', ['title' => (isset($title) ? $title.' | ' : '').config('app.name')])
</head>
<body class="antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="bg-navy pb-28 pt-8 text-center">
            <x-brand />
        </header>

        <main class="mx-auto -mt-20 w-full max-w-[460px] flex-1 px-4 pb-12">
            <div class="rounded-3xl border border-slate-200 bg-white px-6 py-8 sm:px-9">
                {{ $slot }}
            </div>

            <p class="mt-6 text-center">
                <a href="{{ url('/') }}" class="inline-flex min-h-[44px] items-center gap-2 text-sm font-semibold text-slate-600 hover:text-navy">
                    <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke halaman utama
                </a>
            </p>
        </main>

        <x-site-footer />
    </div>

    <script>
        // Tombol mata: tampilkan atau sembunyikan password
        function toggleAuthPassword(id, button) {
            const input = document.getElementById(id);
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.textContent = show ? 'Sembunyikan' : 'Lihat';
            button.setAttribute('aria-pressed', show);
        }
    </script>
</body>
</html>
