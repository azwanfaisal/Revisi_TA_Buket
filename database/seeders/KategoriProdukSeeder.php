<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriProduk;
use Illuminate\Support\Str;

class KategoriProdukSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Buket Bunga',
            'Buket Uang',
            'Buket Wisuda',
            'Buket Anniversary',
            'Buket Custom'
        ];

        foreach ($data as $nama) {
            KategoriProduk::create([
                'nama_kategori' => $nama,
                'slug' => Str::slug($nama),
                'deskripsi' => 'Kategori ' . $nama
            ]);
        }
    }
}