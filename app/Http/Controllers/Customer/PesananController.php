<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\DetailPesanan;
use App\Models\ItemStok;
use App\Models\KomposisiProduk;
use App\Models\RiwayatStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function create()
    {
        $produk = Produk::where('aktif', true)
            ->latest()
            ->get();

        return view('customer.pesanan.create', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'email' => 'nullable|email',
            'alamat' => 'required|string',
            'catatan_pesanan' => 'nullable|string',
            'produk_id' => 'required|array',
            'produk_id.*' => 'exists:produk,id',
            'jumlah' => 'required|array',
            'jumlah.*' => 'integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            // Create or get customer
            $pelanggan = Pelanggan::firstOrCreate(
                ['no_hp' => $request->no_hp],
                [
                    'nama_pelanggan' => $request->nama_pelanggan,
                    'email' => $request->email,
                    'alamat' => $request->alamat,
                ]
            );

            // Calculate subtotal and collect details
            $subtotal = 0;
            $details = [];

            foreach ($request->produk_id as $index => $produkId) {
                $produk = Produk::findOrFail($produkId);
                $qty = $request->jumlah[$index];
                $subtotal += $produk->harga * $qty;
                $details[] = [
                    'produk' => $produk,
                    'qty' => $qty
                ];
            }

            // Create order
            $pesanan = Pesanan::create([
                'kode_pesanan' => 'PSN-' . now()->format('YmdHis') . '-' . rand(100, 999),
                'pelanggan_id' => $pelanggan->id,
                'tanggal_pesan' => now(),
                'jenis_pesanan' => 'online',
                'jenis_layanan' => 'produk_biasa',
                'status_pesanan' => 'menunggu_pembayaran',
                'status_pembayaran' => 'belum_bayar',
                'subtotal' => $subtotal,
                'ongkir' => 0,
                'total_harga' => $subtotal,
                'alamat_pengiriman' => $request->alamat,
                'catatan_pesanan' => $request->catatan_pesanan,
            ]);

            // Create order details and reduce stock from product composition
            foreach ($details as $detail) {
                $produk = $detail['produk'];
                $qty = $detail['qty'];

                // Save order detail
                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'produk_id' => $produk->id,
                    'nama_produk' => $produk->nama_produk,
                    'harga' => $produk->harga,
                    'jumlah' => $qty,
                    'subtotal' => $produk->harga * $qty,
                ]);

                // =====================
                // REDUCE STOCK FROM PRODUCT COMPOSITION
                // =====================
                $komposisi = KomposisiProduk::where('produk_id', $produk->id)->get();
                
                foreach ($komposisi as $komp) {
                    $itemStok = ItemStok::findOrFail($komp->item_stok_id);
                    $totalPengurangan = $komp->jumlah_pakai * $qty;
                    
                    // Check if stock is sufficient
                    if ($itemStok->stok < $totalPengurangan) {
                        throw new \Exception('Stok tidak cukup untuk item: ' . $itemStok->nama_item);
                    }
                    
                    // Decrease stock
                    $itemStok->decrement('stok', $totalPengurangan);
                    
                    // Record stock history
                    RiwayatStok::create([
                        'item_stok_id' => $itemStok->id,
                        'jenis_perubahan' => 'keluar',
                        'jumlah' => $totalPengurangan,
                        'keterangan' => 'Pesanan customer: ' . $produk->nama_produk . ' (Qty: ' . $qty . ')',
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('pesanan-saya.show', $pesanan->id)
                ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $pesanan = Pesanan::with(['pelanggan', 'detailPesanan.produk'])->findOrFail($id);
        
        // Pastikan pesanan milik user yang login
        if ($pesanan->pelanggan->no_hp != Auth::user()->no_hp && 
            $pesanan->pelanggan->email != Auth::user()->email) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('customer.pesanan.show', compact('pesanan'));
    }

    private function generateKodePesanan()
    {
        $tanggal = now()->format('Ymd');
        $no = Pesanan::whereDate('created_at', now())->count() + 1;

        return 'PSN-' . $tanggal . '-' . str_pad($no, 4, '0', STR_PAD_LEFT);
    }
}