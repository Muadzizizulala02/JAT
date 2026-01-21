<nav x-data="{ open: false }"
    class="sticky top-0 z-50 w-full bg-white/80 backdrop-blur-xl border-b border-gray-100 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <div class="shrink-0 flex items-center transition-transform hover:scale-105 duration-300">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('logo.png') }}" alt="Logo"
                            class="block h-20 w-auto hover:opacity-90 transition-opacity">
                    </a>
                </div>

                <div class="hidden space-x-2 sm:flex">
                    <a href="{{ route('resumes.index') }}"
                        class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-full transition-all duration-200
                       {{ request()->routeIs('resumes.*')
                           ? 'bg-gray-100 text-gray-900'
                           : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                        <span>My Resumes</span>
                    </a>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center gap-3 px-2 py-1.5 border border-transparent text-sm font-bold rounded-full text-gray-600 hover:bg-gray-50 transition ease-in-out duration-150 focus:outline-none">
                            <div class="text-right hidden md:block leading-tight">
                                <div class="text-xs text-gray-400 font-medium">Welcome back</div>
                                <div>{{ Auth::user()->name }}</div>
                            </div>
                            <div class="h-9 w-9 rounded-full bg-gray-100 p-0.5 border border-gray-200">
                                <img class="rounded-full h-full w-full object-cover"
                                    src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random&color=fff"
                                    alt="Avatar">
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="p-1">
                            <x-dropdown-link :href="route('profile.edit')"
                                class="rounded-lg hover:bg-indigo-50 hover:text-indigo-600">
                                👤 {{ __('Profile') }}
                            </x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" class="rounded-lg hover:bg-red-50 hover:text-red-600"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    👋 {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-xl text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{ 'block': open, 'hidden': !open }"
        class="hidden sm:hidden bg-white/90 backdrop-blur-xl border-b border-gray-100">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <x-responsive-nav-link :href="route('resumes.index')" :active="request()->routeIs('resumes.*')" class="rounded-xl">
                📂 {{ __('My Resumes') }}
            </x-responsive-nav-link>
        </div>
        <div class="pt-4 pb-4 border-t border-gray-100 bg-gray-50/50">
            <div class="px-6 flex items-center gap-3">
                <div class="h-10 w-10 rounded-full bg-indigo-100 p-0.5 border border-indigo-200">
                    <img class="rounded-full h-full w-full"
                        src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random&color=fff"
                        alt="Avatar">
                </div>
                <div>
                    <div class="font-bold text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <div class="mt-3 space-y-1 px-4">
                <x-responsive-nav-link :href="route('profile.edit')" class="rounded-xl">
                    👤 {{ __('Profile') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" class="rounded-xl text-red-600"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        👋 {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
