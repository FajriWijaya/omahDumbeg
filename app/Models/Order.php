<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use \Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'kode_pemesanan',
        'pelanggan_id',
        'kasir_id',
        'kurir_id',
        'tanggal_pemesanan',
        'tanggal_pesanan_diterima',
        'total_bayar',
        'total_ongkir',
        'status_pemesanan',
        'dibayar',
        'tanggal_pembayaran',
        'kembalian',
        'no_resi',
        'penerimaan_pesanan',
        'status_pengiriman',
        'metode_pembayaran',
        'opsi_pemesanan',
        'catatan',

    ];
    
  
    

    public function pelanggan()
    {
        return $this->belongsTo(User::class, 'pelanggan_id');
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    public function kurir()
    {
        return $this->belongsTo(User::class, 'kurir_id');
    }

    public function orderProducts()
    {
        return $this->hasMany(OrderProduct::class);
    }

   public function scopeStatus($query, $status)
    {
        return $query->where('status_pemesanan', $status);
    }

    // 🔍 Scope filter berdasarkan metode pembayaran
    public function scopeOpsi($query, $metode)
    {
        return $query->where('opsi_pemesanan', $metode);
    }

    // 🔍 Scope filter berdasarkan rentang tanggal
    public function scopeTanggalPemesanan($query, $awal, $akhir)
    {
        return $query->whereBetween('tanggal_pemesanan', [$awal, $akhir]);
    }
    public function scopeTanggalPengiriman($query, $awal, $akhir)
    {
        return $query->whereBetween('tanggal_pesanan_dikirim', [$awal, $akhir]);
    }
    public function scopeTanggalDiterima($query, $awal, $akhir)
    {
        return $query->whereBetween('tanggal_pesanan_diterima', [$awal, $akhir]);
    }
}
