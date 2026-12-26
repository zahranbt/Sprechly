@props(['code'])

{{-- Dua gambar ditumpuk: tersenyum, dan mulut terbuka yang muncul saat kelas is-talking dipasang. --}}
<span {{ $attributes->class('character') }}>
    <img src="{{ asset("images/characters/{$code}.svg") }}" alt="" width="200" height="200">
    <img src="{{ asset("images/characters/{$code}-talk.svg") }}" alt="" width="200" height="200" class="character-talk">
</span>
