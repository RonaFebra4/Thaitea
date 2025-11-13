<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Menggunakan Faker untuk membuat data dummy
        \App\Models\Penjualan::create([
            'no_bon' => 'BON001',
            'total' => 100000,
            'tgl' => Carbon::now()->format('Y-m-d'),
            'diskon' => 10,
            'status' => 'lunas',
            'kd_kasir' => 'KAS001',
        ]);

        \App\Models\Penjualan::create([
            'no_bon' => 'BON002',
            'total' => 200000,
            'tgl' => Carbon::now()->subDays(1)->format('Y-m-d'),
            'diskon' => 5,
            'status' => 'belum_bayar',
            'kd_kasir' => 'KAS002',
        ]);

        \App\Models\Penjualan::create([
            'no_bon' => 'BON003',
            'total' => 300000,
            'tgl' => Carbon::now()->subDays(2)->format('Y-m-d'),
            'diskon' => 0,
            'status' => 'batal',
            'kd_kasir' => 'KAS003',
        ]);

        // Contoh data lebih banyak bisa ditambahkan di sini
        \App\Models\Penjualan::create([
            'no_bon' => 'BON004',
            'total' => 150000,
            'tgl' => Carbon::now()->subDays(3)->format('Y-m-d'),
            'diskon' => 15,
            'status' => 'lunas',
            'kd_kasir' => 'KAS004',
        ]);

        \App\Models\Penjualan::create([
            'no_bon' => 'BON005',
            'total' => 50000,
            'tgl' => Carbon::now()->subDays(5)->format('Y-m-d'),
            'diskon' => 20,
            'status' => 'belum_bayar',
            'kd_kasir' => 'KAS005',
        ]);
    }
}
