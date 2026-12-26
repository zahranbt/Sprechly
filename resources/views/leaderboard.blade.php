@php
    $podium = $topUsers->take(3)->values();
    // Urutan di panggung: juara 2 di kiri, juara 1 di tengah, juara 3 di kanan
    $steps = [[1, 'h-20 sm:h-24', 'bg-navy-tint text-navy'], [0, 'h-28 sm:h-36', 'bg-gold text-navy'], [2, 'h-14 sm:h-16', 'bg-white/15 text-white']];
@endphp

<x-app-layout>
    <x-slot name="title">Peringkat</x-slot>

    <section class="bg-navy pt-8 text-white sm:pt-12">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">Peringkat</h1>
            <p class="mt-1.5 text-lg text-white/80">Kamu di urutan {{ $currentUserRank }} dengan {{ number_format(Auth::user()->xp ?? 0, 0, ',', '.') }} XP.</p>

            <ol class="mt-8 grid grid-cols-3 items-end gap-2 text-center sm:gap-4">
                @foreach ($steps as [$index, $height, $color])
                    <li>
                        @isset($podium[$index])
                            <x-avatar :user="$podium[$index]" @class(['mx-auto !text-xl ring-4', 'h-24 w-24 ring-gold sm:h-28 sm:w-28' => $index === 0, 'h-16 w-16 ring-white/25 sm:h-20 sm:w-20' => $index !== 0]) />
                            <p class="mt-2.5 truncate px-1 text-sm font-bold sm:text-base">{{ $podium[$index]->name }}</p>
                            <p class="text-sm text-white/75">{{ number_format($podium[$index]->xp, 0, ',', '.') }} XP</p>
                        @endisset
                        <p class="mt-3 flex items-center justify-center rounded-t-2xl text-3xl font-extrabold {{ $height }} {{ $color }}">{{ $index + 1 }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <div class="mx-auto max-w-3xl px-4 pt-6 sm:px-6">
        <ol class="card-surface divide-y divide-slate-200 overflow-hidden">
            @foreach ($topUsers as $index => $learner)
                @php $isMe = $learner->id === Auth::id(); @endphp
                <li @class(['flex items-center gap-3 px-4 py-3 sm:gap-4 sm:px-6', 'bg-gold-tint' => $isMe])>
                    <span class="w-7 shrink-0 text-center font-extrabold text-navy">{{ $index + 1 }}</span>
                    <x-avatar :user="$learner" class="h-11 w-11" />
                    <span class="min-w-0 flex-1">
                        <span class="flex gap-1 font-bold text-slate-900"><span class="truncate">{{ $learner->name }}</span>@if ($isMe) <span>(kamu)</span>@endif</span>
                        <span class="block text-sm text-slate-600">Level {{ $learner->calculateLevel() }}, streak {{ $learner->currentStreak() }} hari</span>
                    </span>
                    <span class="shrink-0 font-bold text-navy">{{ number_format($learner->xp, 0, ',', '.') }} XP</span>
                </li>
            @endforeach
        </ol>
        <p class="mt-4 text-center text-sm text-slate-600">Baca materi dan kerjakan kuis untuk menambah XP.</p>
    </div>
</x-app-layout>
