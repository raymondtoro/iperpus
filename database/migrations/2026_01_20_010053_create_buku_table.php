<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();
            $table->string('isbn')->nullable();
            $table->string('judul');
            $table->string('penulis');
            $table->string('penerbit');
            $table->string('tahun_terbit')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('cover')->nullable();
            $table->integer('stok')->default(1);
            
            // Relasi ke kategori
            $table->foreignId('kategori_id')->nullable()->constrained('kategori')->onDelete('set null');

            // Status buku: tersedia / dipinjam
            $table->enum('status', ['tersedia','dipinjam'])->default('tersedia');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};
