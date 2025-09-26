@extends('layouts.pelanggan')



@section('css')
    <style>
        .copy-container {
            position: relative;
            display: inline-block;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background: #f9f9f9;
        }

        .copy-badge {
            position: absolute;
            top: -10px;
            right: -10px;
            background: #007bff;
            color: white;
            font-size: 12px;
            padding: 3px 6px;
            border-radius: 12px;
            cursor: pointer;
            user-select: none;
        }

        .copy-text {
            font-size: 16px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-5 d-flex justify-content-center">
        <div class="receipt border p-4 bg-white shadow" style="width: 450px;margin-top: 5rem">
            <div class="d-flex mb-1 justify-content-end">
                <button class="btn btn-primary rounded-circle " onclick="window.location.reload();"><i
                        class="fa-solid fa-arrow-rotate-right"></i></button>
            </div>
            <h5 class="text-center mb-2">Pesanan Berhasil Dibuat! <br></h5>
            @if ($order->status_pemesanan == 'belum dibayar' && $order->opsi_pemesanan == 'diambil')
                <p class="text-center"><span class="badge bg-danger">Menunggu Pembayaran</span></p>
            @elseif ($order->status_pengiriman == 'diantar' && $order->metode_pembayaran == 'tunai')
                <p class="text-center"><span class="badge bg-success">Pesanan anda sedang diantar</span></p>
            @elseif ($order->status_pengiriman == 'diantar' && $order->metode_pembayaran == 'qris')
                <p class="text-center"><span class="badge bg-success">Pembayaran berhasil, pesanan anda sedang
                        diantar</span></p>
            @elseif ($order->status_pengiriman == 'sampai ditempat')
                <p class="text-center"><span class="badge bg-success"></span>Pesanan sudah sampai ditempat anda, Dimohon
                    untuk konfirmasi jika pesanana anda sudah diterima</span></p>
            @elseif ($order->status_pemesanan == 'dibayar' && $order->opsi_pemesanan == 'diambil')
                <p class="text-center"><span class="badge bg-success">Pembayaran Berhasil, Silahkan Ambil Pesanan</span></p>
            @elseif ($order->opsi_pemesanan == 'dikirim luar' && $order->status_pengiriman != 'dikirim')
                <p class="text-center"><span>Pesanan anda akan dikirim oleh penjual, anda akan
                        diberikan konfirmasi jika pesanan sudah dikirim</span></p>
            @elseif ($order->opsi_pemesanan == 'dikirim luar' && $order->status_pengiriman == 'dikirim')
                <p class="text-center"><span>Pesanan anda sudah dikirim melalui jasa pengirim barang JNE dimohon untuk
                        melacak pesanan dengann no resi yang tertera </span></p>
            @endif
            <hr>
            <h4 class="fw-bold text-center">Kode Pemesanan: <br><span
                    class="text-primary">{{ $order->kode_pemesanan }}</span>
            </h4>
            @if ($order->opsi_pemesanan == 'dikirim luar' && $order->status_pengiriman == 'dikirim')
                <hr>
                <h4 class="fw-bold text-center">No Resi: <br>
                    <div class="copy-container">
                        <span class="copy-badge" onclick="copyText(this)">Copy</span>
                        <span class="text-primary" id="myText">{{ $order->no_resi }}</span>
                    </div>
                </h4>
            @endif

            <hr>

            <h5 class="mb-3 text-center">Detail Pesanan</h5>
            <table class="table table-borderless">
                <tbody>
                    @foreach ($orderItems as $orderItem)
                        <tr>
                            <td>{{ Str::limit($orderItem->product->nama, 25) }} ({{ $orderItem->jumlah }})</td>
                            <td class="text-end">Rp{{ number_format($orderItem->harga, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <table class="table table-borderless">
                <tbody>
                    <tr class="fw-bold border-top align-middle">
                        <td>Opsi Pemesanan</td>
                        <td class="text-end">{{ $order->opsi_pemesanan }}</td>
                    </tr>


                    @if ($order->status_pemesanan == 'dibayar' || $order->status_pemesanan == 'selesai')
                        
                        <tr class="fw-bold border-bottom align-middle">
                            <td>Ongkir</td>
                            <td class="text-end">Rp{{ number_format($order->total_ongkir, 0, ',', '.') }}</td>
                        </tr>

                        <tr class="fw-bold border-bottom align-middle">
                            <td>Dibayar</td>
                            <td class="text-end">Rp{{ number_format($order->dibayar, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="fw-bold border-bottom align-middle">
                            <td>Kembalian</td>
                            <td class="text-end">Rp{{ number_format($order->kembalian, 0, ',', '.') }}</td>
                        </tr>
                    @endif

                    <tr class="fw-bold border-bottom align-middle">
                        <td>Total</td>
                        <td class="text-end">Rp{{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                    </tr>
                </tbody>

            </table>
            {{-- <hr> --}}
            @if ($order->metode_pembayaran == 'tunai' && $order->opsi_pemesanan == 'diambil')
                <p class="small text-center px-5">Tunjukkan kode bayar ini ke kasir untuk menyelesaikan pembayaran. Jangan
                    lupa senyum ya!</p>
            @elseif ($order->metode_pembayaran == 'qris' && $order->opsi_pemesanan == 'diantar')
                <p class="small text-center px-5">Persiapakan smartphone anda untuk memindai kode QR saat kurir tiba. Duduk
                    manis ya, pesanan kamu segera kami proses dan akan segera diantar!</p>
            @elseif ($order->metode_pembayaran == 'tunai' && $order->opsi_pemesanan == 'diantar')
                <p class="small text-center px-5">Tunjukkan kode bayar ini ke kurir saat pesanan tiba. Terima kasih telah
                    berbelanja di Toko Dumbek!</p>
            @elseif ($order->metode_pembayaran == 'qris' && $order->opsi_pemesanan == 'diambil')
                <p class="small text-center px-5">Yeay! Pembayaran sukses. Duduk manis ya, pesanan kamu segera kami proses!
                </p>
            @elseif ($order->opsi_pemesanan == 'dikirim luar' )
                <p class="small text-center px-5">Jika pesanan anda mengalami masalah, silahkan hubungi penjual dengan no
                    telepon berikut : <br> <span class="fw-bold">08xxxxxxx</span>
                </p>
            @endif
            <hr>
            @if ($order->status == 'sampai ditempat' && $order->opsi_pemesanan == 'diantar')
                <a href="{{ route('checkout.confirmPickup', $order->kode_pemesanan) }}"
                    class="btn btn-primary w-100">Pesanan sudah saya terima</a>
            @endif
            @if ($order->status_pemesanan != 'belum dibayar'  && $order->opsi_pemesanan == 'diambil')
                <a href="{{ route('checkout.confirmPickup', $order->kode_pemesanan) }}"
                    class="btn btn-primary w-100">Pesanan sudah saya ambil</a>
            @endif
            @if ($order->status_pemesanan != 'belum dibayar'  && $order->opsi_pemesanan == 'diantar')
                <a href="{{ route('checkout.confirmPickup', $order->kode_pemesanan) }}"
                    class="btn btn-primary w-100">Pesanan sudah saya terima</a>
            @endif
            @if ($order->status_pemesanan == 'dibayar' && $order->opsi_pemesanan == 'dikirim luar' && $order->status_pengiriman == 'dikirim' && $order->status_pemesanan != 'selesai')
                <a href="https://jne.co.id/tracking-package" class="btn btn-primary w-100"> Lacak Pesanan</a>
            @endif

            <

            <a href="https://wa.me/6281575924650?text=saya mau tanya" target="_blank" class="btn btn-primary w-100 mt-1"> Hubungi Penjual</a>


        </div>
    </div>
@endsection

@section('script')
    <script>
        function copyText(el) {
            const text = el.nextElementSibling.innerText;

            if (navigator.clipboard && navigator.clipboard.writeText) {
                // Modern browser with HTTPS/localhost
                navigator.clipboard.writeText(text).then(() => {
                    el.innerText = "Copied!";
                    setTimeout(() => el.innerText = "Copy", 1500);
                });
            } else {
                // Fallback untuk browser lama / file://
                const textarea = document.createElement("textarea");
                textarea.value = text;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand("copy");
                document.body.removeChild(textarea);

                el.innerText = "Copied!";
                setTimeout(() => el.innerText = "Copy", 3000);
            }
        }

         let lastUpdate = null;

        setInterval(() => {
            fetch('{{ route('orders.lastUpdate') }}')
                .then(res => res.json())
                .then(data => {
                    if (lastUpdate && lastUpdate !== data.updated_at) {
                        location.reload(); // reload jika ada perubahan
                    }
                    lastUpdate = data.updated_at;
                });
        }, 5000);
    </script>
@endsection
