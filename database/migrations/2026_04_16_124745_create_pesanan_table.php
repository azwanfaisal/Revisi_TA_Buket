<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan')->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->cascadeOnDelete();
            $table->dateTime('tanggal_pesan');

            $table->enum('jenis_pesanan', ['offline', 'online']);
            $table->enum('jenis_layanan', ['produk_biasa', 'custom_bunga', 'custom_uang']);

            $table->enum('status_pesanan', [
                'menunggu_pembayaran',
                'menunggu_verifikasi',
                'diproses',
                'siap_diambil',
                'siap_dikirim',
                'dikirim',
                'selesai',
                'dibatalkan'
            ])->default('menunggu_pembayaran');

            $table->enum('status_pembayaran', [
                'belum_bayar',
                'menunggu_verifikasi',
                'lunas',
                'ditolak'
            ])->default('belum_bayar');

            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('ongkir', 12, 2)->default(0);
            $table->decimal('total_harga', 12, 2)->default(0);

            $table->date('tanggal_ambil')->nullable();
            $table->date('tanggal_kirim')->nullable();
            $table->text('alamat_pengiriman')->nullable();
            $table->text('catatan_pesanan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};