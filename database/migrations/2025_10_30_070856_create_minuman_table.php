<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('minumans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_minuman');
            $table->integer('harga');  // Ubah tipe data menjadi integer
            $table->integer('stok');   // Ubah tipe data menjadi integer
            $table->string('photo')->nullable();  // Menambahkan kolom 'photo' untuk gambar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('minumans');
    }
};
