<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold">User Details</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="card-surface p-6 space-y-4">
                <div class="flex items-center justify-between pb-4 border-b border-brand-border">
                    <div>
                        <h3 class="font-display text-xl font-bold">{{ $user->name }}</h3>
                        <p class="text-sm text-brand-text-secondary">{{ $user->email }}</p>
                    </div>
                    <div>
                        @if($user->isAdmin())
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#1b3358]/10 text-[#1b3358]">
                                Admin
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                User
                            </span>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="p-3 rounded-xl bg-brand-bg">
                        <span class="text-xs text-brand-text-secondary block">Proficiency Level</span>
                        <span class="font-semibold">{{ $user->proficiency_level ?? 'Beginner' }}</span>
                    </div>

                    <div class="p-3 rounded-xl bg-brand-bg">
                        <span class="text-xs text-brand-text-secondary block">Total XP</span>
                        <span class="font-semibold">{{ $user->xp ?? 0 }} XP</span>
                    </div>

                    <div class="p-3 rounded-xl bg-brand-bg">
                        <span class="text-xs text-brand-text-secondary block">Daily Streak</span>
                        <span class="font-semibold">{{ $user->daily_streak ?? 0 }} Days</span>
                    </div>

                    <div class="p-3 rounded-xl bg-brand-bg">
                        <span class="text-xs text-brand-text-secondary block">Account Status</span>
                        @if($user->is_active ?? true)
                            <span class="font-semibold text-emerald-700">Active</span>
                        @else
                            <span class="font-semibold text-rose-700">Inactive</span>
                        @endif
                    </div>

                    <div class="p-3 rounded-xl bg-brand-bg">
                        <span class="text-xs text-brand-text-secondary block">Registered At</span>
                        <span class="font-semibold">
                            @if(!empty($user->created_at))
                                {{ \Illuminate\Support\Carbon::parse($user->created_at)->format('d M Y, H:i') }}
                            @else
                                -
                            @endif
                        </span>
                    </div>

                    <div class="p-3 rounded-xl bg-brand-bg">
                        <span class="text-xs text-brand-text-secondary block">Email Verified</span>
                        <span class="font-semibold">
                            @if(!empty($user->email_verified_at))
                                Yes ({{ \Illuminate\Support\Carbon::parse($user->email_verified_at)->format('d M Y') }})
                            @else
                                No
                            @endif
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-4 border-t border-brand-border">
                    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-4 py-2 rounded-xl border border-brand-border text-sm font-medium text-brand-text-secondary hover:bg-brand-bg transition duration-150 ease-in-out">
                        Back
                    </a>
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn-primary text-sm">
                        Edit User
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
