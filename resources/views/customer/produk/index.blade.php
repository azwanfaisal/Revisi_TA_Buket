<x-app-layout>
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6">

        {{-- Header Section --}}
        <div class="mb-10 text-center">
            <p class="uppercase tracking-[0.3em] text-xs font-semibold text-emerald-600 mb-2">
                Our Collection
            </p>
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Daftar Produk</h1>
            <p class="text-gray-500 mt-2 max-w-md mx-auto">Pilih buket favoritmu untuk momen spesial</p>
        </div>

        {{-- Search and Filter Section --}}
        <div class="mb-8 flex flex-col sm:flex-row justify-between items-center gap-4">
            {{-- Search Bar --}}
            <div class="relative w-full sm:w-96">
                <input type="text" id="searchProduk"
                    class="w-full pl-12 pr-10 py-3 rounded-xl border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-2 transition-all duration-200 text-sm"
                    placeholder="Cari produk berdasarkan nama atau kategori...">
                <svg class="absolute left-4 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <button type="button" onclick="clearSearch()"
                    class="absolute right-3 top-3 text-gray-400 hover:text-gray-600 transition hidden"
                    id="clearSearchBtn">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            {{-- Filter by Category --}}
            <div class="flex gap-2 overflow-x-auto pb-2 w-full sm:w-auto scrollbar-thin">
                <button type="button" onclick="filterCategory('all')"
                    class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-all duration-200 bg-emerald-600 text-white shadow-sm whitespace-nowrap"
                    data-category="all">
                    Semua
                </button>
                @php
                    $categories = $produk->pluck('kategoriProduk.nama_kategori')->unique()->filter();
                @endphp
                @foreach ($categories as $category)
                    <button type="button" onclick="filterCategory('{{ $category }}')"
                        class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-all duration-200 bg-gray-200 text-gray-700 hover:bg-gray-200 whitespace-nowrap"
                        data-category="{{ $category }}">
                        {{ $category }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Search Result Info --}}
        <div id="searchResultInfo" class="hidden mb-4 text-sm text-gray-500 text-center bg-gray-50 py-2 rounded-lg">
            Menampilkan <span id="searchCount" class="font-bold text-emerald-600">0</span> hasil
            <span id="searchKeywordDisplay" class="font-medium text-emerald-600"></span>
        </div>

        {{-- Products Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="produkGrid">
            @forelse($produk as $item)
                <div class="produk-item group bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2"
                    data-id="{{ $item->id }}" data-nama="{{ strtolower($item->nama_produk) }}"
                    data-kategori="{{ strtolower($item->kategoriProduk->nama_kategori ?? '') }}">

                    {{-- Image Container --}}
                    <div class="relative overflow-hidden h-56 bg-gradient-to-br from-gray-50 to-gray-100">
                        @if ($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                alt="{{ $item->nama_produk }}">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-gray-400">
                                <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <span class="text-sm">No Image</span>
                            </div>
                        @endif

                        {{-- Badge Kategori --}}
                        <div class="absolute top-3 left-3">
                            <span
                                class="bg-white/95 backdrop-blur-sm text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full shadow-md">
                                {{ $item->kategoriProduk->nama_kategori ?? 'Produk' }}
                            </span>
                        </div>

                        {{-- Badge Custom --}}
                        @if ($item->jenis_produk == 'custom')
                            <div class="absolute top-3 right-3">
                                <span
                                    class="bg-purple-500/90 backdrop-blur-sm text-white text-xs font-semibold px-2.5 py-1 rounded-full shadow-md">
                                    ✨ Bisa Custom
                                </span>
                            </div>
                        @endif

                        {{-- Hover Overlay --}}
                        <div
                            class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center">
                            <a href="{{ route('produk.show', $item->id) }}"
                                class="bg-white text-gray-900 px-5 py-2.5 rounded-full text-sm font-medium transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 hover:bg-emerald-600 hover:text-white shadow-lg">
                                Lihat Detail
                            </a>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="p-4">
                        <h3 class="font-bold text-gray-900 text-base line-clamp-2 min-h-[48px]">
                            {{ $item->nama_produk }}</h3>

                        {{-- Rating --}}
                        <div class="flex items-center gap-2 mt-2">
                            <div class="flex text-amber-400 text-sm">
                                ★★★★★
                            </div>
                            <span class="text-xs text-gray-400">(4.9)</span>
                        </div>

                        {{-- Price --}}
                        <div class="mt-3">
                            <p class="text-emerald-600 font-bold text-xl">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </p>
                            @if ($item->jenis_produk == 'custom')
                                <p class="text-xs text-purple-500 mt-0.5">*harga dapat berubah sesuai custom</p>
                            @endif
                        </div>

                        {{-- Button Pesan --}}
                        <a href="{{ route('customer.pesanan.create') }}?produk_id={{ $item->id }}&quantity=1"
                            class="flex items-center justify-center gap-2 w-full mt-4 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white py-2.5 rounded-xl transition-all duration-300 font-medium shadow-md hover:shadow-lg hover:scale-[1.02]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6h11l-1.5-6m-6 6h6"></path>
                            </svg>
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16">
                    <div class="flex flex-col items-center gap-3">
                        <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <p class="text-gray-500 text-lg">Belum ada produk tersedia.</p>
                        <p class="text-gray-400 text-sm">Silakan cek kembali nanti.</p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- No Result Message --}}
        <div id="noResult" class="hidden text-center py-16">
            <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-gray-500 text-lg">Produk tidak ditemukan</p>
            <p class="text-gray-400 text-sm mt-1">Coba dengan kata kunci lain atau pilih kategori yang berbeda</p>
            <button onclick="resetFilters()"
                class="mt-4 px-6 py-2 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 transition-all duration-200">
                Reset Filter
            </button>
        </div>

        {{-- Pagination --}}
        @if ($produk->hasPages())
            <div class="mt-10" id="paginationContainer">
                {{ $produk->links() }}
            </div>
        @endif

        {{-- Promo Banner --}}
        <div class="mt-12 bg-gradient-to-r from-emerald-600 to-teal-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="text-center md:text-left">
                    <p class="text-emerald-100 text-sm">Special Offer</p>
                    <h3 class="text-xl font-bold">Pesan Sekarang & Dapatkan Diskon!</h3>
                    <p class="text-emerald-100 text-sm mt-1">Gunakan kode promo <span
                            class="font-mono bg-white/20 px-2 py-0.5 rounded">MOYS10</span> untuk potongan 0%</p>
                </div>
                <a href="{{ route('customer.pesanan.create') }}"
                    class="bg-white text-emerald-700 hover:bg-gray-100 px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                    Pesan Sekarang
                </a>
            </div>
        </div>

    </div>

    <style>
        .line-clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .highlight {
            background-color: #fef3c7;
            transition: background-color 0.3s;
        }

        .filter-btn.active {
            background-color: #059669;
            color: white;
            box-shadow: 0 2px 8px rgba(5, 150, 105, 0.3);
        }

        /* Custom scrollbar untuk filter */
        .scrollbar-thin::-webkit-scrollbar {
            height: 4px;
        }

        .scrollbar-thin::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        /* Animasi fade in */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .produk-item {
            animation: fadeIn 0.5s ease-out forwards;
        }
    </style>

    <script>
        let currentSearchTerm = '';
        let currentCategory = 'all';

        const produkItems = document.querySelectorAll('.produk-item');
        const produkGrid = document.getElementById('produkGrid');
        const noResultDiv = document.getElementById('noResult');
        const searchResultInfo = document.getElementById('searchResultInfo');
        const searchCountSpan = document.getElementById('searchCount');
        const searchKeywordDisplay = document.getElementById('searchKeywordDisplay');
        const paginationContainer = document.getElementById('paginationContainer');
        const searchInput = document.getElementById('searchProduk');
        const clearSearchBtn = document.getElementById('clearSearchBtn');

        function filterAndSearch() {
            let visibleCount = 0;

            produkItems.forEach(item => {
                const nama = item.getAttribute('data-nama');
                const kategori = item.getAttribute('data-kategori');

                // Cek kategori
                let categoryMatch = true;
                if (currentCategory !== 'all') {
                    categoryMatch = kategori === currentCategory.toLowerCase();
                }

                // Cek search term
                let searchMatch = true;
                if (currentSearchTerm !== '') {
                    searchMatch = nama.includes(currentSearchTerm.toLowerCase()) ||
                        kategori.includes(currentSearchTerm.toLowerCase());
                }

                if (categoryMatch && searchMatch) {
                    item.style.display = '';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            // Update UI
            if (visibleCount === 0) {
                noResultDiv.classList.remove('hidden');
                if (produkGrid) produkGrid.classList.add('hidden');
                if (paginationContainer) paginationContainer.classList.add('hidden');
            } else {
                noResultDiv.classList.add('hidden');
                if (produkGrid) produkGrid.classList.remove('hidden');
                if (paginationContainer) paginationContainer.classList.remove('hidden');
            }

            // Update search result info
            if (currentSearchTerm !== '') {
                searchResultInfo.classList.remove('hidden');
                searchCountSpan.textContent = visibleCount;
                searchKeywordDisplay.innerHTML =
                    `untuk "<span class="font-semibold">${escapeHtml(currentSearchTerm)}</span>"`;
            } else if (currentCategory !== 'all') {
                searchResultInfo.classList.remove('hidden');
                searchCountSpan.textContent = visibleCount;
                searchKeywordDisplay.innerHTML =
                    `pada kategori "<span class="font-semibold">${escapeHtml(currentCategory)}</span>"`;
            } else {
                searchResultInfo.classList.add('hidden');
            }
        }

        // Escape HTML untuk keamanan
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function searchProducts() {
            currentSearchTerm = searchInput.value.trim();

            // Show/hide clear button
            if (currentSearchTerm !== '') {
                clearSearchBtn.classList.remove('hidden');
            } else {
                clearSearchBtn.classList.add('hidden');
            }

            filterAndSearch();
        }

        function filterCategory(category) {
            currentCategory = category;

            // Update active button style
            document.querySelectorAll('.filter-btn').forEach(btn => {
                if (btn.getAttribute('data-category') === category) {
                    btn.classList.add('active');
                    btn.classList.remove('bg-gray-100', 'text-gray-700');
                    btn.classList.add('bg-emerald-600', 'text-white');
                } else {
                    btn.classList.remove('active');
                    btn.classList.remove('bg-emerald-600', 'text-white');
                    btn.classList.add('bg-gray-100', 'text-gray-700');
                }
            });

            filterAndSearch();
        }

        function clearSearch() {
            searchInput.value = '';
            currentSearchTerm = '';
            clearSearchBtn.classList.add('hidden');
            filterAndSearch();
            searchInput.focus();
        }

        function resetFilters() {
            currentSearchTerm = '';
            currentCategory = 'all';
            searchInput.value = '';
            clearSearchBtn.classList.add('hidden');

            // Reset active button to "Semua"
            document.querySelectorAll('.filter-btn').forEach(btn => {
                if (btn.getAttribute('data-category') === 'all') {
                    btn.classList.add('bg-emerald-600', 'text-white');
                    btn.classList.remove('bg-gray-100', 'text-gray-700');
                } else {
                    btn.classList.remove('bg-emerald-600', 'text-white');
                    btn.classList.add('bg-gray-100', 'text-gray-700');
                }
            });

            filterAndSearch();
        }

        // Debounce untuk search (opsional)
        let searchTimeout;

        function debouncedSearch() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(searchProducts, 300);
        }

        // Event listeners
        if (searchInput) {
            searchInput.addEventListener('keyup', debouncedSearch);
            searchInput.addEventListener('search', searchProducts);
        }

        // Initialize
        filterAndSearch();
    </script>
</x-app-layout>
