@extends('layouts.dashboard')



@section('css')
    <link rel="stylesheet" crossorigin href="{{ asset('assets/extensions/simple-datatables/style.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('assets/compiled/css/table-datatable.css') }}">
@endsection

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="page-heading">
        <div class="page-title">
            <div class="row mb-3">
                <div class="col-lg-9 col-sm-12">
                    <h3>Pengambilan Pesanan Pelangan</h3>
                    <p class="text-subtitle text-muted">Informasi lengkap pesanan</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <form action="{{ route('takeOrders.store') }}" method="POST">
                                @csrf



                                <div class="mb-3 col-md-6">
                                    <label for="product" class="form-label">Pilih Product:</label>
                                    <select name="product_id" id="product" class="form-control chosen-select"
                                        data-placeholder="Msukan id atau nama product" >
                                        <option value=""></option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}" data-harga="{{ $product->harga }}">
                                                {{ $product->kode }}-{{ $product->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="jumlah">Harga:</label>
                                    <p id="harga"></p>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="jumlah">Jumlah Product</label>
                                    <input type="number" name="jumlah" id="jumlah" class="form-control" >
                                </div>


                                <input type="number" name="total_harga" id="input-total" hidden>
                                {{-- <input type="number" name="harga" id="input-harga" hidden> --}}



                        </div>
                        <div class="col-md-6 ">

                            <div class="d-flex justify-content-end">
                                <h4 class="mt-10" id="total-harga">Total Harga Rp.0</h4>

                            </div>


                        </div>

                        <div class="d-flex justify-content-end">
                            <button class="btn btn-primary mt-1" type="submit">Tambahkan</button>
                        </div>



                    </div>
                </div>
            </div>
            </form>

            <div class="card">
                <div class="card-header">
                    <h4>Detail Pesanan</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead class="">
                                <tr>
                                    <th>Gambar</th>
                                    <th>Menu</th>
                                    <th>Jumlah</th>
                                    <th>Harga</th>
                                    <th>Total Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orderProducts as $detail)
                                    <tr>
                                        <td>
                                            <img src="{{ $detail->product->foto ? asset('img_product_upload/' . $detail->product->foto) : 'https://pdbifiles.nos.jkt-1.neo.id/files/2017/09/18/apriyn7_Dumbek.jpg' }}"
                                                class="img-fluid rounded" style="width: 70px; height: 70px;" alt="">
                                        </td>
                                        <td>{{ $detail->product->nama }}</td>
                                        <td>{{ $detail->jumlah }}</td>
                                        <td>Rp {{ number_format($detail->product->harga, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>

                                <tr>
                                    <th>Total</th>
                                    <td colspan="3"></td>
                                    <td><strong>Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</strong></td>
                                </tr>

                            </tfoot>
                        </table>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-success  mt-3" data-bs-toggle="modal"
                                data-bs-target="#bayarModal-{{ session('order_id') }}">
                                Buat pesanan
                            </button>
                        </div>





                        <div class="modal fade" id="bayarModal-{{ session('order_id') }}" tabindex="-1" role="dialog"
                            aria-labelledby="bayarModalLabel-{{ session('order_id') }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"
                                role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title" id="myModalLabel33">Pembayaran Disini</h4>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('takeOrders.pembayaran', session('order_id') ?? 1) }}"
                                        method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Detail Produk</label>
                                                <ul class="list-group">
                                                    @foreach ($orderProducts as $produk)
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            {{ $produk->product->nama ?? ($produk->produk->nama ?? '-') }}
                                                            <span class="badge bg-primary rounded-pill">
                                                                {{ $produk->jumlah }} x Rp
                                                                {{ number_format($produk->product->harga, 0, ',', '.') }}
                                                            </span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-12 ">
                                                    <label class="form-label">Total Bayar</label>
                                                    <input type="text" class="form-control"
                                                        value="Rp {{ number_format($totalPembayaran, 0, ',', '.') }}"
                                                        readonly >
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <label for="nama">Nama Pelanggan</label>
                                                    <input type="text" name="name" class="form-control @error('name')
                                                        is-invalid
                                                    @enderror" id="nama_pelanggan" value="{{ old('name') }}">
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <label for="alamat">Alamat Pelanggan</label>
                                                    <input type="text" name="alamat" class="form-control @error('alamat')
                                                        is-invalid
                                                    @enderror" id="alamat_pelanggan" value="{{ old('alamat') }}">
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <label for="alamat">No Telp Pelanggan</label>
                                                    <input type="text" name="phone" class="form-control @error('phone')
                                                        is-invalid
                                                    @enderror" id="_pelanggan" value="{{ old('phone') }}">
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <label for="opsi_pemesanan">Opsi Pemesanan</label>
                                                    <select name="opsi_pemesanan" class="form-select @error('opsi_pemesanan')
                                                        is-invalid
                                                    @enderror" id="opsi">
                                                        <option value="" selected disabled>-- Pilih Opsi Pemesanan --
                                                        </option>
                                                        
                                                        <option value="diantar" {{ old('opsi_pemesanan') == 'diantar' ? 'selected' : '' }}>Diantar</option>
                                                        <option value="dikirim luar" {{ old('opsi_pemesanan') == 'dikirim luar' ? 'selected' : '' }}>Dikirim Luar</option>
                                                        <option value="diambil" {{ old('opsi_pemesanan') == 'diambil' ? 'selected' : '' }}>Diambil</option>
                                                        <option value="ditempat" {{ old('opsi_pemesanan') == 'ditempat' ? 'selected' : '' }}>Ditempat</option>
                                                    </select>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <label for="status_pembayaran">Status Pembayaran</label>
                                                    <select name="status_pembayaran" class="form-select" id="status">
                                                        <option value="" selected disabled>-- Pilih Status Pembayaran
                                                            --
                                                        </option>
                                                        <option value="belum dibayar" {{ old('status_pembayaran') == 'belum dibayar' ? 'selected' : '' }}>Belum dibayar</option>
                                                        <option value="dibayar" {{ old('status_pembayaran') == 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                                                    </select>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <label for="opsi_pemesanan">Metode Pembayaran</label>
                                                    <select name="metode_pembayaran" class="form-select">
                                                        <option value="" selected disabled>-- Pilih Metode Pembayaran
                                                            --
                                                        </option>
                                                        <option value="tunai" {{ old('metode_pembayaran') == 'tunai' ? 'selected' : '' }}>Tunai</option>
                                                        <option value="transfer" {{ old('metode_pembayaran') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                                                    </select>
                                                </div>
                                                <div class="col-12 col-md-6" id="tgl-pemesanan">
                                                    <label for="tanggal_pengiriman">Tangal Pemesanan</label>
                                                    <input type="date" name="tanggal_pemesanan"
                                                        class="form-control date" {{ old('tanggal_pemesanan') }}>
                                                </div>
                                                <div class="col-12 col-md-6" id="tgl-dikirim">
                                                    <label for="tanggal_pengiriman">Tangal Pengiriman</label>
                                                    <input type="date" name="tanggal_pesanan_dikirim"
                                                        class="form-control date" {{ old('tanggal_pesanan_dikirim') }}>
                                                </div>
                                                <div class="col-12 col-md-6" id="tgl-ambil" style="display: none">
                                                    <label for="tanggal_pengiriman">Tangal Pengambilan</label>
                                                    <input type="date" name="tanggal_pesanan_diterima"
                                                        class="form-control date" {{ old('tanggal_pesanan_diterima') }}>
                                                </div>
                                                <div class="col-12 display-none" style="display: none">
                                                    <label class="form-label">Dibayar</label>
                                                    <input type="number" name="dibayar"
                                                        class="form-control @error('dibayar')
                                                                            is-invalid
                                                                        @enderror"
                                                        min="{{ $totalPembayaran }}" >
                                                </div>
                                                <div class="col-12 display-none" style="display: none">
                                                    <label class="form-label">Kembalian</label>
                                                    <input type="text" class="form-control"
                                                        id="kembalian-{{ session('order_id') }}" readonly>
                                                    <input type="hidden" name="kembalian"
                                                        id="kembalian-hidden-{{ session('order_id') }}">
                                                    <input type="hidden" name="total_bayar"
                                                        id="kembalian-hidden-{{ session('order_id') }}"
                                                        value="{{ $totalPembayaran }}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer flex-wrap">
                                            <button type="button" class="btn btn-light-secondary"
                                                data-bs-dismiss="modal">
                                                <span>Close</span>
                                            </button>
                                            <button type="submit" id="btnSubmit" class="btn btn-primary ms-1" >
                                                Buat Pesanan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>




                        {{-- <div class="modal fade" id="bayarModal-{{ session('order_id') }}" tabindex="-1" role="dialog"
                            aria-labelledby="bayarModalLabel-{{ session('order_id') }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md"
                                role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="bayarModalLabel-{{ session('order_id') }}">Pembayaran
                                            Pesanan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('takeOrders.pembayaran', session('order_id') ?? 1) }}"
                                        method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Detail Produk</label>
                                                <ul class="list-group">
                                                    @foreach ($orderProducts as $produk)
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            {{ $produk->product-> ?? ($produk->produk->nama ?? '-') }}
                                                            <span class="badge bg-primary rounded-pill">
                                                                {{ $produk->jumlah }} x Rp
                                                                {{ number_format($produk->harga, 0, ',', '.') }}
                                                            </span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                            <div class="mb-3">

                                            </div>
                                            <div class="mb-3">

                                            </div>
                                            <div class="mb-3">

                                            </div>
                                            <div class="mb-3">


                                            </div>
                                            <div class="mb-3">

                                            </div>
                                            <div class="mb-3">

                                            </div>

                                            <div class="mb-3">

                                            </div>

                                        </div>
                                        <div class="modal-footer flex-wrap">
                                            <button type="button" class="btn btn-light-secondary"
                                                data-bs-dismiss="modal">
                                                <span>Tutup</span>
                                            </button>
                                            <button type="submit" class="btn btn-primary ms-1">
                                                <span>Bayar</span>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/extensions/simple-datatables/umd/simple-datatables.js') }}"></script>
    <script src="{{ asset('assets/static/js/pages/simple-datatables.js') }}"></script>
    <script>
        $(document).ready(function() {
            $(".chosen-select").chosen({
                width: "100%", // biar full width
                no_results_text: "Tidak ditemukan:", // pesan kalau tidak ada hasil
                allow_single_deselect: true // bisa batal pilih
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            let status = document.getElementById("status");
            let opsi = document.getElementById("opsi");
            let displayNone = document.querySelectorAll(".display-none");
            let btnSubmit = document.getElementById("btnSubmit");
            let namaPelanggan = document.getElementById("nama_pelanggan");
            let tgl_dikirim = document.getElementById("tgl-dikirim");
            let tgl_ambil = document.getElementById("tgl-ambil");
            let tgl_pemesanan = document.getElementById("tgl-pemesanan");


            

            opsi.addEventListener("change", function() {
                if (this.value == "diambil") {;
                    tgl_dikirim.style.display = "none";
                    tgl_ambil.style.display = "block";
                    tgl_pemesanan.style.display = "block";
                     displayNone.forEach(el => el.style.display = "none");   
                }
                else if (this.value == 'ditempat') {
                    namaPelanggan.value = 'pelanggan';
                    displayNone.forEach(el => el.style.display = "block");
                    tgl_dikirim.style.display = "none";
                    tgl_ambil.style.display = "none";
                    tgl_pemesanan.style.display = "none";
                }
                else {
                    tgl_dikirim.style.display = "block";
                    tgl_pemesanan.style.display = "block";
                    tgl_ambil.style.display = "none";
                     displayNone.forEach(el => el.style.display = "none");   
                }
            })

            
        });

        let selectProduct = document.getElementById("product");
        let inputJumlah = document.getElementById("jumlah");
        let totalText = document.getElementById("total-harga");
        let hargaProduct = document.getElementById("harga");
        let inputTotalHarga = document.getElementById("input-total");
        let inputHarga = document.getElementById("input-harga");

        function hitungTotal() {
            // Ambil harga dari product yang dipilih
            let harga = selectProduct.options[selectProduct.selectedIndex].dataset.harga;
            let jumlah = inputJumlah.value;

            // Ubah ke angka (karena dataset adalah string)
            let total = parseInt(harga || 0) * parseInt(jumlah || 0);

            // Tampilkan ke h4
            totalText.innerText = "Total Harga Rp." + total.toLocaleString("id-ID");
            hargaProduct.innerText = "Rp." + harga.toLocaleString("id-ID");
            inputTotalHarga.value = parseInt(total)
        }

        // Jalankan saat product berubah atau jumlah diinput
        inputJumlah.addEventListener("input", hitungTotal);
        selectProduct.addEventListener("change", function() {
            let harga = selectProduct.options[selectProduct.selectedIndex].dataset.harga;
            hargaProduct.innerText = "Rp." + harga.toLocaleString("id-ID");

        });

        document.addEventListener('DOMContentLoaded', function() {
            const bayarInput{{ session('order_id') }} = document.querySelector(
                '#bayarModal-{{ session('order_id') }} input[name="dibayar"]');
            const kembalianInput{{ session('order_id') }} = document.getElementById(
                'kembalian-{{ session('order_id') }}');
            const kembalianHiddenInput{{ session('order_id') }} = document.getElementById(
                'kembalian-hidden-{{ session('order_id') }}');
            if (bayarInput{{ session('order_id') }}) {
                bayarInput{{ session('order_id') }}.addEventListener('input', function() {
                    let total = {{ $totalPembayaran }};
                    let dibayar = parseInt(this.value) || 0;
                    let kembalian = dibayar - total;
                    kembalianInput{{ session('order_id') }}.value = kembalian > 0 ? 'Rp ' + kembalian
                        .toLocaleString('id-ID') : 'Rp 0';
                    kembalianHiddenInput{{ session('order_id') }}.value = kembalian > 0 ? kembalian : 0;
                });
            }
        });
    </script>
@endsection
