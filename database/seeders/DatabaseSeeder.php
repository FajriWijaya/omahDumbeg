<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

       $this->call([
            TokoDumbekSeeder::class,
            FinanceSeeder::class
        ]); 

        User::factory()->create([
            'name' => 'Fajri Wijaya',
            'email' => 'fajriwijaya000@gmail.com',
            'phone' => '081234567890',
            'alamat' => 'Jl. Contoh No. 123',
            'role_id' => 1, 
        ]);
    }
}
