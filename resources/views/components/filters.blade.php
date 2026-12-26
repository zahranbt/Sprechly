@props(['route', 'languages', 'categories', 'icon' => 'book'])

{{-- Saringan materi dan kuis. Setiap pilihan adalah tautan, jadi langsung berlaku saat diklik. --}}
@php
    $current = request()->only(['language', 'level', 'category']);
    $url = fn (string $key, ?string $value) => route($route, array_filter([...$current, $key => $value]));
@endphp

<div {{ $attributes->class('space-y-4') }}>
    <nav class="grid max-w-xl grid-cols-6 gap-1" aria-label="Pilih bahasa">
        <a href="{{ $url('language', null) }}" class="pick" @if (! request('language')) aria-current="true" @endif>
            <span class="avatar h-12 w-12 bg-white text-navy sm:h-16 sm:w-16"><x-icon :name="$icon" class="h-6 w-6" /></span>
            <span>Semua</span>
        </a>
        @foreach ($languages as $language)
            <a href="{{ $url('language', $language->code) }}" class="pick" @if (request('language') === $language->code) aria-current="true" @endif>
                <x-avatar :code="$language->code" class="h-12 w-12 sm:h-16 sm:w-16" />
                <span>{{ $language->label }}</span>
            </a>
        @endforeach
    </nav>

    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ $url('level', null) }}" class="chip" @if (! request('level')) aria-current="true" @endif>Semua level</a>
        @foreach (config('sprechly.levels') as $value => $label)
            <a href="{{ $url('level', $value) }}" class="chip" @if (request('level') === $value) aria-current="true" @endif>{{ $label }}</a>
        @endforeach

        <label for="category" class="sr-only">Kategori</label>
        <select id="category" class="chip w-full pr-10 sm:ml-auto sm:w-auto" onchange="location = this.value">
            <option value="{{ $url('category', null) }}">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $url('category', $category) }}" @selected(request('category') === $category)>{{ __($category) }}</option>
            @endforeach
        </select>
    </div>
</div>
