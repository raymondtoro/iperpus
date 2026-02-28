<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User Admin
        User::create([
            'username' => 'admin',
            'password' => Hash::make('000000'),
            'email' => 'admin@gmail.com',
            'nama_lengkap' => 'admin iperpus',
            'alamat' => 'Jalan Admin No. 1',
            'role' => 'admin',
        ]);

        // User Peminjam
        User::create([
            'username' => 'testuser',
            'password' => 'password',
            'email' => 'test@example.com',
            'nama_lengkap' => 'Test User',
            'alamat' => 'Jalan Test No. 123',
            'role' => 'peminjam',
        ]);

        // User Peminjam - Gisella
        User::create([
            'username' => 'gisella',
            'password' => Hash::make('111111'),
            'email' => 'gisella@gmail.com',
            'nama_lengkap' => 'gisella amanda putri',
            'alamat' => 'Jalan Gisella No. 456',
            'role' => 'peminjam',
        ]);

        // User Petugas
        User::create([
            'username' => 'petugas',
            'password' => Hash::make('999999'),
            'email' => 'petugas@gmail.com',
            'nama_lengkap' => 'petugas iperpus',
            'alamat' => 'Jalan Petugas No. 789',
            'role' => 'petugas',
        ]);

        $this->call([
            KategoriSeeder::class,
            BukuSeeder::class,
        ]);
    }
}
