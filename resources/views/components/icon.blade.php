@props(['name'])

@php
    // Semua ikon memakai garis yang sama tebal supaya seragam. Warnanya mengikuti warna tulisan.
    $icons = [
        'home' => '<path d="M3 10.8 12 3.5l9 7.3V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
        'book' => '<path d="M12 7v13"/><path d="M12 7c-1-1.900-3-3-5.500-3H3v13.500h4.500c2 0 3.500.9 4.500 2.500 1-1.600 2.500-2.500 4.500-2.500H21V4h-3.500C15 4 13 5.100 12 7z"/>',
        'quiz' => '<rect x="5" y="4.500" width="14" height="16.500" rx="2"/><path d="M9 4.500V3h6v1.500"/><path d="m9 13.200 2.200 2.200L15.200 11"/>',
        'chat' => '<path d="M20.500 11.500a8 8 0 0 1-11.700 7.100L4 20l1.400-4.500a8 8 0 1 1 15.100-4z"/><path d="M9 11.500h.01M12.500 11.500h.01M16 11.500h.01"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4.500 20.500a7.500 7.500 0 0 1 15 0"/>',
        'users' => '<circle cx="9" cy="8.500" r="3.500"/><path d="M2.500 20a6.500 6.500 0 0 1 13 0"/><path d="M16 5.300a3.500 3.500 0 0 1 0 6.400M18 14.200a6.500 6.500 0 0 1 3.500 5.800"/>',
        'flame' => '<path d="M12 2.800c.6 3.200 5.900 5.500 5.900 11a5.900 5.900 0 0 1-11.800 0c0-1.900.8-3.300 1.900-4.300.3 1.300 1 2 1.800 2.300-.2-3.700.5-6.700 2.200-9z"/>',
        'mic' => '<rect x="9" y="2.500" width="6" height="11.500" rx="3"/><path d="M5.500 11.500a6.500 6.500 0 0 0 13 0M12 18v3.500"/>',
        'stop' => '<rect x="6.500" y="6.500" width="11" height="11" rx="2" fill="currentColor"/>',
        'play' => '<path d="M8 5.200v13.600L18.800 12z" fill="currentColor"/>',
        'volume' => '<path d="M11 5 6.500 9H3v6h3.500L11 19z"/><path d="M15 9a4.500 4.500 0 0 1 0 6M18 6a9 9 0 0 1 0 12"/>',
        'pencil' => '<path d="m4 20 1-4.500L16 4.500a2.100 2.100 0 0 1 3 0l.5.5a2.100 2.100 0 0 1 0 3L8.500 19z"/><path d="m14 6.500 3.500 3.500"/>',
        'trophy' => '<path d="M7 4h10v5a5 5 0 0 1-10 0z"/><path d="M7 5.500H4c0 3 1.300 4.500 3.400 4.700M17 5.500h3c0 3-1.300 4.500-3.400 4.700M12 14v3.500M8.500 20.500h7M10 20.500c0-1.800.8-3 2-3s2 1.200 2 3"/>',
        'star' => '<path d="m12 3.5 2.600 5.400 5.900.8-4.300 4.100 1 5.900-5.200-2.800-5.200 2.800 1-5.900L3.500 9.700l5.900-.8z"/>',
        'gem' => '<path d="M7 4.500h10l4 5-9 10.500L3 9.500zM3 9.500h18M9 9.500l3 10.500 3-10.500"/>',
        'copy' => '<rect x="8.500" y="8.500" width="12" height="12" rx="2"/><path d="M15.500 8.500v-5h-12v12h5"/>',
        'refresh' => '<path d="M20 11a8 8 0 0 0-14.300-4L3.500 9.200M3.500 4.500v4.700h4.700M4 13a8 8 0 0 0 14.300 4l2.200-2.200M20.500 19.500v-4.700h-4.700"/>',
        'arrow-left' => '<path d="M19 12H5M11.500 5.500 5 12l6.500 6.500"/>',
        'chevron-right' => '<path d="m9 5.500 6.500 6.500L9 18.500"/>',
        'chevron-down' => '<path d="M5.500 9 12 15.500 18.500 9"/>',
        'check' => '<path d="m5 12.500 4.500 4.500L19 7"/>',
        'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'send' => '<path d="M20.500 3.500 10 14M20.500 3.500 14 20.500 10 14l-6.500-4z"/>',
        'trash' => '<path d="M4 7h16M9.500 7V4.500h5V7M6.500 7l.8 13h9.400l.8-13M10 11v5.500M14 11v5.500"/>',
        'logout' => '<path d="M14.500 8V4.500H4.500v15h10V16M9.500 12h11M17 8.500l3.500 3.500-3.500 3.500"/>',
        'instagram' => '<rect x="3.500" y="3.500" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17 7h.01"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.500 7 8.500 6.200L20.500 7"/>',
        'linkedin' => '<path d="M6 10v8M6 6.200v.01M10.500 18v-8M10.500 13.500c0-2.200 1.400-3.700 3.600-3.700S17.700 11.200 17.700 13.500V18"/>',
    ];
@endphp

<svg {{ $attributes->merge(['class' => $attributes->has('class') ? 'shrink-0' : 'h-5 w-5 shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icons[$name] ?? '' !!}</svg>
