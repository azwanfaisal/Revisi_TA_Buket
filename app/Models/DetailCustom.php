<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetailCustom extends Model
{
    use HasFactory;

    protected $table = 'detail_custom';

   protected $fillable = [
    'pesanan_id',
    'jenis_custom',
    'jenis_bunga',
    'jumlah_bunga',
    'nominal_uang',
    'jumlah_lembar_uang',
    'warna_tema',
    'warna_wrapping',
    'ukuran_buket',
    'foto_referensi',      // ← Pastikan ini ada
    'referensi_bentuk',    // ← Pastikan ini ada
    'aksesoris_tambahan',  // ← Pastikan ini ada
    'teks_kartu_ucapan',   // ← Pastikan ini ada
    'catatan_custom',
    'estimasi_harga',
    'harga_final',
];

    protected $casts = [
        'jumlah_bunga' => 'integer',
        'nominal_uang' => 'decimal:2',
        'jumlah_lembar_uang' => 'integer',
        'estimasi_harga' => 'decimal:2',
        'harga_final' => 'decimal:2',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }
}