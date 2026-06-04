<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-emerald-600 font-medium">Moysbouquet</p>
            <h2 class="text-2xl font-bold text-gray-900">Tambah Item Stok</h2>
            <p class="text-sm text-gray-500 mt-1">Tambahkan item stok baru untuk keperluan produksi dan custom</p>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-500 overflow-hidden">
            
            {{-- Header Card --}}
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-500">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                    </div>
                    Form Tambah Item Stok
                </h3>
                <p class="text-sm text-gray-500 mt-1">Isi data item stok dengan lengkap</p>
            </div>

            {{-- Form --}}
            <div class="p-6">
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

                <form action="{{ route('admin.item-stok.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Item <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_item" value="{{ old('nama_item') }}"
                                   class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 px-4"
                                   placeholder="Masukkan nama item">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Satuan <span class="text-red-500">*</span></label>
                            <input type="text" name="satuan" value="{{ old('satuan') }}"
                                   class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 px-4"
                                   placeholder="pcs, tangkai, lembar, meter">
                            <p class="text-xs text-gray-400 mt-1">Contoh: pcs, tangkai, lembar, meter, gram</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Stok</label>
                            <div class="relative">
                                <span class="absolute left-4 top-2.5 text-gray-500">📦</span>
                                <input type="number" name="stok" value="{{ old('stok', 0) }}"
                                       class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 pl-10 pr-4"
                                       placeholder="0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Stok Minimum</label>
                            <div class="relative">
                                <span class="absolute left-4 top-2.5 text-gray-500">⚠️</span>
                                <input type="number" name="stok_minimum" value="{{ old('stok_minimum', 0) }}"
                                       class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 pl-10 pr-4"
                                       placeholder="0">
                            </div>
                            <p class="text-xs text-gray-400 mt-1">Peringatan stok akan muncul jika stok kurang dari nilai ini</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga Beli</label>
                            <div class="relative">
                                <span class="absolute left-4 top-2.5 text-gray-500">Rp</span>
                                <input type="number" name="harga_beli" value="{{ old('harga_beli', 0) }}"
                                       class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 pl-10 pr-4"
                                       placeholder="0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga Jual</label>
                            <div class="relative">
                                <span class="absolute left-4 top-2.5 text-gray-500">Rp</span>
                                <input type="number" name="harga_jual" value="{{ old('harga_jual', 0) }}"
                                       class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 pl-10 pr-4"
                                       placeholder="0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Aktif</label>
                            <select name="aktif" class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 px-4">
                                <option value="1">🟢 Aktif</option>
                                <option value="0">🔴 Tidak Aktif</option>
                            </select>
                        </div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="flex gap-3 pt-4 border-t border-gray-500">
                        <button type="submit" 
                                class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-lg font-semibold transition-all duration-200 shadow-md hover:shadow-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Simpan Item Stok
                        </button>

                        <a href="{{ route('admin.item-stok.index') }}"
                           class="inline-flex items-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2.5 rounded-lg font-medium transition-all duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tips Card --}}
        <div class="mt-6 bg-blue-50 rounded-xl p-4 border border-blue-200">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="text-sm font-medium text-blue-800">Tips Mengelola Item Stok</p>
                    <p class="text-xs text-blue-600 mt-1">Pastikan satuan konsisten untuk memudahkan perhitungan stok. Harga beli digunakan untuk menghitung HPP produk.</p>
                </div>
            </div>
        </div>

        {{-- Informasi Kode Item --}}
        <div class="mt-4 bg-gray-50 rounded-xl p-3 border border-gray-500 text-center">
            <p class="text-xs text-gray-500">
                <span class="font-semibold">ℹ️ Informasi:</span> Kode item akan otomatis dibuat oleh sistem (ITM-0001, ITM-0002, dst)
            </p>
        </div>
    </div>

    <script>
        // Auto generate kode preview (opsional)
        document.querySelector('input[name="nama_item"]')?.addEventListener('keyup', function() {
            // Tidak ada aksi khusus untuk item stok
        });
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