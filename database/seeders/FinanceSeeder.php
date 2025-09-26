<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class FinanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('finance_categories')->insert([
            [
                'name' => 'Bahan Baku',
                'type' => 'pengeluaran',
                'icon' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Gaji',
                'type' => 'pemasukan',
                'icon' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Produk Terjual',
                'type' => 'pemasukan',
                'icon' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Transportasi',
                'type' => 'pengeluaran',
                'icon' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Internet',
                'type' => 'pengeluaran',
                'icon' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
