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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->integer('jumlah')->default(0);
            $table->integer('berat')->default(0);
            $table->integer('harga');
            $table->dateTime('tanggal_produksi');
            $table->string('foto')->nullable();
            $table->string('kategori')->nullable()->default('satuan');
            $table->enum('status', ['tersedia', 'tidak tersedia'])->default('tersedia');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
