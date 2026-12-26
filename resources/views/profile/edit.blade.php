@php
    $isAdmin = $user->isAdmin();
    $preference = $user->activePreference();
@endphp

<x-app-layout>
    <x-slot name="title">Profil</x-slot>

    <section class="bg-navy pb-24 pt-8 text-white sm:pt-12">
        <div class="mx-auto flex max-w-6xl flex-col gap-7 px-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex min-w-0 items-center gap-4 sm:gap-6">
                <x-avatar :user="$user" class="h-24 w-24 !text-3xl ring-4 ring-gold sm:h-32 sm:w-32" />
                <div class="min-w-0">
                    <h1 class="break-words text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl">{{ $user->name }}</h1>
                    <p class="mt-1 truncate text-white/75">{{ $user->email }}</p>
                    @if ($isAdmin)
                        <p class="mt-1 font-semibold text-gold">Admin</p>
                    @elseif ($preference)
                        <p class="mt-1 font-semibold text-gold">Bahasa {{ $preference->language->label }}, level {{ config("sprechly.levels.{$preference->target_level}") }}</p>
                    @endif
                </div>
            </div>

            @unless ($isAdmin)
                <dl class="grid grid-cols-3 gap-4 sm:gap-10">
                    @foreach (['Streak' => $user->currentStreak().' hari', 'Level' => $user->calculateLevel(), 'Total XP' => number_format($user->xp ?? 0, 0, ',', '.')] as $label => $value)
                        <div>
                            <dt class="text-sm text-white/75">{{ $label }}</dt>
                            <dd class="text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endunless
        </div>
    </section>

    <div class="relative mx-auto -mt-14 grid max-w-6xl items-start gap-5 px-4 sm:px-6 lg:grid-cols-2">
        <div class="card-surface p-5 sm:p-7">
            @include('profile.partials.update-profile-information-form')
        </div>

        @unless ($isAdmin)
            <div class="space-y-5">
                <section class="card-surface p-5 sm:p-7">
                    <h2 class="text-xl font-extrabold tracking-tight">Tujuh hari terakhir</h2>
                    <x-streak-week :user="$user" class="mt-4" />
                </section>

                <section class="card-surface p-5 sm:p-7">
                    <div class="flex items-center justify-between gap-4">
                        <h2 class="text-xl font-extrabold tracking-tight">Pencapaian</h2>
                        <a href="{{ route('leaderboard') }}" class="text-link text-sm">Lihat peringkat</a>
                    </div>
                    <ul class="mt-4 space-y-3">
                        @foreach ($achievements as $achievement)
                            @php $done = $earned->contains($achievement->id); @endphp
                            <li class="flex items-center gap-3.5">
                                <span @class(['flex h-11 w-11 shrink-0 items-center justify-center rounded-full', 'bg-gold text-navy' => $done, 'bg-slate-100 text-slate-500' => ! $done])>
                                    <x-icon :name="['star' => 'star', 'trophy' => 'trophy', 'book' => 'book', 'gem' => 'gem', 'fire' => 'flame'][$achievement->badge_icon] ?? 'star'" />
                                </span>
                                <span class="min-w-0 flex-1 leading-snug">{{ rtrim($achievement->description, '.') }}</span>
                                <span @class(['shrink-0 text-sm font-bold', 'text-navy' => $done, 'text-slate-500' => ! $done])>{{ $done ? 'Selesai' : '+'.$achievement->xp_reward.' XP' }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            </div>
        @endunless

        <div class="card-surface p-5 sm:p-7 lg:col-span-2">
            @include('profile.partials.update-password-form')
        </div>

        <div class="card-surface p-5 sm:p-7 lg:col-span-2">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
