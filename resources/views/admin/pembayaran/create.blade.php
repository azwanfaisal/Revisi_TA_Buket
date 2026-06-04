<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-emerald-600 font-medium">Moysbouquet</p>
            <h2 class="text-2xl font-bold text-gray-900">Pembayaran</h2>
            <p class="text-sm text-gray-500 mt-1">Lengkapi pembayaran untuk menyelesaikan pesanan</p>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6">

        {{-- ERROR ALERT --}}
        @if ($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-2xl shadow-sm animate-fade-in">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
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

        {{-- Card Detail Pesanan --}}
        <div
            class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300 mb-6">
            <div class="px-6 py-4 bg-gradient-to-r 
                @if($pesanan->jenis_layanan === 'custom_uang') from-amber-50 
                @else from-emerald-50 @endif to-white border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    @if($pesanan->jenis_layanan === 'custom_uang')
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    @else
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    @endif
                    Detail Pesanan
                </h3>
            </div>
            <div class="p-6">
                @php
                    if ($pesanan->jenis_layanan === 'custom_uang') {
                        // Hitung ulang total untuk custom buket uang
                        $totalUang = ($pesanan->detailCustom->nominal_uang ?? 0) * ($pesanan->detailCustom->jumlah_lembar_uang ?? 0);
                        $totalItemCustom = $pesanan->detailItemCustom->sum('subtotal_item');
                        $biayaJasa = $pesanan->detailCustom->estimasi_harga ?? 0;
                        $ongkir = $pesanan->ongkir ?? 0;
                        $totalSemua = $totalUang + $totalItemCustom + $biayaJasa + $ongkir;
                    } else {
                        // Untuk produk biasa, gunakan total_harga dari database
                        $totalSemua = $pesanan->total_harga;
                    }
                @endphp

                <div class="grid md:grid-cols-2 gap-5">
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Kode Pesanan</p>
                            <p class="font-mono font-semibold text-gray-800">{{ $pesanan->kode_pesanan }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Jenis Layanan</p>
                            <p class="font-semibold text-gray-800">
                                @if($pesanan->jenis_layanan === 'custom_uang')
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Custom Buket Uang
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                        Produk Biasa
                                    </span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Jenis Pesanan</p>
                            <p class="font-semibold text-gray-800">
                                @if ($pesanan->jenis_pesanan === 'online')
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.66 0 3-4 3-9s-1.34-9-3-9m0 18c-1.66 0-3-4-3-9s1.34-9 3-9"></path>
                                        </svg>
                                        Online
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        Offline
                                    </span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Status Pembayaran</p>
                            @if ($pesanan->status_pembayaran === 'belum_bayar')
                                <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">
                                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                    Belum Bayar
                                </span>
                            @elseif($pesanan->status_pembayaran === 'menunggu_verifikasi')
                                <span class="inline-flex items-center gap-1 bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-medium">
                                    <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full"></span>
                                    Menunggu Verifikasi
                                </span>
                            @elseif($pesanan->status_pembayaran === 'lunas')
                                <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                    Lunas
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm font-medium">
                                    Ditolak
                                </span>
                            @endif
                        </div>
                        
                        {{-- Rincian Biaya untuk Custom Buket Uang --}}
                        @if($pesanan->jenis_layanan === 'custom_uang')
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide">Rincian Biaya</p>
                                <div class="space-y-1 text-sm mt-1">
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Total Uang:</span>
                                        <span class="font-medium">Rp {{ number_format($totalUang, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Item Tambahan:</span>
                                        <span class="font-medium">Rp {{ number_format($totalItemCustom, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Biaya Jasa:</span>
                                        <span class="font-medium">Rp {{ number_format($biayaJasa, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Ongkos Kirim:</span>
                                        <span class="font-medium">Rp {{ number_format($ongkir, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="border-t border-gray-200 pt-2 mt-2">
                                        <div class="flex justify-between font-bold">
                                            <span class="text-gray-800">TOTAL:</span>
                                            <span class="text-emerald-600 text-lg">Rp {{ number_format($totalSemua, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide">Total Pembayaran</p>
                                <p class="text-2xl font-bold text-emerald-600">Rp {{ number_format($totalSemua, 0, ',', '.') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Card Form Pembayaran --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
            <div class="px-6 py-4 bg-gradient-to-r from-emerald-700 to-teal-700">
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                    Form Pembayaran
                </h3>
                <p class="text-emerald-100 text-xs mt-1">Isi data pembayaran sesuai dengan metode yang dipilih</p>
            </div>

            <div class="p-6">
                <form action="{{ route('admin.pembayaran.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="pesanan_id" value="{{ $pesanan->id }}">

                    {{-- Metode Pembayaran --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Pilih Metode Pembayaran</label>
                        <div class="space-y-3">
                            @forelse($metode as $m)
                                <label class="group block border-2 border-gray-100 rounded-xl p-4 cursor-pointer hover:border-emerald-400 hover:shadow-md transition-all duration-300">
                                    <div class="flex items-start gap-4">
                                        <input type="radio" name="metode_pembayaran_id" value="{{ $m->id }}"
                                            class="mt-1 w-4 h-4 text-emerald-600 focus:ring-emerald-500" required>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between">
                                                <span class="font-bold text-gray-800">{{ $m->nama_metode }}</span>
                                                @if ($m->jenis_metode === 'transfer_bank')
                                                    <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full">Transfer Bank</span>
                                                @elseif($m->jenis_metode === 'ewallet')
                                                    <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded-full">E-Wallet</span>
                                                @else
                                                    <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">Cash</span>
                                                @endif
                                            </div>

                                            <div class="mt-3 text-sm text-gray-600">
                                                @if ($m->jenis_metode === 'transfer_bank')
                                                    <div class="bg-blue-50 rounded-lg p-3 border border-blue-100">
                                                        <div class="grid grid-cols-2 gap-2">
                                                            <p><span class="text-gray-500">Bank:</span> <span class="font-semibold">{{ $m->nama_bank }}</span></p>
                                                            <p><span class="text-gray-500">No Rekening:</span> <span class="font-semibold font-mono">{{ $m->nomor_tujuan }}</span></p>
                                                            <p class="col-span-2"><span class="text-gray-500">Atas Nama:</span> <span class="font-semibold">{{ $m->nama_pemilik }}</span></p>
                                                        </div>
                                                    </div>
                                                @elseif($m->jenis_metode === 'ewallet')
                                                    <div class="bg-purple-50 rounded-lg p-3 border border-purple-100">
                                                        <p><span class="text-gray-500">Akun:</span> <span class="font-semibold">{{ $m->nomor_tujuan }}</span></p>
                                                        <p><span class="text-gray-500">Atas Nama:</span> <span class="font-semibold">{{ $m->nama_pemilik }}</span></p>
                                                    </div>
                                                @elseif($m->jenis_metode === 'cash')
                                                    <div class="bg-green-50 rounded-lg p-3 border border-green-100 text-green-700 font-semibold">
                                                        <div class="flex items-center gap-2">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                            </svg>
                                                            Pembayaran dilakukan langsung di toko.
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            @empty
                                <div class="bg-yellow-50 rounded-xl p-4 text-yellow-700 border border-yellow-200">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span>Metode pembayaran belum tersedia atau belum aktif. Hubungi admin untuk menambahkan metode pembayaran.</span>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Jumlah Bayar --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Bayar</label>
                        <div class="relative">
                            <span class="absolute left-4 top-2.5 text-gray-400">Rp</span>
                            <input type="number" 
                                   id="jumlah_bayar" 
                                   name="jumlah_bayar"
                                   value="{{ old('jumlah_bayar', $totalSemua) }}"
                                   class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 pl-10 pr-4"
                                   onkeyup="hitungKembalian()" 
                                   onchange="hitungKembalian()"
                                   placeholder="Masukkan jumlah pembayaran">
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Masukkan nominal pembayaran yang diterima</p>
                    </div>

                    {{-- Total & Kembalian --}}
                    <div class="grid md:grid-cols-2 gap-4 mb-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Total Pembayaran</label>
                            <div class="relative">
                                <span class="absolute left-4 top-2.5 text-gray-400">Rp</span>
                                <input type="text" 
                                       id="total_harga" 
                                       value="{{ $totalSemua }}" 
                                       readonly
                                       class="w-full rounded-xl border-gray-200 bg-gray-50 py-2.5 pl-10 pr-4 text-gray-700 font-semibold">
                            </div>
                            <p class="text-xs text-gray-400 mt-1">Total yang harus dibayar</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kembalian</label>
                            <div class="relative">
                                <span class="absolute left-4 top-2.5 text-gray-400">Rp</span>
                                <input type="text" 
                                       id="kembalian" 
                                       readonly
                                       class="w-full rounded-xl border-gray-200 bg-green-50 py-2.5 pl-10 pr-4 font-bold text-green-700">
                            </div>
                            <p class="text-xs text-gray-400 mt-1">Kembalian untuk pelanggan</p>
                        </div>
                    </div>

                    {{-- Upload Bukti (hanya untuk online) --}}
                    @if ($pesanan->jenis_pesanan === 'online')
                        <div class="mb-5">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bukti Pembayaran</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-200 border-dashed rounded-xl hover:border-emerald-400 transition-all duration-300 bg-gray-50/50">
                                <div class="space-y-2 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex text-sm text-gray-600">
                                        <label for="bukti_pembayaran" class="relative cursor-pointer bg-white rounded-md font-medium text-emerald-600 hover:text-emerald-500 focus-within:outline-none transition-colors">
                                            <span>Upload bukti transfer</span>
                                            <input id="bukti_pembayaran" name="bukti_pembayaran" type="file" class="sr-only" accept="image/*" onchange="previewImage(this)">
                                        </label>
                                        <p class="pl-1">atau drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                                </div>
                            </div>
                            <div id="preview_container" class="mt-3 hidden">
                                <div class="relative inline-block">
                                    <img id="preview_image" class="h-28 w-28 object-cover rounded-xl border-2 border-emerald-200 shadow-md">
                                    <button type="button" onclick="removeImage()" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600 transition-all duration-200 hover:scale-110">×</button>
                                </div>
                            </div>
                            <p class="text-xs text-gray-400 mt-2">Upload bukti transfer atau screenshot pembayaran untuk verifikasi admin.</p>
                        </div>
                    @endif

                    {{-- Tombol Aksi --}}
                    <div class="flex flex-wrap gap-3 mt-6 pt-4 border-t border-gray-100">
                        <button type="submit"
                            class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white px-6 py-2.5 rounded-xl font-semibold transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 flex items-center gap-2"
                            {{ $metode->isEmpty() ? 'disabled' : '' }}>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Simpan Pembayaran
                        </button>

                        <a href="{{ route('admin.pesanan.index') }}"
                            class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl font-medium transition-all duration-200 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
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
        function hitungKembalian() {
            let bayar = parseInt(document.getElementById('jumlah_bayar').value) || 0;
            let total = parseInt(document.getElementById('total_harga').value) || 0;
            let kembali = bayar - total;
            let el = document.getElementById('kembalian');

            if (kembali < 0) {
                el.value = 'Kurang Rp ' + Math.abs(kembali).toLocaleString('id-ID');
                el.classList.remove('bg-green-50', 'text-green-700');
                el.classList.add('bg-red-50', 'text-red-700');
            } else {
                el.value = 'Rp ' + kembali.toLocaleString('id-ID');
                el.classList.remove('bg-red-50', 'text-red-700');
                el.classList.add('bg-green-50', 'text-green-700');
            }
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
            const fileInput = document.getElementById('bukti_pembayaran');
            const previewContainer = document.getElementById('preview_container');
            const previewImage = document.getElementById('preview_image');
            fileInput.value = '';
            previewImage.src = '';
            previewContainer.classList.add('hidden');
        }

        hitungKembalian();
    </script>
</x-app-layout>