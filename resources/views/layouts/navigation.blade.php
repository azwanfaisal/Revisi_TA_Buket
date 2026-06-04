<nav x-data="{ 
    openMobile: false, 
    openMaster: false, 
    openTransaksi: false, 
    openUser: false,
    scrolled: false 
}" 
     x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 10 })"
     :class="scrolled ? 'bg-white/95 shadow-md' : 'bg-white/90'"
     class="backdrop-blur border-b border-stone-100 sticky top-0 z-50 transition-all duration-300">

    @php
        $user = Auth::user();
        $isAdmin = $user && in_array($user->role, ['owner', 'admin']);
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 md:py-4 flex justify-between items-center">
        {{-- Logo --}}
        <a href="{{ $isAdmin ? route('admin.dashboard') : route('welcome') }}"
           class="text-2xl md:text-3xl font-bold tracking-tight hover:opacity-80 transition-opacity duration-200">
            <span class="bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">Moys</span>
            <span class="text-gray-600">bouquet</span>
        </a>

        {{-- Desktop Menu --}}
        <div class="hidden md:flex items-center gap-6 lg:gap-8 text-sm font-medium text-gray-700">
            @if ($isAdmin)
                {{-- Dashboard --}}
                <a href="{{ route('admin.dashboard') }}" 
                   class="hover:text-emerald-600 transition-colors duration-200 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Dashboard
                </a>

                {{-- Master Data Dropdown --}}
                <div class="relative" @click.away="openMaster = false">
                    <button @click="openMaster = !openMaster" 
                            class="flex items-center gap-1 hover:text-emerald-600 transition-colors duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                        </svg>
                        Master Data
                        <svg class="w-3 h-3 transition-transform duration-200" :class="{'rotate-180': openMaster}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div x-show="openMaster" x-transition
                         class="absolute left-0 bg-white shadow-xl rounded-2xl mt-2 w-56 border border-stone-100 overflow-hidden z-50">
                        <a href="{{ route('admin.kategori-produk.index') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-emerald-50 transition-colors duration-200">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l5 5a2 2 0 01.586 1.414V19a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"></path>
                            </svg>
                            Kategori Produk
                        </a>
                        <a href="{{ route('admin.produk.index') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-emerald-50 transition-colors duration-200">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            Produk
                        </a>
                        <a href="{{ route('admin.item-stok.index') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-emerald-50 transition-colors duration-200">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            Item Stok
                        </a>
                        <a href="{{ route('admin.pelanggan.index') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-emerald-50 transition-colors duration-200">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            Pelanggan
                        </a>
                        <a href="{{ route('admin.metode-pembayaran.index') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-emerald-50 transition-colors duration-200">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                            Metode Pembayaran
                        </a>
                    </div>
                </div>

                {{-- Transaksi Dropdown --}}
                <div class="relative" @click.away="openTransaksi = false">
                    <button @click="openTransaksi = !openTransaksi" 
                            class="flex items-center gap-1 hover:text-emerald-600 transition-colors duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        Transaksi
                        <svg class="w-3 h-3 transition-transform duration-200" :class="{'rotate-180': openTransaksi}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div x-show="openTransaksi" x-transition
                         class="absolute left-0 bg-white shadow-xl rounded-2xl mt-2 w-48 border border-stone-100 overflow-hidden z-50">
                        <a href="{{ route('admin.pesanan.index') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-emerald-50 transition-colors duration-200">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            Pesanan
                        </a>
                        <a href="{{ route('admin.laporan.index') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-emerald-50 transition-colors duration-200">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Laporan
                        </a>
                    </div>
                </div>
            @else
                {{-- Customer Menu --}}
                <a href="{{ route('welcome') }}" class="flex items-center gap-1 hover:text-emerald-600 transition-colors duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Beranda
                </a>
                <a href="{{ route('produk.index') }}" class="hover:text-emerald-600 transition-colors duration-200">Produk</a>

                @auth
                    <a href="{{ route('custom.create') }}" class="hover:text-emerald-600 transition-colors duration-200">Custom Buket</a>
                    <a href="{{ route('pesanan-saya.index') }}" class="hover:text-emerald-600 transition-colors duration-200">Pesanan Saya</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-emerald-600 transition-colors duration-200">Custom Buket</a>
                @endauth

                <a href="{{ route('cek-pesanan.index') }}" class="hover:text-emerald-600 transition-colors duration-200">Cek Pesanan</a>
            @endif
        </div>

        {{-- Desktop Auth Section --}}
        <div class="hidden md:flex items-center gap-4">
            @auth
                <div class="relative" @click.away="openUser = false">
                    <button @click="openUser = !openUser"
                            class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-emerald-600 transition-colors duration-200 group">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-emerald-500 to-teal-500 text-white flex items-center justify-center text-xs font-semibold shadow-md group-hover:scale-105 transition-transform duration-200">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <span class="hidden lg:inline">{{ Auth::user()->name }}</span>
                        <svg class="w-3 h-3 transition-transform duration-200" :class="{'rotate-180': openUser}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div x-show="openUser" x-transition
                         class="absolute right-0 mt-3 w-56 bg-white border border-stone-100 rounded-2xl shadow-xl overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-stone-100 bg-gradient-to-r from-emerald-50 to-white">
                            <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-emerald-50 transition-colors duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full flex items-center gap-3 px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" 
                   class="text-sm font-medium text-gray-700 hover:text-emerald-600 transition-colors duration-200">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="bg-gradient-to-r from-emerald-600 to-teal-600 text-white px-5 py-2 rounded-full text-sm font-medium hover:from-emerald-700 hover:to-teal-700 transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                    Register
                </a>
            @endauth
        </div>

        {{-- Mobile Menu Button --}}
        <button @click="openMobile = !openMobile" 
                class="md:hidden text-gray-600 text-2xl focus:outline-none hover:text-emerald-600 transition-colors duration-200">
            <span x-show="!openMobile">☰</span>
            <span x-show="openMobile" class="text-2xl">✕</span>
        </button>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="openMobile" x-transition
         class="md:hidden bg-white border-t border-stone-100 px-4 py-4 space-y-3 max-h-[80vh] overflow-y-auto">
        @if ($isAdmin)
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 py-2 text-gray-700 hover:text-emerald-600 transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Dashboard
            </a>

            <div class="pt-2 text-xs font-bold text-emerald-600 uppercase tracking-wider">Master Data</div>
            <a href="{{ route('admin.kategori-produk.index') }}" class="block py-2 pl-4 text-gray-600 hover:text-emerald-600 transition-colors duration-200">📁 Kategori Produk</a>
            <a href="{{ route('admin.produk.index') }}" class="block py-2 pl-4 text-gray-600 hover:text-emerald-600 transition-colors duration-200">📦 Produk</a>
            <a href="{{ route('admin.item-stok.index') }}" class="block py-2 pl-4 text-gray-600 hover:text-emerald-600 transition-colors duration-200">📊 Item Stok</a>
            <a href="{{ route('admin.pelanggan.index') }}" class="block py-2 pl-4 text-gray-600 hover:text-emerald-600 transition-colors duration-200">👥 Pelanggan</a>
            <a href="{{ route('admin.metode-pembayaran.index') }}" class="block py-2 pl-4 text-gray-600 hover:text-emerald-600 transition-colors duration-200">💳 Metode Pembayaran</a>

            <div class="pt-2 text-xs font-bold text-emerald-600 uppercase tracking-wider">Transaksi</div>
            <a href="{{ route('admin.pesanan.index') }}" class="block py-2 pl-4 text-gray-600 hover:text-emerald-600 transition-colors duration-200">📋 Pesanan</a>
            <a href="{{ route('admin.laporan.index') }}" class="block py-2 pl-4 text-gray-600 hover:text-emerald-600 transition-colors duration-200">📈 Laporan</a>
        @else
            <a href="{{ route('welcome') }}" class="block py-2 text-gray-700 hover:text-emerald-600 transition-colors duration-200">🏠 Beranda</a>
            <a href="{{ route('produk.index') }}" class="block py-2 text-gray-700 hover:text-emerald-600 transition-colors duration-200">📦 Produk</a>

            @auth
                <a href="{{ route('custom.create') }}" class="block py-2 text-gray-700 hover:text-emerald-600 transition-colors duration-200">🎨 Custom Buket</a>
                <a href="{{ route('pesanan-saya.index') }}" class="block py-2 text-gray-700 hover:text-emerald-600 transition-colors duration-200">📋 Pesanan Saya</a>
            @else
                <a href="{{ route('login') }}" class="block py-2 text-gray-700 hover:text-emerald-600 transition-colors duration-200">🎨 Custom Buket</a>
            @endauth

            <a href="{{ route('cek-pesanan.index') }}" class="block py-2 text-gray-700 hover:text-emerald-600 transition-colors duration-200">🔍 Cek Pesanan</a>
        @endif

        <div class="pt-4 mt-3 border-t border-stone-100">
            @auth
                <div class="mb-3 pb-2">
                    <div class="font-semibold text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
                <a href="{{ route('profile.edit') }}" class="block py-2 text-gray-700 hover:text-emerald-600 transition-colors duration-200">👤 Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600 py-2 hover:text-red-700 transition-colors duration-200">
                        🚪 Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block py-2 text-gray-700 hover:text-emerald-600 transition-colors duration-200">🔑 Login</a>
                <a href="{{ route('register') }}" class="block py-2 text-gray-700 hover:text-emerald-600 transition-colors duration-200">📝 Register</a>
            @endauth
        </div>
    </div>
</nav>