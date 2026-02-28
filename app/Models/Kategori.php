<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = [
        'nama_kategori',
        'slug',
        'deskripsi',
        'status',
    ];

    // Mutator: Otomatis buat slug dari nama_kategori
    public function setNamaKategoriAttribute($value)
    {
        $this->attributes['nama_kategori'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    // Relasi ke buku
    public function buku()
    {
        return $this->hasMany(Buku::class, 'kategori_id');
    }
}
