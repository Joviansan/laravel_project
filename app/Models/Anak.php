<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anak extends Model
{
    protected $table = 'anak';
    protected $primaryKey = 'nis';
    public $incrementing = false;
    protected $keyType = 'string';

     protected $fillable = [
        'nis',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'nama_ayah',
        'nama_ibu',
        'alamat'
    ];
}
