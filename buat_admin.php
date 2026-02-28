<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Cek apakah admin sudah ada
$admin = User::where('role', 'admin')->first();

if ($admin) {
    echo "⚠️  Admin user sudah ada: {$admin->email}\n";
    exit;
}

// Buat admin baru
$admin = new User();
$admin->username = 'admin';
$admin->email = 'admin@gmail.com';
$admin->nama_lengkap = 'Administrator';
$admin->alamat = 'Jalan Admin No. 1';
$admin->role = 'admin';
$admin->password = Hash::make('admin123');
$admin->save();

echo "✅ Admin user berhasil dibuat!\n";
echo "📧 Email: admin@gmail.com\n";
echo "🔑 Password: admin123\n";
