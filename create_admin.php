<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Create Admin
$admin = User::firstOrCreate(
    ['email' => 'admin@iperpus.com'],
    [
        'username' => 'admin',
        'nama_lengkap' => 'Admin IPerpus',
        'password' => Hash::make('admin123'),
        'role' => 'admin',
        'alamat' => 'Perpustakaan IPerpus'
    ]
);
echo "✓ Admin user ready!\n";
echo "  Email: admin@iperpus.com\n";
echo "  Password: admin123\n\n";

// Create Petugas
$petugas = User::firstOrCreate(
    ['email' => 'petugas@iperpus.com'],
    [
        'username' => 'petugas',
        'nama_lengkap' => 'Petugas IPerpus',
        'password' => Hash::make('petugas123'),
        'role' => 'petugas',
        'alamat' => 'Perpustakaan IPerpus'
    ]
);
echo "✓ Petugas user ready!\n";
echo "  Email: petugas@iperpus.com\n";
echo "  Password: petugas123\n";
?>
