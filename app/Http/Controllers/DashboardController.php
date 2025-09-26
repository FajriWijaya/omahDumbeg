<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\UserDevice;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Finance;
use App\Models\FinanceCategory;
use Carbon\Carbon;

class DashboardController extends Controller
{

    public function index()
    {
        $totalPemasukan = Finance::whereHas('kategori', function ($query) {
            $query->where('type', 'pemasukan');
        })->sum('nominal');
        $totalPengeluaran = Finance::whereHas('kategori', function ($query) {
            $query->where('type', 'pengeluaran');
        })->sum('nominal');
        $totalPemesanan = Order::count();
        $totalPendapatan = $totalPemasukan - $totalPengeluaran;
        $totalProduk = Product::count();
        $totalCurrentDeviceActive = UserDevice::where('last_active',  Carbon::now()->format('Y-m-d'))->count();
       

        return view('dashboard.index', compact('totalPemesanan', 'totalPendapatan', 'totalProduk', 'totalCurrentDeviceActive', 'totalPemasukan', 'totalPengeluaran'));
    }

    public function chartPejualan()
    {
        // Ambil data order per bulan
        $orders = Order::where('status_pemesanan', '!=', 'belum dibayar')
            ->selectRaw('MONTH(tanggal_pemesanan) as month, COUNT(*) as total_orders')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get()
            ->pluck('total_orders', 'month'); // hasil: [1 => 5, 2 => 8, ...]

        // Siapkan array 12 bulan, default 0
        $data = [];
        for ($m = 1; $m <= 12; $m++) {
            $data[] = $orders[$m] ?? 0;
        }

        return response()->json($data);
    }

    public function chartUserVisit()
    {
        $devices = UserDevice::selectRaw('MONTH(last_active) as month, COUNT(*) as user_visits')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get()
            ->pluck('user_visits', 'month');

        $data = [];
        for ($m = 1; $m <= 12; $m++) {
            $data[] = $devices[$m] ?? 0;
        }

        return response()->json($data);
    }

    public function chartPendapatan()
    {
        $pendapatan = Order::where('status_pemesanan', '!=', 'belum dibayar')
            ->selectRaw('MONTH(tanggal_pemesanan) as month, SUM(total_bayar) as total_revenue')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get()
            ->pluck('total_revenue', 'month');

        $data = [];
        for ($m = 1; $m <= 12; $m++) {
            
            $data[] =  $pendapatan[$m] ?? 0;
        }

        return response()->json($data);
    }
}
