@php
    $user = Auth::user();
    $isAdmin = $user->isAdmin();
    $streak = $user->currentStreak();

    // Menu atas hanya untuk admin. Pelajar memakai menu bawah (components/bottom-nav).
    $adminLinks = [
        ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
        ['Materials', 'admin.materials.index', 'admin.materials.*'],
        ['Quizzes', 'admin.quizzes.index', 'admin.quizzes.*'],
        ['Languages', 'admin.languages.index', 'admin.languages.*'],
        ['Users', 'admin.users.index', 'admin.users.*'],
    ];
@endphp

<nav x-data="{ open: false }" class="relative z-50 bg-navy text-white" aria-label="Menu atas">
    <div @class(['mx-auto flex h-16 items-center justify-between gap-4 px-4 sm:px-6', 'max-w-6xl' => ! $isAdmin, 'max-w-7xl lg:px-8' => $isAdmin])>
        <x-brand :href="route('dashboard')" compact />

        @if ($isAdmin)
            <div class="ms-6 hidden h-full flex-1 gap-7 md:flex">
                @foreach ($adminLinks as [$label, $route, $pattern])
                    <x-nav-link :href="route($route)" :active="request()->routeIs($pattern)">{{ __($label) }}</x-nav-link>
                @endforeach
            </div>
        @endif

        <div class="flex min-w-0 items-center gap-2 sm:gap-3">
            @unless ($isAdmin)
                <a href="{{ route('profile.edit') }}" class="inline-flex h-11 shrink-0 items-center gap-1.5 rounded-full bg-white/10 px-3.5 font-bold text-gold transition-colors hover:bg-white/15" title="Streak {{ $streak }} hari">
                    <x-icon name="flame" />
                    <span aria-hidden="true">{{ $streak }}</span>
                    <span class="sr-only">Streak {{ $streak }} hari</span>
                </a>
            @endunless

            <x-dropdown align="right" width="w-56">
                <x-slot name="trigger">
                    <button type="button" class="flex h-11 max-w-full items-center gap-2 rounded-full bg-white py-1 pl-1 pr-3 text-sm font-bold text-navy transition-colors hover:bg-slate-100">
                        <x-avatar :user="$user" class="h-9 w-9" />
                        <span class="truncate sm:max-w-[180px]">{{ $user->name }}</span>
                        <x-icon name="chevron-down" class="h-4 w-4" />
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')"><x-icon name="user" class="h-5 w-5 text-slate-500" />{{ __('Profile') }}</x-dropdown-link>
                    @unless ($isAdmin)
                        <x-dropdown-link :href="route('leaderboard')"><x-icon name="trophy" class="h-5 w-5 text-slate-500" />{{ __('Leaderboard') }}</x-dropdown-link>
                    @endunless
                    <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-slate-200 pt-1">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-3 px-4 py-2.5 text-start text-sm font-medium text-slate-700 transition-colors hover:bg-slate-100">
                            <x-icon name="logout" class="h-5 w-5 text-slate-500" />{{ __('Log Out') }}
                        </button>
                    </form>
                </x-slot>
            </x-dropdown>

            @if ($isAdmin)
                <button type="button" @click="open = ! open" :aria-expanded="open" class="flex h-11 w-11 items-center justify-center rounded-full bg-white/10 md:hidden" aria-label="Buka menu">
                    <x-icon name="menu" />
                </button>
            @endif
        </div>
    </div>

    @if ($isAdmin)
        <div x-show="open" x-cloak class="border-t border-white/15 pb-2 md:hidden">
            @foreach ($adminLinks as [$label, $route, $pattern])
                <x-responsive-nav-link :href="route($route)" :active="request()->routeIs($pattern)">{{ __($label) }}</x-responsive-nav-link>
            @endforeach
        </div>
    @endif
</nav>
