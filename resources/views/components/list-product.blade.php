<div class="container-fluid fruite py-5">
    <div class="container py-5">
        <div class="tab-class text-center">
            <div class="row g-4">
                <div class="col-lg-4 text-start">
                    <h1>Daftar Paket Dumbek</h1>
                </div>
            </div>
            <div class="tab-content">
                <div id="tab-1" class="tab-pane fade show p-0 active">
                    <div class="row g-4">
                        <div class="col-lg-12">
                            <div class="row g-4">
                                @foreach ($listPaketProducts as $product)
                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                        <div class="rounded position-relative fruite-item">
                                            <div class="fruite-img">
                                                <a href="{{ route('detailProduct', $product->id) }}">
                                                    <img src="{{ $product->foto ? asset('img_product_upload/' . $product->foto) : 'https://pdbifiles.nos.jkt-1.neo.id/files/2017/09/18/apriyn7_Dumbek.jpg' }}"
                                                        class="img-fluid w-100 rounded-top" alt="">
                                                </a>
                                            </div>
                                            <div class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                                                style="top: 10px; left: 10px;">{{ $product->kategori }} dumbag</div>
                                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                <a href="{{ route('detailProduct', $product->id) }}">
                                                    <h4>{{ $product->nama }}</h4>
                                                </a>
                                                <p>{{ $product->deskripsi }}</p>
                                                <div class="d-flex justify-content-between flex-lg-wrap">
                                                    <p class="text-dark fs-5 fw-bold mb-0">Rp
                                                        {{ number_format($product->harga, 0, ',', '.') }}</p>
                                                    <a href="#" onclick="addToCart({{ $product->id }})"
                                                        class="btn border border-secondary rounded-pill px-3 text-primary"><i
                                                            class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                                                        cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach


                            </div>
                        </div>
                    </div>
                </div>



            </div>
        </div>
    </div>
</div>

<div class="container-fluid vesitable py-5">
    <div class="container py-5">
        <h1 class="mb-0">Daftar Dumbek Satuan/Eceran</h1>
        <div class="owl-carousel vegetable-carousel justify-content-center">

            @foreach ($listSatuanProducts as $product)
                <div class="border border-primary rounded position-relative vesitable-item">
                    <div class="vesitable-img">
                    <a href="{{ route('detailProduct', $product->id) }}">
                        <img src="{{ $product->foto ? asset('img_product_upload/' . $product->foto) : 'https://pdbifiles.nos.jkt-1.neo.id/files/2017/09/18/apriyn7_Dumbek.jpg' }}"
                            class="img-fluid w-100 rounded-top" alt="">
                    </a>
                    </div>
                    <div class="text-white bg-primary px-3 py-1 rounded position-absolute"
                        style="top: 10px; right: 10px;">{{ $product->kategori }}</div>
                    <div class="p-4 rounded-bottom">
                    <a href="{{ route('detailProduct', $product->id) }}">
                        <h4>{{ $product->nama }}</h4>
                    </a>
                        <p>{{ $product->deskripsi }}</p>
                        <div class="d-flex justify-content-between flex-lg-wrap">
                            <p class="text-dark fs-5 fw-bold mb-0">{{ number_format($product->harga) }}</p>
                            <a href="#" onclick="addToCart({{ $product->id }})"
                                class="btn border border-secondary rounded-pill px-3 text-primary"><i
                                    class="fa fa-shopping-bag me-2 text-primary"></i> Add to cart</a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</div>
