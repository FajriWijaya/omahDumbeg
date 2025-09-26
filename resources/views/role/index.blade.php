  @extends('layouts.dashboard')


  @section('content')
      <div class="page-heading">
          <div class="page-title">
              <div class="row">
                  <div class="col-12 col-md-6 order-md-1 order-last">
                      <h3>Roles</h3>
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
                          List Semua Role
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
                                      <h4 class="modal-title" id="myModalLabel33">Tambahkan Role Disini</h4>
                                      <button type="button" class="btn-close" data-bs-dismiss="modal"
                                          aria-label="Close"></button>
                                  </div>
                                  <form action="{{ route('dashboard.role.store') }}" method="POST"
                                      enctype="multipart/form-data">
                                      @csrf
                                      <div class="modal-body">
                                          <div class="row g-2">
                                              <div class="col-12 col-md-6">
                                                  <label for="name" class="form-label">Role</label>
                                                  <input id="name" type="text" placeholder="name Produk"
                                                      class="form-control @error('role') is-invalid @enderror"
                                                      name="name">
                                              </div>
                                              <div class="col-12 col-md-6">
                                                  <label for="description" class="form-label">Deskripsi</label>
                                                  <input id="description" type="text" placeholder="description Produk"
                                                      class="form-control @error('description')
                                                          is-invalid
                                                      @enderror"
                                                      name="description">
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
                                      <th>Role</th>
                                      <th>Deskripsi</th>
                                      <th>Action</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  @foreach ($roles as $role)
                                      <tr>
                                          <td>{{ $role->name }}
                                          <td>{{ $role->description }}</td>
                                          <td>
                                              <div class="d-flex align-items-center">
                                                  <button type="button" class="btn btn-warning shadow btn-xs sharp me-1" data-bs-toggle="modal" data-bs-target="#inlineForm-{{ $role->id }}"><i
                                                          class="fas fa-pencil-alt"></i></button>

                                                  <div class="modal fade" id="inlineForm-{{ $role->id }}" tabindex="-1" role="dialog"
                                                      aria-labelledby="myModalLabel33" aria-hidden="true">
                                                      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"
                                                          role="document">
                                                          <div class="modal-content">
                                                              <div class="modal-header">
                                                                  <h4 class="modal-title" id="myModalLabel33">Tambahkan
                                                                      Produk Disini</h4>
                                                                  <button type="button" class="btn-close"
                                                                      data-bs-dismiss="modal" aria-label="Close"></button>
                                                              </div>
                                                              <form action="{{ route('dashboard.role.update', $role->id) }}"
                                                                  method="POST" enctype="multipart/form-data">
                                                                  @method('PUT')
                                                                  @csrf
                                                                  <div class="modal-body">
                                                                      <div class="row g-2">
                                                                          <div class="col-12 col-md-6">
                                                                              <label for="name"
                                                                                  class="form-label">Role</label>
                                                                              <input id="name" type="text"
                                                                                  placeholder="name Produk"
                                                                                  class="form-control @error('role') is-invalid @enderror"
                                                                                  name="name" value="{{ $role->name }}">
                                                                          </div>
                                                                          <div class="col-12 col-md-6">
                                                                              <label for="description"
                                                                                  class="form-label">Deskripsi</label>
                                                                              <input id="description" type="text"
                                                                                  placeholder="description Produk"
                                                                                  class="form-control @error('description') is-invalid @enderror"
                                                                                  name="description" value=" {{ $role->description }}">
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
                                                                          <span>Ubah</span>
                                                                      </button>
                                                                  </div>
                                                              </form>
                                                          </div>
                                                      </div>
                                                  </div>

                                                  <a href="" class="btn btn-danger shadow btn-xs sharp"><i
                                                          class="fas fa-trash"></i></a>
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
