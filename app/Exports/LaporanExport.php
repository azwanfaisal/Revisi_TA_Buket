<?php

namespace App\Exports;

use App\Models\Pesanan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanExport implements FromCollection, WithHeadings, WithMapping
{
    protected $tanggalAwal;
    protected $tanggalAkhir;

    public function __construct($tanggalAwal, $tanggalAkhir)
    {
        $this->tanggalAwal = $tanggalAwal;
        $this->tanggalAkhir = $tanggalAkhir;
    }

    public function collection()
    {
        $query = Pesanan::with('pelanggan')->latest();

        if ($this->tanggalAwal && $this->tanggalAkhir) {
            $query->whereBetween('created_at', [
                $this->tanggalAwal . ' 00:00:00',
                $this->tanggalAkhir . ' 23:59:59'
            ]);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Pesanan',
            'Tanggal Pesan',
            'Pelanggan',
            'Jenis Pesanan',
            'Jenis Layanan',
            'Total Harga',
            'Status Pembayaran',
            'Status Pesanan',
        ];
    }

    public function map($pesanan): array
    {
        static $rowNumber = 0;
        $rowNumber++;

        return [
            $rowNumber,
            $pesanan->kode_pesanan,
            $pesanan->created_at->format('d/m/Y H:i'),
            $pesanan->pelanggan->nama_pelanggan ?? '-',
            ucfirst($pesanan->jenis_pesanan),
            ucwords(str_replace('_', ' ', $pesanan->jenis_layanan)),
            $pesanan->total_harga,
            ucwords(str_replace('_', ' ', $pesanan->status_pembayaran)),
            ucwords(str_replace('_', ' ', $pesanan->status_pesanan)),
        ];
    }
}