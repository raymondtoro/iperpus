<?php
$con = mysqli_connect('localhost', 'root', '', 'iperpus_new');

// Lihat semua buku dengan detail
$result = mysqli_query($con, "
    SELECT id, judul, penulis, deskripsi 
    FROM bukus 
    ORDER BY id
");

echo "=== SEMUA BUKU DI DATABASE ===\n\n";
while ($row = mysqli_fetch_assoc($result)) {
    echo "ID: {$row['id']}\n";
    echo "Judul: {$row['judul']}\n";
    echo "Penulis: {$row['penulis']}\n";
    echo "Deskripsi: " . substr($row['deskripsi'], 0, 100) . "...\n\n";
}

mysqli_close($con);
