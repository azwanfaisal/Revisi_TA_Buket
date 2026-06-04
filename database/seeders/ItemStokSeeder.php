<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ItemStok;

class ItemStokSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Mawar Merah', 'tangkai', 200, 50, 3000, 5000],
            ['Mawar Putih', 'tangkai', 150, 30, 3000, 5000],
            ['Baby Breath', 'tangkai', 100, 20, 2000, 4000],
            ['Daun Hias', 'lembar', 300, 50, 500, 1000],
            ['Kertas Wrapping', 'lembar', 200, 30, 2000, 4000],
            ['Pita', 'meter', 150, 20, 1000, 2500],
            ['Kartu Ucapan', 'pcs', 100, 10, 1000, 2000],
            ['Plastik Wrapping', 'lembar', 200, 20, 1500, 3000],
            ['Bunga Artificial', 'tangkai', 100, 20, 4000, 8000],
            ['Aksesoris Boneka', 'pcs', 50, 10, 10000, 20000],
        ];

        foreach ($items as $item) {
            ItemStok::create([
                'kode_item' => 'ITM-' . rand(1000,9999),
                'nama_item' => $item[0],
                'satuan' => $item[1],
                'stok' => $item[2],
                'stok_minimum' => $item[3],
                'harga_beli' => $item[4],
                'harga_jual' => $item[5],
                'aktif' => true,
            ]);
        }
    }
}