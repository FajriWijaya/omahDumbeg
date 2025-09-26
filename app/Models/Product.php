<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
        'jumlah',
        'berat',
        'harga',
        'tanggal_produksi',
        'status',
        'foto',
        'kategori',
    ];

    public function orderProducts()
    {
        return $this->hasMany(OrderProduct::class, 'product_id');
    }

    // public function getAtributeWhereProductBestSeller()
    // {
    //     return $this->withSum('orderProducts', 'jumlah') // jumlah terjual
    //         ->orderByDesc('order_products_sum_jumlah')
    //         ->having('order_products_sum_jumlah', '>', 0) // hanya yang terjual
    //         ->take(10); // ambil 10 produk terlaris
    // }
}
