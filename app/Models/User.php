<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'nama_lengkap',
        'email',
        'password',
        'role',
        'alamat',
        'no_hp',
        'foto_profil',
    ]; 

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ================= ACCESSOR =================
    public function getFotoProfilePath()
    {
        if ($this->foto_profil) {
            return asset('storage/profile/' . $this->foto_profil);
        }
        return null;
    }

    // ================= RELASI =================
    public function peminjaman()
    {
        // 1 user bisa punya banyak peminjaman
        return $this->hasMany(Peminjaman::class);
    }
}
