<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-emerald-600 font-medium">Moysbouquet</p>
            <h2 class="text-2xl font-bold text-gray-900">Hasil Cek Pesanan</h2>
            <p class="text-sm text-gray-500 mt-1">Detail informasi pesanan Anda</p>
        </div>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto px-4 sm:px-6">
        
        @if($pesanan)
            {{-- Status Card --}}
            <div class="bg-gradient-to-r from-emerald-600 to-teal-600 rounded-2xl shadow-lg p-6 text-white mb-6">
                <div class="flex flex-wrap justify-between items-center">
                    <div>
                        <p class="text-emerald-100 text-sm">Kode Pesanan</p>
                        <p class="text-2xl font-bold">{{ $pesanan->kode_pesanan }}</p>
                    </div>
                    <div class="flex gap-3">
                        <div class="bg-white/20 rounded-xl px-4 py-2 text-center">
                            <p class="text-xs text-emerald-100">Status Pesanan</p>
                            <p class="font-semibold">{{ ucwords(str_replace('_', ' ', $pesanan->status_pesanan)) }}</p>
                        </div>
                        <div class="bg-white/20 rounded-xl px-4 py-2 text-center">
                            <p class="text-xs text-emerald-100">Status Pembayaran</p>
                            <p class="font-semibold">{{ ucwords(str_replace('_', ' ', $pesanan->status_pembayaran)) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Informasi Pesanan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Informasi Pesanan
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Tanggal Pesan</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ \Carbon\Carbon::parse($pesanan->tanggal_pesan)->translatedFormat('d F Y H:i') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Jenis Layanan</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ ucwords(str_replace('_', ' ', $pesanan->jenis_layanan)) }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Jenis Pesanan</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                @if($pesanan->jenis_pesanan === 'online')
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
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Total Pembayaran</p>
                            <p class="text-2xl font-bold text-emerald-600 mt-1">
                                Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Data Pelanggan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Data Pelanggan
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Nama</p>
                            <p class="font-semibold text-gray-800 mt-1">{{ $pesanan->pelanggan->nama_pelanggan ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">No HP</p>
                            <p class="font-semibold text-gray-800 mt-1">{{ $pesanan->pelanggan->no_hp ?? '-' }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Alamat</p>
                            <p class="font-semibold text-gray-800 mt-1">{{ $pesanan->alamat_pengiriman ?? $pesanan->pelanggan->alamat ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Detail Custom (Jika Custom) --}}
            @if($pesanan->jenis_layanan === 'custom_uang' && $pesanan->detailCustom)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <div class="px-6 py-4 bg-gradient-to-r from-amber-50 to-white border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Detail Custom Buket Uang
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500">Nominal Uang</p>
                            <p class="font-semibold">Rp {{ number_format($pesanan->detailCustom->nominal_uang ?? 0, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Jumlah Lembar</p>
                            <p class="font-semibold">{{ $pesanan->detailCustom->jumlah_lembar_uang ?? 0 }} lembar</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Warna Tema</p>
                            <p class="font-semibold">{{ $pesanan->detailCustom->warna_tema ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Warna Wrapping</p>
                            <p class="font-semibold">{{ $pesanan->detailCustom->warna_wrapping ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Ukuran Buket</p>
                            <p class="font-semibold">{{ $pesanan->detailCustom->ukuran_buket ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Biaya Jasa</p>
                            <p class="font-semibold">Rp {{ number_format($pesanan->detailCustom->estimasi_harga ?? 0, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @if($pesanan->detailCustom->catatan_custom)
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <p class="text-xs text-gray-500">Catatan Custom</p>
                        <p class="text-sm text-gray-700 mt-1">{{ $pesanan->detailCustom->catatan_custom }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Tombol Aksi --}}
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('cek-pesanan.index') }}"
                   class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Cek Pesanan Lain
                </a>

                @if($pesanan->status_pembayaran === 'belum_bayar' && $pesanan->total_harga > 0)
                    <a href="{{ route('customer.pembayaran.create', $pesanan->kode_pesanan) }}"
                       class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white px-6 py-2.5 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        Bayar Sekarang
                    </a>
                @endif

                @if($pesanan->status_pembayaran === 'lunas')
                    <div class="inline-flex items-center gap-2 bg-green-100 text-green-700 px-6 py-2.5 rounded-xl">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Pembayaran Lunas
                    </div>
                @endif
            </div>

        @else
            {{-- Pesanan Tidak Ditemukan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center gap-3">
                        <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center">
                            <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800">Pesanan Tidak Ditemukan</h3>
                        <p class="text-gray-500">Pastikan kode pesanan yang Anda masukkan benar.</p>
                        <a href="{{ route('cek-pesanan.index') }}"
                           class="mt-4 inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-xl transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Cek Pesanan Lagi
                        </a>
                    </div>
                </div>
            </div>
        @endif

    </div>
</x-app-layout>