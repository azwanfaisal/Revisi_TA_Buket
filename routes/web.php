<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\KategoriProdukController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ItemStokController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\MetodePembayaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Customer\PesananController as CustomerPesananController;
use App\Http\Controllers\Customer\ProdukCustomerController;
use App\Http\Controllers\Customer\CustomBuketController;
use App\Http\Controllers\Customer\CekPesananController;
use App\Http\Controllers\Customer\PesananSayaController;
use App\Http\Controllers\Customer\PembayaranController as CustomerPembayaranController;

/*
|--------------------------------------------------------------------------
| WELCOME / HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

/*
|--------------------------------------------------------------------------
| CUSTOMER
|--------------------------------------------------------------------------
*/

Route::get('/produk', [ProdukCustomerController::class, 'index'])->name('produk.index');
Route::get('/produk/{id}', [ProdukCustomerController::class, 'show'])->name('produk.show');

Route::get('/cek-pesanan', [CekPesananController::class, 'index'])->name('cek-pesanan.index');
Route::post('/cek-pesanan', [CekPesananController::class, 'show'])->name('cek-pesanan.show');

Route::middleware('auth')->group(function () {
    Route::get('/custom-buket', [CustomBuketController::class, 'create'])->name('custom.create');
    Route::post('/custom-buket', [CustomBuketController::class, 'store'])->name('custom.store');

    Route::get('/pesan', [CustomerPesananController::class, 'create'])->name('customer.pesanan.create');
    Route::post('/pesan', [CustomerPesananController::class, 'store'])->name('customer.pesanan.store');

    Route::get('/pesanan-saya', [PesananSayaController::class, 'index'])->name('pesanan-saya.index');
    Route::get('/pesanan-saya/{pesanan}', [PesananSayaController::class, 'show'])->name('pesanan-saya.show');
    Route::get('/pembayaran/{kodePesanan}', [CustomerPembayaranController::class, 'create'])->name('customer.pembayaran.create');
    Route::post('/pembayaran/store', [CustomerpembayaranController::class, 'store'])->name('customer.pembayaran.store');
});

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:owner,admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('kategori-produk', KategoriProdukController::class);
        Route::resource('produk', ProdukController::class);
        Route::resource('item-stok', ItemStokController::class);
        Route::resource('pelanggan', PelangganController::class);
        Route::resource('pesanan', PesananController::class);
        Route::resource('metode-pembayaran', MetodePembayaranController::class);

        // Pembayaran routes
        Route::get('/pembayaran/{pesanan}/create', [PembayaranController::class, 'create'])->name('pembayaran.create');
        Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
        
        // Update verifikasi pembayaran
        Route::put('/pembayaran/{pembayaran}/update-verifikasi', [PembayaranController::class, 'updateVerifikasi'])->name('pembayaran.update-verifikasi');
        
        //        
        // Set harga custom
        Route::put('/pesanan/{pesanan}/set-harga', [PesananController::class, 'setHarga'])->name('pesanan.set-harga');
        Route::get('/pesanan/{pesanan}/cetak-struk', [PesananController::class, 'cetakStruk'])->name('pesanan.cetak-struk');
        Route::put('/pesanan/{pesanan}/update-status', [PesananController::class, 'updateStatus'])->name('pesanan.update-status');
// Di dalam group admin
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
        Route::get('/laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.export-excel');
});

require __DIR__ . '/auth.php';