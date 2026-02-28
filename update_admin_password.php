<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$admin = User::where('role', 'admin')->first();

if ($admin) {
    $admin->password = Hash::make('000000');
    $admin->save();
    echo "✅ Admin password diubah menjadi: 000000\n";
} else {
    echo "❌ Admin user tidak ditemukan!\n";
}
