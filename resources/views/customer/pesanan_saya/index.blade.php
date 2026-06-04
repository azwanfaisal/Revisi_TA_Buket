<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-emerald-600 font-medium">Moysbouquet</p>
            <h2 class="text-2xl font-bold text-gray-900">Pesanan Saya</h2>
            <p class="text-sm text-gray-500 mt-1">Lihat riwayat dan status pesanan Anda</p>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6">

        {{-- STATISTICS CARDS --}}
        @php
            $totalPesanan = $pesanan->total();
            $menungguBayar = 0;
            $diproses = 0;
            $selesai = 0;
            
            foreach($pesanan as $p) {
                if ($p->status_pembayaran == 'belum_bayar') $menungguBayar++;
                if ($p->status_pesanan == 'diproses') $diproses++;
                if ($p->status_pesanan == 'selesai') $selesai++;
            }
        @endphp

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Pesanan</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $totalPesanan }}</p>
                    </div>
                    <div class="bg-emerald-100 rounded-full p-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Menunggu Bayar</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ $menungguBayar }}</p>
                    </div>
                    <div class="bg-yellow-100 rounded-full p-2">
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Diproses</p>
                        <p class="text-2xl font-bold text-blue-600">{{ $diproses }}</p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Selesai</p>
                        <p class="text-2xl font-bold text-green-600">{{ $selesai }}</p>
                    </div>
                    <div class="bg-green-100 rounded-full p-2">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- SEARCH & FILTER --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
            <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-100">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        Daftar Pesanan
                    </h3>
                    <div class="relative w-full sm:w-64">
                        <input type="text" id="searchInput" placeholder="Cari pesanan..." 
                               class="pl-10 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200">
                        <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kode</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status Pesanan</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pembayaran</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse($pesanan as $p)
                            @php
                                // Hitung total dengan cara yang sama seperti di admin
                                if ($p->jenis_layanan === 'custom_uang') {
                                    $totalUang = ($p->detailCustom->nominal_uang ?? 0) * ($p->detailCustom->jumlah_lembar_uang ?? 0);
                                    $totalItemCustom = $p->detailItemCustom->sum('subtotal_item');
                                    $biayaJasa = $p->detailCustom->estimasi_harga ?? 0;
                                    $ongkir = $p->ongkir ?? 0;
                                    $totalHarga = $totalUang + $totalItemCustom + $biayaJasa + $ongkir;
                                } else {
                                    $totalHarga = $p->total_harga;
                                }
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4">
                                    <span class="font-mono font-semibold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg text-xs">
                                        {{ $p->kode_pesanan }}
                                    </span>
                                
    
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $p->created_at->translatedFormat('d M Y') }}
                                
    
                                <td class="px-6 py-4 text-right font-semibold text-gray-800">
                                    Rp {{ number_format($totalHarga, 0, ',', '.') }}
                                
    
                                <td class="px-6 py-4">
                                    @php
                                        $statusColors = [
                                            'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-700',
                                            'menunggu_verifikasi' => 'bg-orange-100 text-orange-700',
                                            'diproses' => 'bg-blue-100 text-blue-700',
                                            'siap_diambil' => 'bg-purple-100 text-purple-700',
                                            'siap_dikirim' => 'bg-indigo-100 text-indigo-700',
                                            'dikirim' => 'bg-cyan-100 text-cyan-700',
                                            'selesai' => 'bg-green-100 text-green-700',
                                            'dibatalkan' => 'bg-red-100 text-red-700',
                                        ];
                                        $statusText = [
                                            'menunggu_pembayaran' => 'Menunggu Bayar',
                                            'menunggu_verifikasi' => 'Verifikasi',
                                            'diproses' => 'Diproses',
                                            'siap_diambil' => 'Siap Diambil',
                                            'siap_dikirim' => 'Siap Kirim',
                                            'dikirim' => 'Dikirim',
                                            'selesai' => 'Selesai',
                                            'dibatalkan' => 'Dibatalkan',
                                        ];
                                        $colorClass = $statusColors[$p->status_pesanan] ?? 'bg-gray-100 text-gray-600';
                                        $displayText = $statusText[$p->status_pesanan] ?? ucfirst(str_replace('_', ' ', $p->status_pesanan));
                                    @endphp
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium {{ $colorClass }}">
                                        {{ $displayText }}
                                    </span>
                                
    
                                <td class="px-6 py-4">
                                    @if($p->status_pembayaran == 'belum_bayar')
                                        <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-medium">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Belum Bayar
                                        </span>
                                    @elseif($p->status_pembayaran == 'menunggu_verifikasi')
                                        <span class="inline-flex items-center gap-1 bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-medium">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Verifikasi
                                        </span>
                                    @elseif($p->status_pembayaran == 'lunas')
                                        <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-medium">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Lunas
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-medium">
                                            Ditolak
                                        </span>
                                    @endif
                                
    
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('pesanan-saya.show', $p->id) }}"
                                       class="inline-flex items-center gap-1 bg-gray-100 hover:bg-emerald-100 text-gray-700 hover:text-emerald-700 px-3 py-1.5 rounded-lg text-xs font-medium transition-all duration-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                        Detail
                                    </a>
                                
    
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center gap-3">
                                        <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                        </svg>
                                        <p class="text-gray-500 text-lg">Belum ada pesanan</p>
                                        <p class="text-gray-400 text-sm">Mulai belanja sekarang untuk membuat pesanan pertama Anda</p>
                                        <a href="{{ route('produk.index') }}" 
                                           class="mt-2 inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-sm transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                            </svg>
                                            Lihat Produk
                                        </a>
                                    </div>
                                
    
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if($pesanan->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                    {{ $pesanan->links() }}
                </div>
            @endif
        </div>

        {{-- TIPS CARD --}}
        <div class="bg-blue-50 rounded-2xl p-4 border border-blue-100">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="text-sm font-medium text-blue-800">Informasi Pesanan</p>
                    <p class="text-xs text-blue-600 mt-1">Status pesanan akan berubah sesuai proses pengerjaan. Jika ada pertanyaan, silakan hubungi admin melalui WhatsApp.</p>
                </div>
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
        // Search functionality
        document.getElementById('searchInput')?.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                if (row.querySelector('td')) {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                }
            });
        });
    </script>
</x-app-layout>