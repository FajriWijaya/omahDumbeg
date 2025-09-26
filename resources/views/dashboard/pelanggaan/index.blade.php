  
  @extends('layouts.dashboard')


  @section('content')
         <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Pelanggan</h3>
                    <p class="text-subtitle text-muted">Manage employee data.</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item">Pelanggan</li>
                            <li class="breadcrumb-item active" aria-current="page">Table</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title">
                        List Semua Pelanggan
                    </h5>
                </div>
                <div class="d-flex gap-1 flex-wrap">
                    <div class="card-body">

                        <div class="d-flex">

                            <a href="{{ route('dashboard.pelanggan.create') }}" class="btn btn-primary mb-3 ms-auto me-2">Tambah Pelanggan</a>
                            
                            <div class="form-group">
                              <button type="button" class="btn btn-outline-primary mb-1" data-bs-toggle="modal"
                                  data-bs-target="#inlineForm">
                                  Tambahkan disini
                              </button>


                            <div class="modal fade" id="inlineForm" tabindex="-1" role="dialog"
                                aria-labelledby="myModalLabel33" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title" id="myModalLabel33">Tambahkan Produk Disini</h4>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('dashboard.pelanggan.store') }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="row g-2">
                                                    <div class="col-12 col-md-6">
                                                        <label for="nama" class="form-label">Nama</label>
                                                        <input id="nama" type="text" placeholder="Nama"
                                                            class="form-control" name="nama">
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label for="email" class="form-label">Email</label>
                                                        <input id="email" type="text" placeholder="Email"
                                                            class="form-control" name="email">
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label for="alamat" class="form-label">Alamat</label>
                                                        <input id="alamat" type="text" placeholder="Alamat"
                                                            class="form-control" name="alamat">
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label for="no_telepon" class="form-label">No Telepon</label>
                                                        <input id="no_telepon" type="number" placeholder="phone"
                                                            class="form-control" name="no_telepon">
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                            <div class="modal-footer flex-wrap">
                                                <button type="button" class="btn btn-light-secondary"
                                                    data-bs-dismiss="modal">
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
                          </div>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                                @php
                                    session()->forget('success');
                                @endphp
                            </div>
                        @endif

                        <table class="table table-striped" id="table1">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Alamat</th>
                                    <th>No.Telepon</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pelanggan as $plgn)
                                    <tr>
                                        <td>{{ $plgn->name }}</td>
                                        <td>{{ $plgn->alamat }}</td>
                                        <td>{{ $plgn->phone }}</td>
                                        <td>
                                            <div class="d-flex gap-1 flex-wrap">
                                                
                                                <a class="btn btn-warning btn-sm"
                                                    href="{{ route('dashboard.pelanggan.edit', $plgn->id) }}"><i
                                                        class="fa-solid fa-pen-to-square"></i></a>
                                                <form action="{{ route('dashboard.pelanggan.destroy', $plgn->id) }}" method="POST"
                                                    style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash-can"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
        </section>
    </div>
</div>
  @endsection
 