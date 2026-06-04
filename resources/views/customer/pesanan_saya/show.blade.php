<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-emerald-600 font-medium">Moysbouquet</p>
            <h2 class="text-2xl font-bold text-gray-900">Detail Pesanan</h2>
            <p class="text-sm text-gray-500 mt-1">Informasi lengkap pesanan Anda</p>
        </div>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto px-4 sm:px-6 space-y-6">

        @php
            // Hitung total dengan cara yang sama seperti di admin
            if ($pesanan->jenis_layanan === 'custom_uang') {
                $totalUang = ($pesanan->detailCustom->nominal_uang ?? 0) * ($pesanan->detailCustom->jumlah_lembar_uang ?? 0);
                $totalItemCustom = $pesanan->detailItemCustom->sum('subtotal_item');
                $biayaJasa = $pesanan->detailCustom->estimasi_harga ?? 0;
                $ongkir = $pesanan->ongkir ?? 0;
                $totalSemua = $totalUang + $totalItemCustom + $biayaJasa + $ongkir;
            } else {
                $totalSemua = $pesanan->total_harga;
            }
        @endphp

        {{-- STATUS CARD --}}
        <div class="bg-gradient-to-r from-gray-900 to-gray-700 rounded-2xl shadow-lg p-6 text-white">
            <div class="flex flex-wrap justify-between items-center">
                <div>
                    <p class="text-gray-300 text-sm">Kode Pesanan</p>
                    <p class="text-2xl font-bold">{{ $pesanan->kode_pesanan }}</p>
                </div>
                <div class="flex gap-4">
                    <div class="bg-white/10 rounded-xl px-4 py-2 text-center">
                        <p class="text-xs text-gray-300">Status Pesanan</p>
                        <p class="font-semibold">{{ ucwords(str_replace('_', ' ', $pesanan->status_pesanan)) }}</p>
                    </div>
                    <div class="bg-white/10 rounded-xl px-4 py-2 text-center">
                        <p class="text-xs text-gray-300">Status Pembayaran</p>
                        <p class="font-semibold">{{ ucwords(str_replace('_', ' ', $pesanan->status_pembayaran)) }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- INFORMASI PESANAN --}}
        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="border-b border-stone-200 bg-stone-50 px-6 py-4">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Informasi Pesanan
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 w-32">Tanggal Pesan</span>
                        <span class="text-gray-900 font-medium">{{ \Carbon\Carbon::parse($pesanan->tanggal_pesan)->translatedFormat('d F Y H:i') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 w-32">Jenis Pesanan</span>
                        <span class="inline-flex items-center gap-1">
                            @if($pesanan->jenis_pesanan === 'online')
                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.66 0 3-4 3-9s-1.34-9-3-9m0 18c-1.66 0-3-4-3-9s1.34-9 3-9"></path>
                                </svg>
                            @else
                                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            @endif
                            {{ ucfirst($pesanan->jenis_pesanan) }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 w-32">Jenis Layanan</span>
                        <span class="text-gray-900 font-medium">{{ ucwords(str_replace('_', ' ', $pesanan->jenis_layanan)) }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 w-32">Total Pesanan</span>
                        <span class="text-xl font-bold text-emerald-600">Rp {{ number_format($totalSemua, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- DATA PENERIMA --}}
        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="border-b border-stone-200 bg-stone-50 px-6 py-4">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Data Penerima
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 w-32">Nama</span>
                        <span class="text-gray-900 font-medium">{{ $pesanan->pelanggan->nama_pelanggan ?? '-' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 w-32">No HP</span>
                        <span class="text-gray-900">{{ $pesanan->pelanggan->no_hp ?? '-' }}</span>
                    </div>
                    <div class="flex items-start gap-2 md:col-span-2">
                        <span class="text-gray-500 w-32">Alamat Pengiriman</span>
                        <span class="text-gray-900 flex-1">{{ $pesanan->alamat_pengiriman ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- DETAIL PRODUK BIASA --}}
        @if($pesanan->jenis_layanan === 'produk_biasa')
            <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                <div class="border-b border-stone-200 bg-stone-50 px-6 py-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        Produk Dipesan
                    </h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        @forelse($pesanan->detailPesanan as $detail)
                            <div class="flex justify-between items-center border-b border-stone-200 pb-3">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $detail->nama_produk }}</p>
                                    <p class="text-sm text-gray-500">
                                        {{ $detail->jumlah }} x Rp {{ number_format($detail->harga, 0, ',', '.') }}
                                    </p>
                                </div>
                                <p class="font-semibold text-gray-800">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </p>
                            </div>
                        @empty
                            <p class="text-gray-500 text-center py-4">Tidak ada detail produk.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif

        {{-- DETAIL CUSTOM UANG --}}
        @if($pesanan->jenis_layanan === 'custom_uang')
            <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                <div class="border-b border-stone-200 bg-gradient-to-r from-pink-50 to-stone-50 px-6 py-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Detail Custom Buket Uang
                    </h3>
                </div>
                <div class="p-6">
                    @if($pesanan->detailCustom)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <p class="text-sm text-gray-500">Jenis Custom</p>
                                <p class="font-semibold text-gray-900">{{ ucfirst($pesanan->detailCustom->jenis_custom) }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Nominal Uang</p>
                                <p class="font-semibold text-gray-900">Rp {{ number_format($pesanan->detailCustom->nominal_uang ?? 0, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Jumlah Lembar</p>
                                <p class="font-semibold text-gray-900">{{ $pesanan->detailCustom->jumlah_lembar_uang ?? 0 }} lembar</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Ukuran Buket</p>
                                <p class="font-semibold text-gray-900">{{ $pesanan->detailCustom->ukuran_buket ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Warna Tema</p>
                                <p class="font-semibold text-gray-900">{{ $pesanan->detailCustom->warna_tema ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Warna Wrapping</p>
                                <p class="font-semibold text-gray-900">{{ $pesanan->detailCustom->warna_wrapping ?? '-' }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <p class="text-sm text-gray-500">Catatan Custom</p>
                                <p class="font-semibold text-gray-900">{{ $pesanan->detailCustom->catatan_custom ?? '-' }}</p>
                            </div>
                            @if($pesanan->detailCustom->teks_kartu_ucapan)
                            <div class="md:col-span-2">
                                <p class="text-sm text-gray-500">Kartu Ucapan</p>
                                <p class="italic text-gray-700">"{{ $pesanan->detailCustom->teks_kartu_ucapan }}"</p>
                            </div>
                            @endif
                        </div>

                        <h4 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            Item Tambahan
                        </h4>

                        <div class="space-y-3">
                            @forelse($pesanan->detailItemCustom as $item)
                                <div class="flex justify-between items-center border-b border-stone-200 pb-3">
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $item->itemStok->nama_item ?? '-' }}</p>
                                        <p class="text-sm text-gray-500">
                                            {{ $item->jumlah_pakai }} x Rp {{ number_format($item->harga_item ?? 0, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <p class="font-semibold text-gray-800">
                                        Rp {{ number_format($item->subtotal_item ?? 0, 0, ',', '.') }}
                                    </p>
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-4">Tidak ada item tambahan.</p>
                            @endforelse
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">Belum ada detail custom.</p>
                    @endif
                </div>
            </div>
        @endif

        {{-- RINGKASAN PEMBAYARAN --}}
        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="border-b border-stone-200 bg-stone-50 px-6 py-4">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Ringkasan Pembayaran
                </h3>
            </div>
            <div class="p-6">
                @if($pesanan->jenis_layanan === 'custom_uang')
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Uang</span>
                            <span class="font-medium">Rp {{ number_format($totalUang ?? 0, 0, ',', '.') }}</span>
                        </div>
                        @if(($totalItemCustom ?? 0) > 0)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Item Tambahan</span>
                            <span class="font-medium">Rp {{ number_format($totalItemCustom ?? 0, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-gray-600">Biaya Jasa</span>
                            <span class="font-medium">Rp {{ number_format($biayaJasa ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Ongkos Kirim</span>
                            <span class="font-medium">Rp {{ number_format($ongkir ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-stone-200 pt-3 mt-2">
                            <div class="flex justify-between text-lg font-bold">
                                <span class="text-gray-900">TOTAL</span>
                                <span class="text-emerald-600">Rp {{ number_format($totalSemua, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal Produk</span>
                            <span class="font-medium">Rp {{ number_format($pesanan->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Ongkos Kirim</span>
                            <span class="font-medium">Rp {{ number_format($pesanan->ongkir ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-stone-200 pt-3 mt-2">
                            <div class="flex justify-between text-lg font-bold">
                                <span class="text-gray-900">TOTAL</span>
                                <span class="text-emerald-600">Rp {{ number_format($totalSemua, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- DATA PEMBAYARAN (Jika sudah bayar) --}}
        @if($pesanan->pembayaran)
        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="border-b border-stone-200 bg-stone-50 px-6 py-4">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                    Data Pembayaran
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 w-32">Metode</span>
                        <span class="text-gray-900 font-medium">{{ $pesanan->pembayaran->metodePembayaran->nama_metode ?? '-' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 w-32">Tanggal Bayar</span>
                        <span class="text-gray-900">{{ $pesanan->pembayaran->tanggal_bayar ? \Carbon\Carbon::parse($pesanan->pembayaran->tanggal_bayar)->translatedFormat('d F Y H:i') : '-' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 w-32">Jumlah Bayar</span>
                        <span class="text-gray-900 font-medium">Rp {{ number_format($pesanan->pembayaran->jumlah_bayar, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 w-32">Status Verifikasi</span>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                            @if($pesanan->pembayaran->status_verifikasi === 'valid') bg-green-100 text-green-700
                            @elseif($pesanan->pembayaran->status_verifikasi === 'ditolak') bg-red-100 text-red-700
                            @else bg-yellow-100 text-yellow-700 @endif">
                            {{ ucwords(str_replace('_', ' ', $pesanan->pembayaran->status_verifikasi ?? '-')) }}
                        </span>
                    </div>
                </div>
                @if($pesanan->pembayaran->bukti_pembayaran)
                <div class="mt-4">
                    <p class="text-gray-500 text-xs mb-2">Bukti Pembayaran</p>
                    <img src="{{ asset('storage/' . $pesanan->pembayaran->bukti_pembayaran) }}"
                         class="w-32 rounded-xl border border-stone-200 cursor-pointer hover:shadow-md transition"
                         onclick="openModal('{{ asset('storage/' . $pesanan->pembayaran->bukti_pembayaran) }}')"
                         alt="Bukti Pembayaran">
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- BUTTON AKSI --}}
        <div class="flex flex-wrap gap-3 justify-between">
            <a href="{{ route('pesanan-saya.index') }}"
               class="inline-flex items-center gap-2 bg-stone-200 hover:bg-stone-300 text-gray-800 px-6 py-2.5 rounded-xl transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali
            </a>

            {{-- Tombol Bayar (hanya jika harga sudah final dan belum bayar) --}}
            @if($pesanan->status_pembayaran === 'belum_bayar' && $totalSemua > 0)
                <a href="{{ route('customer.pembayaran.create', $pesanan->kode_pesanan) }}"
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white px-6 py-2.5 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    Bayar Sekarang
                </a>
            @endif
        </div>

    </div>
</x-app-layout>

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