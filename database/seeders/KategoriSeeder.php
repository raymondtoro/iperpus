<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kategori')->insert([
            [
                'nama_kategori' => 'Fiksi',
                'slug' => 'fiksi',
                'deskripsi' => 'Buku-buku fiksi dan cerita',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Nonfiksi',
                'slug' => 'nonfiksi',
                'deskripsi' => 'Buku-buku nonfiksi dan referensi',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Sastra',
                'slug' => 'sastra',
                'deskripsi' => 'Karya-karya sastra dan puisi',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Sejarah',
                'slug' => 'sejarah',
                'deskripsi' => 'Buku-buku sejarah dan biografi',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
