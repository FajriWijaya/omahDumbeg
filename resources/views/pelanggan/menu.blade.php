@extends('layouts.pelanggan')



@section('content')
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Menu Kami</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item active text-primary">Silakan pilih menu favorit anda</li>
        </ol>
    </div>

    <div class="container-fluid fruite py-5">
        <div class="container py-5">
            {{-- Form Pencarian --}}
            <div class="row mb-4">
                <div class="col-lg-6 mx-auto">
                    <form action="{{ route('menu') }}" method="GET" class="d-flex">
                                <input type="text" name="search" class="form-control rounded-start-pill" placeholder="Cari menu favorit..." value="{{ request('search') }}">
                                <button type="submit" class="btn btn-primary rounded-end-pill ms-2 px-4">
                                    <i class="fa fa-search"></i> Cari
                                </button>
                            </form>
                </div>
            </div>
            {{-- End Form Pencarian --}}

            {{-- Tombol Kategori --}}
            <div class="row mb-4">
                <div class="col-lg-8 mx-auto text-center">
                    <a href="{{ route('menu', ['search' => request('search')]) }}" class="btn btn-outline-primary mx-1 {{ request('kategori') == null ? 'active' : '' }}">All</a>
                    <a href="{{ route('menu', ['kategori' => 'paket', 'search' => request('search')]) }}" class="btn btn-outline-primary mx-1 {{ request('kategori') == 'paket' ? 'active' : '' }}">Paket</a>
                    <a href="{{ route('menu', ['kategori' => 'satuan', 'search' => request('search')]) }}" class="btn btn-outline-primary mx-1 {{ request('kategori') == 'satuan' ? 'active' : '' }}">Satuan</a>
                </div>
            </div>
            {{-- End Tombol Kategori --}}

            <div class="row g-4">
                <div class="col-lg-12">
                    <div class="row g-3">
                        <div class="col-lg">
                            <div class="row g-4 justify-content-center">

                                @foreach ($products as $product)
                                    <div class="col-md-6 col-lg-6 col-xl-4">
                                        <div class="rounded position-relative fruite-item">
                                            <div class="fruite-img">
                                                <a href="{{ route('detailProduct', $product->id) }}">
                                                <img src="{{  $product->foto ? asset('img_product_upload/' . $product->foto) : 'https://pdbifiles.nos.jkt-1.neo.id/files/2017/09/18/apriyn7_Dumbek.jpg' }}" class="img-fluid w-100 rounded-top"
                                                    alt="">
                                                </a>
                                            </div>
                                            <div class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                                                style="top: 10px; left: 10px;">{{ $product->kategori }}</div>
                                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                <h4> <a href="{{ route('detailProduct', $product->id) }}">{{ $product->nama }}</a></h4>
                                                <p class="text-limited">{{ $product->deskripsi }}</p>
                                                <p class="mb-2">
                                                    <span class="badge bg-info text-dark">Stok: {{ $product->jumlah }}</span>
                                                </p>
                                                <div class="d-flex justify-content-between flex-lg-wrap">
                                                    <p class="text-dark fs-5 fw-bold mb-0">
                                                        Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                                                    <a href="#" onclick="addToCart({{ $product->id }})"
                                                        class="btn border border-secondary rounded-pill px-3 text-primary"><i
                                                            class="fa fa-shopping-bag me-2 text-primary"></i> Tambah
                                                        Keranjang</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                    {{ $products->links() }}
                                <!-- Pagination -->
                                <!-- <div class="col-12">
                                                <div class="pagination d-flex justify-content-center mt-5">
                                                    <a href="#" class="rounded">&laquo;</a>
                                                    <a href="#" class="active rounded">1</a>
                                                    <a href="#" class="rounded">2</a>
                                                    <a href="#" class="rounded">3</a>
                                                    <a href="#" class="rounded">4</a>
                                                    <a href="#" class="rounded">5</a>
                                                    <a href="#" class="rounded">6</a>
                                                    <a href="#" class="rounded">&raquo;</a>
                                                </div>
                                            </div> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <a href="{{ route('cart') }}" class="btn btn-lg btn-success border-3 border-success rounded-circle me-2"
       title="Lihat Keranjang"
       style="position: fixed; bottom: 60px; right: 40px; z-index: 1050;">
        <i class="fa fa-shopping-cart"></i>
        @php
            $cartCount = session('cart') ? collect(session('cart'))->count() : 0;
        @endphp
    
        @if ($cartCount > 0)
             <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $cartCount }}
            </span>
        @endif  
    </a>

   
@endsection


@section('script')

    <script>
        function addToCart(menuId){
            fetch("{{ route('cart.add') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    id: menuId
                })
            })
            .then(response => response.json())
            .then(data =>  {
                alert(data.message);
                location.reload();
            })
            .catch(error => console.error('Error:', error))
        }
    </script>
    
@endsection
