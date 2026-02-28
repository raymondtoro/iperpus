<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();            // wajib & unik
            $table->string('password');                      // wajib
            $table->string('email')->nullable()->unique();   // boleh kosong
            $table->string('nama_lengkap');                 // wajib
            $table->string('alamat')->nullable();           // alamat opsional
            $table->enum('role', ['admin', 'petugas', 'peminjam'])->default('peminjam'); // default peminjam
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
