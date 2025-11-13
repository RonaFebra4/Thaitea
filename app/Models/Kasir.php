<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kasir extends Model
{
    use HasFactory;

    // Tentukan nama tabel jika berbeda dari konvensi jamak
    protected $table = 'kasirs'; // Sesuaikan dengan nama tabel di migration

    // Tentukan kolom yang dapat diisi
    protected $fillable = [
        'nama_kasir',
        'username',
        'password',
        'kd_kasir',
        'no_telp'
    ];
}
