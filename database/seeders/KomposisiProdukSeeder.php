<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KomposisiProduk;
use App\Models\Produk;
use App\Models\ItemStok;

class KomposisiProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produk = Produk::all();
        $items = ItemStok::all();

        foreach ($produk as $p) {
            KomposisiProduk::create([
                'produk_id' => $p->id,
                'item_stok_id' => $items->random()->id,
                'jumlah_pakai' => rand(2,5)
            ]);

            KomposisiProduk::create([
                'produk_id' => $p->id,
                'item_stok_id' => $items->random()->id,
                'jumlah_pakai' => rand(1,3)
            ]);
        }
    }
}