<?php
$con = mysqli_connect('localhost', 'root', '', 'iperpus_new');

// Lihat sisa ulasan untuk buku Arwah
$result = mysqli_query($con, "SELECT id, nama_pemberi FROM ulasans WHERE buku_id = 2 ORDER BY id");
echo "=== SISA ULASAN BUKU ARWAH ===\n";
$count = 0;
while ($row = mysqli_fetch_assoc($result)) {
    echo "ID: {$row['id']}, Pemberi: {$row['nama_pemberi']}\n";
    $count++;
}
echo "\nTotal: $count ulasan\n";

mysqli_close($con);
