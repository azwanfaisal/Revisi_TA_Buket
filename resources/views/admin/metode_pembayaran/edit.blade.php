<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-emerald-600 font-medium">Moysbouquet</p>
            <h2 class="text-2xl font-bold text-gray-900">Edit Metode Pembayaran</h2>
            <p class="text-sm text-gray-500 mt-1">Ubah informasi metode pembayaran yang sudah ada</p>
        </div>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto px-4 sm:px-6">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-500 overflow-hidden">
            
            {{-- Header Card --}}
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-500">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    Form Edit Metode Pembayaran
                </h3>
                <p class="text-sm text-gray-500 mt-1">Perbarui data metode pembayaran yang dipilih</p>
            </div>

            {{-- Form --}}
            <div class="p-6">
                @if($errors->any())
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl shadow-sm">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <p class="font-semibold">Terjadi kesalahan:</p>
                                <ul class="list-disc list-inside text-sm mt-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('admin.metode-pembayaran.update', $metodePembayaran->id) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Metode <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                </svg>
                            </div>
                            <input type="text" name="nama_metode"
                                   value="{{ old('nama_metode', $metodePembayaran->nama_metode) }}"
                                   placeholder="Contoh: Transfer Bank BCA / DANA / Cash"
                                   class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 pl-10 pr-4">
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Nama metode yang akan ditampilkan ke pelanggan</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Metode <span class="text-red-500">*</span></label>
                        <select name="jenis_metode" id="jenis_metode" 
                                class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 px-4"
                                onchange="toggleMetodeField()">
                            <option value="transfer_bank" {{ old('jenis_metode', $metodePembayaran->jenis_metode) == 'transfer_bank' ? 'selected' : '' }}>🏦 Transfer Bank</option>
                            <option value="ewallet" {{ old('jenis_metode', $metodePembayaran->jenis_metode) == 'ewallet' ? 'selected' : '' }}>📱 E-Wallet / DANA</option>
                            <option value="cash" {{ old('jenis_metode', $metodePembayaran->jenis_metode) == 'cash' ? 'selected' : '' }}>💵 Cash</option>
                        </select>
                    </div>

                    <div id="field_bank" class="space-y-4" style="display: {{ old('jenis_metode', $metodePembayaran->jenis_metode) == 'transfer_bank' ? 'block' : 'none' }};">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Bank</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <input type="text" name="nama_bank"
                                       value="{{ old('nama_bank', $metodePembayaran->nama_bank) }}"
                                       placeholder="Contoh: BCA, BRI, Mandiri"
                                       class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 pl-10 pr-4">
                            </div>
                        </div>
                    </div>

                    <div id="field_nomor" class="space-y-4" style="display: {{ old('jenis_metode', $metodePembayaran->jenis_metode) == 'cash' ? 'none' : 'block' }};">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Tujuan</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                                <input type="text" name="nomor_tujuan"
                                       value="{{ old('nomor_tujuan', $metodePembayaran->nomor_tujuan) }}"
                                       placeholder="Nomor rekening / nomor DANA"
                                       class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 pl-10 pr-4">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pemilik</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <input type="text" name="nama_pemilik"
                                       value="{{ old('nama_pemilik', $metodePembayaran->nama_pemilik) }}"
                                       placeholder="Nama pemilik rekening / akun"
                                       class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 pl-10 pr-4">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status Aktif</label>
                        <select name="aktif" class="w-full rounded-lg border border-gray-500 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-1 transition-all duration-200 py-2.5 px-4">
                            <option value="1" {{ old('aktif', $metodePembayaran->aktif) == '1' ? 'selected' : '' }}>🟢 Aktif</option>
                            <option value="0" {{ old('aktif', $metodePembayaran->aktif) == '0' ? 'selected' : '' }}>🔴 Tidak Aktif</option>
                        </select>
                        <p class="text-xs text-gray-400 mt-1">Metode yang tidak aktif tidak akan ditampilkan ke pelanggan</p>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="flex gap-3 pt-4 border-t border-gray-500">
                        <button type="submit" 
                                class="inline-flex items-center gap-2 bg-amber-600 hover:bg-amber-700 text-white px-6 py-2.5 rounded-lg font-semibold transition-all duration-200 shadow-md hover:shadow-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Update Metode
                        </button>

                        <a href="{{ route('admin.metode-pembayaran.index') }}"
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
                    <p class="text-sm font-medium text-blue-800">Informasi Metode Pembayaran</p>
                    <p class="text-xs text-blue-600 mt-1">Untuk metode Cash, field nomor tujuan dan nama pemilik tidak perlu diisi. Pastikan data rekening benar sebelum menyimpan.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleMetodeField() {
            let jenis = document.getElementById('jenis_metode').value;
            let fieldBank = document.getElementById('field_bank');
            let fieldNomor = document.getElementById('field_nomor');
            
            if (fieldBank) {
                fieldBank.style.display = jenis === 'transfer_bank' ? 'block' : 'none';
            }
            
            if (fieldNomor) {
                fieldNomor.style.display = jenis === 'cash' ? 'none' : 'block';
            }
        }

        // Panggil fungsi saat halaman load
        document.addEventListener('DOMContentLoaded', function() {
            toggleMetodeField();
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