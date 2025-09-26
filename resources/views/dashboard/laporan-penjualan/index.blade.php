 @extends('layouts.dashboard
                  ')



 @section('css')
     <link rel="stylesheet" crossorigin href="{{ asset('assets/extensions/simple-datatables/style.css') }}">
     <link rel="stylesheet" crossorigin href="{{ asset('assets/compiled/css/table-datatable.css') }}">
 @endsection

 {{-- @dd($orders) --}}

 @section('content')
     <div class="page-heading">
         <div class="page-title">
             <div class="row mb-3">
                 <div class="col-lg-9 col-sm-12">
                     <h3>Laporan Penjualan
                     </h3>
                     <p class="text-subtitle text-muted">Informasi lengkap pesanan</p>
                 </div>
             </div>
         </div>

         <section class="section">
             <div class="card shadow-sm">
                 <div class="card-header">
                     <h5 class="mb-0">Filter Laporan</h5>
                 </div>
                 <div class="card-body ">
                     <form action="{{ route('laporan.index') }}" method="post">
                         @csrf
                         <div class="row g-3">

                             {{-- Rentang Tanggal Pemesanan --}}
                             <div class="col-md-3">
                                 <label class="form-label fw-bold">Rentang Tanggal Pemesanan</label>
                                 <div class="d-flex gap-2">
                                     <input type="date" name="range_tanggal_pemesanan" id="start_date"
                                         class="form-control date-range" placeholder="{{ request()->range_tanggal_pemesanan }}">
                                 </div>
                             </div>

                             {{-- Rentang Tanggal Dikirim --}}
                             <div class="col-md-3">
                                 <label class="form-label fw-bold">Rentang Tanggal Dikirim</label>
                                 <div class="d-flex gap-2">
                                     <input type="date" name="range_tanggal_dikirim" id="start_date"
                                         class="form-control date-range" placeholder="{{ request()->range_tanggal_dikirim }}">
                                 </div>
                             </div>

                             {{-- Rentang Tanggal Diterima --}}
                             <div class="col-md-3">
                                 <label class="form-label fw-bold">Rentang Tanggal Diterima</label>
                                 <div class="d-flex gap-2">
                                     <input type="date" name="range_tanggal_diterima" id="start_date"
                                         class="form-control date-range" placeholder="{{ request()->range_tanggal_diterima }}">
                                 </div>
                             </div>

                             {{-- Opsi Pemesanan --}}
                             <div class="col-md-4">
                                 <label class="form-label fw-bold">Opsi Pemesanan</label>
                                 <select name="opsi_pemesanan" class="form-select">
                                     <option value="">-- Pilih Opsi --</option>
                                     <option value="diantar" {{ request()->opsi_pemesanan == 'diantar' ? 'selected' : '' }}>Diantar</option>
                                     <option value="dikirim luar" {{ request()->opsi_pemesanan == 'dikirim luar' ? 'selected' : '' }}>Dikirim Luar</option>
                                     <option value="diambil" {{ request()->opsi_pemesanan == 'diambil' ? 'selected' : '' }}>Diambil</option>
                                 </select>
                             </div>

                             {{-- Status Pengiriman --}}
                             <div class="col-md-4">
                                 <label class="form-label fw-bold">Status Pengiriman</label>
                                 <select name="status_pengiriman" class="form-select">
                                     <option value="">-- Pilih Status --</option>
                                     <option value="belum dikirim" {{ request()->status_pengiriman == 'belum dikirim' ? 'selected' : '' }}>Belum Dikirim</option>
                                     <option value="dikirim" {{ request()->status_pengiriman == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                                     <option value="diantar" {{ request()->status_pengiriman == 'diantar' ? 'selected' : '' }}>Diantar</option>
                                     <option value="sampai ditempat" {{ request()->status_pengiriman == 'sampai ditempat' ? 'selected' : '' }}>Sampai Ditempat</option>
                                 </select>
                             </div>

                             {{-- Status Pemesanan --}}
                             <div class="col-md-4">
                                 <label class="form-label fw-bold">Status Pemesanan</label>
                                 <select name="status_pemesanan" class="form-select">
                                     <option value="">-- Pilih Status --</option>
                                     <option value="belum dibayar" {{ request()->status_pemesanan == 'belum dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                                     <option value="dibayar" {{ request()->status_pemesanan == 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                                     <option value="ditolak" {{ request()->status_pemesanan == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                     <option value="dibatalkan" {{ request()->status_pemesanan == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                     <option value="selesai" {{ request()->status_pemesanan == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                 </select>
                             </div>

                             {{-- Tombol --}}
                             <div class="col-12 d-flex justify-content-end mt-3">
                                 <button class="btn btn-primary px-4" type="submit">
                                     <i class="bi bi-funnel"></i> Filter
                                 </button>
                             </div>

                         </div>
                     </form>
                 </div>
             </div>


             <div class="card">
                 <div class="card-header">
                     <h4>Detail Pesanan</h4>
                 </div>
                 <div class="d-flex mb-3 gap-3 justify-content-end me-3">
                     <a href="{{ route('laporan.exportExcel') }}" class="btn btn-lg btn-outline-success">
                         Eexport Excel
                         <i class="fa-solid fa-file-excel"></i>
                     </a>

                 

                         <a href="{{ route('laporan.exportPDF') }}" class="btn btn-lg btn-outline-danger">
                             Export PDF
                             <i class="fa-solid fa-file-pdf"></i>
                         </a>

                         <a href="{{ route('laporan.print') }}" class="btn btn-lg btn-outline-info">
                              Print
                              <i class="fa-solid fa-print"></i>
                          </a>

                     

                 </div>
                 <div class="card-body">
                     <div class="table-responsive">
                         <table class="table table-striped" id="table1">
                             <thead class="">
                                 <tr>
                                     <th>Tanggal</th>
                                     <th>Kode Pemesanan</th>
                                     <th>Pelangan</th>
                                     <th>Nama Produk</th>
                                     <th>Total</th>
                                 </tr>
                             </thead>
                             <tbody>
                                 @forelse ($orders as $order)
                                     <tr>
                                         <td>{{ \Carbon\Carbon::parse($order->tanggal_pemesanan)->format('d-m-Y H:i') }}
                                         </td>
                                         <td>{{ $order->kode_pemesanan }}</td>
                                         <td>{{ $order->pelanggan->name ?? '-' }}</td>
                                         <td>
                                             <div class="accordion accordion-flush" id="accordionFlushExample">
                                                 <div class="accordion-item">
                                                     <h2 class="accordion-header">
                                                         <button class="accordion-button collapsed" type="button"
                                                             data-bs-toggle="collapse"
                                                             data-bs-target="#flush-collapseOne-{{ $order->id }}"
                                                             aria-expanded="false"
                                                             aria-controls="flush-collapseOne-{{ $order->id }}">
                                                             List Product
                                                         </button>
                                                     </h2>
                                                     <div id="flush-collapseOne-{{ $order->id }}"
                                                         class="accordion-collapse collapse"
                                                         data-bs-parent="#accordionFlushExample">
                                                         <div class="accordion-body">
                                                             <ul>
                                                                 @foreach ($order->orderProducts as $product)
                                                                     <li> {{ $product->product->nama }}({{ $product->jumlah }})
                                                                     </li>
                                                                 @endforeach
                                                             </ul>
                                                         </div>
                                                     </div>
                                                 </div>

                                             </div>
                                         </td>

                                         <td>Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td>

                                     </tr>
                                 @empty
                                     <tr>
                                         <td colspan="4" style="text-align:center;">Tidak ada data</td>
                                     </tr>
                                 @endforelse
                             </tbody>
                             <tfoot>


                                 <tr>
                                     <th>Total</th>
                                     <td colspan="2"></td>
                                     {{-- <td><strong>Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</strong></td> --}}
                                 </tr>
                                 <tr>
                                     <th>Dibayar</th>
                                     <td colspan="2"></td>
                                     {{-- <td><strong>Rp {{ number_format($order->dibayar, 0, ',', '.') }}</strong></td> --}}

                                 </tr>
                                 <tr>
                                     <th>Kembalian</th>
                                     <td colspan="2"></td>
                                     {{-- <td><strong>Rp {{ number_format($order->kembalian, 0, ',', '.') }}</strong></td> --}}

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
