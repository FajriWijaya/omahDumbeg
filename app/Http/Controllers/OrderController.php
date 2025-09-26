<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Finance;
use App\Models\Product;
use App\Models\OrderProduct;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        if (request()->session()->has('order_id')) {
            request()->session()->forget('order_id');
        }

        if (Auth::user()->role_id == 3) {
            $orders = Order::with('pelanggan', 'kasir', 'kurir',  'orderProducts.product')->where('opsi_pemesanan', 'diantar')->orderBy('created_at', 'desc')->get();
            return view('dashboard.orders.index', compact('orders'));
        }

        $range_tanggal_pemesanan = $request->range_tanggal_pemesanan;
        $range_tanggal_dikirim = $request->range_tanggal_dikirim;
        $range_tanggal_diterima = $request->range_tanggal_diterima;
        $status_pemesanan = $request->status_pemesanan;
        $opsi_pemesanan = $request->opsi_pemesanan;



        // dd($range_tanggal_pemesanan, $range_tanggal_dikirim, $range_tanggal_diterima);

        $dates_pemesanan = explode(' to ', $range_tanggal_pemesanan);
        $dates_dikirim = explode(' to ', $range_tanggal_dikirim);
        $dates_diterima = explode(' to ', $range_tanggal_diterima);

        $query = \App\Models\Order::query();

        if ($request->filled('status_pemesanan')) {
            $query->where('status_pemesanan', $request->status_pemesanan);
        }

        if ($request->filled('opsi_pemesanan')) {
            $query->where('opsi_pemesanan', $request->opsi_pemesanan);
        }

        if ($request->filled('range_tanggal_pemesanan') && $request->filled('range_tanggal_dikirim') && $request->filled('range_tanggal_diterima')) {
            $query->TanggalPemesanan($dates_pemesanan[0], $dates_pemesanan[1])
                ->TanggalPengiriman($dates_dikirim[0], $dates_dikirim[1])
                ->TanggalDiterima($dates_diterima[0], $dates_diterima[1]);
        }


        // Urutkan & load relasi
        $orders = $query->with('orderProducts.product', 'pelanggan')
            ->get();
        $title = 'Delete User!';
        $text = "Are you sure you want to delete?";
        confirmDelete($title, $text);
        return view('dashboard.orders.index', compact('orders'));
    }

    public function lastUpdate()
    {
        $last = Order::latest('updated_at')->first();
        return response()->json([
            'updated_at' => $last?->updated_at
        ]);
    }

    public function updateStatusBayar(Order $order, Request $request)
    {
        $request->validate([
            'dibayar' => 'required|numeric|min:0|',
            'kembalian' => 'required|numeric|min:0'
        ]);

        if ($request->dibayar < $order->total_bayar) {
            return redirect()->back()->withErrors(['dibayar' => 'Jumlah yang dibayar tidak boleh kurang dari total bayar.']);
        }
        if (Auth::user()->role_id == 2 || Auth::user()->role_id == 1) {
            $order->kasir_id = Auth::user()->id;
        }
        $order->status_pemesanan = 'dibayar';
        $order->dibayar = (int) $request->dibayar;
        $order->kembalian = (int) $request->kembalian;
        $order->save();

        toast('Pemesanan sudah dibayar.', 'success');

        return redirect()->route('orders.index');
    }

    public function updateStatuPenerimaanPesanan(Order $order, $status)
    {
        if (Auth::user()->role_id == 2 || Auth::user()->role_id == 1) {
            $order->kasir_id = Auth::user()->id;
        }
        if ($status == 'diterima') {
            $order->penerimaan_pesanan = true;
        } else {
            $order->penerimaan_pesanan = false;
            $order->status_pemesanan = $status;
        }

        $order->save();

        toast("Pemesanan $status.", 'success');

        return redirect()->route('orders.index')->with('success', 'Order status updated successfully.');
    }

    public function updateStatusAntar(Order $order, Request $request)
    {
        if (Auth::user()->role_id == 3 || Auth::user()->role_id == 1) {
            $order->kurir_id = Auth::user()->id;
        }
        $order->status_pengiriman = 'diantar';
        $order->tanggal_pesanan_dikirim = now();
        $order->save();
        toast('Pengiriman diantar.', 'success');
        return redirect()->route('orders.index')->with('success', 'Order status updated successfully.');
    }

    public function updateStatusSampai(Order $order, Request $request)
    {
        if (Auth::user()->role_id == 3 || Auth::user()->role_id == 1) {
            $order->kurir_id = Auth::user()->id;
        }
        $order->status_pengiriman = 'sampai ditempat';
        $order->save();
        toast('Pengiriman sampai ditempat.', 'success');
        return redirect()->route('orders.index')->with('success', 'Order status updated successfully.');
    }

    public function show(Order $order)
    {
        $orderProducts = OrderProduct::where('order_id', $order->id)->with('product')->get();
        return view('dashboard.orders.show', compact('order', 'orderProducts'));
    }

    public function takeOrder()
    {
        $products = Product::all();
        $orderProducts = OrderProduct::with(['order', 'product'])->get();
        return view('dashboard.orders.take', compact('products', 'orderProducts'));
    }

    public function confirmOrder(Order $order, Request $request)
    {
        if (Auth::user()->role_id == 2 || Auth::user()->role_id == 1) {
            $order->kasir_id = Auth::user()->id;
        }
        $order->status_pemesanan = 'selesai';
        $order->save();

        Finance::create([
            'nama' => 'Produk yang terjual: ' . $order->orderProducts->map(function ($item) {
                $harga = number_format($item->product->harga, 0, ',', ',');
                return $item->product->nama . ' (' . $item->jumlah . 'x Rp' . $harga . ')';
            })->implode(', '),
            'category_id' => 3,
            'nominal' => $order->total_bayar,
            'tanggal' => now(),
            'catatan' => 'Produk Terjual dari pemesanan ' . $order->kode_pemesanan,
        ]);

        toast('Pemesanan selesai.', 'success');

        return redirect()->route('orders.index');
    }

    public function addResi(Order $order, Request $request)
    {
        $request->validate([
            'no_resi' => 'required|string|max:255',
        ]);


        $order->no_resi = $request->no_resi;
        $order->status_pengiriman = 'dikirim';
        $order->save();

        toast('Resi berhasil ditambahkan.', 'success');

        return redirect()->route('orders.index');
    }

    public function chatWA(Order $order)
    {
        $phone = $order->pelanggan->phone; 

        // Hapus semua karakter non-digit
        $number = preg_replace('/\D/', '', $phone);

        // Jika diawali "0", ganti dengan "62"
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }
        $message = "Halo, saya ingin konfirmasi pesanan dengan kode: " . $order->kode_pemesanan . ". dimohan check pesanan anda di link: " . route('checkout.success', $order->kode_pemesanan);
        // rawurlencode() lebih aman, tapi di contoh di atas sudah %0A untuk newline
        $link = 'https://wa.me/' . $phone . '?text=' . rawurlencode($message);
        return redirect()->away($link);
    }

    public function destroy(Order $order)
    {
        $order->delete();
        toast('Order berhasil dihapus.', 'success');
        return redirect()->route('orders.index');
    }
}
