<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\ItemStok;
use App\Models\Pembayaran;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalPesanan = Pesanan::count();

        $pesananBelumBayar = Pesanan::where('status_pembayaran', 'belum_bayar')->count();

        $pesananLunas = Pesanan::where('status_pembayaran', 'lunas')->count();

        $totalPelanggan = Pelanggan::count();

        $totalProduk = Produk::count();

        $stokMenipis = ItemStok::whereColumn('stok', '<=', 'stok_minimum')->count();

        $pendapatanHariIni = Pesanan::whereDate('created_at', today())
            ->where('status_pembayaran', 'lunas')
            ->sum('total_harga');

        $pendapatanBulanIni = Pesanan::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('status_pembayaran', 'lunas')
            ->sum('total_harga');

        $pesananTerbaru = Pesanan::with('pelanggan')
            ->latest()
            ->limit(5)
            ->get();

        $itemStokMenipis = ItemStok::whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPesanan',
            'pesananBelumBayar',
            'pesananLunas',
            'totalPelanggan',
            'totalProduk',
            'stokMenipis',
            'pendapatanHariIni',
            'pendapatanBulanIni',
            'pesananTerbaru',
            'itemStokMenipis'
        ));
    }
}