<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-emerald-600 font-medium">Moysbouquet</p>
            <h2 class="text-2xl font-bold text-gray-900">Custom Buket Uang</h2>
            <p class="text-sm text-gray-500 mt-1">Buat buket uang sesuai keinginanmu sendiri</p>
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

        <form action="{{ route('custom.store') }}" method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-3 gap-6">
            @csrf

            {{-- LEFT COLUMN --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Card Detail Custom Uang --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
                    <div class="px-6 py-4 bg-gradient-to-r from-amber-50 to-white border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Detail Custom Uang
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">Isi detail buket uang yang ingin dibuat</p>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nominal Uang</label>
                                <select name="nominal_uang" id="nominal_uang" class="w-full rounded-xl border-gray-500 focus:border-amber-500 focus:ring-amber-500 transition-all duration-200 py-2.5 px-4" required>
                                    <option value="">Pilih nominal uang</option>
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
                                <input type="number" name="jumlah_lembar_uang" id="jumlah_lembar_uang"
                                       placeholder="Jumlah lembar uang"
                                       min="1"
                                       value="1"
                                       class="w-full rounded-xl border-gray-500 focus:border-amber-500 focus:ring-amber-500 transition-all duration-200 py-2.5 px-4"
                                       required>
                            </div>
                        </div>
                        
                        <div class="bg-amber-50 rounded-xl p-3">
                            <div class="flex items-center gap-2 text-sm text-amber-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>Total nilai uang: <strong id="totalUangPreview">Rp 0</strong></span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card Pilihan Desain Buket --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
                    <div class="px-6 py-4 bg-gradient-to-r from-purple-50 to-white border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l5 5a2 2 0 01.586 1.414V19a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"></path>
                            </svg>
                            Pilihan Desain Buket
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">Pilih desain buket uang sesuai keinginan</p>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">🎨 Warna Tema</label>
                                <select name="warna_tema" class="w-full rounded-xl border-gray-500 focus:border-purple-500 focus:ring-purple-500 transition-all duration-200 py-2.5 px-4">
                                    <option value="">Pilih warna tema</option>
                                    <option value="Pink">🌸 Pink</option>
                                    <option value="Putih">🤍 Putih</option>
                                    <option value="Merah">❤️ Merah</option>
                                    <option value="Biru">💙 Biru</option>
                                    <option value="Ungu">💜 Ungu</option>
                                    <option value="Coklat">🤎 Coklat</option>
                                    <option value="Gold">⭐ Gold</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">🎀 Warna Wrapping</label>
                                <select name="warna_wrapping" class="w-full rounded-xl border-gray-500 focus:border-purple-500 focus:ring-purple-500 transition-all duration-200 py-2.5 px-4">
                                    <option value="">Pilih warna wrapping</option>
                                    <option value="Putih">🤍 Putih</option>
                                    <option value="Pink">🌸 Pink</option>
                                    <option value="Hitam">🖤 Hitam</option>
                                    <option value="Cream">🥛 Cream</option>
                                    <option value="Coklat">🤎 Coklat</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">📏 Ukuran Buket</label>
                                <select name="ukuran_buket" class="w-full rounded-xl border-gray-500 focus:border-purple-500 focus:ring-purple-500 transition-all duration-200 py-2.5 px-4">
                                    <option value="">Pilih ukuran buket</option>
                                    <option value="Small">📐 Small</option>
                                    <option value="Medium">📏 Medium</option>
                                    <option value="Large">📐 Large</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">💎 Aksesoris Tambahan</label>
                                <input type="text" name="aksesoris_tambahan"
                                       placeholder="Contoh: pita, manik-manik, lampu LED"
                                       class="w-full rounded-xl border-gray-500 focus:border-purple-500 focus:ring-purple-500 transition-all duration-200 py-2.5 px-4">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">📷 Referensi Gambar (Opsional)</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-500 border-dashed rounded-xl hover:border-amber-400 transition-all duration-300 bg-gray-50/50">
                                <div class="space-y-2 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex text-sm text-gray-600">
                                        <label for="foto_referensi" class="relative cursor-pointer bg-white rounded-md font-medium text-amber-600 hover:text-amber-500 focus-within:outline-none transition-colors">
                                            <span>Upload gambar</span>
                                            <input id="foto_referensi" name="foto_referensi" type="file" class="sr-only" accept="image/*" onchange="previewImage(this)">
                                        </label>
                                        <p class="pl-1">atau drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                                </div>
                            </div>
                            <div id="preview_container" class="mt-3 hidden">
                                <div class="relative inline-block">
                                    <img id="preview_image" class="h-28 w-28 object-cover rounded-xl border-2 border-amber-200 shadow-md">
                                    <button type="button" onclick="removeImage()"
                                            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600 transition-all duration-200 hover:scale-110">
                                        ×
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">💌 Teks Kartu Ucapan</label>
                            <textarea name="teks_kartu_ucapan"
                                      placeholder="Tulis ucapan yang ingin disertakan..."
                                      rows="3"
                                      class="w-full rounded-xl border-gray-500 focus:border-purple-500 focus:ring-purple-500 transition-all duration-200 py-2.5 px-4 resize-none"></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">📝 Catatan Custom</label>
                            <textarea name="catatan_custom"
                                      placeholder="Catatan tambahan untuk admin..."
                                      rows="2"
                                      class="w-full rounded-xl border-gray-500 focus:border-purple-500 focus:ring-purple-500 transition-all duration-200 py-2.5 px-4 resize-none"></textarea>
                        </div>
                    </div>
                </div>

                {{-- Card Pilih Item Buket dengan Search --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
                    <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-white border-b border-gray-100">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                    </svg>
                                    Pilih Item Tambahan
                                </h3>
                                <p class="text-sm text-gray-500 mt-1">Pilih item tambahan untuk buket custom Anda</p>
                            </div>
                            
                            {{-- Search Bar untuk Item Stok --}}
                            <div class="relative w-full sm:w-64">
                                <input type="text" id="searchItemStok" 
                                       class="w-full pl-9 pr-3 py-2 rounded-lg border border-gray-500 focus:border-blue-500 focus:ring-blue-500 transition-all duration-200 text-sm"
                                       placeholder="Cari item...">
                                <svg class="absolute left-3 top-2.5 w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div id="itemSearchResult" class="hidden mb-3 text-xs text-gray-500">
                            Menampilkan <span id="itemSearchCount">0</span> item
                        </div>
                        <div class="grid md:grid-cols-2 gap-4" id="itemStokGrid">
                            @foreach($itemStok as $item)
                                <div class="item-stok-item border border-gray-100 rounded-xl p-4 hover:border-blue-300 transition-all duration-300 hover:shadow-md"
                                     data-nama="{{ strtolower($item->nama_item) }}">
                                    <div class="flex items-start gap-3">
                                        <input type="checkbox"
                                               name="item_stok_id[]"
                                               value="{{ $item->id }}"
                                               class="mt-1 w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500 item-checkbox"
                                               data-target="qty-{{ $item->id }}">

                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-900">{{ $item->nama_item }}</h4>
                                            <p class="text-xs text-gray-500 mt-0.5">
                                                Stok: {{ $item->stok }} {{ $item->satuan }}
                                            </p>
                                            <p class="text-emerald-600 font-bold mt-1">
                                                Rp {{ number_format($item->harga_jual, 0, ',', '.') }}
                                            </p>
                                            <div class="mt-3">
                                                <label class="text-xs text-gray-500 block mb-1">Jumlah</label>
                                                <input type="number"
                                                       id="qty-{{ $item->id }}"
                                                       name="jumlah_pakai[{{ $item->id }}]"
                                                       value="1"
                                                       min="1"
                                                       max="{{ $item->stok }}"
                                                       disabled
                                                       class="w-full rounded-lg border-gray-500 focus:border-blue-500 focus:ring-blue-500 qty-input py-1.5 px-3 text-sm">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        {{-- No Result Item --}}
                        <div id="noItemResult" class="hidden text-center py-8">
                            <svg class="w-12 h-12 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-gray-500 text-sm">Item tidak ditemukan</p>
                            <p class="text-gray-400 text-xs mt-1">Coba dengan kata kunci lain</p>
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
                            <p class="text-sm font-medium text-blue-800">Informasi Custom</p>
                            <p class="text-xs text-blue-600 mt-1">Biaya jasa dan ongkos kirim akan ditentukan oleh admin setelah pesanan diperiksa. Anda akan dikonfirmasi melalui WhatsApp.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN - Data Pemesan --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-6 hover:shadow-md transition-shadow duration-300">
                    <div class="px-6 py-4 bg-gradient-to-r from-emerald-700 to-teal-700">
                        <h3 class="text-lg font-bold text-white flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Data Pemesan
                        </h3>
                    </div>

                    <div class="p-6 space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" name="nama_pelanggan"
                                   value="{{ old('nama_pelanggan', Auth::user()->name) }}"
                                   class="w-full rounded-xl border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 px-4"
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor WhatsApp</label>
                            <div class="relative">
                                <span class="absolute left-4 top-2.5 text-gray-400">+62</span>
                                <input type="text" name="no_hp"
                                       value="{{ old('no_hp') }}"
                                       class="w-full rounded-xl border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 pl-12 pr-4"
                                       placeholder="81234567890"
                                       required>
                            </div>
                            <p class="text-xs text-gray-400 mt-1">Masukkan nomor aktif untuk konfirmasi pesanan</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email"
                                   value="{{ old('email', Auth::user()->email) }}"
                                   class="w-full rounded-xl border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 px-4">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Pengiriman</label>
                            <textarea name="alamat"
                                      rows="3"
                                      class="w-full rounded-xl border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 px-4 resize-none"
                                      required>{{ old('alamat') }}</textarea>
                        </div>

                        <button type="submit"
                                class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white py-3 rounded-xl font-semibold transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Simpan Custom Buket
                        </button>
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
    </style>

    <script>
        // ==================== SEARCH ITEM STOK ====================
        const searchItemInput = document.getElementById('searchItemStok');
        const itemItems = document.querySelectorAll('.item-stok-item');
        const noItemResult = document.getElementById('noItemResult');
        const itemSearchResult = document.getElementById('itemSearchResult');
        const itemSearchCount = document.getElementById('itemSearchCount');
        let itemSearchTimeout;

        function searchItemStok() {
            const keyword = searchItemInput.value.toLowerCase().trim();
            let visibleCount = 0;
            
            if (keyword === '') {
                itemSearchResult.classList.add('hidden');
                itemItems.forEach(item => {
                    item.style.display = '';
                });
                noItemResult.classList.add('hidden');
                return;
            }
            
            itemItems.forEach(item => {
                const nama = item.getAttribute('data-nama');
                
                if (nama.includes(keyword)) {
                    item.style.display = '';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            itemSearchCount.textContent = visibleCount;
            itemSearchResult.classList.remove('hidden');
            
            if (visibleCount === 0) {
                noItemResult.classList.remove('hidden');
            } else {
                noItemResult.classList.add('hidden');
            }
        }
        
        // Debounce search untuk item
        if (searchItemInput) {
            searchItemInput.addEventListener('keyup', function() {
                clearTimeout(itemSearchTimeout);
                itemSearchTimeout = setTimeout(searchItemStok, 300);
            });
        }

        // ==================== PREVIEW TOTAL UANG ====================
        function updateTotalUangPreview() {
            let nominal = parseInt(document.getElementById('nominal_uang').value) || 0;
            let jumlahLembar = parseInt(document.getElementById('jumlah_lembar_uang').value) || 0;
            let totalUang = nominal * jumlahLembar;
            document.getElementById('totalUangPreview').innerText = 'Rp ' + totalUang.toLocaleString('id-ID');
        }
        
        // ==================== PREVIEW IMAGE ====================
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

        // ==================== ITEM CHECKBOX HANDLER ====================
        document.querySelectorAll('.item-checkbox').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                let target = document.getElementById(this.dataset.target);
                target.disabled = !this.checked;
                if (!this.checked) {
                    target.value = 1;
                }
            });
        });
        
        // ==================== EVENT LISTENERS ====================
        document.getElementById('nominal_uang').addEventListener('change', updateTotalUangPreview);
        document.getElementById('jumlah_lembar_uang').addEventListener('keyup', updateTotalUangPreview);
        document.getElementById('jumlah_lembar_uang').addEventListener('change', updateTotalUangPreview);
        
        // Initialize
        updateTotalUangPreview();
    </script>
</x-app-layout>