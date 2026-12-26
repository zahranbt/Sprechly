@props(['languages', 'preference' => null])

{{-- Pilih bahasa dan level yang dipelajari. Dipakai di beranda. --}}
<form method="POST" action="{{ route('dashboard.preferences') }}" {{ $attributes }}>
    @csrf

    <fieldset>
        <legend class="form-label">Bahasa</legend>
        <div class="mt-3 grid grid-cols-5 gap-1.5">
            @foreach ($languages as $language)
                <label class="pick">
                    <input type="radio" name="language_id" value="{{ $language->id }}" data-code="{{ $language->code }}" required @checked($preference ? $preference->language_id === $language->id : $loop->first)>
                    <x-avatar :code="$language->code" class="h-14 w-14 sm:h-16 sm:w-16" />
                    <span>{{ $language->label }}</span>
                </label>
            @endforeach
        </div>
    </fieldset>

    <fieldset class="mt-5">
        <legend class="form-label">Level</legend>
        <div class="grid grid-cols-3 gap-1 rounded-full bg-slate-100 p-1">
            @foreach (config('sprechly.levels') as $value => $label)
                <label class="segment">
                    <input type="radio" name="target_level" value="{{ $value }}" required @checked(($preference->target_level ?? 'Beginner') === $value)>
                    {{ $label }}
                </label>
            @endforeach
        </div>
    </fieldset>

    <button class="btn-primary mt-5 w-full">{{ $preference ? 'Simpan pilihan' : 'Mulai belajar' }}</button>
</form>
