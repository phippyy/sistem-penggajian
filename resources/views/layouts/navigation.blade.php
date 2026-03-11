<!-- resources/views/layouts/navigation.blade.php -->

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <!-- Dashboard -->
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <!-- Absensi (menu baru) -->
                    <x-nav-link :href="route('absensi.index')" :active="request()->routeIs('absensi')">
                        {{ __('Absensi') }}
                    </x-nav-link>

                    <x-nav-link :href="route('penggajian.index')" :active="request()->routeIs('penggajian')">
                        {{ __('Penggajian') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            
        </div>
    </div>
</nav>