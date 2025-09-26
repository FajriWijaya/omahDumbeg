@extends('layouts.pelanggan')



@section('content')

    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Checkout</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item active text-primary">Silakan isi detail pemesanan anda</li>
        </ol>
    </div>

    <div class="container-fluid py-5">
        <div class="container py-5">
            <h1 class="mb-4">Detail Pembayaran</h1>

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <div class="alert alert-danger">{{ $error }}</div>
                @endforeach
            @endif

            <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <div class="row g-5">
                    <div class="col-md-12 col-lg-6 col-xl-6">
                        <div class="row">
                            <div class="col-md-12 col-lg-8 mb-3">
                                <div class="form-item w-100">
                                    <label class="form-label my-3">Nama Lengkap<sup>*</sup></label>
                                    <input type="text" class="form-control" placeholder="Masukkan Nama Lengkap anda"
                                        name="name" required>
                                </div>
                            </div>


                        @if (session('opsi_pemesanan') == 'dikirim luar' || session('opsi_pemesanan') == 'diantar')
                                <div class="col-md-12 col-lg-8 mb-3">
                                <div class="form-item w-100">
                                    <label class="form-label my-3">Alamat<sup>*</sup></label>
                                    <input type="text" class="form-control" placeholder="Masukkan Alamat anda"
                                        name="alamat" value="{{ session('alamat') }} " >
                                </div>
                            </div>

                                
                            @endif

                            
                            <div class="col-md-12 col-lg-8 ">
                                <div class="form-item w-100">
                                    <label class="form-label my-3">Nomor WhatsApp<sup>*</sup></label>
                                    <input type="text" class="form-control" name="phone"
                                        placeholder="Masukkan Nomor WhatsApp anda" required>
                                    <input type="text" hidden name="opsi_pemesanan"
                                        value="{{ session('opsi_pemesanan') }}">
                                </div>
                            </div>

                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <div class="form-item">
                                    <textarea name="catatan" class="form-control" spellcheck="false" cols="30" rows="5"
                                        placeholder="Catatan pesanan (Opsional)"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="table-responsive">
                                <br><br>
                                <h4 class="mb-4">Detail Pesanan</h4>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Gambar</th>
                                            <th scope="col">Menu</th>
                                            <th scope="col">Harga</th>
                                            <th scope="col">Jumlah</th>
                                            <th scope="col">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $subtotal = 0;
                                        @endphp
                                        @foreach (session('cart') as $item)
                                            @php
                                                $itemTotal = $item['harga'] * $item['jumlah'];
                                                $subtotal += $itemTotal;
                                            @endphp
                                            <tr>
                                                <th scope="row">
                                                    <div class="d-flex align-items-center mt-2">
                                                        <img src="{{ $item['foto'] }}" class="img-fluid rounded-circle"
                                                            style="width: 100px; height: 90px; object-fit: cover;"
                                                            alt="{{ $item['nama'] }}">
                                                    </div>
                                                </th>
                                                <td class="py-5">{{ $item['nama'] }}</td>
                                                <td class="py-5">{{ number_format($item['harga'], 2, ',', '.') }}</td>
                                                <td class="py-5">{{ $item['jumlah'] }}</td>
                                                <td class="py-5">
                                                    Rp{{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    @php

                        $total = $subtotal;
                    @endphp

                    <div class="col-md-12 col-lg-6 col-xl-6">
                        <div class="row g-4 align-items-center py-3">
                            <div class="col-lg-12">
                                <div class="bg-light rounded">
                                    <div class="p-4">
                                        <h3 class="display-6 mb-4">Total <span class="fw-normal">Pesanan</span></h3>
                                        <div class="d-flex justify-content-between mb-4">
                                            <h5 class="mb-0 me-4">Subtotal</h5>
                                            <p class="mb-0 pe-4">Rp{{ number_format($subtotal, 0, ',', '.') }}</p>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <p class="mb-0 me-4">Ongkir</p>
                                            <div class="">
                                                <p class="mb-0 me-">{{ number_format(session('ongkir'), 0, ',', '.') ?? '0' }}</p>
                                                <input type="text" name="total_ongkir" value="{{ session('ongkir') }}" id="" hidden>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="py-4 mb-4 border-top border-bottom d-flex justify-content-between">
                                        <h4 class="mb-0 ps-4 me-4">Total</h4>
                                        <h5 class="mb-0 pe-4">Rp{{ number_format($total + session('ongkir'), 0, ',', '.') }}</h5>
                                        @php
                                            $ongkir = session('ongkir');
                                            $ongkir = $ongkir ?? 0;
                                        @endphp
                                        <input type="number" name="total_bayar" id="total_bayar" value="{{ $total + $ongkir  }}" hidden>
                                    </div>


                                    <div class="py-4 mb-4 d-flex border-bottom justify-content-between">
                                        <h5 class="mb-0 ps-4 me-4  ">Metode Pembayaran</h5>
                                        <div class="mb-0 pe-4 fs-5  fw-bold">
                                            <div class="form-check ">
                                                <input type="radio" class="form-check-input" id="qris"
                                                    name="metode_pembayaran" value="qris">
                                                <label class="form-check-label" for="qris">E-payment</label>
                                            </div>
                                            @if (session('opsi_pemesanan') != 'dikirim luar')
                                                <div class="form-check">
                                                    <input type="radio" class="form-check-input" id="cash"
                                                        name="metode_pembayaran" value="tunai">
                                                    <label class="form-check-label" for="cash">Tunai</label>
                                                </div>
                                            @endif

                                        </div>
                                    </div>

                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="button" id="pay-button"
                                        class="btn border-secondary py-3 text-uppercase text-primary">Konfirmasi
                                        Pesanan</button>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    document.getElementById('pay-button').addEventListener('click', function () {
        let form = document.getElementById('checkout-form');
        let paymentMethod = document.querySelector('input[name="payment_method"]:checked');

        if (!paymentMethod) {
            alert("Pilih metode pembayaran terlebih dahulu!");
            return;
        }

        if (paymentMethod.value === 'tunai') {
            form.submit();
        } else {
            fetch("{{ route('checkout.store') }}", {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.snap_token) {
                        snap.pay(data.snap_token, {
                            onSuccess: function(result){
                                window.location.href = "/checkout/success/" + data.order_id;
                            },
                            onPending: function(result){
                                alert("Menunggu pembayaran selesai");
                            },
                            onError: function(result){
                                alert("Pembayaran gagal");
                            }
                        });
                    } else {
                        alert("Terjadi kesalahan, coba lagi.");
                    }
                })
                .catch(error => console.error("Error:", error));
        }
    });
</script> --}}


