@php
    $links = [
        ['Instagram Sprechly.id', 'instagram', config('sprechly.instagram')],
        ['Email '.config('sprechly.email'), 'mail', 'mailto:'.config('sprechly.email')],
        ['LinkedIn Sprechly.id', 'linkedin', config('sprechly.linkedin')],
    ];
@endphp

<footer class="bg-white">
    <div class="mx-auto flex max-w-6xl flex-col-reverse items-center justify-between gap-5 border-t border-slate-200 px-4 py-8 sm:flex-row sm:px-6">
        <p class="text-sm text-slate-500">&copy; {{ date('Y') }} Sprechly.id</p>
        <ul class="flex gap-3">
            @foreach ($links as [$label, $icon, $url])
                <li>
                    <a href="{{ $url }}" aria-label="{{ $label }}" title="{{ $label }}" @if (str_starts_with($url, 'http')) target="_blank" rel="noopener" @endif
                       class="flex h-11 w-11 items-center justify-center rounded-full bg-navy text-white transition-colors hover:bg-gold hover:text-navy">
                        <x-icon :name="$icon" />
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</footer>
