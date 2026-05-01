<nav x-data="{ open: false }" class="bg-emerald-800 border-b border-emerald-700 sticky top-0 z-50 shadow-md">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- LOGO SECTION -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 group">
                        <!-- Icon Box -->
                        <div
                            class="bg-white text-emerald-800 p-1.5 rounded-lg shadow-sm group-hover:bg-emerald-50 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <!-- Teks Logo -->
                        <div class="flex flex-col">
                            <span class="font-bold text-xl tracking-tight text-white leading-none">
                                Lab<span class="text-emerald-300">Inventory</span>
                            </span>
                        </div>
                    </a>
                </div>

                <!-- NAVIGATION LINKS (DESKTOP) -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                        class="text-emerald-100 hover:text-white hover:border-emerald-300 focus:text-white focus:border-emerald-300 border-transparent">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link :href="route('items.index')" :active="request()->routeIs('items.*')"
                        class="text-emerald-100 hover:text-white hover:border-emerald-300 focus:text-white focus:border-emerald-300 border-transparent">
                        {{ __('Inventaris') }}
                    </x-nav-link>

                    @if(auth()->user()->role == 'mahasiswa')
                    <x-nav-link :href="route('peminjaman.index')" :active="request()->routeIs('peminjaman.*')"
                        class="text-emerald-100 hover:text-white hover:border-emerald-300 focus:text-white focus:border-emerald-300 border-transparent">
                        {{ __('Peminjaman Saya') }}
                    </x-nav-link>
                    @endif

                    @if(auth()->user()->role == 'admin')
                    <x-nav-link :href="route('admin.peminjaman')" :active="request()->routeIs('admin.peminjaman')"
                        class="text-emerald-100 hover:text-white hover:border-emerald-300 focus:text-white focus:border-emerald-300 border-transparent">
                        {{ __('Approval') }}
                    </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- SETTINGS DROPDOWN -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-emerald-100 bg-emerald-800 hover:text-white hover:bg-emerald-700 focus:outline-none transition ease-in-out duration-150">
                            <div class="flex items-center">
                                <div
                                    class="h-8 w-8 rounded-full bg-emerald-600 flex items-center justify-center text-white font-bold mr-2 border border-emerald-500">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                {{ Auth::user()->name }}
                            </div>

                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- HAMBURGER -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-emerald-200 hover:text-white hover:bg-emerald-700 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- RESPONSIVE NAV -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-emerald-900 border-t border-emerald-700">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                class="text-emerald-100 border-emerald-500 bg-emerald-800 focus:text-white focus:bg-emerald-700 focus:border-emerald-300">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('items.index')" :active="request()->routeIs('items.*')"
                class="text-emerald-100 hover:text-white hover:bg-emerald-800 border-transparent hover:border-emerald-300">
                {{ __('Inventaris') }}
            </x-responsive-nav-link>

            @if(auth()->user()->role == 'mahasiswa')
            <x-responsive-nav-link :href="route('peminjaman.index')" :active="request()->routeIs('peminjaman.*')"
                class="text-emerald-100 hover:text-white hover:bg-emerald-800 border-transparent hover:border-emerald-300">
                {{ __('Peminjaman Saya') }}
            </x-responsive-nav-link>
            @endif

            @if(auth()->user()->role == 'admin')
            <x-responsive-nav-link :href="route('admin.peminjaman')" :active="request()->routeIs('admin.peminjaman')"
                class="text-emerald-100 hover:text-white hover:bg-emerald-800 border-transparent hover:border-emerald-300">
                {{ __('Approval') }}
            </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-emerald-700">
            <div class="px-4">
                <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-emerald-300">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')"
                    class="text-emerald-100 hover:text-white hover:bg-emerald-800">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        class="text-emerald-100 hover:text-white hover:bg-emerald-800" onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>