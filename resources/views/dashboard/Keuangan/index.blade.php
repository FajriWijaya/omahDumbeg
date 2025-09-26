  @extends('layouts.dashboard')


  @section('content')
      <div class="page-heading">
          <div class="page-title">
              <div class="row">
                  <div class="col-12 col-md-6 order-md-1 order-last">
                      <h3>Pencatan Keuangan</h3>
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
                          List Semua Transaksi
                      </h5>
                      <div class="d-flex mb-3 gap-2 justify-content-end">

                          <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                              data-bs-target="#inlineForm">
                              Tambahkan disini
                          </button>

                          <a href="{{ route('finance.print') }}" class="btn btn-lg btn-outline-info">
                              Print
                              <i class="fa-solid fa-print"></i>
                          </a>

                          <a href="{{ route('finance.category.index') }}" class="btn btn-primary">Buat kategori baru</a>

                      </div>

                      <!-- Modal -->
                      <div class="modal fade" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"
                          aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
                              <div class="modal-content">
                                  <div class="modal-header">
                                      <h4 class="modal-title" id="myModalLabel33">Tambahkan Transaksi disini</h4>
                                      <button type="button" class="btn-close" data-bs-dismiss="modal"
                                          aria-label="Close"></button>
                                  </div>
                                  <form action="{{ route('finance.store') }}" method="POST" enctype="multipart/form-data">
                                      @csrf
                                      <div class="modal-body">
                                          <div class="row g-2">
                                              <div class="col-12 col-md-6">
                                                  <label for="name" class="form-label">Nama</label>
                                                  <input id="name" type="text" placeholder="name Transaksi"
                                                      class="form-control @error('name') is-invalid @enderror"
                                                      name="nama">
                                              </div>
                                              <div class="col-12 col-md-6">
                                                  <label for="description" class="form-label">Kategori</label>
                                                  <select name="category_id" id="" class="form-control">
                                                      <option value="" selected>Pilih Kategori</option>
                                                      @foreach ($financeCategories as $category)
                                                          <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                      @endforeach
                                                  </select>
                                              </div>
                                              <div class="col-12 col-md-6">
                                                  <label for="'nominal'" class="form-label">Nominal</label>
                                                  <input id="nominal" type="number" placeholder="Nominal"
                                                      class="form-control @error('nominal') is-invalid @enderror"
                                                      name="nominal">
                                              </div>
                                              <div class="col-12 col-md-6">
                                                  <label for="tanggal" class="form-label">Tanggal</label>
                                                  <input id="tanggal" type="date" placeholder="Tanggal"
                                                      class="form-control date @error('tanggal') is-invalid @enderror"
                                                      name="tanggal">
                                              </div>
                                              <div class="col-12">
                                                 
                                                  <textarea name="catatan" id="" cols="5" rows="3" class="form-control" placeholder="Catatan"></textarea>
                                              </div>
                                              <div class="col-12 mb-2">
                                                  <input type="file" class="filepond" name="foto">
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
                                      <th>Tanggal</th>
                                      <th>Keterangan</th>
                                      <th>Category</th>
                                      <th>Tipe</th>
                                      <th>Nominal</th>
                                      <th>Bukti Transaksi</th>
                                      <th>Action</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  @foreach ($finances as $finance)
                                      <tr>
                                          <td>{{ $finance->tanggal }}</td>
                                          <td>{{ $finance->nama }}</td>
                                          <td>

                                              <figure style="text-align: center; width: 200px;">
                                                  <img src="{{ asset('img_finance_category_upload/' . $finance->kategori->icon) }}"
                                                      alt="Produk A" style="width:70px; height:70px;">
                                                  <figcaption style="font-size: 12px; color: gray; margin-top: 5px;">
                                                      {{ $finance->kategori->name }}
                                                  </figcaption>
                                              </figure>


                                          </td>
                                          <td>

                                              @if ($finance->kategori->type == 'pemasukan')
                                                  <span class="badge bg-success">Pemasukan</span>
                                              @else
                                                  <span class="badge bg-danger">Pengeluaran</span>
                                              @endif

                                          </td>
                                          <td>Rp {{ number_format($finance->nominal, 0, ',', '.') }}</td>
                                          <td>
                                              @if ($finance->foto == null)
                                                  <p><i>Tidak Ada Bukti Foto </i></p>
                                              @else
                                                  <a href="{{ asset('img_finance_upload/' . $finance->foto) }}"
                                                      data-lightbox="category-{{ $finance->id }}"
                                                      data-title="{{ $finance->name }}">
                                                      <img src="{{ asset('img_finance_upload/' . $finance->foto) }}"
                                                          alt="{{ $finance->name }}" class="img-thumbnail"
                                                          style="width:70px; height:70px;">
                                                  </a>
                                              @endif


                                          </td>
                                          <td>
                                              <div class="d-flex gap-2">
                                                  <button class="btn btn-warning" data-bs-toggle="modal"
                                                      data-bs-target="#inlineForm-{{ $finance->id }}">Edit</button>

                                                  <div class="modal fade" id="inlineForm-{{ $finance->id }}"
                                                      tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"
                                                      aria-hidden="true">
                                                      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"
                                                          role="document">
                                                          <div class="modal-content">
                                                              <div class="modal-header">
                                                                  <h4 class="modal-title" id="myModalLabel33">Tambahkan
                                                                      Transaksi disini</h4>
                                                                  <button type="button" class="btn-close"
                                                                      data-bs-dismiss="modal" aria-label="Close"></button>
                                                              </div>
                                                              <form action="{{ route('finance.update', $finance->id) }}"
                                                                  method="POST" enctype="multipart/form-data">
                                                                  @method('PUT')
                                                                  @csrf
                                                                  <div class="modal-body">
                                                                      <div class="row g-2">
                                                                          <div class="col-12 col-md-6">
                                                                              <label for="name"
                                                                                  class="form-label">Nama</label>
                                                                              <input id="name" type="text"
                                                                                  placeholder="name Transaksi"
                                                                                  class="form-control @error('name') is-invalid @enderror"
                                                                                  name="nama"
                                                                                  value="{{ old('name', $finance->nama) }}">
                                                                          </div>
                                                                          <div class="col-12 col-md-6">
                                                                              <label for="description"
                                                                                  class="form-label">Kategori</label>
                                                                              <select name="category_id" id=""
                                                                                  class="form-control">
                                                                                  <option value="" selected>Pilih
                                                                                      Kategori</option>
                                                                                  @foreach ($financeCategories as $category)
                                                                                      <option
                                                                                          {{ $finance->category_id == $category->id ? 'selected' : '' }}
                                                                                          value="{{ $category->id }}">
                                                                                          {{ $category->name }}</option>
                                                                                  @endforeach
                                                                              </select>
                                                                          </div>
                                                                          <div class="col-12 col-md-6">
                                                                              <label for="'nominal'"
                                                                                  class="form-label">Nominal</label>
                                                                              <input id="nominal" type="number"
                                                                                  placeholder="Nominal"
                                                                                  class="form-control @error('nominal') is-invalid @enderror"
                                                                                  name="nominal"
                                                                                  value="{{ old('nominal', $finance->nominal) }}">
                                                                          </div>
                                                                          <div class="col-12 col-md-6">
                                                                              <label for="tanggal"
                                                                                  class="form-label">Tanggal</label>
                                                                              <input id="tanggal" type="date"
                                                                                  placeholder="Tanggal"
                                                                                  class="form-control date @error('tanggal') is-invalid @enderror"
                                                                                  name="tanggal">
                                                                          </div>
                                                                          <div class="col-12">
                                                                              <label for="catatan"
                                                                                  class="form-label">Catatan</label>
                                                                              <textarea name="catatan" id="" cols="30" rows="5" class="form-control">{{ $finance->catatan }}</textarea>
                                                                          </div>
                                                                          <div class="col-12">
                                                                              <input type="file" class="filepond"
                                                                                  name="foto">
                                                                          </div>
                                                                      </div>
                                                                  </div>
                                                                  <div class="modal-footer flex-wrap">
                                                                      <button type="button"
                                                                          class="btn btn-light-secondary"
                                                                          data-bs-dismiss="modal">
                                                                          <span>Close</span>
                                                                      </button>
                                                                      <button type="submit" class="btn btn-primary ms-1">
                                                                          <span>Update</span>
                                                                      </button>
                                                                  </div>
                                                              </form>
                                                          </div>
                                                      </div>
                                                  </div>

                                                  <form action="{{ route('finance.destroy', $finance->id) }}"
                                                      method="POST" class="d-inline">
                                                      @csrf
                                                      @method('DELETE')
                                                      <button type="submit" class="btn btn-danger btn-sm">
                                                          <i class="fa fa-trash"></i> Hapus
                                                      </button>
                                                  </form>
                                              </div>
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
      <script>
          // Registrasi plugin preview gambar
          FilePond.registerPlugin(FilePondPluginImagePreview);

          // Aktifkan FilePond pada input
          document.querySelectorAll('.filepond').forEach((input) => {
              FilePond.create(input, {
                  allowImagePreview: true,
                  imagePreviewHeight: 100,
                  allowMultiple: false,
                  instantUpload: false,
                  storeAsFile: true,
                  labelIdle: 'Masukan Foto Bukti Transaksi atau <span class="filepond--label-action">Browse</span>'
              });
          });
      </script>
  @endsection
