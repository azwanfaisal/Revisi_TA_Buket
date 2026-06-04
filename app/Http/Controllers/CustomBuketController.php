<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pelanggan;
use App\Models\DetailCustom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomBuketController extends Controller
{
    public function create()
    {
        return view('publik.custom.create');
    }

    public function store(Request $request)
    {
          try {
        echo "<div style='background: #f0f0f0; padding: 20px; margin: 20px; border: 2px solid red;'>";
        echo "<h2>DEBUG UPLOAD FILE</h2>";
        
        echo "<h3>1. Cek apakah ada file:</h3>";
        $hasFile = $request->hasFile('foto_referensi');
        echo "Hasil: " . ($hasFile ? "<span style='color:green'>TRUE ✅</span>" : "<span style='color:red'>FALSE ❌</span>") . "<br>";
        
        if ($hasFile) {
            $file = $request->file('foto_referensi');
            echo "<h3>2. Detail File:</h3>";
            echo "Nama asli: " . $file->getClientOriginalName() . "<br>";
            echo "Ekstensi: " . $file->getClientOriginalExtension() . "<br>";
            echo "Ukuran: " . $file->getSize() . " bytes<br>";
            echo "Mime Type: " . $file->getMimeType() . "<br>";
            echo "Error: " . $file->getError() . "<br>";
            echo "Valid: " . ($file->isValid() ? "Yes" : "No") . "<br>";
        } else {
            echo "<h3>2. Semua file yang diterima:</h3>";
            echo "<pre>";
            print_r($request->allFiles());
            echo "</pre>";
        }
        
        echo "<h3>3. Data Request Lainnya:</h3>";
        echo "<pre>";
        print_r($request->except(['_token', 'foto_referensi']));
        echo "</pre>";
        
        echo "<h3>4. Cek Form Method dan Content Type:</h3>";
        echo "Method: " . $request->method() . "<br>";
        echo "Content Type: " . $request->header('Content-Type') . "<br>";
        
        echo "</div>";
    } catch (\Exception $e) {
        echo "<div style='background: red; color: white; padding: 20px;'>";
        echo "ERROR: " . $e->getMessage();
        echo "</div>";
    }
    
    exit();
        // DEBUG: Cek request
        // Hapus tanda komentar untuk debugging
        // dd($request->all(), $request->hasFile('foto_referensi'));
        
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
            'jenis_pesanan' => 'required|in:offline,online',
            'tanggal_ambil' => 'nullable|date',
            'tanggal_kirim' => 'nullable|date',
            'alamat_pengiriman' => 'nullable|string',
            'catatan_pesanan' => 'nullable|string',

            'jenis_custom' => 'required|in:bunga,uang',

            'jenis_bunga' => 'nullable|string|max:255',
            'jumlah_bunga' => 'nullable|integer|min:1',

            'nominal_uang' => 'nullable|numeric|min:0',
            'jumlah_lembar_uang' => 'nullable|integer|min:1',

            'warna_tema' => 'nullable|string|max:255',
            'warna_wrapping' => 'nullable|string|max:255',
            'ukuran_buket' => 'nullable|string|max:255',
            'referensi_bentuk' => 'nullable|string|max:255',
            'foto_referensi' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'aksesoris_tambahan' => 'nullable|string',
            'teks_kartu_ucapan' => 'nullable|string',
            'catatan_custom' => 'nullable|string',
            'estimasi_harga' => 'nullable|numeric|min:0',
            'ongkir' => 'nullable|numeric|min:0',
        ]);

        // Proses upload file
        $fotoReferensiPath = null;
        
        if ($request->hasFile('foto_referensi')) {
            $file = $request->file('foto_referensi');
            
            if ($file->isValid()) {
                // Generate nama unik untuk file
                $filename = time() . '_' . $file->getClientOriginalName();
                
                // Simpan ke storage
                $fotoReferensiPath = $file->storeAs('referensi-bentuk', $filename, 'public');
                
                // Simpan ke session untuk notifikasi sukses
                session()->flash('upload_status', 'File berhasil diupload: ' . $filename);
            } else {
                session()->flash('upload_error', 'File tidak valid');
            }
        } else {
            session()->flash('upload_error', 'Tidak ada file yang diupload');
        }

        try {
            $pelanggan = Pelanggan::firstOrCreate(
                ['no_hp' => $validated['no_hp']],
                [
                    'nama_pelanggan' => $validated['nama_pelanggan'],
                    'email' => $validated['email'] ?? null,
                    'alamat' => $validated['alamat'] ?? null,
                ]
            );

            $kodePesanan = 'CST-' . date('Ymd') . '-' . strtoupper(uniqid());

            $estimasiHarga = $validated['estimasi_harga'] ?? 0;
            
            if ($validated['jenis_custom'] === 'uang') {
                $totalUang = ($validated['nominal_uang'] ?? 0) * ($validated['jumlah_lembar_uang'] ?? 0);
                $estimasiHarga += $totalUang;
            }
            
            $ongkir = ($validated['jenis_pesanan'] === 'online') ? ($validated['ongkir'] ?? 0) : 0;
            $totalHarga = $estimasiHarga + $ongkir;

            $pesanan = Pesanan::create([
                'kode_pesanan' => $kodePesanan,
                'pelanggan_id' => $pelanggan->id,
                'tanggal_pesan' => now(),
                'jenis_pesanan' => $validated['jenis_pesanan'],
                'jenis_layanan' => $validated['jenis_custom'] === 'bunga' ? 'custom_bunga' : 'custom_uang',
                'status_pesanan' => $validated['jenis_pesanan'] === 'online' ? 'menunggu_pembayaran' : 'diproses',
                'status_pembayaran' => 'belum_bayar',
                'subtotal' => $estimasiHarga,
                'ongkir' => $ongkir,
                'total_harga' => $totalHarga,
                'tanggal_ambil' => $validated['tanggal_ambil'] ?? null,
                'tanggal_kirim' => $validated['tanggal_kirim'] ?? null,
                'alamat_pengiriman' => $validated['alamat_pengiriman'] ?? null,
                'catatan_pesanan' => $validated['catatan_pesanan'] ?? null,
            ]);

            // Buat detail custom dengan foto_referensi
            $detailCustom = DetailCustom::create([
                'pesanan_id' => $pesanan->id,
                'jenis_custom' => $validated['jenis_custom'],
                'jenis_bunga' => $validated['jenis_bunga'] ?? null,
                'jumlah_bunga' => $validated['jumlah_bunga'] ?? null,
                'nominal_uang' => $validated['nominal_uang'] ?? null,
                'jumlah_lembar_uang' => $validated['jumlah_lembar_uang'] ?? null,
                'warna_tema' => $validated['warna_tema'] ?? null,
                'warna_wrapping' => $validated['warna_wrapping'] ?? null,
                'ukuran_buket' => $validated['ukuran_buket'] ?? null,
                'referensi_bentuk' => $validated['referensi_bentuk'] ?? null,
                'foto_referensi' => $fotoReferensiPath, // ← Ini harusnya terisi
                'aksesoris_tambahan' => $validated['aksesoris_tambahan'] ?? null,
                'teks_kartu_ucapan' => $validated['teks_kartu_ucapan'] ?? null,
                'catatan_custom' => $validated['catatan_custom'] ?? null,
                'estimasi_harga' => $estimasiHarga,
                'harga_final' => $estimasiHarga,
            ]);

            // Redirect dengan informasi upload
            if ($validated['jenis_pesanan'] === 'online') {
                return redirect()
                    ->route('pembayaran.show', $pesanan->kode_pesanan)
                    ->with('success', 'Pesanan custom berhasil dibuat. Foto referensi: ' . ($fotoReferensiPath ?? 'Tidak ada'));
            }

            return redirect()
                ->route('beranda')
                ->with('success', 'Pesanan custom berhasil dibuat. Foto referensi: ' . ($fotoReferensiPath ?? 'Tidak ada'));

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}