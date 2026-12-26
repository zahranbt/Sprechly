<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold">Detail pengguna</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <div class="card-surface p-6 space-y-4">
                <div class="flex items-center justify-between pb-4 border-b border-brand-border">
                    <div>
                        <h3 class="font-display text-xl font-bold">{{ $user->name }}</h3>
                        <p class="text-sm text-brand-text-secondary">{{ $user->email }}</p>
                    </div>
                    <div>
                        @if($user->isAdmin())
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-navy/10 text-navy">
                                Admin
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                Pengguna
                            </span>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="p-3 rounded-xl bg-brand-bg">
                        <span class="text-xs text-brand-text-secondary block">Level</span>
                        <span class="font-semibold">{{ $user->proficiency_level ?? 'Beginner' }}</span>
                    </div>

                    <div class="p-3 rounded-xl bg-brand-bg">
                        <span class="text-xs text-brand-text-secondary block">Total XP</span>
                        <span class="font-semibold">{{ $user->xp ?? 0 }} XP</span>
                    </div>

                    <div class="p-3 rounded-xl bg-brand-bg">
                        <span class="text-xs text-brand-text-secondary block">Streak</span>
                        <span class="font-semibold">{{ $user->daily_streak ?? 0 }} hari</span>
                    </div>

                    <div class="p-3 rounded-xl bg-brand-bg">
                        <span class="text-xs text-brand-text-secondary block">Status akun</span>
                        @if($user->is_active ?? true)
                            <span class="font-semibold text-navy">Aktif</span>
                        @else
                            <span class="font-semibold text-danger">Nonaktif</span>
                        @endif
                    </div>

                    <div class="p-3 rounded-xl bg-brand-bg">
                        <span class="text-xs text-brand-text-secondary block">Terdaftar sejak</span>
                        <span class="font-semibold">
                            @if(!empty($user->created_at))
                                {{ \Illuminate\Support\Carbon::parse($user->created_at)->translatedFormat('d M Y, H:i') }}
                            @else
                                -
                            @endif
                        </span>
                    </div>

                    <div class="p-3 rounded-xl bg-brand-bg">
                        <span class="text-xs text-brand-text-secondary block">Email terverifikasi</span>
                        <span class="font-semibold">
                            @if(!empty($user->email_verified_at))
                                Sudah ({{ \Illuminate\Support\Carbon::parse($user->email_verified_at)->translatedFormat('d M Y') }})
                            @else
                                Belum
                            @endif
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-4 border-t border-brand-border">
                    <a href="{{ route('admin.users.index') }}" class="btn-secondary">
                        Kembali
                    </a>
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn-primary">
                        Ubah pengguna
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
