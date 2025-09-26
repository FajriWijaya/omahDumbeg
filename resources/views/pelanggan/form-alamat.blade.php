@extends('layouts.pelanggan')

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection

{{-- @dd($provinsi['id']) --}}
@section('content')

    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Checkout</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item active text-primary">Silakan isi detail pemesanan anda</li>
        </ol>
    </div>

    <div class="container-fluid py-5">
        <div class="container py-5">
            <h1 class="mb-4">Detail Almaat</h1>

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <div class="alert alert-danger">{{ $error }}</div>
                @endforeach
            @endif

            <form id="checkout-form" action="{{ route('checkout.ongkir') }}" method="POST">
                @csrf
                <div class="row g-5">
                    <div class="col-md-12 col-lg-6 col-xl-6">
                        <div class="row">
                            <div class="col-md-12 col-lg-8 mb-3">
                                <div class="form-item w-100">
                                    <label for="province">Provinsi</label>
                                    <select id="province_destination" class="js-example-basic-single form-select"
                                        name="provinsi">
                                        <option value="" selected>Pilih Provinsi</option>
                                        {{-- @foreach ($provinsi as $p) 
                                            <option value="{{ $p['id'] }}">{{ $p['name'] }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12 col-lg-8 mb-3">
                                <div class="form-item w-100">
                                    <label for="city">Kota</label>
                                    <select id="city_destination" class="js-example-basic-single form-select"
                                        name="kota">
                                        <option value="" disabled selected>Pilih Kota</option>

                                    </select>
                                </div>
                            </div>

                            <div class=" ">
                                <div class="form-item w-100">
                                    <label for="alamat">Alamat Lengkap</label>
                                    <input type="text" class="form-control" id="alamat" name="alamat"
                                        placeholder="Contoh: Sumberjo, Kec. Rembang, Kabupaten Rembang, Jawa Tengah" required>
                                </div>
                            </div>

                            <div class="col-md-12 col-lg-8 mb-3">

                                <div class="d-flex justify-content-end mt-4">
                                <button type="submit"
                                    class="btn border-secondary py-3 text-uppercase text-primary">Kirim</button>

                            </div>

                            </div>
                            
                        </div>
                        <br>
                        {{-- <div class="row">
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
                        </div> --}}
                    </div>
                    {{-- 
                    @php

                        $total = $subtotal;
                    @endphp --}}

                    {{-- <div class="col-md-12 col-lg-6 col-xl-6">
                        <div class="row g-4 align-items-center py-3">
                            <div class="col-lg-12">
                                <div class="bg-light rounded">
                                    <div class="p-4">
                                        <h3 class="display-6 mb-4">Total <span class="fw-normal">Pesanan</span></h3>
                                    </div>
                                    <div class="py-4 mb-4 border-top border-bottom d-flex justify-content-between">
                                        <h4 class="mb-0 ps-4 me-4">Total</h4>
                                        <h5 class="mb-0 pe-4">Rp{{ number_format($total, 0, ',', '.') }}</h5>
                                    </div>

                                    <div class="py-4 mb-4 d-flex border-bottom justify-content-between">
                                        <h5 class="mb-0 ps-4 me-4  ">Metode Pembayaran</h5>
                                        <div class="mb-0 pe-4 fs-5  fw-bold">
                                            <div class="form-check ">
                                                <input type="radio" class="form-check-input" id="qris"
                                                    name="metode_pembayaran" value="qris">
                                                <label class="form-check-label" for="qris">QRIS</label>
                                            </div>
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="cash"
                                                    name="metode_pembayaran" value="tunai">
                                                <label class="form-check-label" for="cash">Tunai</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="py-4 mb-4 d-flex justify-content-between">
                                        <h5 class="mb-0 ps-4 me-4">Opsi Pemesanan</h5>
                                        <div class="mb-0 pe-4 fs-5 fw-bold">
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="diambil"
                                                    name="opsi_pemesanan" value="diambil">
                                                <label class="form-check-label" for="diambil">Diambil</label>
                                            </div>
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="diantar"
                                                    name="opsi_pemesanan" value="diantar">
                                                <label class="form-check-label" for="diantar">Diantar</label>
                                            </div>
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
                    </div> --}}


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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        $(document).ready(function() {
            $('.js-example-basic-single').select2({
                allowClear: true,
                theme: "classic"
            });

            // Load provinces
            fetch('{{ route('ongkir.province') }}')
                .then(res => res.json())
                .then(data => {
                    let provinces = data.data || [];
                    let options = '<option value="">-- Pilih Provinsi --</option>';
                    options += provinces.map(p => `<option value="${p.id}">${p.name}</option>`).join('');
                    $('#province_destination').html(options).trigger('change');
                });

            // Load cities when province changes
            $('#province_destination').on('change', function() {
                let provinceId = $(this).val();
                if (!provinceId) {
                    $('#city_destination').html('<option value="">-- Pilih Kota --</option>').trigger(
                        'change');
                    return;
                }

                fetch('/ongkir/city/' + provinceId)
                    .then(res => res.json())
                    .then(data => {
                        let cities = data.data || [];
                        let options = '<option value="">-- Pilih Kota --</option>';
                        options += cities.map(c => `<option value="${c.id}">${c.name}</option>`).join(
                            '');
                        $('#city_destination').html(options).trigger('change');
                    });
            });
        });
    </script>
@endsection
