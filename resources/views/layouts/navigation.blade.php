<nav x-data="{ open: false }"
    class="fixed top-0 left-72 right-0 h-16 z-50
           bg-gradient-to-b from-white/90 to-white/70
           backdrop-blur-xl
           border-b border-slate-200/50
           shadow-[0_1px_0_0_rgba(15,23,42,0.06)]">

    <div class="h-full px-6 flex items-center justify-between">

        <!-- LEFT: (Optional future breadcrumb / title) -->
        <div class="flex items-center gap-3">

            {{-- <!-- Page Title Placeholder -->
            <div class="hidden md:block">
                <h1 class="text-sm font-semibold text-slate-700">
                    Dashboard
                </h1>
            </div> --}}

        </div>


        <!-- RIGHT: User Menu -->
        <div class="flex items-center gap-4">

            <!-- Notification (optional future) -->
            <button class="relative p-2 rounded-xl hover:bg-slate-100 transition">
                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0m6 0H9" />
                </svg>
                <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
            </button>


            <!-- User Dropdown -->
            <x-dropdown align="right" width="56">

                <x-slot name="trigger">
                    <button
                        class="flex items-center gap-3 px-3 py-2 rounded-xl
                               bg-slate-50 hover:bg-slate-100
                               border border-slate-200
                               transition shadow-sm">

                        <!-- Avatar -->
                        @if (Auth::user()->photo)
                            <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="{{ Auth::user()->name }}"
                                class="w-8 h-8 rounded-full object-cover border border-slate-200">
                        @else
                            <div
                                class="w-8 h-8 rounded-full
        bg-gradient-to-br from-blue-500 to-indigo-600
        flex items-center justify-center
        text-white text-xs font-bold">

                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                            </div>
                        @endif

                        <!-- Name -->
                        <div class="text-left hidden sm:block">
                            <div class="text-sm font-semibold text-slate-700">
                                {{ Auth::user()->name }}
                            </div>
                            <div class="text-xs text-slate-400">
                                Admin
                            </div>
                        </div>

                        <!-- Chevron -->
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </x-slot>


                <x-slot name="content">

                    <div class="px-4 py-3 border-b border-slate-100">
                        <p class="text-sm font-semibold text-slate-700">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="text-xs text-slate-400">
                            {{ Auth::user()->email }}
                        </p>
                    </div>

                    <div class="py-2">

                        <x-dropdown-link :href="route('profile.edit')" class="hover:bg-slate-50">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                                class="text-red-500 hover:bg-red-50">
                                Log Out
                            </x-dropdown-link>
                        </form>

                    </div>

                </x-slot>

            </x-dropdown>

        </div>
    </div>


    <!-- MOBILE -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden bg-white border-t border-slate-200">

        <div class="px-4 py-3 space-y-2">

            <x-responsive-nav-link :href="route('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('profile.edit')">
                Profile
            </x-responsive-nav-link>

        </div>

        <div class="border-t border-slate-100 px-4 py-3">

            <div class="text-sm font-medium text-slate-700">
                {{ Auth::user()->name }}
            </div>

            <div class="text-xs text-slate-400 mb-2">
                {{ Auth::user()->email }}
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button class="text-sm text-red-500">
                    Logout
                </button>
            </form>

        </div>
    </div>

</nav>
