@extends('layouts.pelanggan')

@section('content')
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Keranjang</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item active text-primary">Silakan periksa pesanan anda</li>
        </ol>
    </div>


    <div class="container-fluid py-5">
        <div class="container py-5">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (empty($cart))
                <h4 class="text-center">Keranjang anda kosong</h4>
            @else
                @if (session('error'))
                  
                        <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Gambar</th>
                                <th>Menu</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                            @php
                                $subtotal = 0;
                            @endphp

                            @foreach ($cart as $item)
                                @php
                                    $itemTotal = $item['harga'] * $item['jumlah'];
                                    $subtotal += $itemTotal;
                                @endphp

                                <tr>
                                    <th scope="row">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $item['foto'] }}" class="img-fluid me-5 rounded-circle"
                                                style="width: 80px; height: 80px;" alt="">
                                        </div>
                                    </th>
                                    <td>
                                        <p class="mb-0 mt-4">{{ $item['nama'] }}</p>
                                    </td>
                                    <td>
                                        <p class="mb-0 mt-4">Rp. {{ number_format($item['harga'], 2, ',', '.') }}</p>
                                    </td>
                                    <td>
                                        <div class="input-group quantity mt-4" style="width: 100px;">
                                            <div class="input-group-btn">
                                                <button class="btn btn-sm btn-minus rounded-circle bg-light border"
                                                    onclick="updateQuantity({{ $item['id'] }}, -1, {{ $item['stok'] }})">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </div>
                                            <input type="text" class="form-control form-control-sm text-center border-0"
                                                id="qty-{{ $item['id'] }}" value="{{ $item['jumlah'] }}" readonly>
                                            <div class="input-group-btn">
                                                <button class="btn btn-sm btn-plus rounded-circle bg-light border"
                                                    onclick="updateQuantity({{ $item['id'] }}, 1, {{ $item['stok'] }})">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="mb-0 mt-4">Rp.
                                            {{ number_format($item['harga'] * $item['jumlah'], 2, ',', '.') }}</p>
                                    </td>
                                    <td>
                                        <button class="btn btn-md rounded-circle bg-light border mt-4"
                                            onclick="if(confirm('Apakah Anda yakin ingin menghapus item ini?')) { removeItemFromCart({{ $item['id'] }}) }">
                                            <i class="fa fa-times text-danger"></i>
                                        </button>
                                    </td>

                                </tr>
                            @endforeach


                        </tbody>
                    </table>
                </div>

                @php
                    $total = $subtotal;
                @endphp

                <div class="d-flex justify-content-end">
                    <a href="{{ route('cart.clear') }}" class="btn btn-danger"
                        onclick="confirm('Apakah Anda yakin ingin mengosongkan keranjang?')">Kosongkan Keranjang</a>
                </div>

                <div class="row g-4 justify-content-end mt-1">
                    <div class="col-8"></div>
                    <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">
                        <div class="bg-light rounded">
                            <div class="p-4">
                                <h2 class="display-6 mb-4">Total <span class="fw-normal">Pesanan</span></h2>
                            </div>
                            <div class="py-4 mb-4 border-top d-flex justify-content-between">
                                <h4 class="mb-0 ps-4 me-4">Total</h4>
                                <h5 class="mb-0 pe-4">Rp {{ number_format($total, 2, ',', '.') }}</h5>
                            </div>
                            <div class="py-4 mb-4 d-flex justify-content-between">
                                <h5 class="mb-0 ps-4 me-4">Opsi Pemesanan</h5>
                                <form action="{{ route('penerimaan-pesanan.index') }}" method="get">
                                    @csrf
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
                                        <div class="form-check">
                                            <input type="radio" class="form-check-input" id="dikirim luar"
                                                name="opsi_pemesanan" value="dikirim luar">
                                            <label class="form-check-label " for="dikirim luar">Dikirim Luar Rembang</label>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>
                        <div class="d-flex justify-content-end">
                            <div class=" mb-3">
                                <button id="checkout" onclick="checkout()"
                                    class="btn border-secondary py-3 text-primary text-uppercase mb-4" type="button">Lanjut
                                    ke Pembayaran</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('script')
    <script>
        function checkout() {
            let opsiPemesanan = document.querySelector('input[name="opsi_pemesanan"]:checked');
            let form = document.querySelector('form');
            if (!opsiPemesanan) {
                alert('Silakan pilih opsi pemesanan (Diambil atau Diantar).');
                return;
            }

            let opsi = opsiPemesanan.value;
            let formData = new FormData(form);
            if (opsi === 'dikirim luar') {
                window.location.href = "{{ route('checkout.address') }}";
            } else {
                form.submit()
            }
        }

        function updateQuantity(itemId, ubah, stok) {
            var qtyInput = document.getElementById('qty-' + itemId);
            var jumlahAwal = parseInt(qtyInput.value);
            var jumlahBaru = jumlahAwal + ubah;

            // Jika jumlah kurang dari atau sama dengan 0, hapus item
            if (jumlahBaru <= 0) {
                if (confirm("Apakah Anda yakin ingin menghapus item ini?")) {
                    removeItemFromCart(itemId);
                    location.reload();
                }
                return;
            }

            // Kirim permintaan AJAX untuk memperbarui jumlah
            fetch("{{ route('cart.update') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        itemId: itemId,
                        jumlah: jumlahBaru,
                        stok: stok
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        qtyInput.value = jumlahBaru; // Update jumlah di input
                        location.reload(); // Reload halaman untuk memperbarui total dan subtotal
                    } else {
                        alert(data.message || 'Terjadi kesalahan saat memperbarui jumlah');
                        location.reload();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan');
                });
        }

        // Fungsi untuk menghapus item dari keranjang
        function removeItemFromCart(itemId) {
            fetch("{{ route('cart.remove') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        itemId: itemId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload(); // Reload halaman untuk memperbarui keranjang
                    } else {
                        alert('Gagal menghapus item');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menghapus item');
                });
        }
    </script>
@endsection
