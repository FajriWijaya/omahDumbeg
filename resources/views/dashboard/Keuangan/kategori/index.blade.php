  @extends('layouts.dashboard')


  @section('content')
      <div class="page-heading">
          <div class="page-title">
              <div class="row">
                  <div class="col-12 col-md-6 order-md-1 order-last">
                      <h3>Kategori Keuangan</h3>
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
                          List Semua Ketegori
                      </h5>
                      <div class="d-flex mb-3 gap-2 justify-content-end">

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
                                      <h4 class="modal-title" id="myModalLabel33">Tambahkan Kategori Penguluaran Disini</h4>
                                      <button type="button" class="btn-close" data-bs-dismiss="modal"
                                          aria-label="Close"></button>
                                  </div>
                                  <form action="{{ route('finance.category.store') }}" method="POST"
                                      enctype="multipart/form-data">
                                      @csrf
                                      <div class="modal-body">
                                          <div class="row g-2">
                                              <div class="col-12 col-md-6">
                                                  <label for="name" class="form-label">Nama</label>
                                                  <input id="name" type="text"
                                                      class="form-control @error('name') is-invalid @enderror"
                                                      name="name">
                                              </div>
                                              <div class="col-12 col-md-6">
                                                  <div class="form-check">
                                                      <input class="form-check-input" type="radio" name="type"
                                                          value="pengeluaran" id="radioDefault1">
                                                      <label class="form-check-label" for="radioDefault1">
                                                          Pengeluaran
                                                      </label>
                                                  </div>
                                                  <div class="form-check">
                                                      <input class="form-check-input" type="radio" name="type"
                                                          value="pemasukan" id="radioDefault2">
                                                      <label class="form-check-label" for="radioDefault2">
                                                          Pemasukan
                                                      </label>
                                                  </div>
                                              </div>
                                              <div class="col-12 ">
                                                  <input type="file" class="filepond" name="icon">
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
                                      <th>icon</th>
                                      <th>name</th>
                                      <th>Pengluaran/Pemasukan</th>
                                      <th>Action</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  @foreach ($categories as $category)
                                      <tr>
                                          <td>
                                            <img src="{{ asset('img_finance_category_upload/' . $category->icon) }}"
                                                  class="img-fluid rounded" style="width: 70px; height: 70px;"
                                                  alt="">
                                          </td>
                                          <td>{{ $category->name }}</td>
                                          <td>
                                              @if ($category->type == 'pengeluaran')
                                                  <span class="badge bg-danger">Pengeluaran</span>
                                              @else
                                                  <span class="badge bg-success">Pemasukan</span>
                                              @endif
                                          </td>
                                          <td>

                                              <div class="d-flex gap-2">
                                                  <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                                                      data-bs-target="#inlineForm-{{ $category->id }}">
                                                      Edit
                                                  </button>

                                                  <div class="modal fade" id="inlineForm-{{ $category->id }}" tabindex="-1"
                                                      role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
                                                      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"
                                                          role="document">
                                                          <div class="modal-content">
                                                              <div class="modal-header">
                                                                  <h4 class="modal-title" id="myModalLabel33">Tambahkan
                                                                      Kategori Penguluaran Disini</h4>
                                                                  <button type="button" class="btn-close"
                                                                      data-bs-dismiss="modal" aria-label="Close"></button>
                                                              </div>
                                                              <form action="{{ route('finance.category.update', $category->id) }}"
                                                                  method="POST" enctype="multipart/form-data">
                                                                  @method('PUT')
                                                                  @csrf
                                                                  <div class="modal-body">
                                                                      <div class="row g-2">
                                                                          <div class="col-12 col-md-6">
                                                                              <label for="name"
                                                                                  class="form-label">Nama</label>
                                                                              <input id="name" type="text"
                                                                                  class="form-control @error('name') is-invalid @enderror"
                                                                                  name="name"
                                                                                  value="{{ old('name', $category->name) }}">
                                                                          </div>
                                                                          <div class="col-12 col-md-6">
                                                                              <div class="form-check">
                                                                                  <input class="form-check-input"
                                                                                      type="radio" name="type"
                                                                                      value="pengeluaran"
                                                                                      id="radioDefault1"
                                                                                      {{ $category->type == 'pengeluaran' ? 'checked' : '' }}>
                                                                                  <label class="form-check-label"
                                                                                      for="radioDefault1">
                                                                                      Pengeluaran
                                                                                  </label>
                                                                              </div>
                                                                              <div class="form-check">
                                                                                  <input class="form-check-input"
                                                                                      type="radio" name="type"
                                                                                      value="pemasukan"
                                                                                      id="radioDefault2" {{ $category->type == 'pemasukan' ? 'checked' : '' }}>
                                                                                  <label class="form-check-label"
                                                                                      for="radioDefault2"
                                                                                      >
                                                                                      Pemasukan
                                                                                  </label>
                                                                              </div>
                                                                          </div>
                                                                          <div class="col-12 ">
                                                                              <input type="file" class="filepond"
                                                                                  name="icon">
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

                                                  <form action="{{ route('finance.category.destroy', $category->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                                      @csrf
                                                      @method('DELETE')
                                                      <button type="submit" class="btn btn-danger">Delete</button>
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
      <script>
          // Registrasi plugin preview gambar
          FilePond.registerPlugin(FilePondPluginImagePreview);

          // Aktifkan FilePond pada input
          document.querySelectorAll('.filepond').forEach((input) => {
              FilePond.create(input, {
                  allowImagePreview: true,
                  imagePreviewHeight: 150,
                  allowMultiple: false,
                  instantUpload: false,
                  storeAsFile: true,
                  labelIdle: 'Drag & Drop gambar atau <span class="filepond--label-action">Browse</span>'
              });
          });
      </script>
  @endsection
