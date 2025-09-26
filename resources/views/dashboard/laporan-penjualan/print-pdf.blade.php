<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
        th {
            background: #4CAF50;
            color: #fff;
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .total {
            font-weight: bold;
            background: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center">Laporan Penjualan</h2>
    {{-- <p style="text-align:center">Periode: {{ $startDate }} s/d {{ $endDate }}</p> --}}

    <table>
        <thead>
            <tr>
                <th>Kode Pemsanan</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Total Bayar</th>
                <th>Produk</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->pelanggan->name ?? '-' }}</td>
                <td>{{ $order->tanggal_pemesanan }}</td>
                <td>{{ $order->kasir->name }}</td>
                <td class="text-right">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                <td>
                    @foreach($order->orderProducts as $op)
                        {{ $op->product->nama }} ({{ $op->product->harga }} x{{ $op->jumlah }}) <br>
                    @endforeach
                </td>
            </tr>
            @endforeach
            <tr>
                <td colspan="2" class="total">TOTAL</td>
                <td colspan="4" class="text-right total">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
