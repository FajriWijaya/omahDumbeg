<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pemesanan')->unique();
            $table->foreignId('pelanggan_id')->nullable()->constrained('users', 'id')->onDelete('cascade');
            $table->foreignId('kasir_id')->nullable()->constrained('users', 'id')->onDelete('cascade');
            $table->foreignId('kurir_id')->nullable()->constrained('users', 'id')->onDelete('cascade');
            $table->string('opsi_pemesanan')->nullable();
            $table->dateTime('tanggal_pemesanan');
            $table->dateTime('tanggal_pesanan_dikirim')->nullable();
            $table->dateTime('tanggal_pesanan_diterima')->nullable();
            $table->integer('total_ongkir')->nullable()->default(0);
            $table->integer('total_bayar')->default(0);
            $table->integer('dibayar')->nullable();
            $table->integer('kembalian')->nullable();
            $table->enum('status_pemesanan', [ 'belum dibayar', 'dibayar','diterima', 'selesai', 'dibatalkan', 'ditolak'])->default('belum dibayar');
            $table->boolean('penerimaan_pesanan')->default(false);
            $table->enum('status_pengiriman', [ 'belum dikirim', 'dikirim',  'diantar', 'sampai ditempat'])->nullable();
            $table->string('no_resi')->nullable();
            $table->string('metode_pembayaran')->nullable();
            $table->text('catatan')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
