@extends('layouts.dashboard')

@section('content')

    

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Produk</h3>
                    <p class="text-subtitle text-muted">Manage anggota Pelangann.</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item">Tasks</li>
                            <li class="breadcrumb-item active" aria-current="page">Index</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title">
                        Edit Produk 
                    </h5>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card-body">

                    <form action="{{ route('product.update', $product->id) }}" method="POST">
                        @csrf

                        @method('PUT')

                        <div class="mb-3">
                            <label for="kode_produk">Kode Produk</label>
                            <input type="text" id="kode_produk" name="kode" class="form-control @error('kode') is-invalid @enderror"
                                value="{{ old('kode', $product->kode) }}">
                            @error('kode_produk')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nama">Nama Produk</label>
                            <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $product->nama) }}">
                            @error('nama')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi">Deskripsi</label>
                            <input type="text" id="deskripsi" name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" value="{{ $product->deskripsi }}">
                            @error('deskripsi')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nim">Jumlah</label>
                            <input type="text" id="jumlah" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah', $product->jumlah) }}">
                            @error('jumlah')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="semester">Harga</label>
                            <input type="number" id="harga" name="harga" class="form-control @error('harga') is-invalid @enderror"
                                value="{{ old('harga', (int)$product->harga) }}">
                            @error('harga')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_produksi">Tanggal Produksi</label>
                            <input type="date" id="tanggal_produksi" name="tanggal_produksi" class="form-control date @error('tanggal_produksi') is-invalid @enderror"
                                value="{{ old('tanggal_produksi', Carbon\Carbon::parse($product->tanggal_produksi)->format('Y-m-d')) }}">
                            @error('tanggal_produksi')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

            

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary me-2">Edit</button>
                            <a href="{{ route('product.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>

                </div>
            </div>
        </section>
    </div>


@endsection
