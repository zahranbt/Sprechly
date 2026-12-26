<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-display text-2xl font-bold text-slate-900 leading-tight">
                {{ __('Profile') }}
            </h2>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#1b3358]/10 text-[#1b3358]">
                {{ Auth::user()->isAdmin() ? 'Admin' : (Auth::user()->proficiency_level ?? 'Beginner') }}
            </span>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            <!-- Compact Account Header -->
            <div class="card-surface p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="w-11 h-11 rounded-full bg-[#1b3358] text-white flex items-center justify-center font-bold text-base shrink-0">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-base font-bold text-slate-900 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-sm text-slate-500 truncate">{{ Auth::user()->email }}</p>
                    </div>
                </div>

                @if(!Auth::user()->isAdmin())
                    <div class="flex items-center gap-5 text-sm border-t sm:border-t-0 pt-3 sm:pt-0 border-slate-200 shrink-0">
                        <div>
                            <span class="text-xs text-slate-500 block">Level</span>
                            <span class="font-bold text-slate-900">{{ Auth::user()->calculateLevel() }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-500 block">Total XP</span>
                            <span class="font-bold text-[#1b3358]">{{ number_format(Auth::user()->xp ?? 0) }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-500 block">Streak</span>
                            <span class="font-bold text-slate-900">{{ Auth::user()->daily_streak ?? 0 }} hari</span>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Compact 2-Column Settings Grid -->
            <div class="grid lg:grid-cols-12 gap-5 items-start">
                <div class="lg:col-span-6 card-surface p-5 sm:p-6">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="lg:col-span-6 space-y-5">
                    <div class="card-surface p-5 sm:p-6">
                        @include('profile.partials.update-password-form')
                    </div>

                    <div class="card-surface p-5 sm:p-6">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
