<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MinumanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('minumans')->insert([
            [
                'photo' => 'public/images/thaitea.jpg',  // Pastikan path gambar sesuai
                'nama_minuman' => 'Original',
                'harga' => 2000000,
                'stok' => 10,
            ],
            [
                'photo' => 'public/images/thaitea.jpg',  // Pastikan path gambar sesuai
                'nama_minuman' => 'Matcha',
                'harga' => 5000,
                'stok' => 50,
            ],
        ]);
    }
}
