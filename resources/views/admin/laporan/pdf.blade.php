<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Pesanan</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #059669;
            padding-bottom: 10px;
        }
        .header h1 {
            color: #059669;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            color: #666;
            margin: 5px 0 0;
        }
        .info {
            margin-bottom: 20px;
            padding: 10px;
            background: #f3f4f6;
            border-radius: 8px;
        }
        .info table {
            width: 100%;
        }
        .info td {
            padding: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #059669;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
        }
        .badge-lunas { background: #d1fae5; color: #065f46; }
        .badge-belum { background: #fee2e2; color: #991b1b; }
        .badge-selesai { background: #d1fae5; color: #065f46; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Moysbouquet</h1>
        <p>Laporan Pesanan</p>
    </div>

    <div class="info">
        <table>
            <tr>
                <td width="30%"><strong>Periode Laporan</strong></td>
                <td>{{ \Carbon\Carbon::parse($tanggalAwal)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d/m/Y') }}</td>
                <td width="30%"><strong>Tanggal Cetak</strong></td>
                <td>{{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</td>
            </tr>
            <tr>
                <td><strong>Total Pesanan</strong></td>
                <td>{{ $totalPesanan }}</td>
                <td><strong>Total Pendapatan</strong></td>
                <td>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Belum Dibayar</strong></td>
                <td>{{ $totalBelumBayar }}</td>
                <td></td>
                <td></td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Pesanan</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Jenis</th>
                <th>Layanan</th>
                <th>Total</th>
                <th>Status Bayar</th>
                <th>Status Pesanan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pesanan as $index => $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode_pesanan }}</td>
                    <td>{{ $item->created_at->format('d/m/Y') }}</td>
                    <td>{{ $item->pelanggan->nama_pelanggan ?? '-' }}</td>
                    <td>{{ ucfirst($item->jenis_pesanan) }}</td>
                    <td>{{ ucwords(str_replace('_', ' ', $item->jenis_layanan)) }}</td>
                    <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                    <td>
                        @if($item->status_pembayaran == 'lunas')
                            <span class="badge badge-lunas">Lunas</span>
                        @else
                            <span class="badge badge-belum">Belum Bayar</span>
                        @endif
                    </td>
                    <td>
                        @if($item->status_pesanan == 'selesai')
                            <span class="badge badge-selesai">Selesai</span>
                        @else
                            {{ ucwords(str_replace('_', ' ', $item->status_pesanan)) }}
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak dari sistem Moysbouquet | {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>