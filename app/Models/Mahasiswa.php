<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    // Tambahkan baris ini untuk mengizinkan kolom-kolom ini diisi dari form
    protected $fillable = [
        'nim',
        'nama',
        'email',
        'jurusan',
        'alamat', // Sesuaikan dengan kolom yang Anda miliki di form
        'angkatan', // Sesuaikan dengan kolom yang Anda miliki di form
    ];
}