<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Edit Pelanggan</h2>
    </x-slot>

    <div class="py-10 max-w-3xl mx-auto">

        <div class="bg-white shadow rounded-xl p-6">
            <form action="{{ route('admin.pelanggan.update', $pelanggan->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label>Nama</label>
                    <input type="text" name="nama"
                           value="{{ old('nama', $pelanggan->nama_pelanggan) }}"
                           class="w-full border rounded p-2">
                </div>

                <div>
                    <label>No HP</label>
                    <input type="text" name="no_hp"
                           value="{{ old('no_hp', $pelanggan->no_hp) }}"
                           class="w-full border rounded p-2">
                </div>

                <div>
                    <label>Email</label>
                    <input type="email" name="email"
                           value="{{ old('email', $pelanggan->email) }}"
                           class="w-full border rounded p-2">
                </div>

                <div>
                    <label>Alamat</label>
                    <textarea name="alamat"
                              class="w-full border rounded p-2">{{ old('alamat', $pelanggan->alamat) }}</textarea>
                </div>

                <div class="flex gap-2">
                    <button class="bg-blue-600 text-white px-4 py-2 rounded">
                        Update
                    </button>

                    <a href="{{ route('admin.pelanggan.index') }}"
                       class="bg-gray-500 text-white px-4 py-2 rounded">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>