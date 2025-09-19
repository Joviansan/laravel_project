<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resident extends Model
{
    use HasFactory;

    // Nama tabel (opsional, hanya kalau tidak default jamak)
    protected $table = 'residents';

    // Kolom yang boleh diisi mass-assignment
    protected $fillable = [
        'nis',
        'nama',
        'panggilan',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'anak_ke',
        'agama',
        'nama_ayah',
        'nama_ibu',
        'pekerjaan_ortu', // ✅ konsisten dengan migration & form
        'alamat',
        'nik_anak',
    ];
}
