@extends('layouts.dashboard')

@section('content')
    <div class="page-heading">
        <h3>Dashboard</h3>

    </div>
    <div class="page-content">

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-5 g-3 mb-4" style="margin-bottom: 2rem;">
           
            <div class="col">
                <div class="card h-100" style="min-width: 150px; max-width: 180px; margin: 0 auto;">
                    <div class="card-body px-3 py-3">
                        <div class="row">
                            <div class="col-12 d-flex justify-content-start">
                                <div class="stats-icon blue mb-2">
                                    <i class="fa-solid fa-cart-shopping"></i>
                                </div>
                            </div>
                            <div class="col-12">
                                <h6 class="text-muted font-semibold" style="font-size: 0.85rem;">Total Pemesanan</h6>
                                <h6 class="font-extrabold mb-0" style="font-size: 1rem;">{{ $totalPemesanan }} Unit</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100" style="min-width: 150px; max-width: 180px; margin: 0 auto;">
                    <div class="card-body px-3 py-3">
                        <div class="row">
                            <div class="col-12 d-flex justify-content-start">
                                <div class="stats-icon green mb-2">
                                    <i class="fa-solid fa-money-bills"></i>
                                </div>
                            </div>
                            <div class="col-12">
                                <h6 class="text-muted font-semibold" style="font-size: 0.85rem;">Total Pendapatan</h6>
                                <h6 class="font-extrabold mb-0" style="font-size: 1rem;">
                                    Rp.{{ number_format($totalPendapatan, 0, ',', '.') }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100" style="min-width: 150px; max-width: 180px; margin: 0 auto;">
                    <div class="card-body px-3 py-3">
                        <div class="row">
                            <div class="col-12 d-flex justify-content-start">
                                <div class="stats-icon green mb-2">
                                    <i class="fa-solid fa-down-long"></i>
                                </div>
                            </div>
                            <div class="col-12">
                                <h6 class="text-muted font-semibold" style="font-size: 0.85rem;">Total Pemasukan</h6>
                                <h6 class="font-extrabold mb-0" style="font-size: 1rem;">
                                    Rp.{{ number_format($totalPemasukan, 0, ',', '.') }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100" style="min-width: 150px; max-width: 180px; margin: 0 auto;">
                    <div class="card-body px-3 py-3">
                        <div class="row">
                            <div class="col-12 d-flex justify-content-start">
                                <div class="stats-icon red mb-2">
                                    <i class="fa-solid fa-up-long"></i>
                                </div>
                            </div>
                            <div class="col-12">
                                <h6 class="text-muted font-semibold" style="font-size: 0.85rem;">Total Pengluaran</h6>
                                <h6 class="font-extrabold mb-0" style="font-size: 1rem;">
                                    Rp.{{ number_format($totalPengeluaran, 0, ',', '.') }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100" style="min-width: 150px; max-width: 180px; margin: 0 auto;">
                    <div class="card-body px-3 py-3">
                        <div class="row">
                            <div class="col-12 d-flex justify-content-start">
                                <div class="stats-icon red mb-2">
                                    <i class="fa-solid fa-tag"></i>
                                </div>
                            </div>
                            <div class="col-12">
                                <h6 class="text-muted font-semibold" style="font-size: 0.85rem;">Total Produk</h6>
                                <h6 class="font-extrabold mb-0" style="font-size: 1rem;">{{ $totalProduk }} Unit</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100" style="min-width: 150px; max-width: 180px; margin: 0 auto;">
                    <div class="card-body px-3 py-3">
                        <div class="row">
                            <div class="col-12 d-flex justify-content-start">
                                <div class="stats-icon red mb-2">
                                    <i class="fa-solid fa-users"></i>
                                </div>
                            </div>
                            <div class="col-12">
                                <h6 class="text-muted font-semibold" style="font-size: 0.85rem;">Total Users Aktif hari ini
                                </h6>
                                <h6 class="font-extrabold mb-0" style="font-size: 1rem;">{{ $totalCurrentDeviceActive }}
                                    Orang</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Progres Penjualan</h4>
                    </div>
                    <div class="card-body">
                        <div id="chart-penjualan"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Presentase Pendapatan</h4>
                            </div>
                            <div class="card-body">
                                <div id="chartPendapatan"></div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h4>Presentase Users</h4>
                            </div>
                            <div class="card-body">
                                <div id="chartUserVisit"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        @endsection
