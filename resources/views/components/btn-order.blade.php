@if (Auth::user()->role->name == 'kasir')
    @if (
        $order->metode_pembayaran == 'tunai' &&
            $order->status_pemesanan == 'belum dibayar' &&
            $order->opsi_pemesanan == 'diambil')
        <button type="button" class="btn btn-success btn-sm mb-1" data-bs-toggle="modal"
            data-bs-target="#bayarModal-{{ $order->id }}">
            Bayari
        </button>

        <!-- Modal -->
    @elseif ($order->status_pemesanan == 'diterima' || $order->status_pemesanan == 'dibayar')
        <span class="badge bg-success">
            <a href="{{ route('orders.confirm', $order->id) }}" class="text-white">
                <i class="fa-solid fa-circle-check"></i> Confirm
            </a>
        </span>
    @else
        <span class="badge bg-primary">
            <a href="{{ route('orders.show', $order->id) }}" class="text-white">
                <i class="bi bi-eye"></i> Lihat Detail
            </a>
        </span>
    @endif
@endif

@if (Auth::user()->role->name == 'kurir')
    @if ($order->status_pengiriman != 'diantar' && $order->kurir == null && $order->opsi_pemesanan == 'diantar')
        <span class="badge bg-warning">
            <a href="{{ route('orders.updateStatusAntar', $order->id) }}" class="text-white">
                <i class="fa-solid fa-truck-fast"></i> Antar Pesanan
            </a>
        </span>
    @elseif ($order->status_pengiriman == 'diantar')
        <span class="badge bg-info">
            <a href="{{ route('orders.updateStatusSampaiDitempat', $order->id) }}" class="text-white">
                <i class="fa-solid fa-check-double"></i> Pesanan Sampai
            </a>
        </span>
    @elseif (
        $order->metode_pembayaran == 'tunai' &&
            $order->status_pengiriman == 'sampai ditempat' &&
            $order->status_pemesanan == 'belum dibayar')
        <button type="button" class="btn btn-success btn-sm mb-1" data-bs-toggle="modal"
            data-bs-target="#bayarModal-{{ $order->id }}">
            Bayar
        </button>
    @endif

    <!-- Modal -->
    <span class="badge bg-primary">
        <a href="{{ route('orders.show', $order->id) }}" class="text-white">
            <i class="bi bi-eye"></i> Lihat Detail
        </a>
    </span>

@endif

