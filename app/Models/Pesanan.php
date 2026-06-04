<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';

    protected $fillable = [
        'kode_pesanan',
        'pelanggan_id',
        'tanggal_pesan',
        'jenis_pesanan',
        'jenis_layanan',
        'status_pesanan',
        'status_pembayaran',
        'subtotal',
        'ongkir',
        'total_harga',
        'tanggal_ambil',
        'tanggal_kirim',
        'alamat_pengiriman',
        'catatan_pesanan',
    ];

    protected $casts = [
        'tanggal_pesan' => 'datetime',
        'tanggal_ambil' => 'date',
        'tanggal_kirim' => 'date',
        'subtotal' => 'decimal:2',
        'ongkir' => 'decimal:2',
        'total_harga' => 'decimal:2',
    ];


    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id');
    }

    public function detailCustom()
    {
        return $this->hasOne(DetailCustom::class, 'pesanan_id');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'pesanan_id');
    }
    public function detailItemCustom()
{
    return $this->hasMany(\App\Models\DetailItemCustom::class, 'pesanan_id');
}
}