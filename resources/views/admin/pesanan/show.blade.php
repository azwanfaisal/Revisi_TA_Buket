<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-gray-500">Moysbouquet</p>
            <h2 class="text-2xl font-bold text-gray-900">Detail Pesanan</h2>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto px-6 space-y-6">

        @if (session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-xl shadow-sm">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl shadow-sm">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- STATUS CARD with Gradient --}}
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

        {{-- FORM UBAH STATUS PESANAN --}}
        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-white border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                        </path>
                    </svg>
                    Ubah Status Pesanan
                </h3>
                <p class="text-sm text-gray-500 mt-1">Perbarui status pesanan untuk proses selanjutnya</p>
            </div>
            <div class="p-6">
                <form method="POST" action="{{ route('admin.pesanan.update-status', $pesanan->id) }}"
                    class="flex flex-col sm:flex-row gap-4 items-end">
                    @csrf
                    @method('PUT')

                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status Pesanan</label>
                        <select name="status_pesanan"
                            class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 transition-all duration-200 py-2.5 px-4">
                            <option value="menunggu_pembayaran"
                                {{ $pesanan->status_pesanan == 'menunggu_pembayaran' ? 'selected' : '' }}>⏳ Menunggu
                                Pembayaran</option>
                            <option value="menunggu_verifikasi"
                                {{ $pesanan->status_pesanan == 'menunggu_verifikasi' ? 'selected' : '' }}>🔄 Menunggu
                                Verifikasi</option>
                            <option value="diproses" {{ $pesanan->status_pesanan == 'diproses' ? 'selected' : '' }}>⚙️
                                Diproses</option>
                            <option value="siap_diambil"
                                {{ $pesanan->status_pesanan == 'siap_diambil' ? 'selected' : '' }}>📦 Siap Diambil
                            </option>
                            <option value="siap_dikirim"
                                {{ $pesanan->status_pesanan == 'siap_dikirim' ? 'selected' : '' }}>🚚 Siap Dikirim
                            </option>
                            <option value="dikirim" {{ $pesanan->status_pesanan == 'dikirim' ? 'selected' : '' }}>📮
                                Dikirim</option>
                            <option value="selesai" {{ $pesanan->status_pesanan == 'selesai' ? 'selected' : '' }}>✅
                                Selesai</option>
                            <option value="dibatalkan"
                                {{ $pesanan->status_pesanan == 'dibatalkan' ? 'selected' : '' }}>❌ Dibatalkan</option>
                        </select>
                    </div>

                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        Update Status
                    </button>
                </form>
            </div>
        </div>

        {{-- INFORMASI PESANAN --}}
        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="border-b border-stone-200 bg-stone-50 px-6 py-4">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    Informasi Pesanan
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 w-32">Tanggal Pesan</span>
                        <span
                            class="text-gray-900 font-medium">{{ \Carbon\Carbon::parse($pesanan->tanggal_pesan)->translatedFormat('d F Y H:i') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 w-32">Jenis Pesanan</span>
                        <span class="inline-flex items-center gap-1">
                            @if ($pesanan->jenis_pesanan === 'online')
                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.66 0 3-4 3-9s-1.34-9-3-9m0 18c-1.66 0-3-4-3-9s1.34-9 3-9">
                                    </path>
                                </svg>
                            @else
                                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            @endif
                            {{ ucfirst($pesanan->jenis_pesanan) }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 w-32">Jenis Layanan</span>
                        <span
                            class="text-gray-900 font-medium">{{ ucwords(str_replace('_', ' ', $pesanan->jenis_layanan)) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- DATA PELANGGAN --}}
        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="border-b border-stone-200 bg-stone-50 px-6 py-4">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Data Pelanggan
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 w-24">Nama</span>
                        <span
                            class="text-gray-900 font-medium">{{ $pesanan->pelanggan->nama_pelanggan ?? '-' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 w-24">No HP</span>
                        <span class="text-gray-900">{{ $pesanan->pelanggan->no_hp ?? '-' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 w-24">Email</span>
                        <span class="text-gray-900">{{ $pesanan->pelanggan->email ?? '-' }}</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="text-gray-500 w-24">Alamat</span>
                        <span class="text-gray-900 flex-1">{{ $pesanan->pelanggan->alamat ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- DETAIL PRODUK BIASA --}}
        @if ($pesanan->jenis_layanan === 'produk_biasa')
            <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                <div class="border-b border-stone-200 bg-stone-50 px-6 py-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        Detail Produk
                    </h3>
                </div>
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-stone-50 text-gray-600">
                                <tr>
                                    <th class="px-4 py-3 text-left rounded-l-lg">No</th>
                                    <th class="px-4 py-3 text-left">Produk</th>
                                    <th class="px-4 py-3 text-right">Harga</th>
                                    <th class="px-4 py-3 text-center">Jumlah</th>
                                    <th class="px-4 py-3 text-right rounded-r-lg">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                @forelse($pesanan->detailPesanan as $detail)
                                    <tr class="hover:bg-stone-50 transition">
                                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 font-semibold text-gray-900">{{ $detail->nama_produk }}
                                        </td>
                                        <td class="px-4 py-3 text-right">Rp
                                            {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <span
                                                class="inline-flex items-center justify-center bg-stone-100 px-3 py-1 rounded-full text-sm">
                                                {{ $detail->jumlah }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-medium">Rp
                                            {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                            Belum ada detail produk.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        {{-- DETAIL CUSTOM UANG --}}
        @if ($pesanan->jenis_layanan === 'custom_uang')
            <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                <div class="border-b border-stone-200 bg-gradient-to-r from-pink-50 to-stone-50 px-6 py-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                        Detail Custom Buket Uang
                    </h3>
                </div>
                <div class="p-6">
                    @if ($pesanan->detailCustom)
                        @php
                            $totalUang =
                                ($pesanan->detailCustom->nominal_uang ?? 0) *
                                ($pesanan->detailCustom->jumlah_lembar_uang ?? 0);
                        @endphp

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div class="bg-pink-50 rounded-xl p-4">
                                    <p class="text-xs text-pink-600 uppercase tracking-wide">Total Uang</p>
                                    <p class="text-2xl font-bold text-gray-900">Rp
                                        {{ number_format($totalUang, 0, ',', '.') }}</p>
                                </div>

                                <div class="grid grid-cols-2 gap-3 text-sm">
                                    <div>
                                        <p class="text-gray-500 text-xs">Nominal Uang</p>
                                        <p class="font-medium text-gray-900">Rp
                                            {{ number_format($pesanan->detailCustom->nominal_uang ?? 0, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 text-xs">Jumlah Lembar</p>
                                        <p class="font-medium text-gray-900">
                                            {{ $pesanan->detailCustom->jumlah_lembar_uang ?? '-' }} lembar</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 text-xs">Warna Tema</p>
                                        <p class="font-medium text-gray-900">
                                            {{ ucfirst($pesanan->detailCustom->warna_tema ?? '-') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 text-xs">Warna Wrapping</p>
                                        <p class="font-medium text-gray-900">
                                            {{ ucfirst($pesanan->detailCustom->warna_wrapping ?? '-') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 text-xs">Ukuran Buket</p>
                                        <p class="font-medium text-gray-900">
                                            {{ $pesanan->detailCustom->ukuran_buket ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 text-xs">Biaya Jasa</p>
                                        <p class="font-medium text-gray-900">Rp
                                            {{ number_format($pesanan->detailCustom->estimasi_harga ?? 0, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>

                                @if ($pesanan->detailCustom->aksesoris_tambahan)
                                    <div>
                                        <p class="text-gray-500 text-xs">Aksesoris Tambahan</p>
                                        <p class="text-gray-900 text-sm">
                                            {{ $pesanan->detailCustom->aksesoris_tambahan }}</p>
                                    </div>
                                @endif
                            </div>



                            {{-- GAMBAR REFERENSI --}}
                            <div class="space-y-4">
                                @php
                                    $fotoReferensi = $pesanan->detailCustom->foto_referensi ?? null;
                                    $imageUrl = null;

                                    if ($fotoReferensi) {
                                        if (Storage::disk('public')->exists($fotoReferensi)) {
                                            $imageUrl = Storage::url($fotoReferensi);
                                        } elseif (
                                            Storage::disk('public')->exists(
                                                'referensi-bentuk/' . basename($fotoReferensi),
                                            )
                                        ) {
                                            $imageUrl = Storage::url('referensi-bentuk/' . basename($fotoReferensi));
                                        } else {
                                            $imageUrl = asset('storage/' . $fotoReferensi);
                                        }
                                    }
                                @endphp

                                @if ($imageUrl && $fotoReferensi)
                                    <div class="bg-stone-50 rounded-xl p-4">
                                        <p class="text-xs text-gray-500 uppercase tracking-wide mb-3">Referensi Bentuk
                                        </p>
                                        <div class="relative group">
                                            <img src="{{ $imageUrl }}"
                                                class="w-full max-w-md rounded-xl shadow-md border border-stone-200 cursor-pointer hover:shadow-lg transition-all duration-200"
                                                onclick="openModal('{{ $imageUrl }}')" alt="Referensi Bentuk"
                                                onerror="this.onerror=null; this.src='{{ asset('images/no-image.png') }}'">
                                            <div
                                                class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity rounded-xl flex items-center justify-center">
                                                <span class="text-white text-sm">Klik untuk perbesar</span>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-stone-50 rounded-xl p-4 text-center">
                                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                        <p class="text-gray-500 text-sm">Tidak ada gambar referensi</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if ($pesanan->detailCustom->teks_kartu_ucapan || $pesanan->detailCustom->catatan_custom)
                            <div class="mt-6 pt-6 border-t border-stone-200 space-y-3">
                                @if ($pesanan->detailCustom->teks_kartu_ucapan)
                                    <div class="bg-yellow-50 rounded-xl p-4">
                                        <p
                                            class="text-xs text-yellow-600 uppercase tracking-wide flex items-center gap-1 mb-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                            Kartu Ucapan
                                        </p>
                                        <p class="text-gray-700 italic">
                                            "{{ $pesanan->detailCustom->teks_kartu_ucapan }}"</p>
                                    </div>
                                @endif

                                @if ($pesanan->detailCustom->catatan_custom)
                                    <div class="bg-blue-50 rounded-xl p-4">
                                        <p class="text-xs text-blue-600 uppercase tracking-wide mb-2">Catatan Custom
                                        </p>
                                        <p class="text-gray-700">{{ $pesanan->detailCustom->catatan_custom }}</p>
                                    </div>
                                @endif
                            </div>
                        @endif
                    @else
                        <p class="text-gray-500 text-center py-8">Belum ada detail custom.</p>
                    @endif
                </div>
            </div>

            {{-- ITEM CUSTOM --}}
            <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                <div class="border-b border-stone-200 bg-stone-50 px-6 py-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                            </path>
                        </svg>
                        Item Custom yang Digunakan
                    </h3>
                </div>
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-stone-50 text-gray-600">
                                <tr>
                                    <th class="px-4 py-3 text-left rounded-l-lg">No</th>
                                    <th class="px-4 py-3 text-left">Item</th>
                                    <th class="px-4 py-3 text-center">Jumlah Pakai</th>
                                    <th class="px-4 py-3 text-right">Harga Item</th>
                                    <th class="px-4 py-3 text-right rounded-r-lg">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                @forelse($pesanan->detailItemCustom as $detail)
                                    <tr class="hover:bg-stone-50 transition">
                                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 font-semibold text-gray-900">
                                            {{ $detail->itemStok->nama_item ?? '-' }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <span
                                                class="inline-flex items-center justify-center bg-stone-100 px-3 py-1 rounded-full text-sm">
                                                {{ $detail->jumlah_pakai }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right">Rp
                                            {{ number_format($detail->harga_item ?? 0, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-right font-medium">Rp
                                            {{ number_format($detail->subtotal_item ?? 0, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                            Belum ada item custom.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- RINGKASAN HARGA --}}
            @php
                $totalUang =
                    ($pesanan->detailCustom->nominal_uang ?? 0) * ($pesanan->detailCustom->jumlah_lembar_uang ?? 0);
                $totalItemCustom = $pesanan->detailItemCustom->sum('subtotal_item');
                $biayaJasa = $pesanan->detailCustom->estimasi_harga ?? 0;
                $ongkir = $pesanan->ongkir ?? 0;
                $totalSemua = $totalUang + $totalItemCustom + $biayaJasa + $ongkir;
            @endphp

            <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                <div class="border-b border-stone-200 bg-stone-50 px-6 py-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                        Ringkasan Harga
                    </h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3 max-w-md">
                        <div class="flex justify-between py-2">
                            <span class="text-gray-600">Total Uang</span>
                            <span class="font-medium">Rp {{ number_format($totalUang, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between py-2">
                            <span class="text-gray-600">Item Tambahan</span>
                            <span class="font-medium">Rp {{ number_format($totalItemCustom, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-t border-dashed border-gray-200 pt-2">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-semibold">Rp
                                {{ number_format($totalUang + $totalItemCustom, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between py-2">
                            <span class="text-gray-600">Biaya Jasa</span>
                            <span class="font-medium">Rp {{ number_format($biayaJasa, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between py-2">
                            <span class="text-gray-600">Ongkos Kirim</span>
                            <span class="font-medium">Rp {{ number_format($ongkir, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t-2 border-gray-200 pt-3 mt-2">
                            <div class="flex justify-between text-lg font-bold">
                                <span class="text-gray-900">TOTAL PESANAN</span>
                                <span class="text-emerald-700 text-xl">Rp
                                    {{ number_format($totalSemua, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- FORM SET HARGA CUSTOM - HANYA UNTUK PESANAN ONLINE --}}
        @if ($pesanan->jenis_pesanan === 'online')
            <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                <div class="border-b border-stone-200 bg-gradient-to-r from-blue-50 to-stone-50 px-6 py-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                        Atur Harga Custom
                    </h3>
                </div>
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.pesanan.set-harga', $pesanan->id) }}"
                        class="space-y-4 max-w-md">
                        @csrf
                        @method('PUT')

                        @if ($pesanan->jenis_layanan === 'custom_uang')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Biaya Jasa (Rp)</label>
                                <input type="number" name="biaya_jasa"
                                    value="{{ old('biaya_jasa', $pesanan->detailCustom->estimasi_harga ?? 0) }}"
                                    class="w-full rounded-xl border-stone-300 focus:border-gray-500 focus:ring-gray-500"
                                    required>
                                <p class="text-xs text-gray-400 mt-1">Biaya pembuatan / jasa custom</p>
                            </div>
                        @endif

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ongkos Kirim (Rp)</label>
                            <input type="number" name="ongkir" value="{{ old('ongkir', $pesanan->ongkir ?? 0) }}"
                                class="w-full rounded-xl border-stone-300 focus:border-gray-500 focus:ring-gray-500"
                                required>
                            <p class="text-xs text-gray-400 mt-1">Biaya pengiriman ke alamat pelanggan</p>
                        </div>

                        @if ($pesanan->jenis_layanan === 'custom_uang')
                            <div class="bg-yellow-50 rounded-xl p-3 text-sm text-yellow-700">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>Ringkasan: Total Uang (Rp {{ number_format($totalUang ?? 0, 0, ',', '.') }})
                                        + Item Tambahan (Rp {{ number_format($totalItemCustom ?? 0, 0, ',', '.') }}) =
                                        Subtotal Rp
                                        {{ number_format(($totalUang ?? 0) + ($totalItemCustom ?? 0), 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endif

                        <div class="bg-green-50 rounded-xl p-3 text-sm text-green-700">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>Setelah harga disimpan, total pesanan akan diperbarui secara otomatis.</span>
                            </div>
                        </div>

                        <button type="submit"
                            class="bg-gray-900 hover:bg-gray-700 text-white px-6 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            Simpan Harga & Update Total
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="bg-gray-50 rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                <div class="border-b border-stone-200 bg-stone-100 px-6 py-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Informasi Harga
                    </h3>
                </div>
                <div class="p-6">
                    <div class="bg-green-50 rounded-xl p-4 text-green-700">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Pesanan offline sudah memiliki harga final yang disepakati. Total: <strong>Rp
                                    {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong></span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- DATA PEMBAYARAN --}}
        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="border-b border-stone-200 bg-stone-50 px-6 py-4">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                        </path>
                    </svg>
                    Data Pembayaran
                </h3>
            </div>
            <div class="p-6">
                @if ($pesanan->pembayaran)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div class="flex items-center gap-2">
                            <span class="text-gray-500 w-32">Metode</span>
                            <span
                                class="text-gray-900 font-medium">{{ $pesanan->pembayaran->metodePembayaran->nama_metode ?? '-' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-gray-500 w-32">Tanggal Bayar</span>
                            <span
                                class="text-gray-900">{{ $pesanan->pembayaran->tanggal_bayar ? \Carbon\Carbon::parse($pesanan->pembayaran->tanggal_bayar)->translatedFormat('d F Y H:i') : '-' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-gray-500 w-32">Jumlah Bayar</span>
                            <span class="text-gray-900 font-medium">Rp
                                {{ number_format($pesanan->pembayaran->jumlah_bayar, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="flex items-center gap-2">
                            <span class="text-gray-500 w-32">Status Verifikasi</span>
                            <div class="flex items-center gap-2">
                                @php
                                    $statusColors = [
                                        'menunggu_verifikasi' => 'bg-yellow-100 text-yellow-700',
                                        'valid' => 'bg-green-100 text-green-700',
                                        'ditolak' => 'bg-red-100 text-red-700',
                                    ];
                                    $statusText = [
                                        'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                        'valid' => 'Valid',
                                        'ditolak' => 'Ditolak',
                                    ];
                                    $currentStatus = $pesanan->pembayaran->status_verifikasi ?? 'menunggu_verifikasi';
                                    $colorClass = $statusColors[$currentStatus] ?? 'bg-yellow-100 text-yellow-700';
                                @endphp
                                <span
                                    class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium {{ $colorClass }}">
                                    {{ $statusText[$currentStatus] ?? 'Menunggu Verifikasi' }}
                                </span>

                                <button type="button" onclick="openVerifikasiModal()"
                                    class="inline-flex items-center gap-1 bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-1 rounded-lg text-xs font-medium transition-colors duration-200">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                        </path>
                                    </svg>
                                    Ubah Status
                                </button>
                            </div>
                        </div>
                    </div>

                    @if ($pesanan->pembayaran->catatan_verifikasi)
                        <div class="mt-4 text-sm bg-stone-50 rounded-xl p-4">
                            <p class="text-gray-500 text-xs mb-1">Catatan Verifikasi</p>
                            <p class="text-gray-900">{{ $pesanan->pembayaran->catatan_verifikasi }}</p>
                        </div>
                    @endif

                    @if ($pesanan->pembayaran->bukti_pembayaran)
                        <div class="mt-4">
                            <p class="text-gray-500 text-xs mb-2">Bukti Pembayaran</p>
                            <img src="{{ asset('storage/' . $pesanan->pembayaran->bukti_pembayaran) }}"
                                class="w-48 rounded-xl border border-stone-200 cursor-pointer hover:shadow-md transition"
                                onclick="openModal('{{ asset('storage/' . $pesanan->pembayaran->bukti_pembayaran) }}')"
                                alt="Bukti Pembayaran">
                        </div>
                    @endif
                @else
                    <div class="text-center py-8 text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p>Belum ada data pembayaran.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- AKSI --}}
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.pesanan.index') }}"
                class="bg-stone-200 text-gray-800 px-6 py-2.5 rounded-xl hover:bg-stone-300 transition-all duration-200 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali
            </a>

            {{-- Tombol Bayar - Hanya untuk pesanan OFFLINE yang belum bayar --}}
            @if ($pesanan->jenis_pesanan === 'offline' && $pesanan->status_pembayaran === 'belum_bayar')
                <a href="{{ route('admin.pembayaran.create', $pesanan->id) }}"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                    Bayar
                </a>
            @endif

            {{-- Tombol Cetak Struk - Hanya untuk pesanan yang sudah lunas --}}
            @if ($pesanan->status_pembayaran === 'lunas')
                <a href="{{ route('admin.pesanan.cetak-struk', $pesanan->id) }}" target="_blank"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                        </path>
                    </svg>
                    Cetak Struk
                </a>
            @endif
        </div>

    </div>
</x-app-layout>

{{-- Modal Verifikasi Pembayaran --}}
<div id="verifikasiModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-emerald-700 to-teal-700">
            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Verifikasi Pembayaran
            </h3>
        </div>

        <form action="{{ route('admin.pembayaran.update-verifikasi', $pesanan->pembayaran->id ?? 0) }}"
            method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status Verifikasi</label>
                <select name="status_verifikasi" id="status_verifikasi"
                    class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 px-4"
                    required>
                    <option value="menunggu_verifikasi"
                        {{ ($pesanan->pembayaran->status_verifikasi ?? '') == 'menunggu_verifikasi' ? 'selected' : '' }}>
                        ⏳ Menunggu Verifikasi</option>
                    <option value="valid"
                        {{ ($pesanan->pembayaran->status_verifikasi ?? '') == 'valid' ? 'selected' : '' }}>✅ Valid /
                        Lunas</option>
                    <option value="ditolak"
                        {{ ($pesanan->pembayaran->status_verifikasi ?? '') == 'ditolak' ? 'selected' : '' }}>❌ Ditolak
                    </option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Verifikasi (Opsional)</label>
                <textarea name="catatan_verifikasi" rows="3"
                    class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 px-4 resize-none"
                    placeholder="Tambahkan catatan untuk pelanggan...">{{ $pesanan->pembayaran->catatan_verifikasi ?? '' }}</textarea>
            </div>

            <div class="bg-blue-50 rounded-xl p-3 text-sm text-blue-700">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Jika status diubah menjadi "Valid", status pesanan akan otomatis berubah menjadi
                        "Diproses".</span>
                </div>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit"
                    class="flex-1 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white px-4 py-2.5 rounded-xl font-semibold transition-all duration-200 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                        </path>
                    </svg>
                    Simpan Perubahan
                </button>
                <button type="button" onclick="closeVerifikasiModal()"
                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2.5 rounded-xl font-medium transition-all duration-200">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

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
            <img src="${imageUrl}" class="max-w-full max-h-screen rounded-lg shadow-2xl" onerror="this.onerror=null; this.src='{{ asset('images/no-image.png') }}'">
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

    function openVerifikasiModal() {
        document.getElementById('verifikasiModal').classList.remove('hidden');
    }

    function closeVerifikasiModal() {
        document.getElementById('verifikasiModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('verifikasiModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeVerifikasiModal();
        }
    });
</script>
