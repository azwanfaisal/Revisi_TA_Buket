<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetailItemCustom extends Model
{
    use HasFactory;

    protected $table = 'detail_item_custom';

    protected $fillable = [
    'pesanan_id',
    'item_stok_id',
    'jumlah_pakai',
    'harga_item',
    'subtotal_item',
    
];

    protected $casts = [
        'jumlah_pakai' => 'integer',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    public function itemStok()
    {
        return $this->belongsTo(ItemStok::class, 'item_stok_id');
    }
}