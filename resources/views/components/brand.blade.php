@props(['compact' => false])

{{-- Logo dan nama. Selalu di atas latar navy supaya kotak logonya menyatu.
     compact: di HP cukup logonya, supaya nama pengguna muat. --}}
<a {{ $attributes->merge(['href' => url('/'), 'class' => 'inline-flex shrink-0 items-center gap-2.5']) }}>
    <img src="{{ asset('images/logo-mark.webp') }}" alt="" width="40" height="40" class="h-10 w-10">
    <span @class(['text-xl font-extrabold tracking-tight text-gold max-[359px]:sr-only', 'sr-only sm:not-sr-only' => $compact])>Sprechly.id</span>
</a>
