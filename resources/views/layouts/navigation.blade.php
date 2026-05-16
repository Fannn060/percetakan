<nav x-data="{ open: false }" class="glass-card border-b border-border-dark fixed w-full top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center">
                        <!-- Printer Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-gradient">Percetakan</span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition {{ request()->routeIs('home') ? 'text-white font-semibold' : '' }}">Home</a>
                <a href="{{ route('layanan') }}" class="text-gray-300 hover:text-white transition {{ request()->routeIs('layanan') ? 'text-white font-semibold' : '' }}">Layanan</a>
                <a href="{{ route('review') }}" class="text-gray-300 hover:text-white transition {{ request()->routeIs('review') ? 'text-white font-semibold' : '' }}">Review</a>
                <a href="{{ route('kontak') }}" class="text-gray-300 hover:text-white transition {{ request()->routeIs('kontak') ? 'text-white font-semibold' : '' }}">Kontak</a>
                
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-300 hover:text-white transition">Dashboard</a>
                        <a href="{{ route('admin.pesanan') }}" class="text-gray-300 hover:text-white transition">Pesanan</a>
                        <a href="{{ route('admin.layanan') }}" class="text-gray-300 hover:text-white transition">Layanan</a>
                        <a href="{{ route('admin.reviews') }}" class="text-gray-300 hover:text-white transition">Review</a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="text-gray-300 hover:text-white transition">Dashboard</a>
                        <a href="{{ route('customer.pesan') }}" class="text-gray-300 hover:text-white transition">Pesan</a>
                        <a href="{{ route('customer.orders') }}" class="text-gray-300 hover:text-white transition">Pesanan Saya</a>
                    @endif
                @endauth
            </div>

            <!-- Auth Buttons -->
            <div class="hidden md:flex items-center space-x-4">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center space-x-2 px-4 py-2 rounded-lg bg-dark-hover hover:bg-primary transition">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-sm font-bold">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                                <!-- Chevron Down Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                <!-- User Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                                Profile
                            </x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    <!-- Logout Icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                    </svg>
                                    Logout
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-gray-300 hover:text-white transition font-medium">Login</a>
                    <a href="{{ route('register') }}" class="btn-gradient px-6 py-2.5 rounded-lg text-white font-semibold">Register</a>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button @click="open = ! open" class="text-gray-300 hover:text-white">
                    <!-- Menu Icon -->
                    <svg x-show="! open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <!-- X Icon -->
                    <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div x-show="open" class="md:hidden glass-card border-t border-border-dark">
        <div class="px-4 py-4 space-y-3">
            <a href="{{ route('home') }}" class="block text-gray-300 hover:text-white py-2">Home</a>
            <a href="{{ route('layanan') }}" class="block text-gray-300 hover:text-white py-2">Layanan</a>
            <a href="{{ route('review') }}" class="block text-gray-300 hover:text-white py-2">Review</a>
            <a href="{{ route('kontak') }}" class="block text-gray-300 hover:text-white py-2">Kontak</a>
            @auth
                <a href="{{ route('customer.dashboard') }}" class="block text-gray-300 hover:text-white py-2">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="block text-gray-300 hover:text-white py-2">Login</a>
                <a href="{{ route('register') }}" class="block btn-gradient px-4 py-2 rounded-lg text-white font-semibold">Register</a>
            @endauth
        </div>
    </div>
</nav>