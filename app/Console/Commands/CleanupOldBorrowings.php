<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Peminjaman;

class CleanupOldBorrowings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cleanup:borrowings';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Hapus data peminjaman lama (filosofi teras dan ednsor)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Hapus peminjaman dengan buku "filosofi teras" atau "ednsor"
        $deleted = Peminjaman::whereHas('buku', function ($query) {
            $query->whereIn('judul', ['filosofi teras', 'ednsor']);
        })->delete();

        $this->info("Berhasil menghapus {$deleted} data peminjaman lama.");
    }
}
