<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Exports\OrdersExport;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class LaporanPenjualanController extends Controller
{
    public function index(Request $request)
    {

        $range_tanggal_pemesanan = $request->range_tanggal_pemesanan;
        $range_tanggal_dikirim = $request->range_tanggal_dikirim;
        $range_tanggal_diterima = $request->range_tanggal_diterima;
        $status_pemesanan = $request->status_pemesanan;
        $opsi_pemesanan = $request->opsi_pemesanan;

        

        // dd($range_tanggal_pemesanan, $range_tanggal_dikirim, $range_tanggal_diterima);

        $dates_pemesanan = explode(' to ', $range_tanggal_pemesanan);
        $dates_dikirim = explode(' to ', $range_tanggal_dikirim);
        $dates_diterima = explode(' to ', $range_tanggal_diterima);

        $query = \App\Models\Order::query();

        if ($request->filled('status_pemesanan')) {
            $query->where('status_pemesanan', $request->status_pemesanan);
        }

        if ($request->filled('opsi_pemesanan')) {
            $query->where('opsi_pemesanan', $request->opsi_pemesanan);
        }

        if ($request->filled('range_tanggal_pemesanan') && $request->filled('range_tanggal_dikirim') && $request->filled('range_tanggal_diterima')) {
            $query->TanggalPemesanan($dates_pemesanan[0], $dates_pemesanan[1])
                ->TanggalPengiriman($dates_dikirim[0], $dates_dikirim[1])
                ->TanggalDiterima($dates_diterima[0], $dates_diterima[1]);
        }


        // Urutkan & load relasi
        $orderQuery = $query->with('orderProducts.product', 'pelanggan')
            ->get();

             session([
            'orders' => $orderQuery,
            'dates_pemesanan' =>  $dates_pemesanan,
            'dates_dikirim' => $dates_dikirim,
            'dates_diterima' => $dates_diterima,
            'status_pemesanan' => $status_pemesanan,
            'opsi_pemesanan' => $opsi_pemesanan
        ]);

        // dd('dates_pemesanan', $dates_pemesanan, 'dates_dikirim', $dates_dikirim, 'dates_diterima', $dates_diterima, 'status_pemesanan', $status_pemesanan, 'opsi_pemesanan', $opsi_pemesanan);

        $orders = session('orders');


        return view('dashboard.laporan-penjualan.index', compact('orders'));
    }


    public function exportExcel()
    {
        return Excel::download(new OrdersExport, 'laporan_penjualan.xlsx');
    }
    public function exportPDF(Request $request)
    {

        $orders = session('orders');
        $total = $orders->sum('total_bayar');
       
        
        $pdf = Pdf::loadView('dashboard.laporan-penjualan.print-pdf', compact('orders', 'total'));

        return $pdf->download('laporan-penjualan.pdf');
    }

    public function print(Request $request)
    {

        if ($request->has('start_date') || $request->has('end_date')) {
            session([
                'start_date' => $request->start_date,
                'end_date'   => $request->end_date
            ]);
        }

        // Ambil nilai filter dari session (jika ada)
        $startDate = session('start_date');
        $endDate   = session('end_date');

        // Awali query
        $query = Order::query();

        // Terapkan filter jika keduanya ada
        if (!empty($startDate) && !empty($endDate)) {
            $query->filterDate($startDate, $endDate);
        }



        // Urutkan & load relasi
        $orders = $query->orderBy('tanggal_pemesanan', 'asc')
            ->where('status_pemesanan', 'selesai')
            ->with('orderProducts.product', 'pelanggan')
            ->get();

        $total = $orders->sum('total_bayar');




        return view('dashboard.laporan-penjualan.print-pdf', compact('orders', 'total'));
    }
    public function test(Request $request)
    {

     

        $range_tanggal_pemesanan = $request->range_tanggal_pemesanan;
        $range_tanggal_dikirim = $request->range_tanggal_dikirim;
        $range_tanggal_diterima = $request->range_tanggal_diterima;

        // dd($range_tanggal_pemesanan, $range_tanggal_dikirim, $range_tanggal_diterima);

        $dates_pemesanan = explode(' to ', $range_tanggal_pemesanan);
        $dates_dikirim = explode(' to ', $range_tanggal_dikirim);
        $dates_diterima = explode(' to ', $range_tanggal_diterima);


        $query = \App\Models\Order::query();

        if ($request->filled('status_pemesanan')) {
            $query->where('status_pemesanan', $request->status_pemesanan);
        }

        if ($request->filled('opsi_pemesanan')) {
            $query->where('opsi_pemesanan', $request->opsi_pemesanan);
        }

        if ($request->filled('range_tanggal_pemesanan') && $request->filled('range_tanggal_dikirim') && $request->filled('range_tanggal_diterima')) {
            $query->TanggalPemesanan($dates_pemesanan[0], $dates_pemesanan[1])
                ->TanggalPengiriman($dates_dikirim[0], $dates_dikirim[1])
                ->TanggalDiterima($dates_diterima[0], $dates_diterima[1]);
        }

        $orders = $query->get();

        dd($orders);

        // $orders = Order::query()
        //     ->when($request->status_pemesanan, fn($q) => $q->status($request->status_pemesanan))
        //     ->when($request->opsi_pemesanan, fn($q) => $q->opsi($request->opsi_pemesanan))
        //     ->when(
        //         $dates_pemesanan[0] && $dates_pemesanan[1],
        //         fn($q) => $q->TanggalPemesanan($dates_pemesanan[0], $dates_pemesanan[1])
        //     )
        //     ->when(
        //         $dates_dikirim[0] && $dates_dikirim[1],
        //         fn($q) => $q->TanggalPengiriman($dates_dikirim[0], $dates_dikirim[1])
        //     )
        //     ->when(
        //         $dates_diterima[0] && $dates_diterima[1],
        //         fn($q) => $q->TanggalDiterima($dates_diterima[0], $dates_diterima[1])
        //     )
        //     ->with('orderProducts.product', 'pelanggan')
        //     ->get();

        // dd($orders);
    }
}
