<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

$users = User::all();

echo "📋 Semua User di Database:\n";
echo "==========================\n\n";

if ($users->count() == 0) {
    echo "⚠️  Tidak ada user di database!\n";
} else {
    foreach ($users as $user) {
        echo "👤 {$user->nama_lengkap}\n";
        echo "   - Username: {$user->username}\n";
        echo "   - Email: {$user->email}\n";
        echo "   - Role: {$user->role}\n";
        echo "   - Password Hash: " . substr($user->password, 0, 20) . "...\n\n";
    }
}

echo "Total user: {$users->count()}\n";
