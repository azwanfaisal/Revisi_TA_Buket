<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MetodePembayaran extends Model
{
    use HasFactory;

    protected $table = 'metode_pembayaran';

    protected $fillable = [
        'nama_metode',
        'jenis_metode',
        'nomor_tujuan',
        'nama_pemilik',
        'nama_bank',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'metode_pembayaran_id');
    }
}