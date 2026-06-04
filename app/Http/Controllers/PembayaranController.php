<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\MetodePembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function create(Pesanan $pesanan)
    {
        if ($pesanan->jenis_pesanan === 'online') {
            $metode = MetodePembayaran::where('aktif', true)
                ->whereIn('jenis_metode', ['transfer_bank', 'ewallet'])
                ->get();
        } else {
            $metode = MetodePembayaran::where('aktif', true)
                ->where('jenis_metode', 'cash')
                ->get();
        }

        return view('admin.pembayaran.create', compact('pesanan', 'metode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pesanan_id' => 'required|exists:pesanan,id',
            'metode_pembayaran_id' => 'required|exists:metode_pembayaran,id',
            'jumlah_bayar' => 'required|numeric|min:0',
            'bukti_pembayaran' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $pesanan = Pesanan::findOrFail($request->pesanan_id);

        // Validasi jumlah bayar tidak boleh kurang dari total
        if ($request->jumlah_bayar < $pesanan->total_harga) {
            return back()
                ->withInput()
                ->withErrors([
                    'jumlah_bayar' => 'Jumlah bayar tidak boleh kurang dari total pembayaran.',
                ]);
        }

        // Upload bukti pembayaran
        $bukti = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $bukti = $request->file('bukti_pembayaran')
                ->store('pembayaran', 'public');
        }

        $kembalian = $request->jumlah_bayar - $pesanan->total_harga;

        // Simpan pembayaran
        Pembayaran::create([
            'pesanan_id' => $pesanan->id,
            'metode_pembayaran_id' => $request->metode_pembayaran_id,
            'jumlah_bayar' => $request->jumlah_bayar,
            'tanggal_bayar' => now(),
            'status_verifikasi' => 'valid', // Langsung valid karena admin input
            'bukti_pembayaran' => $bukti,
        ]);

        // Update status pesanan
        $pesanan->update([
            'status_pembayaran' => 'lunas',
            'status_pesanan' => 'diproses',
        ]);

        // Redirect ke halaman detail pesanan
        return redirect()
            ->route('admin.pesanan.show', $pesanan->id)
            ->with('success', 'Pembayaran berhasil! Kembalian: Rp ' . number_format($kembalian, 0, ',', '.'));
    }

    public function updateVerifikasi(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:menunggu_verifikasi,valid,ditolak',
            'catatan_verifikasi' => 'nullable|string',
        ]);

        DB::beginTransaction();
        
        try {
            $pembayaran->update([
                'status_verifikasi' => $request->status_verifikasi,
                'catatan_verifikasi' => $request->catatan_verifikasi,
            ]);
            
            if ($request->status_verifikasi === 'valid') {
                $pembayaran->pesanan->update([
                    'status_pembayaran' => 'lunas',
                    'status_pesanan' => 'diproses',
                ]);
            } elseif ($request->status_verifikasi === 'ditolak') {
                $pembayaran->pesanan->update([
                    'status_pembayaran' => 'ditolak',
                ]);
            }
            
            DB::commit();
            
            // Redirect ke detail pesanan
            return redirect()
                ->route('admin.pesanan.show', $pembayaran->pesanan->id)
                ->with('success', 'Status verifikasi berhasil diperbarui.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}