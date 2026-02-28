<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ulasan;
use App\Models\Buku;

class UlasanSeeder extends Seeder
{
    public function run()
    {
        $bukus = Buku::all();
        
        $ulasans = [
            ['nama' => 'Andi Pratama', 'inisial' => 'A', 'rating' => 5, 'komentar' => 'Buku yang sangat menarik dan mudah dipahami. Sangat direkomendasikan!'],
            ['nama' => 'Siti Rahayu', 'inisial' => 'S', 'rating' => 4, 'komentar' => 'Buku yang bagus, tapi beberapa bagian terasa sedikit rumit untuk pemula.'],
            ['nama' => 'Budi Santoso', 'inisial' => 'B', 'rating' => 5, 'komentar' => 'Isinya sangat lengkap dan informatif. Pembacaan yang menyenangkan!'],
            ['nama' => 'Dewi Lestari', 'inisial' => 'D', 'rating' => 3, 'komentar' => 'Buku yang cukup baik, tapi menurut saya masih ada yang perlu dikembangkan.'],
            ['nama' => 'Rudi Hermawan', 'inisial' => 'R', 'rating' => 4, 'komentar' => 'Buku ini sangat membantu untuk menambah wawasan. Recommended!'],
            ['nama' => 'Maya Putri', 'inisial' => 'M', 'rating' => 5, 'komentar' => 'Sangat menikmati membaca buku ini. Penulisan yang sangat baik!'],
            ['nama' => 'Joko Widodo', 'inisial' => 'J', 'rating' => 4, 'komentar' => 'Buku yang worth it untuk dibaca. Harga sesuai dengan kualitas.'],
            ['nama' => 'Nina Kartika', 'inisial' => 'N', 'rating' => 2, 'komentar' => 'Kurang tertarik dengan gaya penulisan buku ini. Tidak sesuai ekspektasi.'],
            ['nama' => 'Hendra Wijaya', 'inisial' => 'H', 'rating' => 5, 'komentar' => 'Buku wajib baca! Sangat inspiratif dan motivatif.'],
            ['nama' => 'Lisa Amalia', 'inisial' => 'L', 'rating' => 4, 'komentar' => 'Bagus! Ada beberapa poin yang sangat useful untuk kehidupan sehari-hari.'],
        ];

        foreach ($bukus as $buku) {
            $randomUlasans = array_rand($ulasans, rand(3, 5));
            if (!is_array($randomUlasans)) {
                $randomUlasans = [$randomUlasans];
            }
            
            foreach ($randomUlasans as $index) {
                $ulasan = $ulasans[$index];
                Ulasan::create([
                    'buku_id' => $buku->id,
                    'nama_pemberi' => $ulasan['nama'],
                    'inisial' => $ulasan['inisial'],
                    'rating' => $ulasan['rating'],
                    'komentar' => $ulasan['komentar'],
                    'tanggal' => now()->subDays(rand(1, 30)),
                ]);
            }
        }
    }
}