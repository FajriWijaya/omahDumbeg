@extends('layouts.dashboard
')



@section('css')
    <link rel="stylesheet" crossorigin href="{{ asset('assets/extensions/simple-datatables/style.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('assets/compiled/css/table-datatable.css') }}">
@endsection

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row mb-3">
                <div class="col-lg-9 col-sm-12">
                    <h3>Detail Pesanan</h3>
                    <p class="text-subtitle text-muted">Informasi lengkap pesanan</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Kode Pesanan: {{ $order->kode_pemesanan }}</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Tanggal Pemesanan: </strong> {{ $order->tanggal_pemesanan }}</p>
                            <p><strong>Kasir: </strong> {{ $order->kasir->name ?? '-' }}</p>
                            <p><strong>Kurir:</strong> {{ $order->kurir->name ?? '-' }}</p>
                             <p><strong>Status Pengiriman:</strong>
                                @if ($order->status_pengiriman == 'diantar')
                                    <span class="badge bg-warning">
                                        {{ $order->status_pengiriman }}
                                    </span>
                                @elseif ($order->status_pengiriman == 'sampai ditempat')
                                    <span class="badge bg-info">
                                        {{ $order->status_pengiriman }}
                                    </span>
                                @endif
                               

                            </p>
                           

                        
                         

                           
                        </div>
                        <div class="col-md-6">

                            <p><strong>Tanggal Diterima: </strong>{{ $order->tanggal_pesanan_diterima ?? 'Pesanan Belum Diambil' }}</p>
                            <p><strong>Pelanggan: </strong> {{ $order->pelanggan->name }}</p>
                            <p><strong>Alamat: </strong> {{ $order->pelanggan->alamat }}</p>
                            <p><strong>No hp: </strong> {{ $order->pelanggan->phone }}</p>
                            
                               <p><strong>Metode Pembayaran: </strong> {{ ucfirst($order->metode_pembayaran) }}</p>
                            <p><strong>Opsi Pembayaran: </strong> {{ ucfirst($order->opsi_pemesanan) }}</p>
                               <p><strong>Status Pemesanan:</strong>
                                @if ($order->status_pemesanan == 'dibayar' || $order->status_pemesanan == 'selesai')
                                    <span class="badge bg-success">
                                        {{ $order->status_pemesanan }}
                                    </span>
                                @elseif ($order->status_pemesanan == 'diterima')
                                    <span class="badge bg-info">
                                        {{ $order->status_pemesanan }}
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        {{ $order->status_pemesanan }}
                                    </span>
                                @endif

                            </p>
                            
                        </div>
                    </div>
                    <p><strong>Catatan:</strong> {{ $order->catatan ?? '-' }}</p>
                </div>
            </div>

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
                                    <td><strong>Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Dibayar</th>
                                    <td colspan="3"></td>
                                    <td><strong>Rp {{ number_format($order->dibayar, 0, ',', '.') }}</strong></td>

                                </tr>
                                <tr>
                                    <th>Kembalian</th>
                                    <td colspan="3"></td>
                                    <td><strong>Rp {{ number_format($order->kembalian, 0, ',', '.') }}</strong></td>

                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('js')
    <script src="{{ asset('assets/extensions/simple-datatables/umd/simple-datatables.js') }}"></script>
    <script src="{{ asset('assets/static/js/pages/simple-datatables.js') }}"></script>
@endsection
