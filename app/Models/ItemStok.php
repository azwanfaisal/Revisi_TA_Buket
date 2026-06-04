<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ItemStok extends Model
{
    use HasFactory;

    protected $table = 'item_stok';

    /**
     * Mass Assignment
     */
    protected $fillable = [
        'kode_item',
        'nama_item',
        'satuan',
        'stok',
        'stok_minimum',
        'harga_beli',
        'harga_jual',
        'aktif',
    ];

    /**
     * Casting Data
     */
    protected $casts = [
        'stok' => 'integer',
        'stok_minimum' => 'integer',
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'aktif' => 'boolean',
    ];

    /**
     * Boot - Auto Generate Kode Item
     */
    protected static function booted(): void
    {
        static::creating(function ($itemStok) {
            if (empty($itemStok->kode_item)) {
                $lastId = static::max('id') + 1;

                $itemStok->kode_item = 'ITM-' . str_pad($lastId, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Relasi ke Komposisi Produk
     */
    public function komposisiProduk()
    {
        return $this->hasMany(KomposisiProduk::class, 'item_stok_id');
    }

    /**
     * Relasi ke Detail Item Custom
     */
    public function detailItemCustom()
    {
        return $this->hasMany(DetailItemCustom::class, 'item_stok_id');
    }

    /**
     * Relasi ke Riwayat Stok
     */
    public function riwayatStok()
    {
        return $this->hasMany(RiwayatStok::class, 'item_stok_id');
    }

    /**
     * Helper: Cek stok rendah
     */
    public function isStokMenipis(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }

    /**
     * Helper: Format harga jual
     */
    public function getHargaJualFormatAttribute()
    {
        return 'Rp ' . number_format($this->harga_jual, 0, ',', '.');
    }

    /**
     * Helper: Format harga beli
     */
    public function getHargaBeliFormatAttribute()
    {
        return 'Rp ' . number_format($this->harga_beli, 0, ',', '.');
    }
}