@if (Auth::user()->role->name == 'admin')
    @if (
        $order->metode_pembayaran == 'tunai' &&
            $order->status_pemesanan == 'belum dibayar' &&
            $order->opsi_pemesanan == 'diambil')
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="btn btn-success btn-sm mb-1" data-bs-toggle="modal"
                data-bs-target="#bayarModal-{{ $order->id }}">
                Bayar
            </button>

            
            </span>
            <a href="{{ route('orders.updatePenerimaanPesanan', [$order->id, 'ditolak']) }}"
                class="btn btn-danger btn-sm" onclick="confirmAction(event, this.href)">
                Tolak Pesanan

            </a>
        </div>
        <!-- Modal -->
    @elseif (
        $order->metode_pembayaran == 'tunai' &&
            $order->status_pengiriman == 'sampai ditempat' &&
            $order->opsi_pemesanan == 'diantar' &&
            $order->status_pemesanan == 'belum dibayar')
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="btn btn-success btn-sm mb-1" data-bs-toggle="modal"
                data-bs-target="#bayarModal-{{ $order->id }}">
                Bayar

            </button>

            <a href="{{ route('orders.updatePenerimaanPesanan', [$order->id, 'ditolak']) }}"
                class="btn btn-danger btn-sm" onclick="confirmAction(event, this.href)">
                Tolak Pesanan

            </a>
        </div>

        <!-- Modal -->
    @elseif ($order->penerimaan_pesanan == false && $order->status_pemesanan == 'belum dibayar')
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('orders.updatePenerimaanPesanan', [$order->id, 'diterima']) }}"
                class="btn btn-success btn-sm">
                Terima Pesanan

            </a>


            <a href="{{ route('orders.updatePenerimaanPesanan', [$order->id, 'ditolak']) }}"
                class="btn btn-danger btn-sm" onclick="confirmAction(event, this.href)">
                Tolak Pesanan

            </a>
            <a href="{{ route('orders.chat', $order->id) }}" class="btn btn-success btn-sm">Kirim Pesan WA</a>

        </div>
    @elseif ($order->status_pemesanan == 'diterima' || $order->status_pemesanan == 'dibayar')
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-success">
                <a href="{{ route('orders.confirm', $order->id) }}" class="text-white">
                    <i class="fa-solid fa-circle-check"></i> Confirm
                </a>
            </span>
            <a href="{{ route('orders.chat', $order->id) }}" class="btn btn-success btn-sm">Kirim Pesan WA</a>

        </div>
    @elseif ($order->status_pemesanan == 'dibayar' && $order->opsi_pemesanan == 'ditempat')
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-success">
                <a href="{{ route('orders.confirm', $order->id) }}" class="text-white">
                    <i class="fa-solid fa-circle-check"></i> Confirm
                </a>
            </span>
            <a href="{{ route('orders.chat', $order->id) }}" class="btn btn-success btn-sm">Kirim Pesan WA</a>

        </div>
    @elseif ($order->status_pengiriman == 'diantar')
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-info">
                <a href="{{ route('orders.updateStatusSampaiDitempat', $order->id) }}" class="text-white">
                    <i class="fa-solid fa-check-double"></i> Pesanan Sampai
                </a>
            </span>
            <span class="badge bg-primary">
                <a href="{{ route('orders.show', $order->id) }}" class="text-white">
                    <i class="bi bi-eye"></i> Lihat Detail
                </a>
            </span>
            <a href="{{ route('orders.chat', $order->id) }}" class="btn btn-success btn-sm">Kirim Pesan WA</a>

        </div>
    @elseif(
        $order->status_pengiriman != 'diantar' &&
            $order->kurir == null &&
            $order->opsi_pemesanan == 'diantar' &&
            $order->status_pemesanan != 'tolak')
        <div class="d-flex align-items-center gap-2">

            <span class="badge bg-warning">
                <a href="{{ route('orders.updateStatusAntar', $order->id) }}" class="text-white">
                    <i class="fa-solid fa-truck-fast"></i> Antar Pesanan
                </a>
            </span>

            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-eye"></i> Lihat Detail
            </a>

            <a href="{{ route('orders.chat', $order->id) }}" class="btn btn-success btn-sm">Kirim Pesan WA</a>


        </div>
    @elseif (
        $order->opsi_pemesanan == 'dikirim luar' &&
            $order->status_pengiriman == 'dikirim' &&
            $order->status_pemesanan != 'selesai')
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success">
                <a href="{{ route('orders.confirm', $order->id) }}" class="text-white">
                    <i class="fa-solid fa-circle-check"></i> Confirm
                </a>
            </span>

            <a href="{{ route('orders.chat', $order->id) }}" class="btn btn-success btn-sm">Kirim Pesan WA</a>


        </div>
    @elseif ($order->opsi_pemesanan == 'dikirim luar' && $order->status_pengiriman != 'dikirim')
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-success btn-sm mb-1" data-bs-toggle="modal"
                data-bs-target="#kirimModal-{{ $order->id }}">
                Kirim Pesanan
                <i class="fa-solid fa-truck-fast"></i>
            </button>
            <a href="{{ route('orders.chat', $order->id) }}" class="btn btn-success btn-sm">Kirim Pesan WA</a>
        </div>
    @else
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-eye"></i> Lihat Detail
            </a>
            <a href="{{ route('orders.destroy', $order->id) }}" data-confirm-delete="true" class="btn btn-danger">
                Delete
            </a>
            <a href="{{ route('orders.chat', $order->id) }}" class="btn btn-success btn-sm">Kirim Pesan WA</a>

        </div>
    @endif


