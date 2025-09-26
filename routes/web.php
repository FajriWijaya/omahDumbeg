<?php

use App\Models\Order;
use Faker\Provider\ar_EG\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OngkirController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\TakeOrderController;
use App\Http\Controllers\FinanceCategoryController;
use App\Http\Controllers\LaporanPenjualanController;
use App\Http\Controllers\PenerimaanPesananController;

Route::get('/', function () {
    return redirect()->route('home');
});


Route::middleware('auth')->group(function () {

    Route::prefix('dashboard')->group(function () {



        // Route::get('/laporan/test', [LaporanPenjualanController::class, 'test'])->name('laporan.test');

        Route::middleware(['role:admin|kasir|kurir'])->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
            Route::get('/penjualan', [DashboardController::class, 'chartPejualan'])->name('dashboard.chart.penjualan');
            Route::get('/user-visit', [DashboardController::class, 'chartUserVisit'])->name('dashboard.chart.userVisit');
            Route::get('/pendapatan', [DashboardController::class, 'chartPendapatan'])->name('dashboard.chart.pendapatan');
        });

        Route::middleware(['role:admin'])->group(function () {

            Route::get('/pelanggan', [PelangganController::class, 'index'])->name('dashboard.pelanggan.index');
            Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('dashboard.pelanggan.create');
            Route::post('/pelanggan', [PelangganController::class, 'store'])->name('dashboard.pelanggan.store');
            Route::get('/pelanggan/{user}', [PelangganController::class, 'edit'])->name('dashboard.pelanggan.edit');
            Route::put('/pelanggan/{user}', [PelangganController::class, 'update'])->name('dashboard.pelanggan.update');
            Route::delete('/pelanggan/{user}', [PelangganController::class, 'destroy'])->name('dashboard.pelanggan.destroy');

            Route::get('/karyawan', [KaryawanController::class, 'index'])->name('dashboard.karyawan.index');

            Route::get('/role', [RoleController::class, 'index'])->name('dashboard.role.index');
            Route::post('/role', [RoleController::class, 'store'])->name('dashboard.role.store');
            Route::put('/role/{role}', [RoleController::class, 'update'])->name('dashboard.role.update');

            Route::resource('/product', ProductController::class);

            Route::get('/laporan', [LaporanPenjualanController::class, 'index'])->name('laporan.index');
            Route::post('/laporan', [LaporanPenjualanController::class, 'index'])->name('laporan.report');
            Route::post('/laporan/test', [LaporanPenjualanController::class, 'test'])->name('laporan.test');
            Route::get('/laporan/print', [LaporanPenjualanController::class, 'print'])->name('laporan.print');
            Route::get('/laporan/export/excel', [LaporanPenjualanController::class, 'exportExcel'])->name('laporan.exportExcel');
            Route::get('/laporan/export/pdf', [LaporanPenjualanController::class, 'exportPDF'])->name('laporan.exportPDF');

            Route::resource('/finance', FinanceController::class);
            Route::get('/print/finance', [FinanceController::class, 'print'])->name('finance.print');
            Route::get('/pdf/finance', [FinanceController::class, 'ExportPDF'])->name('finance.pdf');


            Route::get('category/finance', [FinanceCategoryController::class, 'index'])->name('finance.category.index');
            Route::post('category/finance', [FinanceCategoryController::class, 'store'])->name('finance.category.store');
            Route::put('category/finance/{financeCategory}', [FinanceCategoryController::class, 'update'])->name('finance.category.update');
            Route::delete('category/finance/{financeCategory}', [FinanceCategoryController::class, 'destroy'])->name('finance.category.destroy');
        });

        Route::middleware(['role:admin|kasir|kurir'])->group(function () {
            Route::put('/order/updateStatusBayar/{order}', [OrderController::class, 'updateStatusBayar'])->name('orders.updateStatusBayar');
            Route::get('/order', [OrderController::class, 'index'])->name('orders.index');
            Route::post('/order', [OrderController::class, 'index'])->name('orders.filter');
            Route::get('/order/show/{order}', [OrderController::class, 'show'])->name('orders.show');
            Route::get('/order/chat/{order}', [OrderController::class, 'chatWA'])->name('orders.chat');
        });



        Route::middleware(['role:admin|kasir'])->group(function () {
            Route::delete('/order/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
            Route::put('/order/pengiriman/{order}', [OrderController::class, 'addResi'])->name('orders.pengiriman');
            Route::get('/order/confirm/{order}', [OrderController::class, 'confirmOrder'])->name('orders.confirm');
            Route::get('/take-order', [TakeOrderController::class, 'index'])->name('takeOrders.index');
            Route::post('/take-order', [TakeOrderController::class, 'OrderProductStore'])->name('takeOrders.store');
            Route::put('/take-order/pembayaran/{order}', [TakeOrderController::class, 'PembayaranDitempat'])->name('takeOrders.pembayaran');
            Route::get('/order/penerimaan/{order}/{status}', [OrderController::class, 'updateStatuPenerimaanPesanan'])->name('orders.updatePenerimaanPesanan');
            Route::get('/check/update', [OrderController::class, 'lastUpdate'])->name('orders.lastUpdate');
        });


        Route::middleware(['role:admin|kurir'])->group(function () {
            Route::get('/order/updateStatusAntar/{order}', [OrderController::class, 'updateStatusAntar'])->name('orders.updateStatusAntar');
            Route::get('/order/updateStatusSampai/{order}', [OrderController::class, 'updateStatusSampai'])->name('orders.updateStatusSampaiDitempat');
        });
    });
});


Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('addDeviceInfo');

Route::get('/menu', [MenuController::class, 'index'])->name('menu')->middleware('addDeviceInfo');
Route::get('/menu/detail/{product}', [MenuController::class, 'detailProduct'])->name('detailProduct')->middleware('addDeviceInfo');

Route::get('/cart', [MenuController::class, 'cart'])->name('cart');
Route::post('/cart/add', [MenuController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/remove', [MenuController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/cart/update', [MenuController::class, 'updateCart'])->name('cart.update');
Route::get('/cart/clear', [MenuController::class, 'clearCart'])->name('cart.clear');

Route::get('/ongkir/province', [OngkirController::class, 'getProvinces'])->name('ongkir.province');
Route::get('/ongkir/city/{province_id}', [OngkirController::class, 'getCities'])->name('ongkir.city');
Route::post('/ongkir/check', [OngkirController::class, 'checkOngkir'])->name('ongkir.check');

Route::get('/penerimaan-pesanan', [PenerimaanPesananController::class, 'index'])->name('penerimaan-pesanan.index');

Route::get('/checkout/address', [MenuController::class, 'addressDelivery'])->name('checkout.address');
Route::post('/checkout/address/ongkir', [MenuController::class, 'checkOngkir'])->name('checkout.ongkir');

Route::get('/checkout', [MenuController::class, 'checkout'])->name('checkout');
Route::post('/checkout/store', [MenuController::class, 'checkoutStore'])->name('checkout.store');
Route::get('/checkout/success/{kode_pemesanan}', [MenuController::class, 'checkoutSuccess'])->name('checkout.success');
Route::get('/checkout/confirm/{kode_pemesanan}', [MenuController::class, 'ConfirmOrderPickup'])->name('checkout.confirmPickup');

Route::post('/e-payment', [PaymentController::class, 'index'])->name('payment');

Route::get('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');
