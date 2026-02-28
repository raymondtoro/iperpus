<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;

// Disable foreign key checks
DB::statement('SET FOREIGN_KEY_CHECKS=0');

// Hapus semua user lama
User::truncate();

// Enable foreign key checks kembali
DB::statement('SET FOREIGN_KEY_CHECKS=1');

// Buat Admin baru
$admin = new User();
$admin->username = 'admin';
$admin->email = 'admin@gmail.com';
$admin->nama_lengkap = 'Administrator';
$admin->alamat = 'Jalan Admin No. 1';
$admin->role = 'admin';
$admin->password = '000000';
$admin->save();

// Buat Petugas baru
$petugas = new User();
$petugas->username = 'petugas';
$petugas->email = 'petugas@gmail.com';
$petugas->nama_lengkap = 'Petugas Perpustakaan';
$petugas->alamat = 'Jalan Petugas No. 1';
$petugas->role = 'petugas';
$petugas->password = '999999';
$petugas->save();

echo "✅ Database users sudah diupdate:\n";
echo "Admin: admin@gmail.com / 000000\n";
echo "Petugas: petugas@gmail.com / 999999\n";
