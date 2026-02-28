<?php

use App\Models\Peminjaman;

$peminjamanData = Peminjaman::with(['buku', 'user'])
    ->whereHas('buku', function($q) { 
        $q->where('judul', 'LIKE', '%cantik%');
    })
    ->get();

foreach($peminjamanData as $p) {
    echo "ID: {$p->id} | User: {$p->user->nama_lengkap} | Buku: {$p->buku->judul} | Status: {$p->status_peminjaman}\n";
}

echo "\n\n--- SEMUA PEMINJAMAN ---\n";
$all = Peminjaman::with(['buku', 'user'])->get();
foreach($all as $p) {
    echo "ID: {$p->id} | User: {$p->user->nama_lengkap} | Buku: {$p->buku->judul} | Status: {$p->status_peminjaman}\n";
}
