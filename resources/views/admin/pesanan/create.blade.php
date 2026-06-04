<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-emerald-600 font-medium">Moysbouquet</p>
                <h2 class="text-2xl font-bold text-gray-900">Tambah Pesanan</h2>
            </div>
            <div class="bg-emerald-100 rounded-full px-4 py-2">
                <p class="text-xs text-emerald-700 font-medium">Admin Dashboard</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 space-y-6">

        {{-- Alert Messages --}}
        @if (session('success'))
            <div
                class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-2xl shadow-sm animate-fade-in">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-2xl shadow-sm">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- LEFT COLUMN - Form Utama --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Card Jenis Layanan --}}
                <div
                    class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                </path>
                            </svg>
                            Jenis Layanan
                        </h3>
                    </div>
                    <div class="p-6">
                        <select id="jenis_layanan"
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-3 px-4"
                            onchange="ubahLayanan()">
                            <option value="produk_biasa">📦 Produk Biasa</option>
                            <option value="custom_uang">💐 Custom Buket Uang</option>
                        </select>
                    </div>
                </div>

                {{-- Card Produk Biasa --}}
                <div id="produk_section"
                    class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            Pilih Produk
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach ($produk as $p)
                                <div onclick="addProduk({{ $p->id }}, '{{ addslashes($p->nama_produk) }}', {{ $p->harga }}, '{{ $p->foto }}')"
                                    class="group border border-gray-100 rounded-xl p-4 cursor-pointer hover:border-emerald-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                                    @if ($p->foto)
                                        <img src="{{ asset('storage/' . $p->foto) }}"
                                            class="w-full h-32 object-cover rounded-lg mb-3 group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div
                                            class="w-full h-32 bg-gray-100 flex items-center justify-center rounded-lg mb-3 text-gray-400">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                        </div>
                                    @endif
                                    <p
                                        class="font-semibold text-gray-900 group-hover:text-emerald-700 transition-colors">
                                        {{ $p->nama_produk }}</p>
                                    <p class="text-emerald-600 font-medium mt-1">Rp
                                        {{ number_format($p->harga, 0, ',', '.') }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Card Custom Uang --}}
                <div id="custom_section"
                    class="hidden bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
                    <div class="px-6 py-4 bg-gradient-to-r from-pink-50 to-white border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                            Detail Custom Buket Uang
                        </h3>
                    </div>
                    <div class="p-6 space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nominal Uang</label>
                                <select id="nominal_uang"
                                    class="w-full rounded-xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 transition-all duration-200 py-2.5 px-4">
                                    <option value="">Pilih Nominal Uang</option>
                                    <option value="2000">Rp 2.000</option>
                                    <option value="5000">Rp 5.000</option>
                                    <option value="10000">Rp 10.000</option>
                                    <option value="20000">Rp 20.000</option>
                                    <option value="50000">Rp 50.000</option>
                                    <option value="100000">Rp 100.000</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Lembar Uang</label>
                                <input type="number" id="jumlah_lembar_uang" min="1"
                                    placeholder="Jumlah lembar uang"
                                    class="w-full rounded-xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 transition-all duration-200 py-2.5 px-4">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Warna Tema</label>
                                <select id="warna_tema"
                                    class="w-full rounded-xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 transition-all duration-200 py-2.5 px-4">
                                    <option value="">Pilih Warna Tema</option>
                                    <option value="Pink" class="bg-pink-100">🌸 Pink</option>
                                    <option value="Putih" class="bg-white">🤍 Putih</option>
                                    <option value="Merah" class="bg-red-100">❤️ Merah</option>
                                    <option value="Biru" class="bg-blue-100">💙 Biru</option>
                                    <option value="Ungu" class="bg-purple-100">💜 Ungu</option>
                                    <option value="Coklat" class="bg-amber-100">🤎 Coklat</option>
                                    <option value="Gold" class="bg-yellow-100">⭐ Gold</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Warna Wrapping</label>
                                <select id="warna_wrapping"
                                    class="w-full rounded-xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 transition-all duration-200 py-2.5 px-4">
                                    <option value="">Pilih Warna Wrapping</option>
                                    <option value="Pink">🌸 Pink</option>
                                    <option value="Putih">🤍 Putih</option>
                                    <option value="Hitam">🖤 Hitam</option>
                                    <option value="Coklat">🤎 Coklat</option>
                                    <option value="Cream">🥛 Cream</option>
                                    <option value="Gold">⭐ Gold</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Ukuran Buket</label>
                                <select id="ukuran_buket"
                                    class="w-full rounded-xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 transition-all duration-200 py-2.5 px-4">
                                    <option value="">Pilih Ukuran Buket</option>
                                    <option value="Small">📏 Small</option>
                                    <option value="Medium">📐 Medium</option>
                                    <option value="Large">📏 Large</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Biaya Jasa</label>
                                <input type="number" id="harga_final" placeholder="Biaya jasa pembuatan"
                                    class="w-full rounded-xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 transition-all duration-200 py-2.5 px-4"
                                    onkeyup="hitungTotal()">
                            </div>
                        </div>

                        {{-- Upload Gambar - VERSI SEDERHANA TANPA HAPUS TAMPILAN --}}
                        {{-- Upload Gambar --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                📷 Referensi Gambar (Opsional)
                            </label>

                            <div
                                class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-200 border-dashed rounded-xl hover:border-pink-400 transition-all duration-300 bg-gray-50/50">

                                <div class="space-y-2 text-center">

                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
                                        viewBox="0 0 48 48">

                                        <path
                                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>

                                    <div class="flex text-sm text-gray-600 justify-center">

                                        <label for="foto_referensi"
                                            class="relative cursor-pointer bg-white rounded-md font-medium text-pink-600 hover:text-pink-500 focus-within:outline-none transition-colors">

                                            <span>Upload gambar</span>

                                            <input id="foto_referensi" name="foto_referensi" type="file"
                                                accept="image/*" class="hidden" form="formPesanan"
                                                onchange="previewImage(this)">
                                        </label>

                                        <p class="pl-1">atau drag and drop</p>
                                    </div>

                                    <p class="text-xs text-gray-500">
                                        PNG, JPG, GIF up to 2MB
                                    </p>
                                </div>
                            </div>

                            {{-- Preview --}}
                            <div id="preview_container" class="mt-3 hidden">
                                <div class="relative inline-block">

                                    <img id="preview_image"
                                        class="h-28 w-28 object-cover rounded-xl border-2 border-pink-200 shadow-md">

                                    <button type="button" onclick="removeImage()"
                                        class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600 transition-all duration-200 hover:scale-110">
                                        ×
                                    </button>

                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">🎀 Aksesoris
                                    Tambahan</label>
                                <input type="text" id="aksesoris_tambahan"
                                    placeholder="Contoh: pita, manik-manik, lampu LED"
                                    class="w-full rounded-xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 transition-all duration-200 py-2.5 px-4">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">💌 Teks Kartu
                                    Ucapan</label>
                                <textarea id="teks_kartu_ucapan" rows="3" placeholder="Tulis ucapan yang ingin disertakan..."
                                    class="w-full rounded-xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 transition-all duration-200 py-2.5 px-4 resize-none"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">📝 Catatan Custom</label>
                                <textarea id="catatan_custom" rows="2" placeholder="Catatan tambahan untuk admin..."
                                    class="w-full rounded-xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 transition-all duration-200 py-2.5 px-4 resize-none"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card Item Custom --}}
                <div id="item_custom_section"
                    class="hidden bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
                    <div class="px-6 py-4 bg-gradient-to-r from-emerald-50 to-white border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                </path>
                            </svg>
                            Pilih Item Tambahan Custom
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach ($itemStok as $item)
                                <div onclick="addItemCustom({{ $item->id }}, '{{ addslashes($item->nama_item) }}', {{ $item->harga_jual }}, {{ $item->stok }}, '{{ $item->satuan }}')"
                                    class="group border border-gray-100 rounded-xl p-4 cursor-pointer hover:border-emerald-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <p
                                                class="font-semibold text-gray-900 group-hover:text-emerald-700 transition-colors">
                                                {{ $item->nama_item }}</p>
                                            <p class="text-xs text-gray-500 mt-1">Stok: {{ $item->stok }}
                                                {{ $item->satuan }}</p>
                                        </div>
                                        <div class="bg-emerald-100 rounded-full px-2 py-1">
                                            <p class="text-xs font-semibold text-emerald-700">Rp
                                                {{ number_format($item->harga_jual, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN - Ringkasan --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden sticky top-6">
                    <div class="px-6 py-4 bg-gradient-to-r from-emerald-700 to-teal-700">
                        <h3 class="text-lg font-bold text-white flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            Ringkasan Pesanan
                        </h3>
                    </div>

                    <form id="formPesanan" action="{{ route('admin.pesanan.store') }}" method="POST"
                        enctype="multipart/form-data" onsubmit="return validasiPesanan()" class="p-6 space-y-5">
                        @csrf
                        <input type="hidden" name="jenis_layanan" id="jenis_layanan_input" value="produk_biasa">

                        <div id="produk_cart" class="max-h-60 overflow-y-auto space-y-2"></div>
                        <div id="custom_cart" class="hidden max-h-60 overflow-y-auto space-y-2"></div>
                        <div id="custom_hidden"></div>

                        <hr class="border-gray-100">

                        <div class="space-y-3">
                            <input type="text" name="nama_pelanggan" placeholder="👤 Nama Pelanggan"
                                class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 px-4"
                                required>

                            <input type="text" name="no_hp" placeholder="📱 No HP"
                                class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 px-4"
                                required>

                            <input type="email" name="email" placeholder="📧 Email"
                                class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 px-4">

                            <textarea name="alamat" placeholder="📍 Alamat"
                                class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 px-4 resize-none"
                                rows="2"></textarea>

                            <select name="jenis_pesanan"
                                class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 px-4">
                                <option value="offline">🏪 Offline (Ambil ke Toko)</option>
                                <option value="online">🚚 Online (Dikirim)</option>
                            </select>

                            <input type="number" id="ongkir" name="ongkir" value="0"
                                placeholder="🚚 Ongkos Kirim"
                                class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 px-4"
                                onkeyup="hitungTotal()">

                            <div class="grid grid-cols-2 gap-3">
                                <input type="date" name="tanggal_ambil" placeholder="Tanggal Ambil"
                                    class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 px-4">
                                <input type="date" name="tanggal_kirim" placeholder="Tanggal Kirim"
                                    class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 px-4">
                            </div>

                            <textarea name="alamat_pengiriman" placeholder="📍 Alamat Pengiriman"
                                class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 px-4 resize-none"
                                rows="2"></textarea>

                            <textarea name="catatan_pesanan" placeholder="📝 Catatan Pesanan"
                                class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 px-4 resize-none"
                                rows="2"></textarea>
                        </div>

                        <hr class="border-gray-100">

                        <div class="bg-gray-50 rounded-xl p-4">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-semibold">Rp <span id="subtotal_display">0</span></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Total</span>
                                <span class="text-2xl font-bold text-emerald-700">Rp <span
                                        id="total">0</span></span>
                            </div>
                        </div>

                        <button type="submit"
                            class="mt-4 bg-gradient-to-r from-emerald-700 to-teal-700 hover:from-emerald-800 hover:to-teal-800 text-white w-full py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-[1.02] flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            Simpan Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.3s ease-out;
        }
    </style>

    <script>
        let cartProduk = [];
        let cartCustom = [];

        function ubahLayanan() {
            let jenis = document.getElementById('jenis_layanan').value;
            document.getElementById('jenis_layanan_input').value = jenis;

            if (jenis === 'produk_biasa') {
                document.getElementById('produk_section').classList.remove('hidden');
                document.getElementById('custom_section').classList.add('hidden');
                document.getElementById('item_custom_section').classList.add('hidden');
                document.getElementById('produk_cart').classList.remove('hidden');
                document.getElementById('custom_cart').classList.add('hidden');
            } else {
                document.getElementById('produk_section').classList.add('hidden');
                document.getElementById('custom_section').classList.remove('hidden');
                document.getElementById('item_custom_section').classList.remove('hidden');
                document.getElementById('produk_cart').classList.add('hidden');
                document.getElementById('custom_cart').classList.remove('hidden');
            }
            renderCart();
            hitungTotal();
        }

        function addProduk(id, nama, harga, foto) {
            let existing = cartProduk.find(item => item.id === id);
            if (existing) {
                existing.qty++;
            } else {
                cartProduk.push({
                    id,
                    nama,
                    harga,
                    qty: 1,
                    foto
                });
            }
            renderCart();
        }

        function addItemCustom(id, nama, harga, stok, satuan) {
            let existing = cartCustom.find(item => item.id === id);
            if (existing) {
                if (existing.qty < stok) {
                    existing.qty++;
                } else {
                    alert('Stok tidak cukup');
                }
            } else {
                if (stok > 0) {
                    cartCustom.push({
                        id,
                        nama,
                        harga,
                        qty: 1,
                        stok,
                        satuan
                    });
                } else {
                    alert('Stok kosong');
                }
            }
            renderCart();
        }

        function renderCart() {
            renderProdukCart();
            renderCustomCart();
            renderCustomHidden();
            hitungTotal();
        }

        function renderProdukCart() {
            let html = '';
            if (cartProduk.length === 0) {
                html = '<div class="text-center py-6 text-gray-400 text-sm">Belum ada produk dipilih</div>';
            }
            cartProduk.forEach((item, index) => {
                html += `<div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl mb-2">
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800 text-sm">${item.nama}</p>
                                <p class="text-emerald-600 text-xs">Rp ${formatRupiah(item.harga)} × ${item.qty}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="kurangProduk(${index})" class="w-6 h-6 rounded-full bg-gray-200 hover:bg-gray-300 text-gray-700">-</button>
                                <span class="w-6 text-center font-medium">${item.qty}</span>
                                <button type="button" onclick="tambahProduk(${index})" class="w-6 h-6 rounded-full bg-gray-200 hover:bg-gray-300 text-gray-700">+</button>
                                <button type="button" onclick="hapusProduk(${index})" class="ml-2 text-red-500 hover:text-red-700">✕</button>
                            </div>
                            <input type="hidden" name="produk_id[]" value="${item.id}">
                            <input type="hidden" name="jumlah[]" value="${item.qty}">
                        </div>`;
            });
            document.getElementById('produk_cart').innerHTML = html;
        }

        function renderCustomCart() {
            let html = '';
            if (cartCustom.length === 0) {
                html = '<div class="text-center py-6 text-gray-400 text-sm">Belum ada item custom dipilih</div>';
            }
            cartCustom.forEach((item, index) => {
                html += `<div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl mb-2">
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800 text-sm">${item.nama}</p>
                                <p class="text-emerald-600 text-xs">Rp ${formatRupiah(item.harga)} × ${item.qty}</p>
                                <p class="text-gray-400 text-xs">Stok: ${item.stok} ${item.satuan}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="kurangCustom(${index})" class="w-6 h-6 rounded-full bg-gray-200 hover:bg-gray-300 text-gray-700">-</button>
                                <span class="w-6 text-center font-medium">${item.qty}</span>
                                <button type="button" onclick="tambahCustom(${index})" class="w-6 h-6 rounded-full bg-gray-200 hover:bg-gray-300 text-gray-700">+</button>
                                <button type="button" onclick="hapusCustom(${index})" class="ml-2 text-red-500 hover:text-red-700">✕</button>
                            </div>
                            <input type="hidden" name="item_stok_id[]" value="${item.id}">
                            <input type="hidden" name="jumlah_pakai[]" value="${item.qty}">
                        </div>`;
            });
            document.getElementById('custom_cart').innerHTML = html;
        }

        function renderCustomHidden() {
            let jenis = document.getElementById('jenis_layanan').value;
            if (jenis === 'produk_biasa') {
                document.getElementById('custom_hidden').innerHTML = '';
                return;
            }

            document.getElementById('custom_hidden').innerHTML = `
                <input type="hidden" name="nominal_uang" value="${document.getElementById('nominal_uang').value}">
                <input type="hidden" name="jumlah_lembar_uang" value="${document.getElementById('jumlah_lembar_uang').value}">
                <input type="hidden" name="warna_tema" value="${document.getElementById('warna_tema').value}">
                <input type="hidden" name="warna_wrapping" value="${document.getElementById('warna_wrapping').value}">
                <input type="hidden" name="ukuran_buket" value="${document.getElementById('ukuran_buket').value}">
                <input type="hidden" name="aksesoris_tambahan" value="${document.getElementById('aksesoris_tambahan').value}">
                <input type="hidden" name="teks_kartu_ucapan" value="${document.getElementById('teks_kartu_ucapan').value.replace(/'/g, "\\'")}">
                <input type="hidden" name="catatan_custom" value="${document.getElementById('catatan_custom').value.replace(/'/g, "\\'")}">
                <input type="hidden" name="harga_final" value="${document.getElementById('harga_final').value}">
                <input type="hidden" name="estimasi_harga" value="${document.getElementById('harga_final').value}">
            `;
        }

        function previewImage(input) {
            const previewContainer = document.getElementById('preview_container');
            const previewImage = document.getElementById('preview_image');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                removeImage();
            }
        }

        function removeImage() {
            const fileInput = document.getElementById('foto_referensi');
            const previewContainer = document.getElementById('preview_container');
            const previewImage = document.getElementById('preview_image');
            fileInput.value = '';
            previewImage.src = '';
            previewContainer.classList.add('hidden');
        }

        function tambahProduk(i) {
            cartProduk[i].qty++;
            renderCart();
        }

        function kurangProduk(i) {
            if (cartProduk[i].qty > 1) cartProduk[i].qty--;
            renderCart();
        }

        function hapusProduk(i) {
            cartProduk.splice(i, 1);
            renderCart();
        }

        function tambahCustom(i) {
            if (cartCustom[i].qty < cartCustom[i].stok) {
                cartCustom[i].qty++;
            } else {
                alert('Stok tidak cukup');
            }
            renderCart();
        }

        function kurangCustom(i) {
            if (cartCustom[i].qty > 1) cartCustom[i].qty--;
            renderCart();
        }

        function hapusCustom(i) {
            cartCustom.splice(i, 1);
            renderCart();
        }

        function hitungTotal() {
            let jenis = document.getElementById('jenis_layanan').value;
            let total = 0;
            if (jenis === 'produk_biasa') {
                cartProduk.forEach(item => {
                    total += item.harga * item.qty;
                });
            } else {
                let hargaFinal = parseInt(document.getElementById('harga_final').value) || 0;
                total += hargaFinal;
                let nominal = parseInt(document.getElementById('nominal_uang').value) || 0;
                let lembar = parseInt(document.getElementById('jumlah_lembar_uang').value) || 0;
                total += nominal * lembar;
                cartCustom.forEach(item => {
                    total += item.harga * item.qty;
                });
            }
            let ongkir = parseInt(document.getElementById('ongkir').value) || 0;
            let subtotal = total;
            total += ongkir;

            document.getElementById('subtotal_display').innerText = formatRupiah(subtotal);
            document.getElementById('total').innerText = formatRupiah(total);
            renderCustomHidden();
        }

        function validasiPesanan() {
            let jenis = document.getElementById('jenis_layanan').value;
            if (jenis === 'produk_biasa' && cartProduk.length === 0) {
                alert('Pilih minimal satu produk.');
                return false;
            }
            if (jenis === 'custom_uang') {
                if (cartCustom.length === 0) {
                    alert('Pilih minimal satu item stok untuk custom.');
                    return false;
                }
                if (!document.getElementById('nominal_uang').value || !document.getElementById('jumlah_lembar_uang')
                    .value) {
                    alert('Lengkapi nominal uang dan jumlah lembar uang.');
                    return false;
                }
            }
            renderCustomHidden();
            return true;
        }

        function formatRupiah(angka) {
            return Number(angka).toLocaleString('id-ID');
        }

        // Event listeners untuk preview total uang dan custom hidden
        document.getElementById('nominal_uang')?.addEventListener('change', function() {
            hitungTotal();
            renderCustomHidden();
        });
        document.getElementById('jumlah_lembar_uang')?.addEventListener('keyup', function() {
            hitungTotal();
            renderCustomHidden();
        });
        document.getElementById('harga_final')?.addEventListener('keyup', function() {
            hitungTotal();
            renderCustomHidden();
        });

        // Event listeners untuk custom section
        document.querySelectorAll('#custom_section input, #custom_section textarea, #custom_section select').forEach(el => {
            el.addEventListener('keyup', function() {
                hitungTotal();
                renderCustomHidden();
            });
            el.addEventListener('change', function() {
                hitungTotal();
                renderCustomHidden();
            });
        });

        ubahLayanan();
    </script>
</x-app-layout>
