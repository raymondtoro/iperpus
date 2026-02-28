<?php
$con = mysqli_connect('localhost', 'root', '', 'iperpus_new');

// Check existing reviews for Max Havelaar
$result = mysqli_query($con, "SELECT id, nama_pemberi, komentar FROM ulasans WHERE buku_id = 1");

echo "=== ULASAN SAAT INI UNTUK MAX HAVELAAR ===\n";
while ($row = mysqli_fetch_assoc($result)) {
    echo "ID: {$row['id']}, Pemberi: {$row['nama_pemberi']}\n";
    echo "Komentar: " . substr($row['komentar'], 0, 80) . "...\n\n";
}

mysqli_close($con);
