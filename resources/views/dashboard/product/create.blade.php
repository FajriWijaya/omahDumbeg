@extends('layouts.dashboard')

@section('content')

    

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Produk</h3>
                    <p class="text-subtitle text-muted">Manage Data Produk.</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item">Produk</li>
                            <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title">
                        Tambah Produk Baru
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

                    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="kode_produk">Kode Produk</label>
                            <input type="text" id="kode_produk" name="kode" class="form-control @error('kode') is-invalid @enderror"
                                value="{{ old('kode') }}">
                            @error('kode_produk')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nama">Nama Produk</label>
                            <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}">
                            @error('nama')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nama">Kategori</label>
                            <select name="kategori" id="" class="form-select @error('status') is-invalid @enderror">
                                <option value="paket" {{ old('kategori') == 'paket' ? 'selected' : '' }}>Paket</option>
                                <option value="satuan" {{ old('kategori') == 'satuan' ? 'selected' : '' }}>Satuan</option>
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                       

                        <div class="mb-3">
                            <label for="nim">Jumlah</label>
                            <input type="text" id="jumlah" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah') }}">
                            @error('jumlah')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="harga">Harga</label>
                            <input type="number" id="harga" name="harga" class="form-control @error('harga') is-invalid @enderror"
                                value="{{ old('harga') }}">
                            @error('harga')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_produksi">Tanggal Produksi</label>
                            <input type="date" id="tanggal_produksi" name="tanggal_produksi" class="form-control date @error('tanggal_produksi') is-invalid @enderror"
                                value="{{ old('tanggal_produksi') }}">
                            @error('tanggal_produksi')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="status">Status</label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="tidak tersedia" {{ old('status') == 'tidak tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                         <div class="mb-3">
                            <label for="deskripsi">Deskripsi</label>
                                    <textarea class="form-control" name="deskripsi"  id="description" style="height: 150px" required></textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="foto">Foto Produk</label>
                            <input type="file" id="foto" name="foto" class="form-control @error('foto') is-invalid @enderror">
                            @error('foto')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror

                        </div>

            

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary me-2">Tambahkan</button>
                            <a href="{{ route('product.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>

                </div>
            </div>
        </section>
    </div>


@endsection
