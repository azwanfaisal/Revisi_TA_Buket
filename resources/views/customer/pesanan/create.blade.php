<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-emerald-600 font-medium">Moysbouquet</p>
            <h2 class="text-2xl font-bold text-gray-900">Buat Pesanan</h2>
            <p class="text-sm text-gray-500 mt-1">Pilih produk favoritmu dan lengkapi data pemesan</p>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6">
        
        {{-- ERROR ALERT --}}
        @if($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-2xl shadow-sm animate-fade-in">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="font-semibold">Terjadi kesalahan:</p>
                        <ul class="list-disc list-inside text-sm mt-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('customer.pesanan.store') }}" class="grid lg:grid-cols-3 gap-6" id="orderForm">
            @csrf

            {{-- LEFT COLUMN - Pilih Produk --}}
            <div class="lg:col-span-2">
                <div class="space-y-6">
                    
                    {{-- Card Pilih Produk --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 bg-gradient-to-r from-emerald-50 to-white border-b border-gray-100">
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                        Pilih Produk
                                    </h3>
                                    <p class="text-sm text-gray-500 mt-1">Klik produk untuk menambahkan ke keranjang</p>
                                </div>
                                
                                {{-- Search Bar --}}
                                <div class="relative w-full sm:w-72">
                                    <input type="text" id="searchProduk" 
                                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-2 transition-all duration-200 text-sm"
                                           placeholder="Cari produk berdasarkan nama...">
                                    <svg class="absolute left-3 top-3 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    <button type="button" onclick="clearSearch()" 
                                            class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600 transition hidden" id="clearSearchBtn">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-6">
                            {{-- Hasil Pencarian --}}
                            <div id="searchResultInfo" class="hidden mb-4 text-sm text-gray-500 bg-gray-50 py-2 px-4 rounded-lg">
                                Menampilkan <span id="searchCount" class="font-bold text-emerald-600">0</span> hasil untuk "<span id="searchKeyword" class="font-medium"></span>"
                                <button type="button" onclick="clearSearch()" class="ml-2 text-emerald-600 hover:text-emerald-700 text-xs font-medium">[Reset]</button>
                            </div>
                            
                            <div class="grid md:grid-cols-2 gap-5" id="produkGrid">
                                @foreach($produk as $item)
                                    <div class="produk-item group border-2 border-gray-100 rounded-2xl p-4 cursor-pointer hover:border-emerald-400 hover:shadow-lg transition-all duration-300"
                                         data-id="{{ $item->id }}"
                                         data-nama="{{ $item->nama_produk }}"
                                         data-harga="{{ $item->harga }}"
                                         data-foto="{{ $item->foto }}"
                                         data-kategori="{{ $item->kategoriProduk->nama_kategori ?? '' }}">
                                        
                                        {{-- Image --}}
                                        <div class="relative overflow-hidden rounded-xl mb-4">
                                            @if($item->foto)
                                                <img src="{{ asset('storage/' . $item->foto) }}"
                                                     class="h-40 w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                            @else
                                                <div class="h-40 bg-gray-100 flex items-center justify-center text-gray-400 transition-colors duration-300 group-hover:bg-emerald-50">
                                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                </div>
                                            @endif
                                            
                                            {{-- Quantity Badge --}}
                                            <div class="absolute top-2 right-2 hidden cart-badge" data-id="{{ $item->id }}">
                                                <span class="bg-emerald-600 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center shadow-md">
                                                    0
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <h4 class="font-bold text-gray-900 text-lg line-clamp-1">{{ $item->nama_produk }}</h4>
                                        
                                        <div class="flex items-center gap-2 mt-1">
                                            <div class="flex text-amber-400 text-sm">★★★★★</div>
                                            <span class="text-xs text-gray-400">(4.9)</span>
                                        </div>
                                        
                                        <p class="text-emerald-600 font-bold text-xl mt-2">
                                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                                        </p>
                                        
                                        @if($item->jenis_produk == 'custom')
                                            <p class="text-xs text-purple-600 mt-1 flex items-center gap-1">
                                                <span>✨</span> Bisa Custom
                                            </p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            
                            {{-- No Result --}}
                            <div id="noResult" class="hidden text-center py-12">
                                <svg class="w-20 h-20 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-gray-500 text-lg">Produk tidak ditemukan</p>
                                <p class="text-gray-400 text-sm mt-1">Coba dengan kata kunci lain</p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Info Card --}}
                    <div class="bg-blue-50 rounded-2xl p-4 border border-blue-100">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-blue-800">Informasi Pesanan</p>
                                <p class="text-xs text-blue-600 mt-1">Klik produk untuk menambahkan ke keranjang. Anda bisa memesan beberapa produk sekaligus.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN - Keranjang & Data Pemesan --}}
            <div class="lg:col-span-1">
                <div class="space-y-6">
                    
                    {{-- Keranjang Belanja --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 bg-gradient-to-r from-emerald-700 to-teal-700">
                            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6h11l-1.5-6m-6 6h6"></path>
                                </svg>
                                Keranjang Belanja
                                <span id="cartItemCount" class="bg-white/20 text-white text-xs px-2 py-0.5 rounded-full">0</span>
                            </h3>
                            <p class="text-emerald-100 text-xs mt-1">Produk yang akan dipesan</p>
                        </div>
                        
                        <div class="p-4 max-h-96 overflow-y-auto" id="cartContainer">
                            <div id="emptyCart" class="text-center py-12 text-gray-400">
                                <svg class="w-20 h-20 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6h11l-1.5-6m-6 6h6"></path>
                                </svg>
                                <p class="font-medium">Keranjang Kosong</p>
                                <p class="text-sm mt-1">Klik produk untuk menambahkan</p>
                            </div>
                            <div id="cartItems" class="space-y-3"></div>
                        </div>
                        
                        <div class="border-t border-gray-100 p-4 bg-gray-50">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="text-xl font-bold text-emerald-600" id="subtotal">Rp 0</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>Belum termasuk ongkir</span>
                                <span id="totalItems">0 item</span>
                            </div>
                        </div>
                    </div>

                    {{-- Data Pemesan --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 bg-gradient-to-r from-emerald-700 to-teal-700">
                            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Data Pemesan
                            </h3>
                            <p class="text-emerald-100 text-xs mt-1">Lengkapi data untuk pengiriman</p>
                        </div>
                        
                        <div class="p-6 space-y-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_pelanggan"
                                       value="{{ old('nama_pelanggan', Auth::user()->name) }}"
                                       class="w-full rounded-xl border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-2 transition-all duration-200 py-2.5 px-4"
                                       placeholder="Masukkan nama lengkap"
                                       required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor WhatsApp <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <span class="absolute left-4 top-2.5 text-gray-400">+62</span>
                                    <input type="tel" name="no_hp"
                                           value="{{ old('no_hp') }}"
                                           class="w-full rounded-xl border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-2 transition-all duration-200 py-2.5 pl-12 pr-4"
                                           placeholder="81234567890"
                                           required>
                                </div>
                                <p class="text-xs text-gray-400 mt-1">Masukkan nomor aktif untuk konfirmasi pesanan</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" name="email"
                                       value="{{ old('email', Auth::user()->email) }}"
                                       class="w-full rounded-xl border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-2 transition-all duration-200 py-2.5 px-4"
                                       placeholder="email@example.com">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Pengiriman <span class="text-red-500">*</span></label>
                                <textarea name="alamat"
                                          class="w-full rounded-xl border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-2 transition-all duration-200 py-2.5 px-4 resize-none"
                                          rows="3"
                                          placeholder="Jl. Contoh No. 123, RT/RW, Kelurahan, Kecamatan, Kota, Kode Pos"
                                          required>{{ old('alamat') }}</textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Pesanan</label>
                                <textarea name="catatan_pesanan"
                                          class="w-full rounded-xl border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-2 transition-all duration-200 py-2.5 px-4 resize-none"
                                          rows="2"
                                          placeholder="Contoh: Tolong dibungkus rapi, sertakan kartu ucapan...">{{ old('catatan_pesanan') }}</textarea>
                            </div>

                            {{-- Hidden inputs for cart data --}}
                            <div id="cartHiddenInputs"></div>

                            <div class="pt-4 border-t border-gray-100">
                                <div class="bg-emerald-50 rounded-xl p-4 mb-4">
                                    <div class="flex justify-between items-center text-sm mb-2">
                                        <span class="text-gray-600">Total Item</span>
                                        <span class="font-semibold" id="finalTotalItems">0</span>
                                    </div>
                                    <div class="flex justify-between items-center text-lg font-bold">
                                        <span class="text-gray-800">Total Pembayaran</span>
                                        <span class="text-emerald-700" id="finalTotal">Rp 0</span>
                                    </div>
                                </div>

                                <button type="submit"
                                        class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white py-3.5 rounded-xl font-semibold transition-all duration-300 shadow-md hover:shadow-lg flex items-center justify-center gap-2"
                                        id="submitBtn" disabled>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Simpan Pesanan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.3s ease-out;
        }
        
        /* Scrollbar styling */
        .overflow-y-auto {
            overflow-y: auto !important;
        }
        
        .overflow-y-auto::-webkit-scrollbar {
            width: 5px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-track {
            background: #e5e7eb;
            border-radius: 10px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #a1a1a1;
            border-radius: 10px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #7a7a7a;
        }
        
        .line-clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .highlight {
            background-color: #fef3c7;
            transition: background-color 0.3s;
        }
        
        /* Animasi smooth untuk cart badge */
        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .cart-badge-animate {
            animation: bounce 0.2s ease-in-out;
        }
        
        /* Transisi halus untuk produk item */
        .produk-item {
            transition: all 0.3s ease;
        }
        
        .produk-item:hover {
            border-color: #10b981;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        body {
            overflow-y: auto;
        }
    </style>

    <script>
        let cart = [];
        let searchTimeout;

        // ==================== SEARCH FUNCTIONALITY ====================
        const searchInput = document.getElementById('searchProduk');
        const produkItems = document.querySelectorAll('.produk-item');
        const noResultDiv = document.getElementById('noResult');
        const searchResultInfo = document.getElementById('searchResultInfo');
        const searchCountSpan = document.getElementById('searchCount');
        const searchKeywordSpan = document.getElementById('searchKeyword');
        const clearSearchBtn = document.getElementById('clearSearchBtn');

        function searchProducts() {
            const keyword = searchInput.value.toLowerCase().trim();
            let visibleCount = 0;
            searchKeywordSpan.textContent = keyword;
            
            if (keyword === '') {
                searchResultInfo.classList.add('hidden');
                clearSearchBtn.classList.add('hidden');
                produkItems.forEach(item => {
                    item.style.display = '';
                });
                noResultDiv.classList.add('hidden');
                return;
            }
            
            clearSearchBtn.classList.remove('hidden');
            
            produkItems.forEach(item => {
                const nama = item.getAttribute('data-nama').toLowerCase();
                const kategori = item.getAttribute('data-kategori').toLowerCase();
                
                if (nama.includes(keyword) || kategori.includes(keyword)) {
                    item.style.display = '';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            searchCountSpan.textContent = visibleCount;
            
            if (visibleCount === 0) {
                noResultDiv.classList.remove('hidden');
                searchResultInfo.classList.remove('hidden');
            } else {
                noResultDiv.classList.add('hidden');
                searchResultInfo.classList.remove('hidden');
            }
        }
        
        function clearSearch() {
            searchInput.value = '';
            searchProducts();
            searchInput.focus();
        }
        
        // Debounce search
        searchInput.addEventListener('keyup', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(searchProducts, 300);
        });
        searchInput.addEventListener('search', searchProducts);

        // ==================== CART FUNCTIONALITY ====================
        
        // Update cart badge on product
        function updateCartBadges() {
            document.querySelectorAll('.cart-badge').forEach(badge => {
                const id = parseInt(badge.getAttribute('data-id'));
                const item = cart.find(i => i.id === id);
                const span = badge.querySelector('span');
                if (item && item.qty > 0) {
                    badge.classList.remove('hidden');
                    span.textContent = item.qty;
                    span.classList.add('cart-badge-animate');
                    setTimeout(() => span.classList.remove('cart-badge-animate'), 200);
                } else {
                    badge.classList.add('hidden');
                }
            });
        }

        // Add to cart function
        function addToCart(id, nama, harga, foto) {
            let existing = cart.find(item => item.id === id);
            
            if (existing) {
                existing.qty++;
            } else {
                cart.push({
                    id: id,
                    nama: nama,
                    harga: harga,
                    qty: 1,
                    foto: foto
                });
            }
            
            renderCart();
            showNotification(nama, 'added');
            updateCartBadges();
            
            // Animasi highlight pada produk yang diklik
            const produkDiv = document.querySelector(`.produk-item[data-id='${id}']`);
            if (produkDiv) {
                produkDiv.classList.add('highlight');
                setTimeout(() => {
                    produkDiv.classList.remove('highlight');
                }, 500);
            }
        }

        // Remove from cart
        function removeFromCart(id) {
            const index = cart.findIndex(item => item.id === id);
            if (index !== -1) {
                const removedItem = cart[index];
                cart.splice(index, 1);
                renderCart();
                showNotification(removedItem.nama, 'removed');
                updateCartBadges();
            }
        }

        // Update quantity
        function updateQuantity(id, newQty) {
            const item = cart.find(item => item.id === id);
            if (item) {
                if (newQty <= 0) {
                    removeFromCart(id);
                } else {
                    item.qty = newQty;
                    renderCart();
                    updateCartBadges();
                }
            }
        }

        // Format Rupiah
        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID').format(angka);
        }

        // Escape HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Render cart display
        function renderCart() {
            const cartItemsDiv = document.getElementById('cartItems');
            const emptyCartDiv = document.getElementById('emptyCart');
            const subtotalSpan = document.getElementById('subtotal');
            const totalItemsSpan = document.getElementById('totalItems');
            const finalTotalSpan = document.getElementById('finalTotal');
            const finalTotalItemsSpan = document.getElementById('finalTotalItems');
            const cartItemCountSpan = document.getElementById('cartItemCount');
            const submitBtn = document.getElementById('submitBtn');
            const cartHiddenInputs = document.getElementById('cartHiddenInputs');
            
            let subtotal = 0;
            let totalItems = 0;
            
            if (cart.length === 0) {
                cartItemsDiv.innerHTML = '';
                emptyCartDiv.classList.remove('hidden');
                subtotalSpan.innerText = 'Rp 0';
                totalItemsSpan.innerText = '0 item';
                finalTotalSpan.innerText = 'Rp 0';
                finalTotalItemsSpan.innerText = '0';
                cartItemCountSpan.innerText = '0';
                submitBtn.disabled = true;
                cartHiddenInputs.innerHTML = '';
                return;
            }
            
            emptyCartDiv.classList.add('hidden');
            
            let html = '';
            cart.forEach((item) => {
                const itemTotal = item.harga * item.qty;
                subtotal += itemTotal;
                totalItems += item.qty;
                
                html += `
                    <div class="flex gap-3 p-3 bg-gray-50 rounded-xl hover:bg-gray-100 transition-all duration-200">
                        ${item.foto ? 
                            `<img src="/storage/${item.foto}" class="w-16 h-16 object-cover rounded-lg">` : 
                            `<div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400 text-xs">No img</div>`
                        }
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800 text-sm line-clamp-1">${escapeHtml(item.nama)}</p>
                            <p class="text-emerald-600 text-xs font-medium mt-0.5">Rp ${formatRupiah(item.harga)}</p>
                            <div class="flex items-center gap-2 mt-2">
                                <button type="button" onclick="updateQuantity(${item.id}, ${item.qty - 1})" 
                                        class="w-7 h-7 rounded-full bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-bold transition-colors">-</button>
                                <span class="w-8 text-center font-medium">${item.qty}</span>
                                <button type="button" onclick="updateQuantity(${item.id}, ${item.qty + 1})" 
                                        class="w-7 h-7 rounded-full bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-bold transition-colors">+</button>
                            </div>
                        </div>
                        <button type="button" onclick="removeFromCart(${item.id})" 
                                class="text-red-400 hover:text-red-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                `;
            });
            
            cartItemsDiv.innerHTML = html;
            subtotalSpan.innerText = 'Rp ' + formatRupiah(subtotal);
            totalItemsSpan.innerText = totalItems + ' item';
            finalTotalSpan.innerText = 'Rp ' + formatRupiah(subtotal);
            finalTotalItemsSpan.innerText = totalItems;
            cartItemCountSpan.innerText = totalItems;
            submitBtn.disabled = false;
            
            let hiddenHtml = '';
            cart.forEach(item => {
                hiddenHtml += `
                    <input type="hidden" name="produk_id[]" value="${item.id}">
                    <input type="hidden" name="jumlah[]" value="${item.qty}">
                `;
            });
            cartHiddenInputs.innerHTML = hiddenHtml;
        }

        // Show notification
        function showNotification(nama, action) {
            const notification = document.createElement('div');
            notification.className = 'fixed bottom-4 right-4 bg-white text-gray-800 px-4 py-3 rounded-xl shadow-lg z-50 animate-fade-in border-l-4 ' + 
                (action === 'added' ? 'border-emerald-500' : 'border-red-500');
            notification.innerHTML = `
                <div class="flex items-center gap-3">
                    ${action === 'added' ? 
                        '<svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>' :
                        '<svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>'
                    }
                    <div>
                        <p class="font-semibold">${action === 'added' ? 'Ditambahkan' : 'Dihapus'}</p>
                        <p class="text-sm text-gray-500">${escapeHtml(nama)}</p>
                    </div>
                </div>
            `;
            
            document.body.appendChild(notification);
            setTimeout(() => {
                notification.style.opacity = '0';
                setTimeout(() => notification.remove(), 300);
            }, 2000);
        }

        // Add cart badges to products
        function addCartBadges() {
            document.querySelectorAll('.produk-item').forEach(item => {
                const id = item.getAttribute('data-id');
                const imgContainer = item.querySelector('.relative');
                if (imgContainer && !imgContainer.querySelector('.cart-badge')) {
                    const badge = document.createElement('div');
                    badge.className = 'cart-badge hidden absolute top-2 right-2';
                    badge.setAttribute('data-id', id);
                    badge.innerHTML = '<span class="bg-emerald-600 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center shadow-md">0</span>';
                    imgContainer.appendChild(badge);
                }
            });
        }

        // ==================== AUTO ADD FROM URL PARAMETER ====================
        
        // Fungsi untuk mendapatkan parameter URL
        function getUrlParameter(name) {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(name);
        }
        
        // Cek apakah ada produk_id di URL dan otomatis tambahkan ke keranjang
        window.addEventListener('DOMContentLoaded', function() {
            const produkId = getUrlParameter('produk_id');
            const quantity = parseInt(getUrlParameter('quantity')) || 1;
            
            if (produkId) {
                // Tunggu sebentar agar DOM siap
                setTimeout(() => {
                    const produkElement = document.querySelector(`.produk-item[data-id='${produkId}']`);
                    if (produkElement) {
                        const id = produkElement.getAttribute('data-id');
                        const nama = produkElement.getAttribute('data-nama');
                        const harga = parseInt(produkElement.getAttribute('data-harga'));
                        const foto = produkElement.getAttribute('data-foto') || '';
                        
                        // Tambahkan ke keranjang
                        for (let i = 0; i < quantity; i++) {
                            addToCart(parseInt(id), nama, harga, foto);
                        }
                        
                        // Hapus parameter dari URL tanpa reload halaman
                        window.history.replaceState({}, document.title, window.location.pathname);
                        
                        // Scroll ke keranjang
                        document.getElementById('cartContainer')?.scrollIntoView({ behavior: 'smooth' });
                    }
                }, 500);
            }
        });

        // Attach click handlers to produk items
        document.querySelectorAll('.produk-item').forEach(item => {
            item.addEventListener('click', function(e) {
                if (e.target.tagName === 'BUTTON' || e.target.closest('button')) return;
                
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                const harga = parseInt(this.getAttribute('data-harga'));
                const foto = this.getAttribute('data-foto') || '';
                
                addToCart(parseInt(id), nama, harga, foto);
            });
        });

        // Initialize
        addCartBadges();
        renderCart();
    </script>
</x-app-layout>