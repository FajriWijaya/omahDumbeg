@extends('layouts.dashboard')


{{-- @dd($orders); --}}
{{-- @dd($orders) --}}

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row mb-3">
                <div class="col-lg-9 col-sm-12">
                    <h3>Daftar Pesanan</h3>
                    <p class="text-subtitle text-muted">Informasi pesanan yang terdaftar</p>
                </div>
            </div>
        </div>
        <section class="section">

            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Filter Pemesanan</h5>
                </div>
                <div class="card-body ">
                    <form action="{{ route('orders.filter') }}" method="post">
                        @csrf
                        <div class="row g-3">

                            {{-- Rentang Tanggal Pemesanan --}}
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Rentang Tanggal Pemesanan</label>
                                <div class="d-flex gap-2">
                                    <input type="date" name="range_tanggal_pemesanan" id="start_date"
                                        class="form-control date-range"
                                        placeholder="{{ request()->range_tanggal_pemesanan }}">
                                </div>
                            </div>

                            {{-- Rentang Tanggal Dikirim --}}
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Rentang Tanggal Dikirim</label>
                                <div class="d-flex gap-2">
                                    <input type="date" name="range_tanggal_dikirim" id="start_date"
                                        class="form-control date-range"
                                        placeholder="{{ request()->range_tanggal_dikirim }}">
                                </div>
                            </div>

                            {{-- Rentang Tanggal Diterima --}}
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Rentang Tanggal Diterima</label>
                                <div class="d-flex gap-2">
                                    <input type="date" name="range_tanggal_diterima" id="start_date"
                                        class="form-control date-range"
                                        placeholder="{{ request()->range_tanggal_diterima }}">
                                </div>
                            </div>

                            {{-- Opsi Pemesanan --}}
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Opsi Pemesanan</label>
                                <select name="opsi_pemesanan" class="form-select">
                                    <option value="">-- Pilih Opsi --</option>
                                    <option value="diantar" {{ request()->opsi_pemesanan == 'diantar' ? 'selected' : '' }}>
                                        Diantar</option>
                                    <option value="dikirim luar"
                                        {{ request()->opsi_pemesanan == 'dikirim luar' ? 'selected' : '' }}>Dikirim Luar
                                    </option>
                                    <option value="diambil" {{ request()->opsi_pemesanan == 'diambil' ? 'selected' : '' }}>
                                        Diambil</option>
                                </select>
                            </div>

                            {{-- Status Pengiriman --}}
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Status Pengiriman</label>
                                <select name="status_pengiriman" class="form-select">
                                    <option value="">-- Pilih Status --</option>
                                    <option value="belum dikirim"
                                        {{ request()->status_pengiriman == 'belum dikirim' ? 'selected' : '' }}>Belum
                                        Dikirim</option>
                                    <option value="dikirim"
                                        {{ request()->status_pengiriman == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                                    <option value="diantar"
                                        {{ request()->status_pengiriman == 'diantar' ? 'selected' : '' }}>Diantar</option>
                                    <option value="sampai ditempat"
                                        {{ request()->status_pengiriman == 'sampai ditempat' ? 'selected' : '' }}>Sampai
                                        Ditempat</option>
                                </select>
                            </div>

                            {{-- Status Pemesanan --}}
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Status Pemesanan</label>
                                <select name="status_pemesanan" class="form-select">
                                    <option value="">-- Pilih Status --</option>
                                    <option value="belum dibayar"
                                        {{ request()->status_pemesanan == 'belum dibayar' ? 'selected' : '' }}>Belum
                                        Dibayar</option>
                                    <option value="dibayar"
                                        {{ request()->status_pemesanan == 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                                    <option value="ditolak"
                                        {{ request()->status_pemesanan == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                    <option value="dibatalkan"
                                        {{ request()->status_pemesanan == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan
                                    </option>
                                    <option value="selesai"
                                        {{ request()->status_pemesanan == 'selesai' ? 'selected' : '' }}>Selesai</option>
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
                <div class="card-body">


                    @if (session('success'))
                        <div class="alert alert-success">
                            <h5 class="alert-heading"><i class="bi bi-check-circle-fill"></i> Berhasil!</h5>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <table class="table table-striped" id="table1">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Pemesanan</th>
                                <th>Nama Pelanggan</th>
                                <th>Total</th>
                                <th>Status Pemesanan</th>
                                <th>Status Pengiriman</th>
                                <th>Opsi Pemesanan</th>
                                <th>Metode Pembayaran</th>
                                <th>Tanggal Pengiriman</th>
                                <th>Tanggal Pemesanan</th>
                                <th>Tanggal Pemsanan Diterima</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $order->kode_pemesanan }}</td>
                                    <td>{{ $order->pelanggan->name ?? '-' }}</td>
                                    <td>Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                                    <td>
                                        @if ($order->status_pemesanan == 'belum dibayar' || $order->status_pemesanan == 'ditolak')
                                            <p class="text-danger">{{ Str::ucfirst($order->status_pemesanan) }}</p>
                                        @elseif ($order->status_pemesanan == 'dibayar' || $order->status_pemesanan == 'selesai')
                                            <p class="text-success">{{ Str::ucfirst($order->status_pemesanan) }}</p>
                                        @else
                                            <p class="text-warning">{{ Str::ucfirst($order->status_pemesanan) }}</p>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($order->status_pengiriman == 'diantar')
                                            <p class="text-warning">{{ Str::ucfirst($order->status_pengiriman) }}</p>
                                        @else
                                            <p class="text-success">{{ Str::ucfirst($order->status_pengiriman) }}</p>
                                        @endif
                                    </td>

                                    <td>{{ $order->opsi_pemesanan }}</td>

                                    <td class="text-capitalize">{{ $order->metode_pembayaran }}</td>


                                    <td>{{ \Carbon\Carbon::parse($order->tanggal_pesanan_dikirim)->format('d-M-Y') }}</td>





                                    <td>{{ \Carbon\Carbon::parse($order->tanggal_pemesanan)->format('d-M-Y') }}</td>
                                    <td>
                                        @if ($order->tanggal_pesanan_diterima)
                                            {{ \Carbon\Carbon::parse($order->tanggal_pengambilan)->format('d-M-Y') }}
                                        @else
                                            <span class="text-muted">Pesanan belum diambil</span>
                                        @endif
                                    </td>
                                    <td>

                                        <x-btn-order :order="$order" />

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </section>
    </div>
@endsection

@section('script')
    <script>
        function confirmAction(event, url) {
            event.preventDefault();

            Swal.fire({
                title: "Tolak Pesanan ini?",
                text: "Apakah anda yakin ingin menolak?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, Tolak",
                cancelButtonText: "Batal", // tambahkan cancel text biar lebih jelas
            }).then((result) => {
                if (result.isConfirmed) {
                    // hanya jalan kalau user klik "Ya, Tolak"
                    window.location.href = url;
                }
                // kalau cancel, tidak terjadi apa-apa
            });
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
