<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar kolom-kolom berikut bisa diisi dari form
    protected $fillable = [
        'nidn',
        'nama',
        'email',
        'keahlian',
    ];
}
