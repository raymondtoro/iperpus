<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Hapus admin lama jika ada
User::where('role', 'admin')->delete();

// Buat admin baru
$admin = new User();
$admin->username = 'admin';
$admin->email = 'admin@gmail.com';
$admin->nama_lengkap = 'Administrator';
$admin->alamat = 'Jalan Admin No. 1';
$admin->role = 'admin';
$admin->password = Hash::make('000000');
$admin->save();

echo "✅ Admin user berhasil dibuat!\n";
echo "📧 Email: admin@gmail.com\n";
echo "👤 Username: admin\n";
echo "🔑 Password: 000000\n";
echo "🔐 Password Hash: " . substr($admin->password, 0, 30) . "...\n";
