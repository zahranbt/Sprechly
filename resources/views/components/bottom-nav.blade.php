@php
    $language = Auth::user()->activePreference()?->language->code;
    $filter = $language ? ['language' => $language] : [];

    // [tulisan, ikon, alamat, halaman yang membuatnya menyala]
    $links = [
        ['Materi', 'book', route('materials.index', $filter), 'materials.*'],
        ['Kuis', 'quiz', route('quizzes.index', $filter), 'quizzes.*'],
        ['Beranda', 'home', route('dashboard'), 'dashboard'],
        ['Chat AI', 'chat', route('ai.index'), 'ai.*'],
        ['Profil', 'user', route('profile.edit'), 'profile.*'],
    ];
@endphp

<nav class="bottom-nav" aria-label="Menu utama">
    @foreach ($links as [$label, $icon, $url, $pattern])
        <a href="{{ $url }}" @class(['bottom-nav-link', 'bottom-nav-home' => $icon === 'home']) @if (request()->routeIs($pattern)) aria-current="page" @endif>
            <span class="bottom-nav-icon"><x-icon :name="$icon" class="h-6 w-6" /></span>
            <span>{{ $label }}</span>
        </a>
    @endforeach
</nav>
