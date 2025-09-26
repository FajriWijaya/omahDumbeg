<?php

namespace App\Http\Controllers;

use Midtrans\Snap;
use App\Models\User;
use Midtrans\Config;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Str;
use  Jenssegers\Agent\Agent;
use App\Models\OrderProduct;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Service\OngkirService;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class MenuController extends Controller
{
    protected $Ongkir;

    public function __construct(OngkirService $ongkir)
    {

        $this->Ongkir = $ongkir;
    }
    public function index()
    {
        if (session()->has('checkout')) {
            return redirect()->route('checkout.success', session('checkout'));
        }
        session()->forget('checkout');

        if (request()->has('search')) {
            $search = request()->input('search');
            $products = Product::where('status', 'tersedia')
                ->where('jumlah', '>', 0)
                ->where(function ($query) use ($search) {
                    $query->where('nama', 'like', '%' . $search . '%')
                        ->orWhere('kategori', 'like', '%' . $search . '%')
                        ->orWhere('deskripsi', 'like', '%' . $search . '%');
                })
                ->orderBy('created_at', 'asc')
                ->paginate(5);
            $products->appends(['search' => $search]);
            return view('pelanggan.menu', compact('products'));
        }

        if (request()->has('kategori')) {
            $kategori = request()->input('kategori');
            $products = Product::where('status', 'tersedia')
                ->where('jumlah', '>', 0)
                ->where('kategori', $kategori)
                ->orderBy('created_at', 'asc')
                ->paginate(5);
            $products->appends(['kategori' => $kategori]);
            return view('pelanggan.menu', compact('products'));
        }



        $products = Product::where('status', 'tersedia')
            ->where('jumlah', '>', 0)
            ->orderBy('created_at', 'asc')->paginate(5);

        return view('pelanggan.menu', compact('products'));
    }

    public function detailProduct(Product $product)
    {


        return view('pelanggan.detail-product', compact('product'));
    }

    public function cart()
    {
        $cart = Session::get('cart');
        return view('pelanggan.keranjang', compact('cart'));
    }

    public function addToCart(Request $request)
    {
        $menuId = $request->input('id');
        $menu = Product::find($menuId);

        if (!$menu) {
            return response()->json([
                'message' => 'Menu tidak ditemukan.'
            ]);
        }

        $cart = Session::get('cart', []);

        if (isset($cart[$menuId])) {
            // cek dulu apakah stok mencukupi
            if ($cart[$menuId]['jumlah'] + 1 > $menu->jumlah) {
                return response()->json([
                    'message' => 'Stok tidak mencukupi.'
                ]);
            }

            $cart[$menuId]['jumlah'] += 1;
        } else {
            // kalau belum ada di keranjang, cek stok juga
            if ($menu->jumlah < 1) {
                return response()->json([
                    'message' => 'Stok tidak mencukupi.'
                ]);
            }

            $cart[$menuId] = [
                'id' => $menu->id,
                'nama' => $menu->nama,
                'harga' => $menu->harga,
                'foto' => $menu->foto,
                'stok' => $menu->jumlah,
                'jumlah' => 1,
                'berat' => $menu->berat
            ];
        }



        Session::put('cart', $cart);

        return response()->json([
            'message' => 'Menu berhasil ditambahkan',
        ]);
    }

    public function removeFromCart(Request $request)
    {
        $itmId = $request->input('itemId');

        $cart = session()->get('cart', []);

        if (isset($cart[$itmId])) {
            unset($cart[$itmId]);
            session()->put('cart', $cart);
            session()->flash('success', 'Item berhasil dihapus dari keranjang.');
            return response()->json([
                'success' => true,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Item tidak ditemukan di keranjang.'
        ]);
    }

    public function updateCart(Request $request)
    {
        $itemid = $request->input('itemId');
        $jumlah = $request->input('jumlah');

        if ($jumlah <= 0) {
            return response()->json(['success' => false, 'message' => 'Jumlah tidak valid.']);
        } elseif ($jumlah > $request->input('stok')) {
            return response()->json(['success' => false, 'message' => 'Jumlah melebihi stok yang tersedia.']);
        }
        $cart = session()->get('cart', []);
        if (isset($cart[$itemid])) {
            $cart[$itemid]['jumlah'] = $jumlah;
            session()->put('cart', $cart);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false]);
    }

    public function clearCart()
    {
        Session::forget('cart');
        return redirect()->route('menu')->with('success', 'Keranjang telah dibersihkan.');
    }

    public function addressDelivery()
    {
        $provinsi = $this->Ongkir->getProvinces()['data'];

        // dd($provinsi);
        return view('pelanggan.form-alamat', compact('provinsi'));
    }

    public function checkOngkir(Request $request)
    {
        $request->validate([
            'provinsi' => 'required',
            'kota' => 'required',
            'alamat' => 'required',
        ]);

        $totalBerat = collect(Session::get('cart', []))->sum(function ($item) {
            return $item['berat'] * $item['jumlah'];
        });
        (int)$berat = convertWeight($totalBerat, 'g', 'kg');
        (int) $kota_tujuan = $request->kota;

        $ongkir = $this->Ongkir->checkOngkir(
            572,
            $kota_tujuan,
            $berat,
            'jne'
        );

        $totalOngkir = $ongkir['data'][0]['cost'];
        $totalOngkir += 5000;



        session(['ongkir' => $totalOngkir, 'alamat' => $request->alamat, 'opsi_pemesanan' => "dikirim luar"]);
        // session([]);
        // session(['alamat' => $request->alamat ]);

        // session(['ongkir' => $ongkir]);

        return redirect()->route('penerimaan-pesanan.index');
    }

    public function checkout()
    {
        $pesanan_diterima = Session::get('pesanan_diterima');
        if (!session()->has('ongkir') && session('opsi_pemesanan')  == "diantar") {
            session(['ongkir' => 10000]);
        }
        $cart = Session::get('cart');
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Keranjang kosong. Silakan tambahkan item sebelum checkout.');
        }
        if ($pesanan_diterima) {
            return redirect()->route('penerimaan-pesanan.index');
        }



        return view('pelanggan.checkout', compact('cart',));
    }

    public function checkoutStore(Request $request)
    {


        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Keranjang kosong. Silakan tambahkan item sebelum checkout.');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'alamat' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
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

        $user = \App\Models\User::firstOrCreate(
            ['name' => $request->name],
            [
                'phone' => $request->phone,
                'role_id' => 4,
                'alamat' => $request->alamat
            ]
        );

        $order = Order::updateOrcreate(
            ['kode_pemesanan' =>  session('kode_pemesanan')],
            [
                'pelanggan_id' => $user->id,
                'tanggal_pemesanan' => now(),
                'total_bayar' => $request->total_bayar,
                'total_ongkir' => $request->total_ongkir,
                'status_pemesanan' => 'belum dibayar',
                'metode_pembayaran' => $request->metode_pembayaran,
                'opsi_pemesanan' => $request->opsi_pemesanan,
                'catatan' => $request->catatan
            ]

        );


        foreach ($cart as $itemId => $item) {
            $orderProduct = OrderProduct::updateOrCreate(
                ['order_id' => $order->id,],
                [
                    'product_id' => $item['id'],
                    'jumlah' => $item['jumlah'],
                    'harga' => $item['harga'] * $item['jumlah'],
                    'total_harga' => $item['harga'] * $item['jumlah'],
                ]
            );
            $orderProduct->product->jumlah -= $item['jumlah'];
            if ($orderProduct->product->jumlah == 0) {
                $orderProduct->product->status = 'tidak tersedia';
            }
            $orderProduct->product->save();
        }

        session()->forget('cart');
        session()->forget('kode_pemesanan');

        if ($request->metode_pembayaran === 'tunai') {
            return redirect()->route('checkout.success', ['kode_pemesanan' => $order->kode_pemesanan]);
        } else {
            \Midtrans\Config::$serverKey = config('midtrans.server_key');
            \Midtrans\Config::$isProduction = config('midtrans.is_production');
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            $params = [
                'transaction_details' => [
                    'order_id' => $order->kode_pemesanan,
                    'gross_amount' => (int) $order->total_bayar,
                ],
                'customer_details' => [
                    'first_name' => $user->name ?? 'Guest',
                    'phone' => $user->phone,
                    'email' => $user->email,
                ],
                'payment_type' => 'qris',
                'item_details' => $itemDetails,
            ];



            try {
                $snapToken = \Midtrans\Snap::getSnapToken($params);
                return response()->json(['snap_token' => $snapToken, 'order_code' => $order->kode_pemesanan]);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
    }


    public function checkoutSuccess($kode_pemesanan)
    {
        $order = Order::where('kode_pemesanan', $kode_pemesanan)->first();
        if (!$order) {
            return redirect()->route('menu')->with('error', 'Order tidak ditemukan.');
        }

        $orderItems = OrderProduct::where('order_id', $order->id)->get();

        if ($order->metode_pembayaran === 'qris') {
            $order->status_pemesanan = 'dibayar';
            $order->dibayar = $order->total_bayar;
            $order->save();
        }

        session()->put('checkout', $kode_pemesanan);

        if($order->status_pemesanan == 'ditolak'){
            session()->forget('checkout');
            return redirect()->route('cart')->with('error', 'Pesanan Anda ditolak oleh penjual. Silakan buat pesanan baru.');
        }

        return view('order.success', compact('order', 'orderItems'));
    }

    public function ConfirmOrderPickup($kode_pemesanan)
    {
        $order = Order::where('kode_pemesanan', $kode_pemesanan)->first();
        if (!$order) {
            return redirect()->route('menu')->with('error', 'Order tidak ditemukan.');
        }

        $order->tanggal_pesanan_diterima = now();
        $order->status_pemesanan = 'diterima';
        $order->save();
        session()->forget('checkout');

        return redirect()->route('menu')->with('success', 'Order telah dikonfirmasi dan siap diambil.');
    }
}