@endif

<div class="modal fade" id="bayarModal-{{ $order->id }}" tabindex="-1" role="dialog"
    aria-labelledby="bayarModalLabel-{{ $order->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bayarModalLabel-{{ $order->id }}">
                    Pembayaran
                    Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('orders.updateStatusBayar', $order->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Detail Produk</label>
                        <ul class="list-group">
                            @foreach ($order->orderProducts as $produk)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $produk->product->nama ?? ($produk->produk->nama ?? '-') }}
                                    <span class="badge bg-primary rounded-pill">
                                        {{ $produk->jumlah }} x Rp
                                        {{ number_format($produk->harga, 0, ',', '.') }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total Bayar</label>
                        <input type="text" class="form-control"
                            value="Rp {{ number_format($order->total_bayar, 0, ',', '.') }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Dibayar</label>
                        <input type="number" name="dibayar"
                            class="form-control @error('dibayar')
                                                                            is-invalid
                                                                        @enderror"
                            min="{{ $order->total_bayar }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kembalian</label>
                        <input type="text" class="form-control" id="kembalian-{{ $order->id }}" readonly>
                        <input type="hidden" name="kembalian" id="kembalian-hidden-{{ $order->id }}">
                    </div>

                </div>
                <div class="modal-footer flex-wrap">
                    <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                        <span>Tutup</span>
                    </button>
                    <button type="submit" class="btn btn-primary ms-1">
                        <span>Bayar</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="kirimModal-{{ $order->id }}" tabindex="-1" role="dialog"
    aria-labelledby="bayarModalLabel-{{ $order->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bayarModalLabel-{{ $order->id }}">
                    Pengiriman
                    Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('orders.pengiriman', $order->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Detail Produk</label>
                        <ul class="list-group">
                            @foreach ($order->orderProducts as $produk)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $produk->product->nama ?? ($produk->produk->nama ?? '-') }}
                                    <span class="badge bg-primary rounded-pill">
                                        {{ $produk->jumlah }} x Rp
                                        {{ number_format($produk->harga, 0, ',', '.') }}
                                    </span>
                                </li>
                            @endforeach
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Total Ongkir
                                <span class="badge bg-primary rounded-pill">
                                    {{ number_format($order->total_ongkir, 0, ',', '.') }}
                                </span>
                            </li>
                        </ul>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total Bayar</label>
                        <input type="text" class="form-control"
                            value="Rp {{ number_format($order->total_bayar, 0, ',', '.') }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No Resi</label>
                        <input type="text" name="no_resi" class="form-control" required>
                    </div>


                </div>
                <div class="modal-footer flex-wrap">
                    <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                        <span>Tutup</span>
                    </button>
                    <button type="submit" class="btn btn-primary ms-1">
                        <span>Sudah Dikirim</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const bayarInput{{ $order->id }} = document.querySelector(
            '#bayarModal-{{ $order->id }} input[name="dibayar"]');
        const kembalianInput{{ $order->id }} = document.getElementById('kembalian-{{ $order->id }}');
        const kembalianHiddenInput{{ $order->id }} = document.getElementById(
            'kembalian-hidden-{{ $order->id }}');
        if (bayarInput{{ $order->id }}) {
            bayarInput{{ $order->id }}.addEventListener('input', function() {
                let total = {{ $order->total_bayar }};
                let dibayar = parseInt(this.value) || 0;
                let kembalian = dibayar - total;
                kembalianInput{{ $order->id }}.value = kembalian > 0 ? 'Rp ' + kembalian
                    .toLocaleString('id-ID') : 'Rp 0';
                kembalianHiddenInput{{ $order->id }}.value = kembalian > 0 ? kembalian : 0;
            });
        }
    });
</script>
