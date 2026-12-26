<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SprechlyID: Platform Belajar Bahasa Asing Terstruktur</title>
    <meta name="description" content="Pelajari 5 bahasa dunia dengan materi bertingkat, kuis adaptif, gamifikasi XP dan streak, serta asisten AI tutor untuk percakapan nyata.">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=source-sans-3:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Source Sans 3', 'Helvetica Neue', Arial, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        .program-card {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 20px;
            box-shadow: 0 8px 18px rgba(27, 51, 88, 0.04);
            transition: border-color 220ms ease, box-shadow 220ms cubic-bezier(0.22, 1, 0.36, 1), transform 220ms cubic-bezier(0.22, 1, 0.36, 1);
        }
        .program-card:hover {
            border-color: rgba(27, 51, 88, 0.35);
            box-shadow: 0 14px 28px rgba(27, 51, 88, 0.08);
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="antialiased min-h-screen selection:bg-[#1b3358] selection:text-white">

    <!-- Navbar -->
    <header class="sticky top-0 z-40 bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="/" class="flex items-center gap-2.5 group">
                <img src="{{ asset('images/logo.webp') }}" alt="Sprechly.id Logo" width="36" height="36" class="w-9 h-9 rounded-lg object-contain shadow-sm group-hover:scale-105 transition-transform duration-200" />
                <span class="text-lg font-bold text-[#e5ad41] tracking-tight">Sprechly.id</span>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
                <a href="#bahasa" class="py-2 hover:text-[#1b3358] transition-colors">Jalur Bahasa</a>
                <a href="#kurikulum" class="py-2 hover:text-[#1b3358] transition-colors">Kurikulum &amp; AI Tutor</a>
                <a href="#alur" class="py-2 hover:text-[#1b3358] transition-colors">Cara Belajar</a>
            </nav>

            <div class="flex items-center gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary text-sm">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-secondary text-sm">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn-primary text-sm">
                        Daftar Gratis
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="bg-white border-b border-slate-200">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 lg:py-20">
                <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                    <div class="lg:col-span-7 page-enter">
                        <h1 class="text-4xl sm:text-5xl font-bold tracking-tight text-slate-900 leading-[1.08]">
                            Kuasai Bahasa Asing dengan Kurikulum Terstruktur.
                        </h1>

                        <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                            Bangun kemampuan membaca, tata bahasa, dan percakapan nyata secara bertahap melalui materi terkurasi, kuis adaptif, serta pendampingan AI Tutor dalam 5 bahasa dunia.
                        </p>

                        <div class="mt-7 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            @auth
                                <a href="{{ route('dashboard') }}" class="btn-primary text-base px-7">
                                    Lanjutkan Belajar
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="btn-primary text-base px-7">
                                    Mulai Sekarang, Gratis
                                </a>
                            @endauth
                            <a href="#bahasa" class="btn-secondary text-base px-7">
                                Jelajahi Jalur Bahasa
                            </a>
                        </div>

                        <dl class="mt-8 pt-6 border-t border-slate-200 grid grid-cols-3 gap-6 max-w-lg">
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Bahasa Tersedia</dt>
                                <dd class="mt-1 text-2xl font-bold text-slate-900">5 Bahasa</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tingkatan Materi</dt>
                                <dd class="mt-1 text-2xl font-bold text-slate-900">3 Level</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Mode AI Tutor</dt>
                                <dd class="mt-1 text-2xl font-bold text-[#1b3358]">4 Mode</dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Product Preview Card -->
                    <div class="lg:col-span-5 reveal-item">
                        <div class="program-card p-6">
                            <div class="flex items-center justify-between pb-4 border-b border-slate-200">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-[#1b3358]">Pratinjau Sesi AI Tutor</p>
                                    <p class="text-base font-bold text-slate-900 mt-0.5">Japanese Conversation</p>
                                </div>
                                <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#1b3358]/10 text-[#1b3358]">
                                    Beginner
                                </span>
                            </div>

                            <div class="space-y-3 text-sm leading-relaxed my-5">
                                <div class="bg-[#f8fafc] border border-slate-200 rounded-2xl p-3.5 text-slate-700">
                                    <p class="text-xs font-bold text-slate-900 mb-1">Tutor</p>
                                    <p>"Ohayou gozaimasu! Bagaimana kabarmu hari ini? Coba balas dalam bahasa Jepang."</p>
                                </div>
                                <div class="bg-[#1b3358] text-white rounded-2xl p-3.5 ml-6">
                                    <p class="text-xs font-semibold text-[#e5ad41] mb-1">Anda</p>
                                    <p>"Genki desu! Kyou mo ganbarimasu."</p>
                                </div>
                                <div class="bg-[#f8fafc] border border-slate-200 rounded-2xl p-3.5 text-slate-700">
                                    <p class="text-xs font-bold text-[#1b3358] mb-1">Evaluasi Tata Bahasa</p>
                                    <p>Struktur kalimat dan pemilihan kosakata sudah natural untuk percakapan pagi hari.</p>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
                                <span>Tersedia mode Roleplay &amp; Grammar Correction</span>
                                <span class="font-semibold text-[#1b3358]">Real-time</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Language Pathways Catalog -->
        <section id="bahasa" class="py-12 lg:py-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 reveal-item">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">
                            Pilih Jalur Bahasa Anda
                        </h2>
                        <p class="text-base text-slate-600 mt-1.5 max-w-2xl">
                            Setiap bahasa disusun dari tingkat Beginner, Intermediate, hingga Advanced dengan materi dan kuis terintegrasi.
                        </p>
                    </div>
                    <a href="{{ route('register') }}" class="text-sm font-semibold text-[#1b3358] hover:underline self-start md:self-auto">
                        Buat akun untuk mulai
                    </a>
                </div>

                @php
                    $languages = [
                        ['code' => 'EN', 'name' => 'English', 'native' => 'English', 'focus' => 'Business, Academic & Daily Conversation'],
                        ['code' => 'ZH', 'name' => 'Mandarin', 'native' => '中文', 'focus' => 'Pinyin, Nada & Kosakata Harian'],
                        ['code' => 'KO', 'name' => 'Korean', 'native' => '한국어', 'focus' => 'Hangeul, Tata Bahasa & Konteks Sosial'],
                        ['code' => 'DE', 'name' => 'German', 'native' => 'Deutsch', 'focus' => 'Struktur Kalimat, Artikel & Profesional'],
                        ['code' => 'JA', 'name' => 'Japanese', 'native' => '日本語', 'focus' => 'Kana, Keigo & Percakapan Situasional'],
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    @foreach($languages as $lang)
                        <div class="program-card p-5 flex flex-col justify-between reveal-item">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-[#1b3358] text-white text-xs font-bold tracking-wider">
                                        {{ $lang['code'] }}
                                    </span>
                                    <span class="text-sm font-semibold text-[#e5ad41]">{{ $lang['native'] }}</span>
                                </div>
                                <h3 class="text-lg font-bold text-slate-900">{{ $lang['name'] }}</h3>
                                <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">{{ $lang['focus'] }}</p>
                            </div>
                            <p class="mt-4 pt-3 border-t border-slate-100 text-xs font-semibold text-[#1b3358]">
                                Beginner • Intermediate • Advanced
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Asymmetric Curriculum & AI Tutor Showcase -->
        <section id="kurikulum" class="py-12 lg:py-16 bg-white border-y border-slate-200">
            <div class="max-w-6xl mx-auto px-4 sm:px-6">
                <div class="max-w-2xl mb-8 reveal-item">
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">
                        Sistem Belajar Terpadu
                    </h2>
                    <p class="text-base text-slate-600 mt-1.5">
                        Menggabungkan pemahaman konsep, evaluasi objektif, dan praktik percakapan aktif dalam satu alur.
                    </p>
                </div>

                <div class="grid lg:grid-cols-12 gap-6">
                    <!-- Flagship AI Tutor Card -->
                    <div class="lg:col-span-7 program-card p-6 sm:p-8 bg-[#f8fafc] reveal-item flex flex-col justify-between">
                        <div>
                            <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#1b3358] mb-2">
                                AI Personal Tutor
                            </span>
                            <h3 class="text-2xl font-bold text-slate-900">
                                Latih Percakapan &amp; Koreksi Tulisan Secara Langsung
                            </h3>
                            <p class="text-sm sm:text-base text-slate-600 mt-2 leading-relaxed">
                                Sesi percakapan multi-turn menyimpan konteks belajar Anda sehingga AI Tutor dapat menyesuaikan gaya bahasa sesuai kebutuhan.
                            </p>

                            <div class="grid sm:grid-cols-2 gap-3 mt-6">
                                <div class="bg-white border border-slate-200 rounded-xl p-3.5">
                                    <p class="text-sm font-bold text-slate-900">AI Conversation</p>
                                    <p class="text-xs text-slate-600 mt-1">Dialog santai sehari-hari dengan contoh idiom dan tips kultural.</p>
                                </div>
                                <div class="bg-white border border-slate-200 rounded-xl p-3.5">
                                    <p class="text-sm font-bold text-slate-900">Grammar Correction</p>
                                    <p class="text-xs text-slate-600 mt-1">Analisis kesalahan tata bahasa beserta penjelasan aturan yang ringkas.</p>
                                </div>
                                <div class="bg-white border border-slate-200 rounded-xl p-3.5">
                                    <p class="text-sm font-bold text-slate-900">AI Writing Correction</p>
                                    <p class="text-xs text-slate-600 mt-1">Perbaikan struktur kalimat, kosakata, dan alternatif yang lebih natural.</p>
                                </div>
                                <div class="bg-white border border-slate-200 rounded-xl p-3.5">
                                    <p class="text-sm font-bold text-slate-900">AI Roleplay</p>
                                    <p class="text-xs text-slate-600 mt-1">Simulasi situasi nyata seperti wawancara kerja, restoran, dan perjalanan.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Supporting Pillars (Stacked List) -->
                    <div class="lg:col-span-5 flex flex-col gap-4">
                        <div class="program-card p-6 reveal-item">
                            <h3 class="text-lg font-bold text-slate-900">Materi Terstruktur &amp; Audio</h3>
                            <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                                Pelajari kosakata, tata bahasa, bacaan, serta pelafalan lengkap dengan contoh kalimat dan terjemahan.
                            </p>
                        </div>

                        <div class="program-card p-6 reveal-item">
                            <h3 class="text-lg font-bold text-slate-900">Kuis Adaptif &amp; Pembahasan</h3>
                            <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                                Uji pemahaman melalui soal pilihan ganda maupun isian, lengkap dengan pembahasan setiap soal dan rekomendasi materi lanjutan.
                            </p>
                        </div>

                        <div class="program-card p-6 reveal-item">
                            <h3 class="text-lg font-bold text-slate-900">XP, Daily Streak &amp; Leaderboard</h3>
                            <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                                Kumpulkan XP dari materi dan kuis, pantau konsistensi streak harian, dan lihat posisi belajar Anda di papan peringkat.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Learning Flow -->
        <section id="alur" class="py-12 lg:py-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6">
                <div class="grid lg:grid-cols-12 gap-8 items-start">
                    <div class="lg:col-span-5 reveal-item">
                        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">
                            Alur Belajar yang Jelas Sejak Hari Pertama
                        </h2>
                        <p class="text-base text-slate-600 mt-2 leading-relaxed">
                            Setiap aktivitas tercatat di dashboard progres Anda sehingga target bahasa dan level kemampuan selalu terukur.
                        </p>
                    </div>

                    <div class="lg:col-span-7 divide-y divide-slate-200 bg-white border border-slate-200 rounded-[20px] px-6 reveal-item">
                        <div class="py-5 flex gap-4">
                            <span class="text-sm font-bold text-[#1b3358] shrink-0 pt-0.5">01</span>
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Tentukan Bahasa &amp; Level Target</h3>
                                <p class="text-sm text-slate-600 mt-1">Pilih bahasa target dan tingkat kemahiran awal Anda di dashboard setelah mendaftar.</p>
                            </div>
                        </div>
                        <div class="py-5 flex gap-4">
                            <span class="text-sm font-bold text-[#1b3358] shrink-0 pt-0.5">02</span>
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Pelajari Modul &amp; Selesaikan Kuis</h3>
                                <p class="text-sm text-slate-600 mt-1">Baca materi sesuai kategori, lalu kerjakan kuis untuk mengukur penguasaan materi.</p>
                            </div>
                        </div>
                        <div class="py-5 flex gap-4">
                            <span class="text-sm font-bold text-[#1b3358] shrink-0 pt-0.5">03</span>
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Latihan Aktif Bersama AI Tutor</h3>
                                <p class="text-sm text-slate-600 mt-1">Praktikkan kalimat yang baru dipelajari dalam percakapan nyata dan dapatkan koreksi instan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bottom CTA Banner -->
        <section class="max-w-6xl mx-auto px-4 sm:px-6 pb-14">
            <div class="bg-[#1b3358] rounded-[20px] p-8 sm:p-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 text-white reveal-item">
                <div class="max-w-xl">
                    <h2 class="text-2xl sm:text-3xl font-bold">
                        Siap Memulai Perjalanan Belajarmu?
                    </h2>
                    <p class="text-sm sm:text-base text-white/80 mt-2">
                        Daftar gratis sekarang dan mulai bangun kebiasaan belajar bahasa asing yang konsisten.
                    </p>
                </div>
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full px-7 min-h-[44px] text-sm font-bold text-[#1b3358] bg-white hover:bg-slate-100 transition shrink-0">
                    Daftar Akun Gratis
                </a>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200 bg-white py-6">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/logo.webp') }}" alt="Sprechly.id Logo" width="24" height="24" class="w-6 h-6 rounded-md object-contain" />
                <span class="text-sm font-bold text-[#e5ad41]">Sprechly.id</span>
            </div>

            <p class="text-xs text-slate-500">
                &copy; {{ date('Y') }} SprechlyID. Platform Belajar Bahasa Berbasis AI.
            </p>

            <div class="flex gap-5 text-xs font-semibold text-slate-600">
                <a href="{{ route('login') }}" class="hover:text-[#1b3358] transition-colors">Masuk</a>
                <a href="{{ route('register') }}" class="hover:text-[#1b3358] transition-colors">Daftar</a>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const items = document.querySelectorAll('.reveal-item');
            if (!items.length) return;

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
                items.forEach(el => el.classList.add('is-visible'));
                return;
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });

            items.forEach(el => observer.observe(el));
        })();
    </script>
</body>
</html>
