  @extends('layouts.dashboard')


  @section('content')
      <div class="page-heading">
          <div class="page-title">
              <div class="row">
                  <div class="col-12 col-md-6 order-md-1 order-last">
                      <h3>Produk</h3>
                      <p class="text-subtitle text-muted">Manage employee data.</p>
                  </div>
                  <div class="col-12 col-md-6 order-md-2 order-first">
                      <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                          <ol class="breadcrumb">
                              <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                              <li class="breadcrumb-item">Produk</li>
                              <li class="breadcrumb-item active" aria-current="page">Table</li>
                          </ol>
                      </nav>
                  </div>
              </div>
          </div>

          <section class="section">



              <div class="card">
                  <div class="card-header">
                      <h5 class="card-title mb-0">
                          List Semua Produk
                      </h5>
                      <div class="d-flex mb-3 gap-2 justify-content-end">
                          <a href="{{ route('product.create') }}" class="btn btn-primary">
                              Tambah Produk
                          </a>
                          <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                              data-bs-target="#inlineForm">
                              Tambahkan disini
                          </button>
                      </div>

                      <!-- Modal -->
                      <div class="modal fade" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"
                          aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
                              <div class="modal-content">
                                  <div class="modal-header">
                                      <h4 class="modal-title" id="myModalLabel33">Tambahkan Produk Disini</h4>
                                      <button type="button" class="btn-close" data-bs-dismiss="modal"
                                          aria-label="Close"></button>
                                  </div>
                                  <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                                      @csrf
                                      <div class="modal-body">
                                          <div class="row g-2">
                                              <div class="col-12 col-md-4">
                                                  <label for="kode" class="form-label">Kode Produk</label>
                                                  <input id="kode" type="text" placeholder="Kode Produk"
                                                      class="form-control" name="kode">
                                              </div>
                                              <div class="col-12 col-md-4">
                                                  <label for="nama" class="form-label">Nama Produk</label>
                                                  <input id="nama" type="text" placeholder="Nama Produk"
                                                      class="form-control" name="nama">
                                              </div>
                                              <div class="col-12 col-md-4">
                                                  <label for="nama">Kategori</label>
                                                  <select name="kategori" id=""
                                                      class="form-select @error('status') is-invalid @enderror">
                                                      <option value="paket"
                                                          {{ old('kategori') == 'paket' ? 'selected' : '' }}>Paket</option>
                                                      <option value="satuan"
                                                          {{ old('kategori') == 'satuan' ? 'selected' : '' }}>Satuan
                                                      </option>
                                                  </select>
                                              </div>
                                              <div class="col-12">
                                                  <label for="deskripsi" class="form-label">Deskripsi</label>
                                                  <textarea class="form-control" name="deskripsi" placeholder="Deskripsi" id="description" style="height: 100px" required></textarea>

                                              </div>
                                              <div class="col-12 col-md-4">
                                                  <label for="jumlah" class="form-label">Jumlah</label>
                                                  <input id="jumlah" type="number" placeholder="Jumlah Produk"
                                                      class="form-control" name="jumlah">
                                              </div>
                                              <div class="col-12 col-md-4">
                                                  <label for="berat" class="form-label">Berat</label>
                                                  <input id="berat" type="number" placeholder="berat Produk"
                                                      class="form-control" name="berat">
                                              </div>
                                              <div class="col-12 col-md-4">
                                                  <label for="harga" class="form-label">Harga</label>
                                                  <input id="harga" type="number" placeholder="Harga Produk"
                                                      class="form-control" name="harga">
                                              </div>
                                              <div class="col-12 col-md-4">
                                                  <label for="tanggal_produksi" class="form-label">Tanggal Produksi</label>
                                                  <input id="tanggal_produksi" type="date" class="form-control date"
                                                      name="tanggal_produksi">
                                              </div>

                                              <div class="col-12">
                                                  <label for="foto" class="form-label">Foto Produk</label>
                                                  <input type="file" id="foto" name="foto"
                                                      class="form-control">

                                              </div>
                                          </div>
                                      </div>
                                      <div class="modal-footer flex-wrap">
                                          <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                              <span>Close</span>
                                          </button>
                                          <button type="submit" class="btn btn-primary ms-1">
                                              <span>Tambahkan</span>
                                          </button>
                                      </div>
                                  </form>
                              </div>
                          </div>
                      </div>

                      @if (session('success'))
                          <div class="alert alert-success mt-3">
                              {{ session('success') }}
                              @php
                                  session()->forget('success');
                              @endphp
                          </div>
                      @endif

                      @if ($errors->any())
                          <div class="alert alert-danger mt-3">
                              <ul class="mb-0">
                                  @foreach ($errors->all() as $error)
                                      <li>{{ $error }}</li>
                                  @endforeach
                              </ul>
                          </div>
                      @endif

                      <div class="table-responsive mt-3">
                          <table class="table table-striped align-middle" id="table1">
                              <thead>
                                  <tr>
                                      <th>Foto</th>
                                      <th>Kode</th>
                                      <th>Tanggal Produksi</th>
                                      <th>Nama Produk</th>
                                      <th>Deskripsi</th>
                                      <th>Stok</th>
                                      <th>Harga Satuan</th>
                                      <th>Status</th>
                                      <th>Action</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  @foreach ($products as $product)
                                      <tr>
                                          <td>
                                              <img src="{{ $product->foto ? asset('img_product_upload/' . $product->foto) : 'https://pdbifiles.nos.jkt-1.neo.id/files/2017/09/18/apriyn7_Dumbek.jpg' }}"
                                                  class="img-fluid rounded"
                                                  style="width: 100px; height: 100px; object-fit: cover;" alt="">
                                          </td>
                                          <td>{{ $product->kode }}</td>
                                          <td>{{ \Carbon\Carbon::parse($product->tanggal_produksi)->format('d-m-Y') }}</td>
                                          <td>{{ $product->nama }}</td>
                                          <td>{{ $product->deskripsi }}</td>
                                          <td>{{ $product->jumlah }}</td>
                                          <td>Rp. {{ number_format($product->harga, 0, ',', '.') }}</td>
                                          <td>

                                              <p
                                                  class="text-center {{ $product->status == 'tersedia' ? 'text-success' : 'text-danger' }}">
                                                  {{ ucfirst($product->status) }}
                                              </p>

                                          </td>
                                          <td>
                                              <div class="d-flex gap-1 flex-wrap">
                                                  <a class="btn btn-warning btn-sm"
                                                      href="{{ route('product.edit', $product->id) }}"><i
                                                          class="fa-solid fa-pen-to-square" title="Edit"></i></a>
                                                  <form action="{{ route('product.destroy', $product->id) }}"
                                                      method="POST" style="display:inline;">
                                                      @csrf
                                                      @method('DELETE')
                                                      <button type="submit" class="btn btn-danger btn-sm"
                                                          title="Hapus"><i class="fa-solid fa-trash-can"></i></button>
                                                  </form>
                                              </div>
                                          </td>
                                      </tr>
                                  @endforeach
                              </tbody>
                          </table>
                      </div>
                  </div>
              </div>
          </section>
      </div>
      </div>
  @endsection

  @section('script')
  @endsection
