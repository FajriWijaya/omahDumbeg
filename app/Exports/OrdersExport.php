<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class OrdersExport implements FromCollection, WithHeadings, WithMapping,  WithStyles, WithColumnFormatting, WithEvents
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {

        $orders = session('orders');
        return  $orders;
    }

    public function map($order): array
    {

        // Gabungkan semua product dalam satu string
        $produkList = $order->orderProducts->map(function ($item) {
            $harga = (string) number_format($item->product->harga, 0, ',', ',');
            return $item->product->nama . '(' . ' ' . $item->jumlah . 'x' . " " . 'Rp' . $harga . ')';
        })->implode(', ');

        return [
            $order->kode_pemesanan,
            $order->tanggal_pemesanan,
            $order->tanggal_pesanan_diterima,
            $order->pelanggan->name ?? '-',
            $order->pelanggan->alamat ?? '-',
            $order->opsi_pemesanan,
            $order->kasir->name ?? '-',
            $order->kurir->name ?? '-',
            $order->total_bayar,
            $order->dibayar,
            $order->kembalian,
            $produkList,
        ];
    }

    public function headings(): array
    {
        return [
            'Kode Pemesanan',
            'Tanggal Pemesanan',
            'Tanggal Pesanan Diterima',
            'Nama Pelanggan',
            'Alamat Pelanggan',
            'Opsi Pemesanan',
            'Kasir',
            'Kurir',
            'Total Bayar',
            'Dibayar',
            'Kembalian',
            'Produk',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Style header (baris 1)
        $sheet->getStyle('A1:L1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'], // warna tulisan putih
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'color' => ['rgb' => '4CAF50'], // warna hijau header
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Auto-size kolom
        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }

    public function columnFormats(): array
    {
        return [
            // Kolom D (Total Bayar) → Format Rupiah
            'D' => '"Rp" #,##0_-',

        ];
    }


    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Ambil jumlah baris terakhir
                $lastRow = $event->sheet->getDelegate()->getHighestRow();
                $lastColumn = $event->sheet->getDelegate()->getHighestColumn();

                // Range semua data
                $cellRange = 'A1:' . $lastColumn . $lastRow;

                // Apply border ke semua cell
                $event->sheet->getStyle($cellRange)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                // Style header khusus
                $event->sheet->getStyle('A1:L1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'color' => ['rgb' => '4CAF50'], // hijau
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);
            },
        ];
    }
}
