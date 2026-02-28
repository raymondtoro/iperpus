<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kategori;
use App\Models\Peminjaman;

class Buku extends Model
{
    protected $table = 'bukus'; // nama tabel

    protected $fillable = [
        'isbn',
        'kode_buku',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'halaman',
        'deskripsi',
        'cover',
        'stok',
        'kategori_id',
        'genre',
        'status',
        'rating',
        'is_populer',
    ];

    // Relasi ke kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // Relasi ke peminjaman
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    // Relasi ke ulasan
    public function ulasans()
    {
        return $this->hasMany(Ulasan::class, 'buku_id');
    }
}
