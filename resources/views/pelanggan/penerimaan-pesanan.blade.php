@extends('layouts.pelanggan')



@section('content')
    <div class="container-fluid py-5 d-flex justify-content-center">
        <div class="receipt border p-4 bg-white shadow" style="width: 450px;margin-top: 5rem">
            <div class="d-flex mb-1 justify-content-end">
                <button class="btn btn-primary rounded-circle " onclick="window.location.reload();"><i
                        class="fa-solid fa-arrow-rotate-right"></i></button>
            </div>
            <h5 class="text-center mb-2">Pesanan Berhasil Dibuat! <br></h5>
            @if ($order->penerimaan_pesanan)
                <p class="text-center text-success">Pesanan sudah diterima penjual, anda boleh untuk menyelesaikan proses
                    pembayaran</p>
            @elseif ($order->status_pemesanan == 'ditolak')
                <p class="text-center "><span class="badge bg-danger">Mohon maaf, penjual tidak bisa menerima pesanan saat
                        ini</span></p>
            @else
                <p class="text-center text-danger">Dimohon menunggu pessanan anda untuk diterima penjual</p>
            @endif

            <hr>
            <h4 class="fw-bold text-center">Kode Pemesanan: <br><span
                    class="text-primary">{{ $order->kode_pemesanan }}</span>
            </h4>



            <hr>
            @if ($order->penerimaan_pesanan == false || $order->status_pemesanan == 'ditolak')
                <a href="{{ route('menu') }}" class="btn btn-danger w-100">Batalkan pesanan</a>
            @else
                <a href="{{ route('checkout') }}" class="btn btn-primary w-100">lanjutkan pembayaran</a>
            @endif



        </div>
    </div>
@endsection

@section('script')
   <script>
        function confirmAction(event, url) {
            event.preventDefault();

            Swal.fire({
                title: "Tolak Pesanan ini?",
                text: "Apakah anda yakin ingin menolak?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, Tolak",
                cancelButtonText: "Batal", // tambahkan cancel text biar lebih jelas
            }).then((result) => {
                if (result.isConfirmed) {
                    // hanya jalan kalau user klik "Ya, Tolak"
                    window.location.href = url;
                }
                // kalau cancel, tidak terjadi apa-apa
            });
        }

        let lastUpdate = null;

        setInterval(() => {
            fetch('{{ route('orders.lastUpdate') }}')
                .then(res => res.json())
                .then(data => {
                    if (lastUpdate && lastUpdate !== data.updated_at) {
                        location.reload(); // reload jika ada perubahan
                    }
                    lastUpdate = data.updated_at;
                });
        }, 5000);
    </script>
@endsection
