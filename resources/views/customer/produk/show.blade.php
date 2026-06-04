<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-emerald-600 font-medium">Moysbouquet</p>
            <h2 class="text-2xl font-bold text-gray-900">Detail Produk</h2>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6">
        
        {{-- Breadcrumb --}}
        <nav class="flex mb-6 text-sm">
            <a href="{{ route('welcome') }}" class="text-gray-500 hover:text-emerald-600 transition">Beranda</a>
            <span class="mx-2 text-gray-400">/</span>
            <a href="{{ route('produk.index') }}" class="text-gray-500 hover:text-emerald-600 transition">Produk</a>
            <span class="mx-2 text-gray-400">/</span>
            <span class="text-gray-800 font-medium">{{ $produk->nama_produk }}</span>
        </nav>

        {{-- Alert jika produk tidak aktif --}}
        @if(!$produk->aktif)
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-2xl">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Produk ini saat ini tidak tersedia.</span>
                </div>
            </div>
        @endif

        {{-- Product Detail Card --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="grid md:grid-cols-2 gap-8 p-6 md:p-8">
                
                {{-- LEFT - Product Image --}}
                <div class="space-y-4">
                    <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl overflow-hidden">
                        @if($produk->foto)
                            <img src="{{ asset('storage/' . $produk->foto) }}" 
                                 alt="{{ $produk->nama_produk }}"
                                 class="w-full h-auto object-cover hover:scale-105 transition-transform duration-500 cursor-pointer"
                                 onclick="openModal('{{ asset('storage/' . $produk->foto) }}')">
                        @else
                            <div class="w-full h-96 flex flex-col items-center justify-center text-gray-400">
                                <svg class="w-24 h-24 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="text-lg">No Image Available</p>
                            </div>
                        @endif
                    </div>
                    
                    {{-- Trust Badges --}}
                    <div class="flex justify-center gap-4 text-xs text-gray-500">
                        <div class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Produk Original</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Pengiriman Cepat</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Garansi Kualitas</span>
                        </div>
                    </div>
                </div>

                {{-- RIGHT - Product Info --}}
                <div class="space-y-5">
                    {{-- Category Badge --}}
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1 text-xs bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l5 5a2 2 0 01.586 1.414V19a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"></path>
                            </svg>
                            {{ $produk->kategoriProduk->nama_kategori ?? 'Produk' }}
                        </span>
                        @if($produk->jenis_produk == 'custom')
                            <span class="inline-flex items-center gap-1 text-xs bg-purple-100 text-purple-700 px-3 py-1 rounded-full">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Bisa Custom
                            </span>
                        @endif
                        @if($produk->aktif)
                            <span class="inline-flex items-center gap-1 text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                Tersedia
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 text-xs bg-red-100 text-red-700 px-3 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                Habis
                            </span>
                        @endif
                    </div>

                    {{-- Product Name --}}
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900">{{ $produk->nama_produk }}</h1>

                    {{-- Rating --}}
                    <div class="flex items-center gap-2">
                        <div class="flex text-amber-400 text-sm">★★★★★</div>
                        <span class="text-sm text-gray-500">(4.9 dari 120+ ulasan)</span>
                    </div>

                    {{-- Price --}}
                    <div class="border-t border-b border-gray-100 py-4">
                        <p class="text-3xl font-bold text-emerald-600">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                        @if($produk->jenis_produk == 'custom')
                            <p class="text-xs text-gray-500 mt-1">*Harga dapat berubah sesuai customisasi</p>
                        @endif
                    </div>

                    {{-- Description --}}
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                            </svg>
                            Deskripsi Produk
                        </h3>
                        <p class="text-gray-600 leading-relaxed">
                            {{ $produk->deskripsi ?? 'Tidak ada deskripsi untuk produk ini.' }}
                        </p>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex flex-col sm:flex-row gap-3 pt-4">
                        <a href="{{ route('customer.pesanan.create') }}?produk_id={{ $produk->id }}"
                           class="flex-1 text-center bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white py-3 rounded-xl font-semibold transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                            Beli Sekarang
                        </a>
                    </div>

                    {{-- Info Tambahan --}}
                    <div class="bg-gray-50 rounded-xl p-4 text-xs text-gray-500 space-y-2">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <span>Butuh bantuan? Hubungi CS kami di +62 812 3456 7890</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                            <span>Pengiriman ke seluruh Indonesia</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Related Products Section --}}
        @if($relatedProducts->count() > 0)
            <div class="mt-12">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-gray-900">Produk Terkait</h3>
                    <a href="{{ route('produk.index') }}" class="text-sm text-emerald-600 hover:text-emerald-500 transition">Lihat Semua →</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $related)
                        <div class="group bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            <div class="h-40 overflow-hidden">
                                @if($related->foto)
                                    <img src="{{ asset('storage/' . $related->foto) }}" 
                                         alt="{{ $related->nama_produk }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h4 class="font-semibold text-gray-800 line-clamp-1">{{ $related->nama_produk }}</h4>
                                <p class="text-emerald-600 font-bold mt-1">Rp {{ number_format($related->harga, 0, ',', '.') }}</p>
                                <a href="{{ route('produk.show', $related->id) }}" 
                                   class="block text-center mt-3 text-sm bg-gray-100 hover:bg-emerald-600 text-gray-700 hover:text-white py-2 rounded-lg transition-all duration-200">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Modal for Image Preview --}}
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
        .line-clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</x-app-layout>