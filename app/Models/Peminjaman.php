<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Buku;
use App\Models\User;

class Peminjaman extends Model
{
    // Paksa Eloquent pakai tabel yang bener
    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'buku_id',
        'tanggal_peminjaman',
        'tanggal_pengembalian',
        'status_peminjaman',
        'denda',
        'notifikasi_denda_sent',
        'catatan_admin',
        'alasan_penolakan',
    ];

    protected $casts = [
        'tanggal_peminjaman' => 'date',
        'tanggal_pengembalian' => 'date',
    ];

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Hitung durasi peminjaman dalam hari
     */
    public function getDurasi()
    {
        return $this->tanggal_pengembalian->diffInDays($this->tanggal_peminjaman);
    }
}

