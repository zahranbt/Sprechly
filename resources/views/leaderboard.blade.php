<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-display text-xl sm:text-2xl font-bold text-brand-text leading-tight flex items-center gap-2">
                <svg class="w-5 h-5 text-brand-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                {{ __('Leaderboard') }}
            </h2>
            <div class="flex items-center gap-2 px-3 py-1.5 sm:px-4 sm:py-2 bg-brand-primary/10 rounded-lg self-start sm:self-auto text-xs sm:text-sm">
                <span class="text-brand-text-secondary">Your Rank:</span>
                <span class="text-base sm:text-lg font-bold text-brand-primary">#{{ $currentUserRank }}</span>
            </div>
        </div>
    </x-slot>

    @push('styles')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
        <style>
            .dataTables_wrapper .dataTables_length select,
            .dataTables_wrapper .dataTables_filter input {
                border: 1px solid #CBD5E1;
                border-radius: 0.5rem;
                padding: 0.35rem 0.6rem;
                font-size: 0.8125rem;
            }
            .dataTables_wrapper .dataTables_paginate .paginate_button {
                border-radius: 0.375rem;
                margin: 0 0.125rem;
                padding: 0.25rem 0.5rem !important;
                font-size: 0.75rem;
            }
            .dataTables_wrapper .dataTables_paginate .paginate_button.current {
                background: #1b3358 !important;
                color: white !important;
                border: none;
            }
            table.dataTable thead th {
                background-color: #F8FAFC;
            }
            @media (max-width: 640px) {
                .dataTables_wrapper .dataTables_length,
                .dataTables_wrapper .dataTables_filter {
                    float: none;
                    text-align: left;
                    width: 100%;
                    margin-bottom: 0.5rem;
                }
                .dataTables_wrapper .dataTables_filter input {
                    width: 100%;
                    margin-left: 0;
                    margin-top: 0.25rem;
                }
                .dataTables_wrapper .dataTables_info,
                .dataTables_wrapper .dataTables_paginate {
                    float: none;
                    text-align: center;
                    font-size: 0.75rem;
                    margin-top: 0.75rem;
                }
            }
        </style>
    @endpush

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#leaderboardTable').DataTable({
                    pageLength: 10,
                    lengthMenu: [5, 10, 25, 50],
                    order: [[0, 'asc']],
                    language: {
                        search: "Cari:",
                        lengthMenu: "Tampilkan _MENU_",
                        info: "_START_-_END_ dari _TOTAL_",
                        paginate: {
                            first: "«",
                            last: "»",
                            next: "›",
                            previous: "‹"
                        }
                    },
                    columnDefs: [
                        { orderable: false, targets: [1] }
                    ]
                });
            });
        </script>
    @endpush

    {{-- Reusable small SVG medal icon (no emoji, fixed size, no font-rendering surprises) --}}
    @php
        $medalColors = [
            0 => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-600', 'ring' => 'ring-yellow-300'],
            1 => ['bg' => 'bg-gray-100',   'text' => 'text-gray-500',   'ring' => 'ring-gray-300'],
            2 => ['bg' => 'bg-orange-100', 'text' => 'text-orange-500', 'ring' => 'ring-orange-300'],
        ];
    @endphp

    <div class="py-5 sm:py-10">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 space-y-6 sm:space-y-10">

            @if($topUsers->count() > 0)
                {{-- Top 3 Podium --}}
                <div class="flex items-end justify-center gap-1.5 sm:gap-6 px-1">

                    {{-- 2nd place (middle height) --}}
                    @if($topUsers->count() >= 2)
                        <div class="flex-1 max-w-[115px] sm:max-w-none sm:w-40 card-surface flex flex-col items-center justify-center p-2.5 sm:p-6 text-center border-2 border-brand-secondary/30 rounded-xl transform hover:scale-[1.02] transition-transform min-h-[115px] sm:min-h-[150px]">
                            <span class="inline-flex items-center justify-center w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-gray-100 text-gray-500 font-bold text-xs sm:text-sm ring-2 ring-gray-300 mb-1 sm:mb-2">2</span>
                            <div class="font-semibold text-xs sm:text-sm text-brand-text truncate max-w-full px-0.5" title="{{ $topUsers[1]->name }}">{{ $topUsers[1]->name }}</div>
                            <div class="text-[10px] sm:text-xs text-brand-text-secondary mt-0.5">{{ number_format($topUsers[1]->xp) }} XP</div>
                        </div>
                    @endif

                    {{-- 1st place (highest) --}}
                    <div class="flex-1 max-w-[130px] sm:max-w-none sm:w-48 card-surface flex flex-col items-center justify-center p-3 sm:p-6 text-center border-2 border-brand-primary/50 shadow-md sm:shadow-lg rounded-xl transform hover:scale-[1.02] transition-transform min-h-[140px] sm:min-h-[180px]">
                        <span class="inline-flex items-center justify-center w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-yellow-100 text-yellow-600 font-bold text-xs sm:text-base ring-2 ring-yellow-300 mb-1 sm:mb-2">1</span>
                        <div class="font-bold text-xs sm:text-base text-brand-text truncate max-w-full px-0.5" title="{{ $topUsers[0]->name }}">{{ $topUsers[0]->name }}</div>
                        <div class="text-xs sm:text-sm font-semibold text-brand-primary mt-0.5">{{ number_format($topUsers[0]->xp) }} XP</div>
                        @if($topUsers[0]->is_admin)
                            <div class="text-[10px] sm:text-xs text-brand-text-secondary mt-0.5">Admin</div>
                        @endif
                    </div>

                    {{-- 3rd place (lowest) --}}
                    @if($topUsers->count() >= 3)
                        <div class="flex-1 max-w-[115px] sm:max-w-none sm:w-40 card-surface flex flex-col items-center justify-center p-2.5 sm:p-6 text-center border-2 border-orange-400/30 rounded-xl transform hover:scale-[1.02] transition-transform min-h-[100px] sm:min-h-[130px]">
                            <span class="inline-flex items-center justify-center w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-orange-100 text-orange-500 font-bold text-xs sm:text-sm ring-2 ring-orange-300 mb-1 sm:mb-2">3</span>
                            <div class="font-semibold text-xs sm:text-sm text-brand-text truncate max-w-full px-0.5" title="{{ $topUsers[2]->name }}">{{ $topUsers[2]->name }}</div>
                            <div class="text-[10px] sm:text-xs text-brand-text-secondary mt-0.5">{{ number_format($topUsers[2]->xp) }} XP</div>
                        </div>
                    @endif
                </div>

                {{-- Full Leaderboard Table --}}
                <div class="card-surface p-3 sm:p-6 rounded-2xl">
                    <h3 class="font-display text-base sm:text-xl font-bold mb-4 sm:mb-6 flex items-center gap-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-brand-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        All Learners
                    </h3>

                    <div class="overflow-x-auto">
                        <table id="leaderboardTable" class="w-full divide-y divide-brand-border text-left">
                            <thead>
                                <tr class="bg-brand-bg/50">
                                    <th class="px-2 sm:px-6 py-2.5 sm:py-3.5 text-center sm:text-left text-xs font-semibold text-brand-text-secondary uppercase tracking-wider w-10 sm:w-16">Rank</th>
                                    <th class="px-2 sm:px-6 py-2.5 sm:py-3.5 text-left text-xs font-semibold text-brand-text-secondary uppercase tracking-wider">User</th>
                                    <th class="hidden md:table-cell px-4 sm:px-6 py-2.5 sm:py-3.5 text-left text-xs font-semibold text-brand-text-secondary uppercase tracking-wider">Level</th>
                                    <th class="px-2 sm:px-6 py-2.5 sm:py-3.5 text-right sm:text-left text-xs font-semibold text-brand-text-secondary uppercase tracking-wider">XP</th>
                                    <th class="hidden sm:table-cell px-4 sm:px-6 py-2.5 sm:py-3.5 text-left text-xs font-semibold text-brand-text-secondary uppercase tracking-wider">Streak</th>
                                    <th class="hidden lg:table-cell px-4 sm:px-6 py-2.5 sm:py-3.5 text-left text-xs font-semibold text-brand-text-secondary uppercase tracking-wider">Quiz</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-border">
                                @foreach($topUsers as $index => $user)
                                    <tr class="{{ $user->id === Auth::id() ? 'bg-brand-primary/5 border-l-2 sm:border-l-4 border-brand-primary' : 'hover:bg-brand-bg/50' }} transition-colors">
                                        <td class="px-1.5 sm:px-6 py-2 sm:py-3.5 whitespace-nowrap text-center sm:text-left">
                                            @if(isset($medalColors[$index]))
                                                <span class="inline-flex items-center justify-center w-6 h-6 sm:w-8 sm:h-8 shrink-0 rounded-full {{ $medalColors[$index]['bg'] }} {{ $medalColors[$index]['text'] }} font-bold text-xs sm:text-sm ring-1 sm:ring-2 {{ $medalColors[$index]['ring'] }}">
                                                    {{ $index + 1 }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center justify-center w-6 h-6 sm:w-8 sm:h-8 shrink-0 rounded-full bg-brand-bg text-brand-text font-semibold text-xs sm:text-sm">
                                                    {{ $index + 1 }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-2 sm:px-6 py-2 sm:py-3.5">
                                            <div class="flex items-center min-w-0">
                                                <div class="aspect-square w-7 h-7 sm:w-10 sm:h-10 shrink-0 rounded-full bg-gradient-to-br from-brand-primary to-brand-primary-hover text-white flex items-center justify-center font-bold text-xs sm:text-sm shadow-sm">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                                <div class="ml-2 sm:ml-3 min-w-0">
                                                    <div class="text-xs sm:text-sm font-medium text-brand-text flex items-center gap-1.5 min-w-0">
                                                        <span class="truncate max-w-[110px] sm:max-w-[200px]" title="{{ $user->name }}">{{ $user->name }}</span>
                                                        @if($user->id === Auth::id())
                                                            <span class="shrink-0 inline-flex items-center px-1.5 py-0.2 sm:px-2 sm:py-0.5 rounded text-[10px] sm:text-xs font-medium bg-brand-primary/10 text-brand-primary">You</span>
                                                        @endif
                                                    </div>
                                                    <div class="md:hidden flex items-center gap-1.5 text-[10px] text-brand-text-secondary mt-0.5">
                                                        <span>Lvl {{ $user->app_level }}</span>
                                                        <span class="sm:hidden">• {{ $user->daily_streak }}🔥</span>
                                                        @if($user->is_admin)
                                                            <span>• Admin</span>
                                                        @endif
                                                    </div>
                                                    @if($user->is_admin)
                                                        <div class="hidden md:block text-xs text-brand-text-secondary">
                                                            Admin
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="hidden md:table-cell px-4 sm:px-6 py-3.5 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-brand-primary/10 text-brand-primary">
                                                Lvl {{ $user->app_level }}
                                            </span>
                                        </td>
                                        <td class="px-2 sm:px-6 py-2 sm:py-3.5 whitespace-nowrap text-right sm:text-left">
                                            <div class="inline-flex items-center justify-end sm:justify-start">
                                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-brand-primary mr-0.5 sm:mr-1 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                </svg>
                                                <span class="text-xs sm:text-sm font-semibold text-brand-primary">{{ number_format($user->xp) }}<span class="hidden sm:inline"> XP</span></span>
                                            </div>
                                        </td>
                                        <td class="hidden sm:table-cell px-4 sm:px-6 py-3.5 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 text-orange-500 mr-1 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"></path>
                                                </svg>
                                                <span class="text-sm text-brand-text">{{ $user->daily_streak }} days</span>
                                            </div>
                                        </td>
                                        <td class="hidden lg:table-cell px-4 sm:px-6 py-3.5 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 text-brand-secondary mr-1 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                                                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path>
                                                </svg>
                                                <span class="text-sm text-brand-text">{{ $user->quiz_attempts_count }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-5 sm:mt-8 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <a href="{{ route('dashboard') }}" class="btn-secondary text-xs sm:text-sm flex items-center gap-2 w-full sm:w-auto justify-center">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Kembali ke Dashboard
                        </a>
                        <div class="text-xs sm:text-sm text-brand-text-secondary text-center">
                            Total {{ $topUsers->count() }} learners
                        </div>
                    </div>
                </div>
            @else
                <div class="card-surface p-6 sm:p-10 text-center rounded-2xl">
                    <h3 class="font-display text-base sm:text-lg font-bold text-brand-text mb-1">Belum ada data leaderboard</h3>
                    <p class="text-xs sm:text-sm text-brand-text-secondary mb-5">Selesaikan quiz untuk mulai mengumpulkan XP dan tampil di sini.</p>
                    <a href="{{ route('dashboard') }}" class="btn-secondary text-xs sm:text-sm">Kembali ke Dashboard</a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>