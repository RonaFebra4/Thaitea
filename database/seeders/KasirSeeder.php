<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KasirSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kasirs')->insert([
            'name' => 'Rona',
            'email' => 'ronamarhas@gmail.com',
            'password' => bcrypt('12345678')
        ]);
    }
}
