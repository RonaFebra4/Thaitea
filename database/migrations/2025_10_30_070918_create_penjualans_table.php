<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();  // ID sebagai primary key
            $table->string('no_bon')->unique();  // Kolom no_bon, string dengan unique constraint
            $table->decimal('total', 15, 2);  // Kolom total, tipe decimal untuk jumlah uang
            $table->date('tgl');  // Kolom tgl, tipe date
            $table->decimal('diskon', 5, 2)->default(0);  // Kolom diskon, tipe decimal
            $table->enum('status', ['belum_bayar', 'lunas', 'batal']);  // Kolom status dengan enum
            $table->string('kd_kasir');  // Kolom kd_kasir, string
            $table->timestamps();  // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
