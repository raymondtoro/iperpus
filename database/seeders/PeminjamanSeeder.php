<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\User;

class PeminjamanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get user with email (default user untuk testing)
        $user = User::where('email', 'like', '%@%')->first() ?? User::first();
        
        if (!$user) {
            return;
        }

        $bukuList = [
            ['judul' => 'Max Havelaar', 'tanggal_pinjam' => '2026-01-26', 'tanggal_kembali' => '2026-02-05', 'status' => 'dipinjam'],
            ['judul' => 'Arwah', 'tanggal_pinjam' => null, 'tanggal_kembali' => null, 'status' => 'ditolak'],
            ['judul' => 'Api Sejarah', 'tanggal_pinjam' => '2026-01-28', 'tanggal_kembali' => '2026-02-07', 'status' => 'menunggu'],
            ['judul' => 'Dilan 1990', 'tanggal_pinjam' => null, 'tanggal_kembali' => null, 'status' => 'ditolak'],
            ['judul' => 'Pesta Bunuh Diri', 'tanggal_pinjam' => null, 'tanggal_kembali' => null, 'status' => 'ditolak'],
            ['judul' => 'Gentayangan', 'tanggal_pinjam' => null, 'tanggal_kembali' => null, 'status' => 'ditolak'],
            ['judul' => 'Bumi', 'tanggal_pinjam' => '2026-02-10', 'tanggal_kembali' => '2026-02-20', 'status' => 'dikembalikan'],
            ['judul' => 'Cantik Itu Luka', 'tanggal_pinjam' => '2026-02-12', 'tanggal_kembali' => '2026-02-22', 'status' => 'dipinjam'],
            ['judul' => 'Ivanna', 'tanggal_pinjam' => '2026-02-14', 'tanggal_kembali' => '2026-02-24', 'status' => 'dipinjam'],
        ];

        foreach ($bukuList as $item) {
            // Cari buku berdasarkan judul
            $buku = Buku::where('judul', 'like', '%' . $item['judul'] . '%')->first();
            
            if ($buku) {
                Peminjaman::create([
                    'user_id' => $user->id,
                    'buku_id' => $buku->id,
                    'tanggal_peminjaman' => $item['tanggal_pinjam'],
                    'tanggal_pengembalian' => $item['tanggal_kembali'],
                    'status_peminjaman' => $item['status'],
                ]);
            }
        }
    }
}

