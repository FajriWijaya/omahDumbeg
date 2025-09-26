<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Str;
use App\Models\OrderProduct;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PenerimaanPesananController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Keranjang kosong. Silakan tambahkan item sebelum checkout.');
        }
        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += $item['harga'] * $item['jumlah'];
            $itemDetails[] = [
                'id'       => $item['id'],
                'price'    => (int) $item['harga'],
                'quantity' => $item['jumlah'],
                'name'     => substr($item['nama'], 0, 50),
                'berat' => (int) $item['berat']
            ];
        }

        if (!session()->has('kode_pemesanan')) {
            $order = Order::create([
                'kode_pemesanan'   => 'ORD-' . Str::upper(Str::random(5)),
                'tanggal_pemesanan' => now(),
                'total_bayar'       => $totalAmount,
                'status_pemesanan'  => 'belum dibayar',
                'penerimaan_pesanan' => false
            ]);

            session(['kode_pemesanan' => $order->kode_pemesanan]);
        } else {
            $order = Order::where('kode_pemesanan', session('kode_pemesanan'))->first();
        }

        // session(['kode_pemesanan' => $order->kode_pemesanan]);

        foreach ($cart as $itemId => $item) {
            $orderProduct = OrderProduct::firstOrCreate(
                [
                    'order_id' => $order->id,
                    'product_id' => $item['id']
                ],
                [

                    'product_id' => $item['id'],
                    'opsi_pemesanan' => request()->opsi_pemesanan,
                    'jumlah' => $item['jumlah'],
                    'harga' => $item['harga'] * $item['jumlah'],
                    'total_harga' => $item['harga'] * $item['jumlah'],
                    'total_ongkir' => session('ongkir'),
                    'catatan' => $item['catatan'] ?? null,
                    'dibayar' => $item['harga'] * $item['jumlah'],
                    'kembalian' => 0
                ]
            );
            $orderProduct->product->jumlah -= $item['jumlah'];
            if ($orderProduct->product->jumlah == 0) {
                $orderProduct->product->status = 'tidak tersedia';
            }
            $orderProduct->product->save();
        }

        $pesanan_diterima =  $order->penerimaan_pesanan;

        
      if(request()->has('opsi_pemesanan')){
        session(['opsi_pemesanan' => request()->opsi_pemesanan]);
      } 

     

        session(['pesanan_diterima', $pesanan_diterima]);


        if ($order->status_pemesanan == 'ditolak') {
            session()->forget('kode_pemesanan');
            return redirect()->route('cart')->with('error', 'Pesanan Anda ditolak oleh penjual. Silakan buat pesanan baru.');
            session()->forget('checkout');
        }


        return view('pelanggan.penerimaan-pesanan', compact('order'));
    }
}
