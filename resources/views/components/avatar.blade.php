@props(['user' => null, 'code' => null])

@php
    $code ??= $user?->avatar;
    $language = config("sprechly.languages.$code");
    $initials = collect(explode(' ', $user?->name ?? ''))->filter()->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->join('');
@endphp

{{-- Foto profil bulat: karakter kalau sudah dipilih, inisial nama kalau belum. --}}
<span {{ $attributes->class(['avatar', 'field-'.($language['color'] ?? 'tint')]) }}>
    @if ($language)
        <img src="{{ asset("images/characters/{$code}.svg") }}" alt="" width="200" height="200">
    @else
        {{ $initials }}
    @endif
</span>