@endsection

@section('script')
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}">
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const payButton = document.getElementById("pay-button");
        const form = document.querySelector("form");

        payButton.addEventListener("click", function(e) {
            e.preventDefault(); // cegah form auto submit

            let paymentMethod = document.querySelector('input[name="metode_pembayaran"]:checked');

            if (!paymentMethod) {
                alert("Pilih metode pembayaran terlebih dahulu!");
                return;
            }

            paymentMethod = paymentMethod.value;

            let formData = new FormData(form);

            if (paymentMethod === "qris") {
                fetch("{{ route('payment') }}", {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.snap_token) {
                        snap.pay(data.snap_token, {
                            onSuccess: function(result) {
                                // redirect ke halaman sukses
                                window.location.href = "/checkout/success/" + data.order_code;
                            },
                            onPending: function(result) {
                                console.log(result);
                                alert("Menunggu pembayaran selesai");
                            },
                            onError: function(result) {
                                console.log(result);
                                alert("Pembayaran gagal");
                            },
                            onClose: function() {
                                alert("Anda menutup popup pembayaran sebelum selesai.");
                            }
                        });
                    } else {
                        alert("Terjadi kesalahan, coba lagi.");
                    }
                })
                .catch(error => console.error("Error:", error));
            } else {
                // langsung submit kalau metode tunai
                form.submit();
            }
        });
    });
</script>

@endsection
