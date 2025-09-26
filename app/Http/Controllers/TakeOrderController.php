<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Str;
use App\Models\OrderProduct;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Finance;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Auth;

class TakeOrderController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $orderProducts = OrderProduct::where('order_id',  session('order_id'))->get();
        $totalPembayaran = $orderProducts->sum('total_harga');

        return view('dashboard.take-orders.index', compact('products', 'orderProducts', 'totalPembayaran'));
    }

    public function OrderProductStore(Request $request)
    {
        $request->validate([
         'product_id' => 'required|exists:products,id',
         'jumlah'     => 'required|numeric|min:1',
         'total_harga' => 'required|numeric|min:1',
        ]);

        $produdcts = session(['OrderProducts' => []]);

        $user = \App\Models\User::firstOrCreate(
            ['name' => 'pelanggan' ],
            ['role_id' => 4]
        );

        

        $order = Order::firstOrCreate(
            ['id' => session('order_id')],
            [
                'pelanggan_id' => $user->id,
                'kode_pemesanan'     =>  'ORD-' . strtoupper(uniqid()),
                'kasir_id'       => Auth::user()->id,
                'opsi_pemesanan'     => $request->opsi_pemesanan,
                'metode_pembayaran'  => $request->metode_pembayaran,
                'tanggal_pemesanan'  => now(),
                'tanggal_pengiriman' => $request->tanggal_pengiriman,
                'status_pemesanan'    => 'belum dibayar',
                'metode_pembayaran'  => 'tunai',
            ]
        );


        $order->orderProducts()->create([
            'order_id'    => $order->id,
            'product_id'  => $request->product_id,
            'jumlah'      => $request->jumlah,
            'harga'       => $request->total_harga,
            'total_harga' => $request->total_harga
        ]);

        // $produdcts['nama_produk'][] = $request->product_name;
        // $produdcts['jumlah'][] = $request->jumlah;
        // $produdcts['harga'][] = Product::find($request->product_id)->harga;
        session(['order_id' => $order->id]);

        toast('Produk berhasil ditambahkan di pemesanan.', 'success');

        return redirect()->route('takeOrders.index')->with('success', 'Order berhasil dibuat.');
    }

    public function PembayaranDitempat(Request $request, Order $order)
    {

        // dd($request->all());

        // if ($request->dibayar < $order->total_bayar) {
        //     return redirect()->back()->withErrors(['dibayar' => 'Jumlah yang dibayar tidak boleh kurang dari total bayar.']);
        // }

        $request->validate([
            'name' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'phone' => 'required|numeric|min:10',
            'opsi_pemesanan' => 'required|string|max:255',
            'metode_pembayaran' => 'required|string|max:255',
            'status_pembayaran' => 'required|string|max:255',
            'tanggal_pemesanan' => 'required|date',
            'tanggal_pesanan_dikirim' => 'nullable|date',
            'tanggal_pesanan_diterima' => 'nullable|date',
            'total_bayar' => 'nullable|numeric|min:0',
            'dibayar' => 'nullable|numeric|min:0',
            'kembalian' => 'nullable|numeric|min:0'

        ]);
        
        $order->dibayar = (int) $request->dibayar ?? 0;
        $order->kembalian = (int) $request->kembalian ?? 0;
        $order->total_bayar = (int) $request->total_bayar;
        $order->opsi_pemesanan = $request->opsi_pemesanan;
        $order->status_pemesanan = $request->status_pembayaran;
        $order->metode_pembayaran = $request->metode_pembayaran;
        $order->tanggal_pesanan_dikirim = $request->tanggal_pesanan_dikirim;  
        $order->tanggal_pesanan_diterima = $request->tanggal_pesanan_diterima; 
        $order->tanggal_pemesanan = $request->tanggal_pemesanan;
        $order->status_pemesanan = $request->status_pembayaran;
        

        $order->save();



        if($order->status_pemesanan == 'dibayar' && $order->opsi_pemesanan == 'ditempat'){
            $order->tanggal_pesanan_diterima = now();
            $order->save();
        }


        $order->pelanggan()->update([
            'name' => $request->name,
            'alamat' => $request->alamat,
            'phone' => $request->phone
        ]);





        session()->forget('order_id');


        alert('Success', 'Pemesanan ditempat berhasil dibayar', 'success');

        return redirect()->route('orders.index');
    }
}
