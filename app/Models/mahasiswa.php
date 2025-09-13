<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class mahasiswa extends Model
{
    use HasFactory;

    //Nama tabel (opsional,default = "mahasiswa"->jamak)
    protected $tabel = 'mahasiswa';

    //kolom yang bisa diisi mass-asignment
    protected $fillable = [
        'nama',
        'nim',
    ];
}