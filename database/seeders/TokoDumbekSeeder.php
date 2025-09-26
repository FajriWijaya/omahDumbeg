<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TokoDumbekSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $products = [
        //     [
        //         'kode' => 'P001',
        //         'nama' => 'Dumbek Coklat',
        //         'deskripsi' => 'Dumbek rasa coklat lezat',
        //         'harga' => 7500,
        //         'jumlah' => 120,
        //         'berat' => 10,
        //         'foto' => null,
        //         'kategori' => 'satuan',
        //         'tanggal_produksi' => now()->subDays(1),
        //         'status' => 'tersedia',
        //     ],
        //     [
        //         'kode' => 'P002',
        //         'nama' => 'Dumbek Stroberi',
        //         'deskripsi' => 'Dumbek dengan rasa stroberi segar',
        //         'harga' => 8500,
        //         'jumlah' => 80,
        //         'berat' => 10,
        //         'foto' => null,
        //         'kategori' => 'satuan',
        //         'tanggal_produksi' => now()->subDays(2),
        //         'status' => 'tersedia',
        //     ],
        //     [
        //         'kode' => 'P003',
        //         'nama' => 'Dumbek Stroberi',
        //         'deskripsi' => 'Dumbek dengan rasa stroberi segar',
        //         'harga' => 8500,
        //         'jumlah' => 80,
        //         'berat' => 10,
        //         'foto' => null,
        //         'kategori' => 'satuan',
        //         'tanggal_produksi' => now()->subDays(2),
        //         'status' => 'tersedia',
        //     ],
        //     [
        //         'kode' => 'P004',
        //         'nama' => 'Paket Dumbek Keju isi 10',
        //         'deskripsi' => 'Dumbek asin gurih rasa keju',
        //         'kategori' => 'paket',
        //         'harga' => 13000,
        //         'berat' => 750,
        //         'jumlah' => 60,
        //         'foto' => null,
        //         'tanggal_produksi' => now()->subDays(3),
        //         'status' => 'tersedia',
        //     ],
        //     [
        //         'kode' => 'P005',
        //         'nama' => 'Paket Dumbek Matcha isi 10',
        //         'deskripsi' => 'Dumbek asin gurih rasa matcha',
        //         'kategori' => 'paket',
        //         'harga' => 13000,
        //         'jumlah' => 60,
        //         'berat' => 750,
        //         'foto' => null,
        //         'tanggal_produksi' => now()->subDays(3),
        //         'status' => 'tersedia',
        //     ],
        //     [
        //         'kode' => 'P006',
        //         'nama' => 'Dumbek Pandan',
        //         'deskripsi' => 'Dumbek aroma pandan wangi',
        //         'harga' => 7000,
        //         'jumlah' => 150,
        //         'berat' => 10,
        //         'foto' => null,
        //         'kategori' => 'satuan',
        //         'tanggal_produksi' => now()->subDays(4),
        //         'status' => 'tersedia',
        //     ],
        //     [
        //         'kode' => 'P007',
        //         'nama' => 'Dumbek Vanilla',
        //         'deskripsi' => 'Dumbek dengan rasa vanilla yang manis',
        //         'harga' => 8000,
        //         'jumlah' => 100,
        //         'berat' => 10,
        //         'foto' => null,
        //         'kategori' => 'satuan',
        //         'tanggal_produksi' => now()->subDays(5),
        //         'status' => 'tersedia',
        //     ],
        //     [
        //         'kode' => 'P008',
        //         'nama' => 'Dumbek Kopi',
        //         'deskripsi' => 'Dumbek rasa kopi untuk pecinta kafein',
        //         'harga' => 9500,
        //         'jumlah' => 70,
        //         'berat' => 10,
        //         'foto' => null,
        //         'kategori' => 'satuan',
        //         'tanggal_produksi' => now()->subDays(6),
        //         'status' => 'tersedia',
        //     ],
        //     [
        //         'kode' => 'P009',
        //         'nama' => 'Dumbek Durian',
        //         'deskripsi' => 'Dumbek rasa durian legit',
        //         'harga' => 12000,
        //         'jumlah' => 40,
        //         'berat' => 10,
        //         'foto' => null,
        //         'kategori' => 'satuan',
        //         'tanggal_produksi' => now()->subDays(7),
        //         'status' => 'tersedia',
        //     ],
        //     [
        //         'kode' => 'P010',
        //         'nama' => 'Dumbek Mangga',
        //         'deskripsi' => 'Dumbek dengan rasa mangga tropis',
        //         'harga' => 8500,
        //         'jumlah' => 110,
        //         'berat' => 10,  
        //         'foto' => null,
        //         'kategori' => 'satuan',
        //         'tanggal_produksi' => now()->subDays(8),
        //         'status' => 'tersedia',
        //     ],
        //     [
        //         'kode' => 'P011',
        //         'nama' => 'Dumbek Kacang',
        //         'deskripsi' => 'Dumbek isi kacang tanah renyah',
        //         'harga' => 9500,
        //         'jumlah' => 90,
        //         'berat' => 10,
        //         'foto' => null,
        //         'kategori' => 'satuan',
        //         'tanggal_produksi' => now()->subDays(9),
        //         'status' => 'tersedia',
        //     ],
        //     [
        //         'kode' => 'P012',
        //         'nama' => 'Dumbek Pisang',
        //         'deskripsi' => 'Dumbek dengan rasa pisang manis',
        //         'harga' => 7800,
        //         'jumlah' => 75,
        //         'berat' => 10,
        //         'foto' => null,
        //         'kategori' => 'satuan',
        //         'tanggal_produksi' => now()->subDays(10),
        //         'status' => 'tersedia',
        //     ],
        //     [
        //         'kode' => 'P013',
        //         'nama' => 'Paket Dumbek Pisang isi 10',
        //         'deskripsi' => 'Dumbek dengan rasa pisang manis',
        //         'harga' => 7800,
        //         'jumlah' => 75,
        //         'berat' => 750,
        //         'foto' => null,
        //         'kategori' => 'satuan',
        //         'tanggal_produksi' => now()->subDays(10),
        //         'status' => 'tersedia',
        //     ],
        //     [
        //         'kode' => 'P014',
        //         'nama' => 'Paket Dumbek Mix isi 10',
        //         'deskripsi' => 'Dumbek dengan rasa pisang, coklat, keju, stroberi, dan vanilla',
        //         'harga' => 15000,
        //         'jumlah' => 75,
        //         'berat' => 750,
        //         'foto' => null,
        //         'kategori' => 'paket',
        //         'tanggal_produksi' => now()->subDays(10),
        //         'status' => 'tersedia',
        //     ],
        //     [
        //         'kode' => 'P015',
        //         'nama' => 'Paket Dumbek Mix isi 10',
        //         'deskripsi' => 'Dumbek dengan rasa pisang, coklat, keju, stroberi, dan vanilla',
        //         'harga' => 15000,
        //         'jumlah' => 75,
        //         'berat' => 750, // berat dalam gram
        //         'foto' => null,
        //         'kategori' => 'paket',
        //         'tanggal_produksi' => now()->subDays(10),
        //         'status' => 'tersedia',
        //     ],
        // ];

        // // Generate additional products dynamically if needed
        // for ($i = 16; $i <= 33; $i++) {
        //     $products[] = [
        //         'kode' => 'P' . str_pad($i, 3, '0', STR_PAD_LEFT),
        //         'nama' => 'Dumbek Rasa ' . ['Melon', 'Blueberry', 'Matcha', 'Karamel', 'Madu', 'Apel', 'Anggur', 'Peppermint', 'Susu', 'Tiramisu', 'Kopi Latte', 'Nanas', 'Leci', 'Jeruk', 'Kelapa', 'Kismis', 'Kacang Hijau', 'Teh Hijau', 'Cookies', 'Red Velvet'][($i - 14) % 20],
        //         'deskripsi' => 'Dumbek rasa unik ' . Str::random(10),
        //         'harga' => rand(7000, 12000),
        //         'jumlah' => rand(40, 150),
        //         'berat' => 10, // berat dalam gram
        //         'foto' => null,
        //         'kategori' => 'satuan',
        //         'tanggal_produksi' => now()->subDays($i),
        //         'status' => rand(0, 1) ? 'tersedia' : 'tidak tersedia',
        //     ];
        // }

        DB::table('products')->insert([
            [
                'kode' => 'P001',
                'nama' => 'Dumbeg Original Satuan',
                'harga' => 2000,
                'berat' => 10,
                'jumlah' => 100,
                'foto' => null,
                'kategori' => 'satuan',
                'tanggal_produksi' => now()->subDays(1),
                'status' => 'tersedia',
                'deskripsi' => 'Dumbek Dumbeg Satuan',
            ],
            [
                'kode' => 'P002',
                'nama' => 'Dumbeg Original Paket isi 10',
                'harga' => 20000,
                'berat' => 750,
                'jumlah' => 100,
                'foto' => null,
                'kategori' => 'paket',
                'tanggal_produksi' => now()->subDays(1),
                'status' => 'tersedia',
                'deskripsi' => 'Dumbeg dengan rasa autentik dan kualitas terbaik',
            ]
        ]);


        DB::table('roles')->insert([
            ['name' => 'admin', 'description' => 'Administrator'],
            ['name' => 'kasir', 'description' => 'Mengelola pemesanan'],
            ['name' => 'kurir', 'description' => 'Mengantarkan pesanan'],
            ['name' => 'pelanggan', 'description' => 'Guest User'],
        ]);

        DB::table('users')->insert([
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'password' => bcrypt('password'),
                'phone' => '081234567890',
                'alamat' => 'Jl. Kebon Jeruk No. 45',
                'role_id' => 3
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@gmail.com',
                'password' => bcrypt('password'),
                'phone' => '082345678901',
                'alamat' => 'Jl. Melati No. 12',
                'role_id' => 2
            ],
            [
                'name' => 'Andi Wijaya',
                'email' => 'andi@gmail.com',
                'password' => bcrypt('password'),
                'phone' => '083456789012',
                'alamat' => 'Jl. Anggrek No. 34',
                'role_id' => 4
            ]
        ]);

        // for ($i = 1; $i <= 20; $i++) {
        //     // ambil user random
        //     $user = User::inRandomOrder()->first();

        //     // random tanggal dalam 90 hari terakhir
        //     $tanggalPemesanan = Carbon::now()->subDays(rand(1, 90));

        //     // buat kode unik
        //     $kodePemesanan = 'ORD-' . strtoupper(Str::random(6));

        //     // pilih status & metode
        //     $statusList = ['belum dibayar', 'dibayar', 'diterima', 'selesai'];
        //     $status = $statusList[array_rand($statusList)];

        //     $metodeList = ['tunai', 'qris'];
        //     $metode = $metodeList[array_rand($metodeList)];

        //     // insert order
        //     $orderId = DB::table('orders')->insertGetId([
        //         'kode_pemesanan' => $kodePemesanan,
        //         'pelanggan_id' => $user->id,
        //         'opsi_pemesanan' =>  'diambil',
        //         'tanggal_pemesanan' => $tanggalPemesanan,
        //         'tanggal_pesanan_diterima' => $status === 'diterima'
        //             ? $tanggalPemesanan->copy()->addDays(rand(1, 5))
        //             : null,
        //         'total_bayar' => 0, // nanti di-update
        //         'dibayar' => null,
        //         'kembalian' => null,
        //         'status_pemesanan' => $status,
        //         'metode_pembayaran' => $metode,
        //         'catatan' => rand(0, 1) ? 'Tanpa sambal' : null,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);

        //     // buat detail produk (1–4 produk per order)
        //     $jumlahProduk = rand(1, 4);
        //     $totalBayar = 0;

        //     for ($j = 1; $j <= $jumlahProduk; $j++) {
        //         $product = Product::inRandomOrder()->first();

        //         $harga = $product->harga ?? rand(10000, 50000); // fallback jika harga null
        //         $jumlah = rand(1, 3);
        //         $totalHarga = $harga * $jumlah;

        //         DB::table('order_products')->insert([
        //             'order_id' => $orderId,
        //             'product_id' => $product->id,
        //             'jumlah' => $jumlah,
        //             'harga' => $harga,
        //             'total_harga' => $totalHarga,
        //             'created_at' => now(),
        //             'updated_at' => now(),
        //         ]);

        //         $totalBayar += $totalHarga;
        //     }

        //     // update total bayar, dibayar, kembalian
        //     DB::table('orders')->where('id', $orderId)->update([
        //         'total_bayar' => $totalBayar,
        //         'dibayar' => $status !== 'belum dibayar' ? $totalBayar : null,
        //         'kembalian' => $status !== 'belum dibayar' ? rand(0, 5000) : null,
        //     ]);
        // }
    }
}
