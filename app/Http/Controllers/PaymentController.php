<?php

namespace App\Http\Controllers;

use Midtrans\Snap;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Service\PaymentService;
use App\Services\MidtransService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    public function index(Request $request)
    {

        new \App\Service\PaymentService;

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


        session()->forget('cart');
        session()->forget('kode_pemesanan');

        $params = [
            'transaction_details' => [
                'order_id' => 'ORD-' . $order->kode_pemesanan,
                'gross_amount' => (int) $request->total_bayar,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'phone' => (int) $user->phone,
            ],
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);

        return response()->json([
            'snap_token' => $snapToken,
            'order_code' => $order->kode_pemesanan,
        ]);
    }
}
