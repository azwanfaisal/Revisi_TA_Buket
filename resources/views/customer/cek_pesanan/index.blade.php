<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-gray-500">Moysbouquet</p>
            <h2 class="text-2xl font-bold text-gray-900">Cek Pesanan</h2>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto px-6">
        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6">
            <form action="{{ route('cek-pesanan.show') }}" method="POST">
                @csrf

                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Kode Pesanan
                </label>

                <input type="text"
                       name="kode_pesanan"
                       placeholder="Contoh: PSN-20260427-0001"
                       class="w-full rounded-xl border-stone-300 focus:border-gray-500 focus:ring-gray-500"
                       required>

                <button class="mt-4 w-full bg-gray-900 text-white py-3 rounded-full hover:bg-gray-700">
                    Cek Pesanan
                </button>
            </form>
        </div>
    </div>
</x-app-layout>