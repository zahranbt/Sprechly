<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.head', ['title' => (isset($title) ? $title.' | ' : '').config('app.name')])
    @stack('styles')
</head>
<body class="antialiased">
    @php $isAdmin = Auth::user()->isAdmin(); @endphp

    <div class="flex min-h-screen flex-col">
        @include('layouts.navigation')

        @isset($header)
            <header class="border-b border-slate-200 bg-white">
                <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        {{-- Ruang kosong di bawah supaya isi halaman tidak tertutup menu bawah --}}
        <main @class(['flex-1', 'pb-10' => $isAdmin, 'pb-36' => ! $isAdmin])>
            {{ $slot }}
        </main>
    </div>

    @unless ($isAdmin)
        <x-bottom-nav />
    @endunless

    @stack('scripts')
</body>
</html>
