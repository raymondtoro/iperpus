<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

$user = new User();
$user->username = 'petugas';
$user->email = 'petugas@iperpus.com';
$user->nama_lengkap = 'Petugas Perpustakaan';
$user->alamat = 'Jalan Petugas No. 1';
$user->role = 'petugas';
$user->password = 'petugas123';
$user->save();

echo "Petugas user created: " . $user->username . " / petugas123\n";
