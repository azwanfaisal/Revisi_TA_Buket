<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-emerald-600 font-medium">Moysbouquet</p>
            <h2 class="text-2xl font-bold text-gray-900">Konfirmasi Pembayaran</h2>
            <p class="text-sm text-gray-500 mt-1">Lengkapi pembayaran untuk menyelesaikan pesanan</p>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6">

        {{-- ERROR ALERT --}}
        @if ($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-2xl shadow-sm animate-fade-in">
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
        
        @if(session('error'))
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-2xl shadow-sm animate-fade-in">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ session('error') }}
                </div>
            </div>
        @endif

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

        @if($existingPayment)
            {{-- Jika sudah pernah bayar --}}
            <div class="bg-yellow-50 rounded-2xl p-6 text-center border border-yellow-200">
                <svg class="w-16 h-16 mx-auto text-yellow-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="text-xl font-bold text-yellow-800 mb-2">Anda Sudah Melakukan Pembayaran</h3>
                <p class="text-yellow-700">Pembayaran Anda sedang diverifikasi oleh admin.</p>
                <a href="{{ route('pesanan-saya.show', $pesanan->id) }}" 
                   class="inline-block mt-4 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-xl transition">
                    Kembali ke Detail Pesanan
                </a>
            </div>
        @elseif(!$isHargaFinal)
            {{-- Jika admin belum atur harga --}}
            <div class="bg-yellow-50 rounded-2xl p-6 text-center border border-yellow-200">
                <svg class="w-16 h-16 mx-auto text-yellow-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="text-xl font-bold text-yellow-800 mb-2">Harga Belum Ditentukan</h3>
                <p class="text-yellow-700">Admin sedang menentukan biaya jasa dan ongkos kirim untuk pesanan Anda.</p>
                <p class="text-yellow-600 text-sm mt-2">Silakan cek kembali nanti atau hubungi admin untuk informasi lebih lanjut.</p>
                <a href="{{ route('pesanan-saya.show', $pesanan->id) }}" 
                   class="inline-block mt-4 bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-xl transition">
                    Kembali ke Detail Pesanan
                </a>
            </div>
        @else
            {{-- Form Pembayaran --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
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
                    <form action="{{ route('customer.pembayaran.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="pesanan_id" value="{{ $pesanan->id }}">

                        {{-- Detail Pesanan --}}
                        <div class="mb-6 bg-gray-50 rounded-xl p-4">
                            <h4 class="font-semibold text-gray-800 mb-3">Detail Pesanan</h4>
                            <div class="grid grid-cols-2 gap-3 text-sm">
                                <div>
                                    <p class="text-gray-500">Kode Pesanan</p>
                                    <p class="font-semibold">{{ $pesanan->kode_pesanan }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Total Pembayaran</p>
                                    <p class="text-xl font-bold text-emerald-600">Rp {{ number_format($totalSemua, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            
                            @if($pesanan->jenis_layanan === 'custom_uang')
                                <div class="mt-3 pt-3 border-t border-gray-200 text-sm">
                                    <p class="text-gray-500">Rincian Biaya:</p>
                                    <div class="flex justify-between mt-1">
                                        <span>Total Uang:</span>
                                        <span class="font-medium">Rp {{ number_format($totalUang, 0, ',', '.') }}</span>
                                    </div>
                                    @if($totalItemCustom > 0)
                                    <div class="flex justify-between">
                                        <span>Item Tambahan:</span>
                                        <span>Rp {{ number_format($totalItemCustom, 0, ',', '.') }}</span>
                                    </div>
                                    @endif
                                    <div class="flex justify-between">
                                        <span>Biaya Jasa:</span>
                                        <span>Rp {{ number_format($biayaJasa, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Ongkos Kirim:</span>
                                        <span>Rp {{ number_format($ongkir, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between font-bold mt-2 pt-2 border-t border-gray-200">
                                        <span>TOTAL:</span>
                                        <span class="text-emerald-600">Rp {{ number_format($totalSemua, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            @else
                                <div class="mt-3 pt-3 border-t border-gray-200 text-sm">
                                    <p class="text-gray-500">Rincian Biaya:</p>
                                    <div class="flex justify-between">
                                        <span>Subtotal Produk:</span>
                                        <span>Rp {{ number_format($pesanan->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Ongkos Kirim:</span>
                                        <span>Rp {{ number_format($ongkir ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between font-bold mt-2 pt-2 border-t border-gray-200">
                                        <span>TOTAL:</span>
                                        <span class="text-emerald-600">Rp {{ number_format($totalSemua, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>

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
                                                            <p><span class="text-gray-500">Bank:</span> <span class="font-semibold">{{ $m->nama_bank }}</span></p>
                                                            <p><span class="text-gray-500">No Rekening:</span> <span class="font-semibold font-mono">{{ $m->nomor_tujuan }}</span></p>
                                                            <p><span class="text-gray-500">Atas Nama:</span> <span class="font-semibold">{{ $m->nama_pemilik }}</span></p>
                                                        </div>
                                                    @elseif($m->jenis_metode === 'ewallet')
                                                        <div class="bg-purple-50 rounded-lg p-3 border border-purple-100">
                                                            <p><span class="text-gray-500">Akun:</span> <span class="font-semibold">{{ $m->nomor_tujuan }}</span></p>
                                                            <p><span class="text-gray-500">Atas Nama:</span> <span class="font-semibold">{{ $m->nama_pemilik }}</span></p>
                                                        </div>
                                                    @elseif($m->jenis_metode === 'cash')
                                                        <div class="bg-green-50 rounded-lg p-3 border border-green-100 text-green-700 font-semibold">
                                                            Pembayaran dilakukan langsung di toko.
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                @empty
                                    <div class="bg-yellow-50 rounded-xl p-4 text-yellow-700 border border-yellow-200">
                                        Metode pembayaran belum tersedia.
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
                                       value="{{ $totalSemua }}"
                                       class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 py-2.5 pl-10 pr-4"
                                       readonly>
                            </div>
                            <p class="text-xs text-gray-400 mt-1">Jumlah yang harus dibayar (sesuai total pesanan)</p>
                        </div>

                        {{-- Upload Bukti --}}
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
                                            <input id="bukti_pembayaran" name="bukti_pembayaran" type="file" class="sr-only" accept="image/*" onchange="previewImage(this)" required>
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
                            <p class="text-xs text-gray-400 mt-2">Upload bukti transfer atau screenshot pembayaran untuk verifikasi admin.</p>
                        </div>

                        <div class="bg-blue-50 rounded-xl p-3 text-sm text-blue-700 mb-5">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>Pembayaran akan diverifikasi oleh admin. Status pembayaran akan berubah setelah verifikasi.</span>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white py-3 rounded-xl font-semibold transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Konfirmasi Pembayaran
                        </button>
                    </form>
                </div>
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

    <script>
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
    </script>
</x-app-layout>