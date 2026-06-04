<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KomposisiProduk extends Model
{
    use HasFactory;

    protected $table = 'komposisi_produk';

    protected $fillable = [
        'produk_id',
        'item_stok_id',
        'jumlah_pakai',
    ];

    protected $casts = [
        'jumlah_pakai' => 'integer',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function itemStok()
    {
        return $this->belongsTo(ItemStok::class, 'item_stok_id');
    }
}