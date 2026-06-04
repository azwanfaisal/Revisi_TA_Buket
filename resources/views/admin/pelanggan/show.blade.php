<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Detail Pelanggan</h2>
    </x-slot>

    <div class="py-10 max-w-6xl mx-auto space-y-6">

        {{-- INFO --}}
        <div class="bg-white shadow rounded-xl p-6">
            <div class="grid md:grid-cols-3 gap-4">

                <div>
                    <p class="text-gray-500 text-sm">Nama</p>
                    <p class="font-semibold text-lg">{{ $pelanggan->nama_pelanggan }}</p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">No HP</p>
                    <p class="font-semibold">{{ $pelanggan->no_hp }}</p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">Email</p>
                    <p class="font-semibold">{{ $pelanggan->email ?? '-' }}</p>
                </div>

            </div>

            <div class="mt-4">
                <p class="text-gray-500 text-sm">Alamat</p>
                <p class="font-semibold">{{ $pelanggan->alamat ?? '-' }}</p>
            </div>
        </div>

        {{-- SUMMARY --}}
        <div class="grid md:grid-cols-3 gap-4">
            <div class="bg-white shadow rounded-xl p-4 border-l-4 border-pink-500">
                <p class="text-sm text-gray-500">Total Pesanan</p>
                <h3 class="text-xl font-bold">
                    {{ $pelanggan->pesanan->count() }}
                </h3>
            </div>

            <div class="bg-white shadow rounded-xl p-4 border-l-4 border-blue-500">
                <p class="text-sm text-gray-500">Total Belanja</p>
                <h3 class="text-xl font-bold">
                    Rp {{ number_format($pelanggan->pesanan->sum('total_harga'),0,',','.') }}
                </h3>
            </div>

            <div class="bg-white shadow rounded-xl p-4 border-l-4 border-green-500">
                <p class="text-sm text-gray-500">Terakhir Pesan</p>
                <h3 class="text-lg font-bold">
                    {{ optional($pelanggan->pesanan->sortByDesc('created_at')->first())->created_at?->format('d M Y') ?? '-' }}
                </h3>
            </div>
        </div>

        {{-- RIWAYAT PESANAN --}}
        <div class="bg-white shadow rounded-xl p-6">
            <h3 class="text-lg font-bold mb-4 text-pink-600">
                Riwayat Pesanan
            </h3>

            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2 text-left">Kode</th>
                        <th class="p-2 text-left">Tanggal</th>
                        <th class="p-2 text-left">Total</th>
                        <th class="p-2 text-left">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pelanggan->pesanan as $p)
                        <tr class="border-t">
                            <td class="p-2">{{ $p->kode_pesanan }}</td>
                            <td class="p-2">{{ $p->created_at->format('d M Y') }}</td>
                            <td class="p-2">
                                Rp {{ number_format($p->total_harga,0,',','.') }}
                            </td>
                            <td class="p-2">
                                {{ ucfirst($p->status_pesanan) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center p-4 text-gray-500">
                                Belum ada pesanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>