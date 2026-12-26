@props(['user'])

{{-- Kalender streak: tujuh hari terakhir, hari yang ada belajarnya diberi api. --}}
<ol {{ $attributes->class('grid grid-cols-7 gap-1.5') }}>
    @foreach ($user->lastSevenDays() as $day)
        <li class="text-center">
            <span @class([
                'mx-auto flex h-10 w-10 items-center sm:h-12 sm:w-12 justify-center rounded-full',
                'bg-gold text-navy' => $day['studied'],
                'border-2 border-dashed border-gold text-gold-dark' => ! $day['studied'] && $day['today'],
                'bg-slate-100 text-slate-400' => ! $day['studied'] && ! $day['today'],
            ])>
                <x-icon name="flame" class="h-5 w-5 sm:h-6 sm:w-6" />
            </span>
            <span @class(['mt-1.5 block text-xs', 'font-bold text-navy' => $day['today'], 'text-slate-500' => ! $day['today']])>{{ $day['today'] ? 'Hari ini' : $day['label'] }}</span>
            <span class="sr-only">{{ $day['studied'] ? 'sudah belajar' : 'belum belajar' }}</span>
        </li>
    @endforeach
</ol>
