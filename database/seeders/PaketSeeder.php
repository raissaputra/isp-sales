<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Paket; // panggil model paket

class PaketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Paket::create([
            'nama' => 'Paket Bronze',
            'kecepatan' => '20 Mbps',
            'harga' => 250000,
            'status' => 'aktif'
        ]);

        Paket::create([
            'nama' => 'Paket Silver',
            'kecepatan' => '50 Mbps',
            'harga' => 400000,
            'status' => 'aktif'
        ]);

        Paket::create([
            'nama' => 'Paket Gold',
            'kecepatan' => '100 Mbps',
            'harga' => 700000,
            'status' => 'promo'
        ]);
    }
}
