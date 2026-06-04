<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

   protected $fillable = [
        'kode_produk',
        'kategori_produk_id',
        'nama_produk',
        'slug',
        'deskripsi',
        'harga',
        'foto',
        'jenis_produk',
        'bisa_custom',
        'aktif',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'bisa_custom' => 'boolean',
        'aktif' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function ($produk) {
            if (empty($produk->kode_produk)) {
                $lastId = static::max('id') + 1;
                $produk->kode_produk = 'PRD-' . str_pad($lastId, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    public function kategoriProduk()
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_produk_id');
    }

    public function komposisiProduk()
    {
        return $this->hasMany(KomposisiProduk::class, 'produk_id');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'produk_id');
    }
}