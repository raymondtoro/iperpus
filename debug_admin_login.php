<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Cek admin user
$admin = User::where('email', 'admin@gmail.com')->first();

if ($admin) {
    echo "✅ Admin ditemukan!\n";
    echo "📧 Email: {$admin->email}\n";
    echo "👤 Username: {$admin->username}\n";
    echo "🔑 Role: {$admin->role}\n";
    echo "🔐 Password Hash: " . substr($admin->password, 0, 30) . "...\n";
    echo "\n🧪 Testing password '000000':\n";
    
    if (Hash::check('000000', $admin->password)) {
        echo "✅ Password '000000' COCOK dengan hash!\n";
    } else {
        echo "❌ Password '000000' TIDAK cocok dengan hash!\n";
        echo "\n⚠️  Mungkin password belum ter-hash dengan benar.\n";
        echo "Fixing password now...\n";
        
        $admin->password = Hash::make('000000');
        $admin->save();
        
        echo "✅ Password sudah di-hash dan disimpan!\n";
        echo "🔐 Password Hash Baru: " . substr($admin->password, 0, 30) . "...\n";
    }
} else {
    echo "❌ Admin user tidak ditemukan!\n";
    echo "Cek email address atau buat admin baru.\n";
}
