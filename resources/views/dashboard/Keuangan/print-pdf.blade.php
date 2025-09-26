<!DOCTYPE html>
<html>

<head>
    <title>Laporan Pencatan Keuangan</title>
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

        th,
        td {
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
    <h2 style="text-align:center">Laporan Pencatan Keuangan</h2>
    <p style="text-align:center">Tanggal: {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Category</th>
                <th>Tipe</th>
                <th>Bukti Transaksi</th>
                <th>Nominal</th>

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
                    <td>
                        <a href="{{ asset('img_finance_upload/' . $finance->foto) }}"
                            data-lightbox="category-{{ $finance->id }}" data-title="{{ $finance->name }}">
                            @if ($finance->foto == null)
                                <p><i>Tidak Ada Bukti Foto </i></p>
                            @else
                                <img src="{{ asset('img_finance_upload/' . $finance->foto) }}"
                                    alt="{{ $finance->name }}" class="img-thumbnail" style="width:70px; height:70px;">
                        </a>
                            @endif
                    </td>
                    <td>Rp {{ number_format($finance->nominal, 0, ',', '.') }}</td>

            </tr>
            @endforeach
            <tr>
                <td colspan="2" class="total">TOTAL</td>
                <td colspan="4" class="text-right total">Rp
                    {{ number_format($finances->sum('nominal'), 0, ',', '.') }}</td>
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
