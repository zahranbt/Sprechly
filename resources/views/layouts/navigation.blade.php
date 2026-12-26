<nav x-data="{ open: false }" class="bg-white/90 border-b border-brand-border/80 backdrop-blur-md relative z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-14 sm:h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 sm:gap-2.5 group">
                        <x-application-logo class="block h-7 w-7 sm:h-9 sm:w-9 rounded-lg object-contain shadow-sm group-hover:scale-105 transition-transform duration-200" />
                        <span class="font-display font-bold text-base sm:text-lg text-[#e5ad41]">Sprechly.id</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @if(!Auth::user()->is_admin)
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link :href="route('materials.index')" :active="request()->routeIs('materials.*')">
                            {{ __('Materials') }}
                        </x-nav-link>
                        <x-nav-link :href="route('quizzes.index')" :active="request()->routeIs('quizzes.*')">
                            {{ __('Quizzes') }}
                        </x-nav-link>
                        <x-nav-link :href="route('ai.index')" :active="request()->routeIs('ai.*')">
                            {{ __('AI Assistant') }}
                        </x-nav-link>
                        <x-nav-link :href="route('leaderboard')" :active="request()->routeIs('leaderboard')">
                            {{ __('Leaderboard') }}
                        </x-nav-link>
                    @endif
                    @if(Auth::user()->is_admin)
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.materials.index')" :active="request()->routeIs('admin.materials.*')">
                            {{ __('Materials') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.quizzes.index')" :active="request()->routeIs('admin.quizzes.*')">
                            {{ __('Quizzes') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.languages.index')" :active="request()->routeIs('admin.languages.*')">
                            {{ __('Languages') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                            {{ __('Users') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-semibold rounded-md text-[#e5ad41] bg-white hover:text-[#c49233] focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="text-[#e5ad41] hover:text-[#c49233]">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        @if(!Auth::user()->is_admin)
                            <x-dropdown-link :href="route('leaderboard')" class="text-[#e5ad41] hover:text-[#c49233]">
                                {{ __('Leaderboard') }}
                            </x-dropdown-link>
                        @endif

                        <!-- Authentication -->
                        <div class="border-t border-brand-border my-2"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 focus:outline-none focus:bg-red-50 transition duration-150 ease-in-out">
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-1.5 rounded-md text-brand-text-secondary hover:text-brand-text hover:bg-brand-bg focus:outline-none focus:bg-brand-bg transition duration-150 ease-in-out">
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu with Smooth .25s ease Transition -->
    <div x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-250 transform origin-top"
         x-transition:enter-start="opacity-0 -translate-y-2.5 scale-98"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200 transform origin-top"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 -translate-y-2.5 scale-98"
         class="sm:hidden">
        <div class="pt-1.5 pb-2 space-y-0.5">
            @if(!Auth::user()->is_admin)
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('materials.index')" :active="request()->routeIs('materials.*')">
                    {{ __('Materials') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('quizzes.index')" :active="request()->routeIs('quizzes.*')">
                    {{ __('Quizzes') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('ai.index')" :active="request()->routeIs('ai.*')">
                    {{ __('AI Assistant') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('leaderboard')" :active="request()->routeIs('leaderboard')">
                    {{ __('Leaderboard') }}
                </x-responsive-nav-link>
            @endif
            @if(Auth::user()->is_admin)
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.materials.index')" :active="request()->routeIs('admin.materials.*')">
                    {{ __('Materials') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.quizzes.index')" :active="request()->routeIs('admin.quizzes.*')">
                    {{ __('Quizzes') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.languages.index')" :active="request()->routeIs('admin.languages.*')">
                    {{ __('Languages') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    {{ __('Users') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-2 pb-1 border-t border-brand-border">
            <div class="px-4">
                <div class="font-medium text-sm text-[#e5ad41]">{{ Auth::user()->name }}</div>
                <div class="font-medium text-xs text-[#e5ad41]/80">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-1.5 space-y-0.5">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-[#e5ad41] hover:text-[#c49233]">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                @if(!Auth::user()->is_admin)
                    <x-responsive-nav-link :href="route('leaderboard')" class="text-[#e5ad41] hover:text-[#c49233]">
                        {{ __('Leaderboard') }}
                    </x-responsive-nav-link>
                @endif

                <!-- Authentication -->
                <div class="border-t border-brand-border my-1.5"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 focus:outline-none focus:bg-red-50 transition duration-150 ease-in-out">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>