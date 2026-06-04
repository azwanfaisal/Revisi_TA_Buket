<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-emerald-600 font-medium">Moysbouquet</p>
            <h2 class="text-2xl font-bold text-gray-900">Edit Item Stok</h2>
            <p class="text-sm text-gray-500 mt-1">Ubah informasi item stok yang sudah ada</p>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-500 overflow-hidden">
            
            {{-- Header Card --}}
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-500">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    Form Edit Item Stok
                </h3>
                <p class="text-sm text-gray-500 mt-1">Perbarui data item stok yang dipilih</p>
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

                <form action="{{ route('admin.item-stok.update', $itemStok->id) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kode Item</label>
                            <input type="text" value="{{ $itemStok->kode_item }}" readonly
                                   class="w-full rounded-lg border border-gray-500 bg-gray-100 text-gray-600 py-2.5 px-4 cursor-not-allowed">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Item <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_item"
                                   value="{{ old('nama_item', $itemStok->nama_item) }}"
                                   class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 px-4"
                                   placeholder="Masukkan nama item">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Satuan <span class="text-red-500">*</span></label>
                            <input type="text" name="satuan"
                                   value="{{ old('satuan', $itemStok->satuan) }}"
                                   class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 px-4"
                                   placeholder="pcs, tangkai, lembar, meter">
                            <p class="text-xs text-gray-400 mt-1">Contoh: pcs, tangkai, lembar, meter, gram</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Stok</label>
                            <div class="relative">
                                <span class="absolute left-4 top-2.5 text-gray-500">📦</span>
                                <input type="number" name="stok"
                                       value="{{ old('stok', $itemStok->stok) }}"
                                       class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 pl-10 pr-4"
                                       placeholder="0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Stok Minimum</label>
                            <div class="relative">
                                <span class="absolute left-4 top-2.5 text-gray-500">⚠️</span>
                                <input type="number" name="stok_minimum"
                                       value="{{ old('stok_minimum', $itemStok->stok_minimum) }}"
                                       class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 pl-10 pr-4"
                                       placeholder="0">
                            </div>
                            <p class="text-xs text-gray-400 mt-1">Peringatan stok akan muncul jika stok kurang dari nilai ini</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga Beli</label>
                            <div class="relative">
                                <span class="absolute left-4 top-2.5 text-gray-500">Rp</span>
                                <input type="number" name="harga_beli"
                                       value="{{ old('harga_beli', $itemStok->harga_beli) }}"
                                       class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 pl-10 pr-4"
                                       placeholder="0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga Jual</label>
                            <div class="relative">
                                <span class="absolute left-4 top-2.5 text-gray-500">Rp</span>
                                <input type="number" name="harga_jual"
                                       value="{{ old('harga_jual', $itemStok->harga_jual) }}"
                                       class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 pl-10 pr-4"
                                       placeholder="0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Aktif</label>
                            <select name="aktif" class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 px-4">
                                <option value="1" {{ old('aktif', $itemStok->aktif) == '1' ? 'selected' : '' }}>🟢 Aktif</option>
                                <option value="0" {{ old('aktif', $itemStok->aktif) == '0' ? 'selected' : '' }}>🔴 Tidak Aktif</option>
                            </select>
                        </div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="flex gap-3 pt-4 border-t border-gray-500">
                        <button type="submit" 
                                class="inline-flex items-center gap-2 bg-amber-600 hover:bg-amber-700 text-white px-6 py-2.5 rounded-lg font-semibold transition-all duration-200 shadow-md hover:shadow-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Update Item Stok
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

        {{-- Informasi Stok --}}
        @php
            $isStokMenipis = $itemStok->stok <= $itemStok->stok_minimum && $itemStok->stok_minimum > 0;
        @endphp
        @if($isStokMenipis)
            <div class="mt-4 bg-yellow-50 rounded-xl p-3 border border-yellow-200 text-center">
                <p class="text-xs text-yellow-700">
                    <span class="font-semibold">⚠️ Peringatan Stok:</span> Stok saat ini ({{ $itemStok->stok }} {{ $itemStok->satuan }}) 
                    sudah mencapai atau di bawah stok minimum ({{ $itemStok->stok_minimum }} {{ $itemStok->satuan }}).
                    Segera lakukan pengadaan stok!
                </p>
            </div>
        @endif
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
</x-app-layout>