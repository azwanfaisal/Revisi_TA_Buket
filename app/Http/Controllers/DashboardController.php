<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\ItemStok;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahPesanan = Pesanan::count();
        $pesananMenungguVerifikasi = Pesanan::where('status_pesanan', 'menunggu_verifikasi')->count();
        $pesananDiproses = Pesanan::where('status_pesanan', 'diproses')->count();
        $stokMenipis = ItemStok::whereColumn('stok', '<=', 'stok_minimum')->count();
        $totalPenjualan = Pesanan::where('status_pembayaran', 'lunas')->sum('total_harga');

        return view('dashboard', compact(
            'jumlahPesanan',
            'pesananMenungguVerifikasi',
            'pesananDiproses',
            'stokMenipis',
            'totalPenjualan'
        ));
    }
}