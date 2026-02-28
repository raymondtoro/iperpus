<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Ambil semua user
$users = User::all();

foreach ($users as $user) {
    // Jika password belum hashed (tidak dimulai dengan $2y$ yang merupakan bcrypt hash)
    if (!preg_match('/^\$2[aby]\$/', $user->password)) {
        echo "❌ User '{$user->username}' punya password plain text: {$user->password}\n";
        
        // Hash-kan password
        $user->password = Hash::make($user->password);
        $user->save();
        
        echo "✅ Password berhasil di-hash!\n\n";
    } else {
        echo "✅ User '{$user->username}' sudah punya password yang di-hash\n\n";
    }
}

echo "✅ Selesai! Semua password sudah ter-hash.\n";
