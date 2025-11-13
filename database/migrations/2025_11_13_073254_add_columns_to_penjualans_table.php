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
    Schema::table('penjualans', function (Blueprint $table) {
        $table->string('no_bon')->unique();
        $table->decimal('total', 15, 2);
        $table->date('tgl');
        $table->decimal('diskon', 5, 2)->default(0);
        $table->enum('status', ['belum_bayar', 'lunas', 'batal']);
        $table->string('kd_kasir');
    });
}

public function down(): void
{
    Schema::table('penjualans', function (Blueprint $table) {
        $table->dropColumn(['no_bon', 'total', 'tgl', 'diskon', 'status', 'kd_kasir']);
    });
}

};
