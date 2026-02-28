<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('info_perpustakaan', function (Blueprint $table) {
            $table->id();
            $table->string('lokasi')->nullable();
            $table->text('jam_operasional')->nullable();
            $table->timestamps();
        });

        // Insert default data
        DB::table('info_perpustakaan')->insert([
            'lokasi' => 'Perpustakaan IPerpus',
            'jam_operasional' => 'Senin-Kamis : 08.00-17.00 | Jumat-Minggu : Tutup',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('info_perpustakaan');
    }
};
