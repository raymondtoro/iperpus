<?php
$con = mysqli_connect('localhost', 'root', '', 'iperpus_new');

// Lihat semua buku dan jumlah ulasannya
$result = mysqli_query($con, "
    SELECT b.id, b.judul, COUNT(u.id) as total_ulasan 
    FROM bukus b 
    LEFT JOIN ulasans u ON b.id = u.buku_id 
    GROUP BY b.id, b.judul
    ORDER BY b.id
");

echo "=== STATUS ULASAN SEMUA BUKU ===\n\n";
while ($row = mysqli_fetch_assoc($result)) {
    echo "ID: {$row['id']} | Judul: {$row['judul']} | Kategori: {$row['nama_kategori']} | Ulasan: {$row['total_ulasan']}\n";
}

mysqli_close($con);
