<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pembayaran;
use App\Models\ItemStok;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        $queryPesanan = Pesanan::with('pelanggan')->latest();

        if ($tanggalAwal && $tanggalAkhir) {
            $queryPesanan->whereBetween('created_at', [
                $tanggalAwal . ' 00:00:00',
                $tanggalAkhir . ' 23:59:59'
            ]);
        }

        $pesanan = $queryPesanan->paginate(10);

        $totalPesanan = (clone $queryPesanan)->count();

        $totalPendapatan = (clone $queryPesanan)
            ->where('status_pembayaran', 'lunas')
            ->sum('total_harga');

        $totalBelumBayar = (clone $queryPesanan)
            ->where('status_pembayaran', 'belum_bayar')
            ->count();

        $pembayaran = Pembayaran::with(['pesanan', 'metodePembayaran'])
            ->latest()
            ->limit(10)
            ->get();

        $stokMenipis = ItemStok::whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->get();

        return view('admin.laporan.index', compact(
            'pesanan',
            'tanggalAwal',
            'tanggalAkhir',
            'totalPesanan',
            'totalPendapatan',
            'totalBelumBayar',
            'pembayaran',
            'stokMenipis'
        ));
    }

    public function exportPdf(Request $request)
    {
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        $queryPesanan = Pesanan::with('pelanggan')->latest();

        if ($tanggalAwal && $tanggalAkhir) {
            $queryPesanan->whereBetween('created_at', [
                $tanggalAwal . ' 00:00:00',
                $tanggalAkhir . ' 23:59:59'
            ]);
        }

        $pesanan = $queryPesanan->get();

        $totalPesanan = $pesanan->count();
        $totalPendapatan = $pesanan->where('status_pembayaran', 'lunas')->sum('total_harga');
        $totalBelumBayar = $pesanan->where('status_pembayaran', 'belum_bayar')->count();

        $data = [
            'pesanan' => $pesanan,
            'totalPesanan' => $totalPesanan,
            'totalPendapatan' => $totalPendapatan,
            'totalBelumBayar' => $totalBelumBayar,
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
        ];

        $pdf = Pdf::loadView('admin.laporan.pdf', $data);
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download('laporan-pesanan-' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        return Excel::download(new LaporanExport($tanggalAwal, $tanggalAkhir), 'laporan-pesanan-' . date('Y-m-d') . '.xlsx');
    }
}