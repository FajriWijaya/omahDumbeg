<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $listPaketProducts = Product::where('kategori',  'paket')->limit(8)->get();
        $listSatuanProducts = Product::where('kategori', 'satuan')->limit(5)->get();
        $bestSellers = Product::withSum('orderProducts', 'jumlah') // jumlah terjual
            ->orderByDesc('order_products_sum_jumlah')
            ->having('order_products_sum_jumlah', '>', 0) // hanya yang terjual
            ->take(10) // ambil 10 produk terlaris
            ->get();

        

        return view('pelanggan.home', compact('products', 'listPaketProducts', 'listSatuanProducts', 'bestSellers'));
    }
}
