<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white flex items-center gap-2">
                <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Produk
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Ubah informasi produk yang sudah ada</p>
        </div>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto px-4 sm:px-6">

        {{-- ERROR ALERT --}}
        @if ($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl shadow-sm">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="font-semibold">Terjadi kesalahan:</p>
                        <ul class="list-disc list-inside text-sm mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- DATA PRODUK CARD --}}
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-500 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800 border-b border-gray-500 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        Data Produk
                    </h3>
                </div>
                
                <div class="p-6 space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kode Produk</label>
                            <input type="text" value="{{ $produk->kode_produk }}" readonly
                                   class="w-full rounded-lg border border-gray-500 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 py-2.5 px-4 cursor-not-allowed">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Produk <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_produk" id="nama_produk"
                                   value="{{ old('nama_produk', $produk->nama_produk) }}"
                                   class="w-full rounded-lg border border-gray-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 px-4"
                                   placeholder="Masukkan nama produk">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Slug</label>
                            <input type="text" name="slug" id="slug"
                                   value="{{ old('slug', $produk->slug) }}"
                                   class="w-full rounded-lg border border-gray-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 px-4 bg-gray-100 dark:bg-gray-600"
                                   placeholder="auto-generated">
                            <p class="text-xs text-gray-500 mt-1">Slug akan otomatis terisi dari nama produk</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kategori Produk</label>
                            <select name="kategori_produk_id" class="w-full rounded-lg border border-gray-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 px-4">
                                <option value="">Pilih Kategori</option>
                                @foreach ($kategoriProduk as $kategori)
                                    <option value="{{ $kategori->id }}"
                                        {{ old('kategori_produk_id', $produk->kategori_produk_id) == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Harga <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-2.5 text-gray-500">Rp</span>
                                <input type="number" name="harga"
                                       value="{{ old('harga', $produk->harga) }}"
                                       class="w-full rounded-lg border border-gray-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 pl-10 pr-4"
                                       placeholder="0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jenis Produk</label>
                            <select name="jenis_produk" class="w-full rounded-lg border border-gray-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 px-4">
                                <option value="siap_jual" {{ old('jenis_produk', $produk->jenis_produk) == 'siap_jual' ? 'selected' : '' }}>📦 Siap Jual</option>
                                <option value="custom" {{ old('jenis_produk', $produk->jenis_produk) == 'custom' ? 'selected' : '' }}>🎨 Custom</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Bisa Custom</label>
                            <select name="bisa_custom" class="w-full rounded-lg border border-gray-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 px-4">
                                <option value="1" {{ old('bisa_custom', $produk->bisa_custom) == '1' ? 'selected' : '' }}>✅ Ya</option>
                                <option value="0" {{ old('bisa_custom', $produk->bisa_custom) == '0' ? 'selected' : '' }}>❌ Tidak</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status Aktif</label>
                            <select name="aktif" class="w-full rounded-lg border border-gray-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 px-4">
                                <option value="1" {{ old('aktif', $produk->aktif) == '1' ? 'selected' : '' }}>🟢 Aktif</option>
                                <option value="0" {{ old('aktif', $produk->aktif) == '0' ? 'selected' : '' }}>🔴 Tidak Aktif</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Foto Produk</label>
                            @if ($produk->foto)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $produk->foto) }}"
                                         class="w-24 h-24 object-cover rounded-lg border border-gray-500 shadow-sm cursor-pointer hover:scale-105 transition-transform duration-200"
                                         onclick="openModal('{{ asset('storage/' . $produk->foto) }}')"
                                         alt="{{ $produk->nama_produk }}">
                                </div>
                            @endif
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-500 border-dashed rounded-xl hover:border-emerald-400 transition-all duration-300 bg-gray-50 dark:bg-gray-700/50">
                                <div class="space-y-2 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex text-sm text-gray-600 dark:text-gray-400">
                                        <label for="foto" class="relative cursor-pointer bg-white dark:bg-gray-700 rounded-md font-medium text-emerald-600 hover:text-emerald-500 focus-within:outline-none transition-colors">
                                            <span>Ganti foto</span>
                                            <input id="foto" name="foto" type="file" class="sr-only" accept="image/*" onchange="previewImage(this)">
                                        </label>
                                        <p class="pl-1">atau drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                                </div>
                            </div>
                            <div id="preview_container" class="mt-3 hidden">
                                <div class="relative inline-block">
                                    <img id="preview_image" class="h-28 w-28 object-cover rounded-xl border-2 border-emerald-200 shadow-md">
                                    <button type="button" onclick="removeImage()"
                                            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600 transition-all duration-200 hover:scale-110">
                                        ×
                                    </button>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Kosongkan jika tidak ingin mengganti foto.</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deskripsi</label>
                        <textarea name="deskripsi" rows="4"
                                  class="w-full rounded-lg border border-gray-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 px-4 resize-none"
                                  placeholder="Deskripsikan produk secara lengkap...">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- KOMPOSISI PRODUK CARD --}}
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-500 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800 border-b border-gray-500 dark:border-gray-700">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                                Komposisi Produk
                            </h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                Tentukan item stok yang digunakan untuk membuat 1 produk ini.
                            </p>
                        </div>
                        <button type="button" onclick="tambahKomposisi()"
                                class="inline-flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-all duration-200 text-sm font-medium">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Tambah Komposisi
                        </button>
                    </div>
                </div>
                
                <div class="p-6">
                    <div id="komposisi-wrapper" class="space-y-3">
                        @forelse ($produk->komposisiProduk as $index => $komposisi)
                            <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center komposisi-item">
                                <select name="item_stok_id[]" class="flex-1 rounded-lg border border-gray-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-purple-500 focus:ring-purple-500 focus:ring-1 transition-all duration-200 py-2.5 px-4">
                                    <option value="">Pilih Item Stok</option>
                                    @foreach($itemStok as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('item_stok_id.' . $index, $komposisi->item_stok_id) == $item->id ? 'selected' : '' }}>
                                            {{ $item->nama_item }} (Stok: {{ $item->stok }} {{ $item->satuan }})
                                        </option>
                                    @endforeach
                                </select>

                                <input type="number" name="jumlah_pakai[]" min="1"
                                       value="{{ old('jumlah_pakai.' . $index, $komposisi->jumlah_pakai) }}"
                                       class="w-32 rounded-lg border border-gray-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-purple-500 focus:ring-purple-500 focus:ring-1 transition-all duration-200 py-2.5 px-4 text-center"
                                       placeholder="Jumlah">

                                <button type="button" onclick="hapusKomposisi(this)"
                                        class="bg-red-100 hover:bg-red-200 text-red-600 px-4 py-2.5 rounded-lg transition-all duration-200 flex items-center justify-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Hapus
                                </button>
                            </div>
                        @empty
                            <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center komposisi-item">
                                <select name="item_stok_id[]" class="flex-1 rounded-lg border border-gray-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-purple-500 focus:ring-purple-500 focus:ring-1 transition-all duration-200 py-2.5 px-4">
                                    <option value="">Pilih Item Stok</option>
                                    @foreach($itemStok as $item)
                                        <option value="{{ $item->id }}">
                                            {{ $item->nama_item }} (Stok: {{ $item->stok }} {{ $item->satuan }})
                                        </option>
                                    @endforeach
                                </select>

                                <input type="number" name="jumlah_pakai[]" min="1" value="1"
                                       class="w-32 rounded-lg border border-gray-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-purple-500 focus:ring-purple-500 focus:ring-1 transition-all duration-200 py-2.5 px-4 text-center"
                                       placeholder="Jumlah">

                                <button type="button" onclick="hapusKomposisi(this)"
                                        class="bg-red-100 hover:bg-red-200 text-red-600 px-4 py-2.5 rounded-lg transition-all duration-200 flex items-center justify-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Hapus
                                </button>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-4 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                        <div class="flex items-center gap-2 text-sm text-blue-700 dark:text-blue-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Komposisi ini akan digunakan untuk menghitung HPP (Harga Pokok Penjualan) produk.</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ACTION BUTTONS --}}
            <div class="flex flex-col sm:flex-row gap-3 pt-4">
                <button type="submit" 
                        class="inline-flex items-center justify-center gap-2 bg-amber-600 hover:bg-amber-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-200 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Update Produk
                </button>

                <a href="{{ route('admin.produk.index') }}" 
                   class="inline-flex items-center justify-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-700 dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-gray-300 px-6 py-3 rounded-lg font-medium transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali
                </a>
            </div>
        </form>
    </div>

    <script>
        // Auto generate slug
        document.getElementById('nama_produk').addEventListener('keyup', function () {
            let slug = this.value
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            document.getElementById('slug').value = slug;
        });

        // Preview image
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
            const fileInput = document.getElementById('foto');
            const previewContainer = document.getElementById('preview_container');
            const previewImage = document.getElementById('preview_image');
            fileInput.value = '';
            previewImage.src = '';
            previewContainer.classList.add('hidden');
        }

        // Komposisi functions
        function tambahKomposisi() {
            let wrapper = document.getElementById('komposisi-wrapper');
            let itemOptions = `@foreach($itemStok as $item)<option value="{{ $item->id }}">{{ $item->nama_item }} (Stok: {{ $item->stok }} {{ $item->satuan }})</option>@endforeach`;
            
            let html = `
                <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center komposisi-item">
                    <select name="item_stok_id[]" class="flex-1 rounded-lg border border-gray-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-purple-500 focus:ring-purple-500 focus:ring-1 transition-all duration-200 py-2.5 px-4">
                        <option value="">Pilih Item Stok</option>
                        ${itemOptions}
                    </select>

                    <input type="number" name="jumlah_pakai[]" min="1" value="1"
                           class="w-32 rounded-lg border border-gray-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-purple-500 focus:ring-purple-500 focus:ring-1 transition-all duration-200 py-2.5 px-4 text-center"
                           placeholder="Jumlah">

                    <button type="button" onclick="hapusKomposisi(this)"
                            class="bg-red-100 hover:bg-red-200 text-red-600 px-4 py-2.5 rounded-lg transition-all duration-200 flex items-center justify-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Hapus
                    </button>
                </div>
            `;
            wrapper.insertAdjacentHTML('beforeend', html);
        }

        function hapusKomposisi(btn) {
            let items = document.querySelectorAll('.komposisi-item');
            if (items.length > 1) {
                btn.closest('.komposisi-item').remove();
            } else {
                alert('Minimal 1 baris komposisi tersedia.');
            }
        }
    </script>

    {{-- Modal untuk preview gambar --}}
    <script>
    function openModal(imageUrl) {
        const modal = document.createElement('div');
        modal.className = 'fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4 cursor-pointer';
        modal.onclick = function(e) {
            if (e.target === modal) modal.remove();
        };
        
        modal.innerHTML = `
            <div class="relative max-w-4xl max-h-full">
                <img src="${imageUrl}" class="max-w-full max-h-screen rounded-lg shadow-2xl">
                <button class="absolute -top-10 right-0 text-white hover:text-gray-300 text-3xl font-bold">&times;</button>
            </div>
        `;
        
        const closeBtn = modal.querySelector('button');
        closeBtn.onclick = function() {
            modal.remove();
        };
        
        document.body.appendChild(modal);
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                modal.remove();
            }
        });
    }
    </script>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.3s ease-out;
        }
    </style>
</x-app-layout>