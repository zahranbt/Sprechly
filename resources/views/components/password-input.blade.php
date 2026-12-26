@props(['name'])

<div class="relative">
    <input id="{{ $name }}" type="password" name="{{ $name }}" {{ $attributes->merge(['class' => 'form-input pr-28', 'required' => true]) }}>
    <button type="button" onclick="toggleAuthPassword('{{ $name }}', this)" aria-pressed="false" aria-label="Lihat atau sembunyikan password"
            class="absolute inset-y-0 right-1.5 my-auto h-10 rounded-full px-3 text-sm font-semibold text-slate-600 hover:text-navy">Lihat</button>
</div>
