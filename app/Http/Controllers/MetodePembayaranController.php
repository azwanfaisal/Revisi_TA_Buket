<?php

namespace App\Http\Controllers;

use App\Models\MetodePembayaran;
use Illuminate\Http\Request;

class MetodePembayaranController extends Controller
{
    public function index()
    {
        $metodePembayaran = MetodePembayaran::latest()->paginate(10);

        return view('admin.metode_pembayaran.index', compact('metodePembayaran'));
    }

    public function create()
    {
        return view('admin.metode_pembayaran.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_metode' => 'required|string|max:255',
            'jenis_metode' => 'required|in:transfer_bank,ewallet,cash',
            'nomor_tujuan' => 'nullable|string|max:255',
            'nama_pemilik' => 'nullable|string|max:255',
            'nama_bank' => 'nullable|string|max:255',
            'aktif' => 'required|boolean',
        ]);

        MetodePembayaran::create($validated);

        return redirect()
            ->route('admin.metode-pembayaran.index')
            ->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    public function edit(MetodePembayaran $metodePembayaran)
    {
        return view('admin.metode_pembayaran.edit', compact('metodePembayaran'));
    }

    public function update(Request $request, MetodePembayaran $metodePembayaran)
    {
        $validated = $request->validate([
            'nama_metode' => 'required|string|max:255',
            'jenis_metode' => 'required|in:transfer_bank,ewallet,cash',
            'nomor_tujuan' => 'nullable|string|max:255',
            'nama_pemilik' => 'nullable|string|max:255',
            'nama_bank' => 'nullable|string|max:255',
            'aktif' => 'required|boolean',
        ]);

        $metodePembayaran->update($validated);

        return redirect()
            ->route('admin.metode-pembayaran.index')
            ->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    public function destroy(MetodePembayaran $metodePembayaran)
    {
        $metodePembayaran->delete();

        return redirect()
            ->route('admin.metode-pembayaran.index')
            ->with('success', 'Metode pembayaran berhasil dihapus.');
    }
}