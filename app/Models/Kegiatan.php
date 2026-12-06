<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'slug',
        'tanggal',
        'kategori',
        'deskripsi',
        'lokasi',
        'gambar',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}
