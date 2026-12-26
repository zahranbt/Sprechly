<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SprechlyID: Platform Belajar Bahasa Asing Modern Berbasis AI</title>
    <meta name="description" content="Kuasai 5 bahasa dunia secara terstruktur dengan materi interaktif, kuis adaptif, gamifikasi XP dan streak, serta asisten AI tutor untuk percakapan nyata.">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|space-grotesk:600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        .heading-font {
            font-family: 'Space Grotesk', sans-serif;
        }
        .bg-mesh {
            background-image: 
                radial-gradient(at 0% 0%, rgba(27, 51, 88, 0.08) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(27, 51, 88, 0.06) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(27, 51, 88, 0.04) 0px, transparent 50%);
        }
        .card-clean {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            transition: all 0.2s ease-in-out;
        }
        .card-clean:hover {
            border-color: #cbd5e1;
            box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.06);
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="antialiased bg-mesh min-h-screen selection:bg-[#1b3358] selection:text-white">

    <!-- NAVBAR -->
    <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2.5 group">
                <img src="{{ asset('images/logo.webp') }}" alt="Sprechly.id Logo" width="36" height="36" style="width: 36px; height: 36px; object-fit: contain;" class="rounded-lg shadow-sm group-hover:scale-105 transition-transform duration-200" />
                <span class="text-lg font-bold text-[#e5ad41] heading-font">
                    Sprechly.id
                </span>
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="#fitur" class="hover:text-[#e5ad41] transition">Fitur</a>
                <a href="#bahasa" class="hover:text-[#e5ad41] transition">Bahasa</a>
                <a href="#cara-kerja" class="hover:text-[#e5ad41] transition">Cara Kerja</a>
            </nav>

            <!-- Actions -->
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-[#1b3358] hover:bg-[#12223c] rounded-lg shadow-sm transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-[#e5ad41] px-3 py-2 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-[#1b3358] hover:bg-[#12223c] rounded-lg shadow-sm transition">
                        Mulai Belajar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="max-w-6xl mx-auto px-4 sm:px-6 pt-8 pb-10 lg:pt-20 lg:pb-24">
        <div class="grid lg:grid-cols-12 gap-6 lg:gap-8 items-center">
            
            <!-- Left Column: Copywriting -->
            <div class="lg:col-span-7 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-[#1b3358]/5 text-[#1b3358] border border-[#1b3358]/20 mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#1b3358]"></span>
                    Platform Belajar Bahasa Berbasis AI
                </div>

                <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900 heading-font leading-[1.15]">
                    Kuasai Bahasa Asing Lebih Cepat.
                </h1>

                <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed max-w-xl mx-auto lg:mx-0">
                    Pelajari 5 bahasa dunia dengan materi bertingkat, kuis interaktif, gamifikasi XP harian, serta AI Tutor cerdas untuk melatih percakapan nyata kapan saja.
                </p>

                <!-- CTA Buttons -->
                <div class="mt-5 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3">
                    <a href="{{ route('register') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white bg-[#1b3358] hover:bg-[#12223c] rounded-xl shadow-sm transition">
                        Mulai Sekarang, Gratis
                    </a>
                    <a href="#fitur" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl transition">
                        Pelajari Fitur
                    </a>
                </div>

                <!-- Simple Trust Metrics -->
                <div class="mt-6 pt-5 border-t border-slate-200/80 grid grid-cols-3 gap-4 max-w-md mx-auto lg:mx-0 text-left">
                    <div>
                        <p class="text-2xl font-bold text-slate-900 heading-font">5</p>
                        <p class="text-xs text-slate-500 mt-0.5">Bahasa Dunia</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900 heading-font">50+</p>
                        <p class="text-xs text-slate-500 mt-0.5">Modul Materi</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-[#1b3358] heading-font">AI</p>
                        <p class="text-xs text-slate-500 mt-0.5">Tutor Personal</p>
                    </div>
                </div>
            </div>

            <!-- Right Column: Clean Product Mockup -->
            <div class="lg:col-span-5">
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                    <!-- Mockup Header -->
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-[#1b3358]/10 text-[#1b3358] flex items-center justify-center font-bold text-xs">
                                🤖
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">Sprechly AI Tutor</p>
                                <p class="text-[11px] text-slate-400">Japanese Conversation Mode</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200/60">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Online
                        </span>
                    </div>

                    <!-- Mockup Chat Stream -->
                    <div class="space-y-3 text-xs leading-relaxed mb-4">
                        <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 text-slate-700">
                            <p class="font-semibold text-slate-900 mb-1">🇯🇵 Sapaan Pagi</p>
                            <p>Tutor: <em>"Ohayou gozaimasu! Bagaimana kabarmu hari ini? Coba balas dalam bahasa Jepang ya!"</em></p>
                        </div>
                        <div class="bg-[#1b3358] text-white rounded-xl p-3 ml-4">
                            <p>Kamu: <em>"Genki desu! Kyou mo ganbarimasu."</em></p>
                        </div>
                        <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 text-slate-700">
                            <p class="text-[#1b3358] font-semibold mb-0.5">✨ Feedback Instan:</p>
                            <p><em>"Hebat! Tata bahasa dan pilihan kosakata kamu sudah tepat dan terdengar natural."</em></p>
                        </div>
                    </div>

                    <!-- Progress Bar in Mockup -->
                    <div class="pt-3 border-t border-slate-100">
                        <div class="flex justify-between text-[11px] text-slate-500 mb-1.5 font-medium">
                            <span>🔥 Streak Harian: 7 Hari</span>
                            <span class="text-[#1b3358] font-semibold">+25 XP diraih</span>
                        </div>
                        <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-[#1b3358] h-full rounded-full" style="width: 70%"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- FITUR UTAMA -->
    <section id="fitur" class="py-10 bg-white border-y border-slate-200/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-7">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#1b3358]">Fitur Utama</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 heading-font mt-2">
                    Semua yang Kamu Butuhkan untuk Mahir
                </h2>
                <p class="text-sm text-slate-500 mt-2">
                    Dirancang dengan metode pembelajaran terpadu untuk hasil yang nyata dan konsisten.
                </p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-5">
                <!-- Card 1 -->
                <div class="card-clean p-4">
                    <div class="w-8 h-8 rounded-lg bg-[#1b3358]/10 text-[#1b3358] flex items-center justify-center mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 heading-font mb-1">Materi Bertingkat</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Kurikulum terstruktur mulai dari level pemula hingga mahir mencakup kosakata, tata bahasa, dan contoh aplikatif.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="card-clean p-4">
                    <div class="w-8 h-8 rounded-lg bg-[#1b3358]/10 text-[#1b3358] flex items-center justify-center mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 heading-font mb-1">Kuis Interaktif</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Evaluasi pemahaman secara instan melalui latihan soal adaptif lengkap dengan pembahasan mendalam.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="card-clean p-4">
                    <div class="w-8 h-8 rounded-lg bg-[#1b3358]/10 text-[#1b3358] flex items-center justify-center mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 heading-font mb-1">AI Personal Tutor</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Latihan percakapan 2 arah, koreksi tata bahasa otomatis, dan simulasi roleplay percakapan sehari-hari.
                    </p>
                </div>

                <!-- Card 4 -->
                <div class="card-clean p-4">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 heading-font mb-1">Gamifikasi &amp; Streak</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Kumpulkan XP, pertahankan streak belajar harian, dan raih pencapaian badge untuk menjaga motivasi.
                    </p>
                </div>

                <!-- Card 5 -->
                <div class="card-clean p-4">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 heading-font mb-1">Leaderboard Global</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Pantau peringkat belajarmu dan berkompetisi secara positif dengan komunitas pembelajar lainnya.
                    </p>
                </div>

                <!-- Card 6 -->
                <div class="card-clean p-4">
                    <div class="w-8 h-8 rounded-lg bg-violet-50 text-violet-600 flex items-center justify-center mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 heading-font mb-1">Pantau Progres</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Dashboard analitik ringkas untuk melacak jumlah materi yang diselesaikan dan perkembangan kemampuanmu.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- BAHASA YANG TERSEDIA -->
    <section id="bahasa" class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-6">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#1b3358]">Pilihan Bahasa</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 heading-font mt-2">
                    5 Bahasa Dunia Siap Dipelajari
                </h2>
                <p class="text-sm text-slate-500 mt-2">
                    Pilih bahasa yang ingin kamu kuasai dan mulai dari level yang sesuai.
                </p>
            </div>

            <div class="grid grid-cols-5 gap-2 sm:gap-3">
                @php
                    $languages = [
                        ['flag' => '🇺🇸', 'name' => 'English', 'native' => 'English'],
                        ['flag' => '🇨🇳', 'name' => 'Mandarin', 'native' => '中文'],
                        ['flag' => '🇰🇷', 'name' => 'Korean', 'native' => '한국어'],
                        ['flag' => '🇩🇪', 'name' => 'German', 'native' => 'Deutsch'],
                        ['flag' => '🇯🇵', 'name' => 'Japanese', 'native' => '日本語'],
                    ];
                @endphp

                @foreach($languages as $lang)
                    <div class="card-clean p-3 text-center cursor-default">
                        <span class="text-2xl block mb-1.5">{{ $lang['flag'] }}</span>
                        <p class="text-xs font-bold text-slate-800">{{ $lang['name'] }}</p>
                        <p class="text-[10px] text-slate-400 mt-0.5">{{ $lang['native'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CARA KERJA -->
    <section id="cara-kerja" class="py-10 bg-white border-y border-slate-200/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-7">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#1b3358]">Alur Belajar</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 heading-font mt-2">
                    Mulai Belajar dalam 3 Langkah Mudah
                </h2>
            </div>

            <div class="grid md:grid-cols-3 gap-5">
                <!-- Step 1 -->
                <div class="text-center md:text-left">
                    <div class="w-8 h-8 rounded-lg bg-[#1b3358] text-white font-bold text-sm flex items-center justify-center mb-4 mx-auto md:mx-0">
                        1
                    </div>
                    <h3 class="text-base font-bold text-slate-900 heading-font mb-1.5">Buat Akun Gratis</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Registrasi cepat tanpa memerlukan kartu kredit. Tentukan bahasa pertama yang ingin kamu pelajari.
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="text-center md:text-left">
                    <div class="w-8 h-8 rounded-lg bg-[#1b3358] text-white font-bold text-sm flex items-center justify-center mb-4 mx-auto md:mx-0">
                        2
                    </div>
                    <h3 class="text-base font-bold text-slate-900 heading-font mb-1.5">Pelajari Materi &amp; Kuis</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Akses modul terstruktur, pelajari kosakata baru, dan selesaikan kuis untuk menguji pemahaman.
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="text-center md:text-left">
                    <div class="w-8 h-8 rounded-lg bg-[#1b3358] text-white font-bold text-sm flex items-center justify-center mb-4 mx-auto md:mx-0">
                        3
                    </div>
                    <h3 class="text-base font-bold text-slate-900 heading-font mb-1.5">Praktik dengan AI Tutor</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Latih percakapan nyata bersama AI Tutor, dapatkan koreksi otomatis, dan kumpulkan XP harian.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION BANNER -->
    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
        <div class="bg-[#1b3358] rounded-2xl p-6 sm:p-10 text-center text-white">
            <h2 class="text-2xl sm:text-3xl font-bold heading-font mb-3">
                Siap Memulai Perjalanan Belajarmu?
            </h2>
            <p class="text-sm text-white/70 max-w-md mx-auto mb-6">
                Gabung sekarang dan rasakan pengalaman belajar bahasa asing yang terstruktur dan menyenangkan.
            </p>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-[#1b3358] bg-white hover:bg-slate-50 rounded-xl shadow-sm transition">
                Daftar Akun Gratis Sekarang
            </a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="border-t border-slate-200/80 bg-white py-5">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/logo.webp') }}" alt="Sprechly.id Logo" class="w-6 h-6 rounded-md object-contain" />
                <span class="text-sm font-bold text-[#e5ad41] heading-font">Sprechly.id</span>
            </div>
            
            <p class="text-xs text-slate-400">
                &copy; {{ date('Y') }} SprechlyID. Platform Belajar Bahasa Berbasis AI.
            </p>

            <div class="flex gap-4 text-xs text-slate-500">
                <a href="{{ route('login') }}" class="hover:text-[#e5ad41] transition">Masuk</a>
                <a href="{{ route('register') }}" class="hover:text-[#e5ad41] transition">Daftar</a>
            </div>
        </div>
    </footer>

</body>
</html>