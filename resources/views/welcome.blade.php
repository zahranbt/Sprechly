@php
    $languages = config('sprechly.languages');

    // Tujuan tombol: yang belum punya akun ke halaman daftar, yang sudah masuk langsung ke materi.
    $trialUrl = Auth::check() ? route('dashboard') : route('register');
    $languageUrl = fn (string $code) => Auth::check()
        ? route('materials.index', ['language' => $code])
        : route('register', ['bahasa' => $code]);

    $days = [
        ['Pilih bahasa dan karaktermu', 'chat'],
        ['Baca materi pertama', 'book'],
        ['Kerjakan kuis pertama', 'quiz'],
        ['Ngobrol santai dengan tutor AI', 'chat'],
        ['Coba latihan wawancara', 'mic'],
        ['Tulis sesuatu, minta dikoreksi', 'pencil'],
        ['Streak 7 hari, bonus 300 XP', 'flame'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    @include('layouts.head', ['title' => config('app.name').': berani bicara bahasa asing'])
    <meta name="description" content="Latihan ngobrol dan wawancara dalam bahasa Inggris, Mandarin, Korea, Jerman, dan Jepang bersama tutor AI. Gratis 7 hari.">
</head>
<body class="antialiased">
    {{-- Bentuk perisai logo, dipakai untuk memotong gambar karakter --}}
    <svg width="0" height="0" class="absolute" aria-hidden="true"><clipPath id="shield-open" clipPathUnits="objectBoundingBox"><path d="M0-1H1V.376C1 .46.95.5.892.53.72.64.58.8.502 1 .2.9 0 .73 0 .478z"/></clipPath></svg>

    <header class="sticky top-0 z-40 bg-navy text-white">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-3 px-4 sm:px-6">
            <x-brand />

            <nav class="hidden gap-8 text-sm font-semibold text-white/80 md:flex" aria-label="Bagian halaman">
                <a href="#bahasa" class="py-3 hover:text-white">Bahasa</a>
                <a href="#promo" class="py-3 hover:text-white">Gratis 7 hari</a>
                <a href="#cara-belajar" class="py-3 hover:text-white">Cara belajar</a>
            </nav>

            <div class="flex items-center gap-1.5 sm:gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-gold btn-sm">Lanjut belajar</a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center rounded-full px-3 text-sm font-bold hover:bg-white/10 sm:px-4">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-gold btn-sm"><span>Daftar<span class="hidden sm:inline"> gratis</span></span></a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        {{-- ========== Bagian 1: judul dan latihan bicara ========== --}}
        <section class="overflow-hidden bg-navy text-white" x-data="micDemo(@js($languages))">
            <div class="mx-auto grid max-w-6xl gap-10 px-4 pt-8 sm:px-6 lg:grid-cols-[1.06fr_1fr] lg:items-center">
                <div>
                    <h1 class="text-[2.5rem] font-extrabold leading-[1.06] tracking-tight text-white sm:text-6xl">
                        Berani bicara bahasa asing, mulai dari satu kalimat.
                    </h1>
                    <p class="mt-5 max-w-lg text-lg leading-relaxed text-white/80">
                        Latihan ngobrol dan wawancara bersama tutor AI. Salah ucap tidak apa-apa, di sini tidak ada yang menertawakan.
                    </p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ $trialUrl }}" class="btn-gold sm:px-7 sm:text-lg">{{ Auth::check() ? 'Lanjut belajar' : 'Coba gratis 7 hari' }}</a>
                        <a href="#bahasa" class="btn-outline-light" onclick="greetFromCards()">Pilih bahasa</a>
                    </div>
                    <dl class="mt-8 grid grid-cols-3 gap-4 sm:flex sm:gap-6">
                        @foreach (['5 bahasa' => 'Inggris sampai Jepang', '3 level' => 'Pemula sampai Mahir', '3 cara latihan' => 'Ngobrol, wawancara, menulis'] as $fact => $detail)
                            <div>
                                <dt class="font-extrabold sm:text-xl">{{ $fact }}</dt>
                                <dd class="text-xs leading-snug text-white/75 sm:text-sm">{{ $detail }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <div>
                    <div class="flex items-end gap-3 sm:gap-5">
                        {{-- Karakter di dalam perisai logo --}}
                        <div class="shield w-[128px] shrink-0 sm:w-[196px]" :class="talking && 'is-talking'">
                            <svg viewBox="0 0 100 123" aria-hidden="true"><path fill="currentColor" d="M0 0h100v46.200C100 56.600 95 61.500 89.200 65.200 72 78.700 58 98.400 50.200 123 20 110.700 0 89.800 0 58.800z"/></svg>
                            <div class="shield-inside">
                                @foreach ($languages as $code => $language)
                                    <x-character :code="$code" x-show="code === '{{ $code }}'" :style="$loop->first ? '' : 'display: none'" />
                                @endforeach
                            </div>
                        </div>

                        <div class="speech-bubble mb-10 min-w-0 flex-1 sm:mb-14" aria-live="polite">
                            <p class="text-sm font-medium text-slate-600"><span x-text="language.character">Oliver</span> bertanya</p>
                            <p class="mt-1 text-xl font-extrabold leading-snug text-navy sm:text-[1.65rem]" :lang="code" x-text="question.text">Tell me about yourself.</p>
                            <p class="mt-1 text-sm text-slate-600" x-show="question.reading" x-text="question.reading" x-cloak></p>
                            <p class="mt-1.5 text-slate-700" x-text="question.meaning">Ceritakan tentang dirimu.</p>
                            <div class="mt-3 flex flex-wrap gap-x-5 text-sm font-bold text-navy">
                                <button type="button" class="inline-flex min-h-[44px] items-center gap-1.5 hover:underline" x-show="hasVoice" x-cloak @click="listen()"><x-icon name="volume" /> Dengarkan</button>
                                <button type="button" class="inline-flex min-h-[44px] items-center gap-1.5 hover:underline" @click="nextQuestion()"><x-icon name="refresh" /> Pertanyaan lain</button>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 grid max-w-md grid-cols-5 gap-1" role="group" aria-label="Pilih teman bicara">
                        @foreach ($languages as $code => $language)
                            <button type="button" class="speaker" @click="pick('{{ $code }}')" :aria-pressed="code === '{{ $code }}'" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                                <x-avatar :code="$code" class="h-12 w-12 sm:h-14 sm:w-14" />
                                <span>{{ $language['name'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="voice-line mt-2">
                <canvas x-ref="line" class="text-gold" aria-hidden="true"></canvas>
                <button type="button" class="mic-button" x-ref="mic" @click="toggleMic()" :aria-pressed="state === 'recording'" aria-pressed="false"
                        :aria-label="state === 'recording' ? 'Selesai bicara' : 'Mulai bicara'" aria-label="Mulai bicara">
                    <x-icon name="mic" class="h-11 w-11" x-show="state !== 'recording'" />
                    <x-icon name="stop" class="h-12 w-12" x-show="state === 'recording'" x-cloak />
                </button>
            </div>

            <div class="mx-auto min-h-[148px] max-w-2xl px-4 pb-10 text-center">
                <p class="text-lg font-semibold" role="status" x-text="status">Tekan mic, lalu jawab dengan suaramu.</p>
                <div class="mt-4 flex scroll-mb-6 flex-wrap justify-center gap-3" x-ref="result" x-show="state === 'done'" x-cloak>
                    <button type="button" class="btn-outline-light" @click="playBack()">
                        <x-icon name="play" x-show="!playing" /><x-icon name="stop" x-show="playing" />
                        <span x-text="playing ? 'Berhenti' : 'Dengarkan suaramu'"></span>
                    </button>
                    <a class="btn-gold" :href="'{{ Auth::check() ? route('ai.index') : route('register') }}?bahasa=' + code">Lanjut latihan{{ Auth::check() ? '' : ', gratis 7 hari' }}</a>
                </div>
                <p class="mx-auto mt-3 max-w-md text-sm text-white/70" x-show="state !== 'done'">
                    Rekamanmu tidak dikirim ke Sprechly. Untuk menampilkan teks, browser bisa memakai layanannya sendiri.
                </p>
                <p class="mx-auto mt-4 max-w-md text-sm text-white/70" x-show="state === 'done' && ! transcript" x-cloak>
                    Browser ini belum bisa menuliskan ucapanmu. Di Chrome atau Edge, ucapanmu muncul sebagai teks.
                </p>
            </div>
        </section>

        {{-- ========== Bagian 2: lima bahasa ========== --}}
        <section id="bahasa" class="scroll-mt-16 py-16 lg:py-24">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <h2 class="max-w-2xl text-3xl font-extrabold tracking-tight sm:text-5xl">Mau bisa bahasa apa?</h2>
                <p class="mt-3 max-w-2xl text-lg text-slate-600">Pilih satu, teman belajarmu sudah menunggu. Semuanya ada dari level Pemula, Menengah, sampai Mahir.</p>

                <ul class="mt-9 grid gap-3 lg:grid-cols-5 lg:gap-4">
                    @foreach ($languages as $code => $language)
                        <li class="lg:even:mt-8">
                            <a href="{{ $languageUrl($code) }}" class="language-card">
                                <span class="language-card-stage field-{{ $language['color'] }}">
                                    <span class="language-card-hello" lang="{{ $code }}">{{ $language['greeting'] }}</span>
                                    <x-character :code="$code" />
                                </span>
                                <span class="block min-w-0 px-4 py-3 lg:px-5 lg:py-5">
                                    <span class="flex flex-wrap items-baseline gap-x-2">
                                        <strong class="text-xl font-extrabold text-slate-900">{{ $language['name'] }}</strong>
                                        <span class="text-sm font-medium text-slate-500" lang="{{ $code }}">{{ $language['native'] }}</span>
                                    </span>
                                    <span class="mt-1 block text-sm leading-snug text-slate-600">{{ $language['focus'] }}</span>
                                    <span class="mt-2 hidden text-sm font-bold text-navy underline decoration-gold decoration-2 underline-offset-4 lg:inline-block">{{ Auth::check() ? 'Buka materi' : 'Coba gratis 7 hari' }}</span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ========== Bagian 3: promo 7 hari ========== --}}
        <section id="promo" class="scroll-mt-16 bg-gold py-16 text-navy lg:py-24">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <h2 class="text-4xl font-extrabold tracking-tight text-navy sm:text-6xl">7 hari pertama gratis</h2>
                        <p class="mt-3 max-w-xl text-lg text-navy">Daftar pakai email saja, tanpa kartu kredit. Kalau bingung mulai dari mana, ikuti tiket ini sehari satu.</p>
                    </div>
                    <a href="{{ $trialUrl }}" class="btn-primary shrink-0 self-start px-8 text-lg lg:self-auto">{{ Auth::check() ? 'Lanjut belajar' : 'Coba gratis 7 hari' }}</a>
                </div>

                <ol class="ticket mt-10">
                    <li class="flex items-center gap-4 p-6 lg:flex-col lg:items-start lg:justify-between">
                        <img src="{{ asset('images/logo-mark.webp') }}" alt="" width="64" height="64" class="h-14 w-14 lg:h-16 lg:w-16">
                        <span>
                            <span class="block text-xl font-extrabold leading-tight text-gold">Tiket belajar</span>
                            <span class="mt-1 block text-sm text-white/75">Berlaku untuk semua bahasa</span>
                        </span>
                    </li>
                    @foreach ($days as [$activity, $icon])
                        <li class="ticket-stub flex items-center gap-4 px-6 py-4 lg:flex-col lg:items-start lg:gap-0 lg:px-4 lg:py-6 xl:px-5">
                            <span class="w-14 shrink-0 text-sm font-semibold text-white/75 lg:w-auto">Hari {{ $loop->iteration }}</span>
                            <x-icon :name="$icon" @class(['order-last ml-auto h-7 w-7 lg:order-none lg:ml-0 lg:mt-7', 'text-gold' => $loop->last, 'text-white/60' => ! $loop->last]) />
                            <span @class(['font-bold leading-snug lg:mt-3 lg:min-h-[6.5rem]', 'text-gold' => $loop->last])>{{ $activity }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- ========== Bagian 4: cara belajar, setiap contoh bisa dicoba ========== --}}
        <section id="cara-belajar" class="scroll-mt-16 bg-white py-16 lg:py-24">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <h2 class="max-w-2xl text-3xl font-extrabold tracking-tight sm:text-5xl">Begini cara belajarnya</h2>
                <p class="mt-3 max-w-2xl text-lg text-slate-600">Contoh di bawah bisa langsung kamu coba.</p>

                <ol class="mt-10 space-y-14 lg:mt-14 lg:space-y-20">
                    <li class="step">
                        <div>
                            <span class="step-number">1</span>
                            <h3 class="mt-4 text-2xl font-extrabold tracking-tight sm:text-3xl">Pilih bahasa dan level</h3>
                            <p class="mt-2 max-w-md text-lg text-slate-600">Mulai dari yang sesuai kemampuanmu. Bahasa dan level bisa diganti kapan saja.</p>
                        </div>
                        <div class="step-stage bg-navy-tint" x-data="{ languages: @js(array_map(fn ($language) => [$language['name'], $language['character']], $languages)), code: 'ko', level: 'Pemula' }">
                            <div class="grid grid-cols-5 gap-2">
                                @foreach ($languages as $code => $language)
                                    <button type="button" @click="code = '{{ $code }}'" :aria-pressed="code === '{{ $code }}'" aria-label="Bahasa {{ $language['name'] }}"
                                            class="rounded-full ring-offset-4 ring-offset-navy-tint aria-pressed:ring-4 aria-pressed:ring-navy">
                                        <x-avatar :code="$code" @class(['aspect-square h-auto w-full', '!bg-white' => $language['color'] === 'tint']) />
                                    </button>
                                @endforeach
                            </div>
                            <div class="mt-6 grid grid-cols-3 rounded-full bg-white p-1">
                                @foreach (config('sprechly.levels') as $level)
                                    <button type="button" @click="level = '{{ $level }}'" :aria-pressed="level === '{{ $level }}'"
                                            class="min-h-[44px] rounded-full text-sm font-bold text-slate-600 aria-pressed:bg-navy aria-pressed:text-white">{{ $level }}</button>
                                @endforeach
                            </div>
                            <p class="mt-5 text-center font-semibold text-navy" aria-live="polite">
                                Bahasa <span x-text="languages[code][0]">Korea</span>, level <span x-text="level">Pemula</span>, bersama <span x-text="languages[code][1]">Jiho</span>.
                            </p>
                        </div>
                    </li>

                    <li class="step step-flip">
                        <div>
                            <span class="step-number">2</span>
                            <h3 class="mt-4 text-2xl font-extrabold tracking-tight sm:text-3xl">Baca materi, lalu kerjakan kuis</h3>
                            <p class="mt-2 max-w-md text-lg text-slate-600">Materinya pendek. Setiap soal kuis punya pembahasan, jadi kamu tahu salahnya di mana.</p>
                        </div>
                        <div class="step-stage bg-gold-tint" x-data="{ answer: null }">
                            <p class="text-sm font-medium text-slate-600">Coba jawab</p>
                            <p class="mt-1 text-xl font-extrabold text-navy">Apa arti <span lang="en">“Nice to meet you”</span>?</p>
                            <div class="mt-4 space-y-2.5">
                                @foreach (['Sampai jumpa besok', 'Senang bertemu denganmu', 'Terima kasih banyak'] as $index => $option)
                                    <button type="button" @click="answer = {{ $index }}" :aria-pressed="answer === {{ $index }}" class="choice w-full"
                                            :class="answer === {{ $index }} && {{ $index === 1 ? "''" : "'!border-danger !bg-danger-tint !text-danger'" }}">
                                        <span class="flex-1">{{ $option }}</span>
                                        <x-icon :name="$index === 1 ? 'check' : 'close'" x-show="answer === {{ $index }}" x-cloak />
                                    </button>
                                @endforeach
                            </div>
                            <p class="mt-4 min-h-[2.75rem] text-sm font-semibold text-navy" aria-live="polite"
                               x-text="answer === null ? 'Klik salah satu jawaban.' : (answer === 1 ? 'Benar. Kalimat ini dipakai saat pertama kali berkenalan.' : 'Belum tepat, coba lagi. Petunjuk: “meet” artinya bertemu.')"></p>
                        </div>
                    </li>

                    <li class="step">
                        <div>
                            <span class="step-number">3</span>
                            <h3 class="mt-4 text-2xl font-extrabold tracking-tight sm:text-3xl">Praktik dengan tutor AI</h3>
                            <p class="mt-2 max-w-md text-lg text-slate-600">Pakai yang baru kamu pelajari untuk ngobrol santai, latihan wawancara, atau minta tulisanmu dikoreksi.</p>
                        </div>
                        <div class="step-stage bg-navy">
                            <p class="text-sm font-medium text-white/75">Contoh latihan wawancara</p>
                            <div class="mt-4 space-y-3 text-[0.95rem] leading-relaxed">
                                <div class="flex items-end gap-2.5">
                                    <x-avatar code="en" class="h-10 w-10 !bg-navy-light" />
                                    <p class="max-w-[80%] rounded-2xl rounded-bl-md bg-white px-4 py-3 text-slate-800" lang="en">Why do you want this job?</p>
                                </div>
                                <p class="ml-auto w-fit max-w-[80%] rounded-2xl rounded-br-md bg-gold px-4 py-3 font-medium text-navy" lang="en">Because I want learn about hotel.</p>
                                <div class="flex items-end gap-2.5">
                                    <x-avatar code="en" class="h-10 w-10 !bg-navy-light" />
                                    <p class="max-w-[80%] rounded-2xl rounded-bl-md bg-white px-4 py-3 text-slate-800">Jawabanmu jelas! Lebih tepat: <strong lang="en">I want to learn about the hotel industry.</strong></p>
                                </div>
                            </div>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        {{-- ========== Bagian 5: ajakan terakhir ========== --}}
        <section class="finale overflow-hidden bg-navy pt-16 text-center text-white lg:pt-24">
            <div class="mx-auto max-w-4xl px-4 sm:px-6">
                <h2 class="text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl">Berapa banyak peluang yang lewat karena kamu ragu buka mulut?</h2>
                <p class="mx-auto mt-5 max-w-2xl text-lg text-white/80">Wawancara yang dibatalkan sendiri, grup internasional yang cuma dibaca, beasiswa yang tidak jadi didaftar. Mulai latihannya di sini dulu.</p>
                <a href="{{ $trialUrl }}" class="btn-gold mt-8 px-8 text-lg">{{ Auth::check() ? 'Lanjut belajar' : 'Coba gratis 7 hari' }}</a>
            </div>
            <div class="mx-auto mt-10 flex max-w-5xl justify-center px-2" aria-hidden="true">
                @foreach (array_keys($languages) as $code)
                    <x-character :code="$code" class="-mx-[2.5%] w-[24%] first:ml-0 last:mr-0 sm:w-[22%]" />
                @endforeach
            </div>
        </section>
    </main>

    <x-site-footer />

    <script>
        // Tombol "Pilih bahasa": kelima karakter menyapa sebentar supaya jelas mana yang dipilih
        function greetFromCards() {
            const cards = document.querySelectorAll('.language-card');
            cards.forEach((card) => card.classList.add('is-talking'));
            setTimeout(() => cards.forEach((card) => card.classList.remove('is-talking')), 2200);
        }
    </script>
</body>
</html>
