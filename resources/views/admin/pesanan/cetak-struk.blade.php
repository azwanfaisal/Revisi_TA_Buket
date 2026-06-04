<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pesanan - {{ $pesanan->kode_pesanan }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            background: #e5e7eb;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .struk {
            max-width: 400px;
            width: 100%;
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        
        .struk-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .struk-header h1 {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 2px;
        }
        
        .struk-header p {
            font-size: 10px;
            opacity: 0.7;
            margin-top: 4px;
        }
        
        .struk-body {
            padding: 20px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 12px;
        }
        
        .info-label {
            color: #6b7280;
        }
        
        .info-value {
            font-weight: 600;
            color: #1f2937;
        }
        
        .divider {
            border-top: 1px dashed #e5e7eb;
            margin: 12px 0;
        }
        
        .divider-solid {
            border-top: 2px solid #1f2937;
            margin: 12px 0;
        }
        
        .items-table {
            width: 100%;
            font-size: 11px;
            margin: 10px 0;
        }
        
        .items-table th {
            text-align: left;
            padding-bottom: 5px;
            border-bottom: 1px solid #e5e7eb;
            color: #6b7280;
            font-weight: normal;
        }
        
        .items-table td {
            padding: 4px 0;
        }
        
        .items-table td:last-child {
            text-align: right;
        }
        
        .items-table td:nth-child(2) {
            text-align: center;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 14px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #1f2937;
        }
        
        .footer {
            text-align: center;
            padding: 16px;
            background: #f9fafb;
            font-size: 10px;
            color: #6b7280;
        }
        
        .thankyou {
            text-align: center;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px dashed #e5e7eb;
        }
        
        .thankyou p {
            font-size: 12px;
            font-weight: bold;
            color: #059669;
        }
        
        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .status-lunas {
            background: #d1fae5;
            color: #065f46;
        }
        
        .print-btn {
            background: #1f2937;
            color: white;
            border: none;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s;
        }
        
        .print-btn:hover {
            background: #374151;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .print-btn {
                display: none;
            }
            .struk {
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    <div class="struk">
        <div class="struk-header">
            <h1>MOYSBOUQUET</h1>
            <p>Buket Cantik untuk Momen Spesialmu</p>
            <p>Jl. Contoh No. 123, Kota</p>
            <p>Telp: +62 812 3456 7890</p>
        </div>

        <div class="struk-body">
            {{-- Informasi Pesanan --}}
            <div class="info-row">
                <span class="info-label">Kode Pesanan</span>
                <span class="info-value">{{ $pesanan->kode_pesanan }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($pesanan->tanggal_pesan)->translatedFormat('d/m/Y H:i') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Jenis Pesanan</span>
                <span class="info-value">{{ ucfirst($pesanan->jenis_pesanan) }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value"><span class="status-badge status-lunas">LUNAS</span></span>
            </div>

            <div class="divider"></div>

            {{-- Informasi Pelanggan --}}
            <div class="info-row">
                <span class="info-label">Nama</span>
                <span class="info-value">{{ $pesanan->pelanggan->nama_pelanggan ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">No HP</span>
                <span class="info-value">{{ $pesanan->pelanggan->no_hp ?? '-' }}</span>
            </div>
            @if($pesanan->pelanggan->email)
            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $pesanan->pelanggan->email }}</span>
            </div>
            @endif

            <div class="divider"></div>

            {{-- Detail Item --}}
            @if($pesanan->jenis_layanan === 'produk_biasa')
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesanan->detailPesanan as $item)
                            <tr>
                                <td>{{ $item->nama_produk }}</td>
                                <td>{{ $item->jumlah }}</td>
                                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @elseif($pesanan->jenis_layanan === 'custom_uang')
                {{-- Info Custom Uang --}}
                <div class="info-row">
                    <span class="info-label">Jenis Custom</span>
                    <span class="info-value">Buket Uang</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nominal Uang</span>
                    <span class="info-value">Rp {{ number_format($pesanan->detailCustom->nominal_uang ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Jumlah Lembar</span>
                    <span class="info-value">{{ $pesanan->detailCustom->jumlah_lembar_uang ?? 0 }} lembar</span>
                </div>
                
                @if($pesanan->detailCustom->warna_tema || $pesanan->detailCustom->warna_wrapping || $pesanan->detailCustom->ukuran_buket)
                    <div class="divider"></div>
                    <div class="info-row">
                        <span class="info-label">Warna Tema</span>
                        <span class="info-value">{{ $pesanan->detailCustom->warna_tema ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Warna Wrapping</span>
                        <span class="info-value">{{ $pesanan->detailCustom->warna_wrapping ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Ukuran Buket</span>
                        <span class="info-value">{{ $pesanan->detailCustom->ukuran_buket ?? '-' }}</span>
                    </div>
                @endif

                @if($pesanan->detailItemCustom->count() > 0)
                    <div class="divider"></div>
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>Item Tambahan</th>
                                <th>Qty</th>
                                <th>Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pesanan->detailItemCustom as $item)
                                <tr>
                                    <td>{{ $item->itemStok->nama_item }}</td>
                                    <td>{{ $item->jumlah_pakai }}</td>
                                    <td>Rp {{ number_format($item->harga_item, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            @endif

            <div class="divider"></div>

            {{-- Ringkasan Harga --}}
            @php
                if ($pesanan->jenis_layanan === 'custom_uang') {
                    $totalUang = ($pesanan->detailCustom->nominal_uang ?? 0) * ($pesanan->detailCustom->jumlah_lembar_uang ?? 0);
                    $totalItem = $pesanan->detailItemCustom->sum('subtotal_item');
                    $biayaJasa = $pesanan->detailCustom->estimasi_harga ?? 0;
                    $ongkir = $pesanan->ongkir ?? 0;
                    $subtotal = $totalUang + $totalItem;
                    $totalSemua = $subtotal + $biayaJasa + $ongkir;
                } else {
                    $subtotal = $pesanan->subtotal;
                    $ongkir = $pesanan->ongkir ?? 0;
                    $totalSemua = $pesanan->total_harga;
                }
            @endphp

            @if($pesanan->jenis_layanan === 'custom_uang')
                <div class="info-row">
                    <span class="info-label">Total Uang</span>
                    <span class="info-value">Rp {{ number_format($totalUang, 0, ',', '.') }}</span>
                </div>
                @if($totalItem > 0)
                <div class="info-row">
                    <span class="info-label">Item Tambahan</span>
                    <span class="info-value">Rp {{ number_format($totalItem, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="info-row">
                    <span class="info-label">Biaya Jasa</span>
                    <span class="info-value">Rp {{ number_format($biayaJasa, 0, ',', '.') }}</span>
                </div>
            @endif

            @if($ongkir > 0)
                <div class="info-row">
                    <span class="info-label">Ongkos Kirim</span>
                    <span class="info-value">Rp {{ number_format($ongkir, 0, ',', '.') }}</span>
                </div>
            @endif

            <div class="total-row">
                <span>TOTAL</span>
                <span>Rp {{ number_format($totalSemua, 0, ',', '.') }}</span>
            </div>

            {{-- Informasi Pembayaran --}}
            @if($pesanan->pembayaran)
                <div class="divider"></div>
                <div class="info-row">
                    <span class="info-label">Metode Bayar</span>
                    <span class="info-value">{{ $pesanan->pembayaran->metodePembayaran->nama_metode ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tgl Bayar</span>
                    <span class="info-value">{{ $pesanan->pembayaran->tanggal_bayar ? \Carbon\Carbon::parse($pesanan->pembayaran->tanggal_bayar)->translatedFormat('d/m/Y H:i') : '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Jumlah Bayar</span>
                    <span class="info-value">Rp {{ number_format($pesanan->pembayaran->jumlah_bayar, 0, ',', '.') }}</span>
                </div>
                @if($pesanan->pembayaran->nama_pengirim)
                <div class="info-row">
                    <span class="info-label">Nama Pengirim</span>
                    <span class="info-value">{{ $pesanan->pembayaran->nama_pengirim }}</span>
                </div>
                @endif
            @endif

            @if($pesanan->catatan_pesanan)
                <div class="divider"></div>
                <div class="info-row">
                    <span class="info-label">Catatan</span>
                    <span class="info-value">{{ $pesanan->catatan_pesanan }}</span>
                </div>
            @endif

            <div class="thankyou">
                <p>Terima Kasih!</p>
                <p style="font-size: 9px; margin-top: 8px;">Buket cantik untuk momen spesialmu</p>
            </div>
        </div>

        <div class="footer">
            <p>Simpan struk ini sebagai bukti pembayaran</p>
            <p>Scan QR Code untuk cek pesanan</p>
        </div>

        <button class="print-btn" onclick="window.print()">
            🖨️ Cetak Struk
        </button>
    </div>
</body>
</html>