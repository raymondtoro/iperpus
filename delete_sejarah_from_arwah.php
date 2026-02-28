<?php
$con = mysqli_connect('localhost', 'root', '', 'iperpus_new');

// Lihat semua ulasan untuk buku Arwah (buku_id 2)
$result = mysqli_query($con, "SELECT id, nama_pemberi, komentar FROM ulasans WHERE buku_id = 2 ORDER BY id");
echo "=== ULASAN BUKU ARWAH (ID 2) ===\n";
$ids_to_delete = [];
while ($row = mysqli_fetch_assoc($result)) {
    echo "ID: {$row['id']}, Pemberi: {$row['nama_pemberi']}\n";
    echo "Komentar: " . substr($row['komentar'], 0, 80) . "...\n\n";
    
    // Cek jika komentar membahas sejarah
    if (stripos($row['komentar'], 'sejarah') !== false || 
        stripos($row['komentar'], 'peristiwa') !== false ||
        stripos($row['komentar'], 'historis') !== false ||
        stripos($row['komentar'], 'era') !== false) {
        $ids_to_delete[] = $row['id'];
    }
}

// Hapus yang membahas sejarah
if (!empty($ids_to_delete)) {
    $ids_str = implode(',', $ids_to_delete);
    $sql = "DELETE FROM ulasans WHERE id IN ($ids_str)";
    if (mysqli_query($con, $sql)) {
        echo "✓ " . count($ids_to_delete) . " ulasan tentang sejarah berhasil dihapus\n";
        echo "ID yang dihapus: " . implode(', ', $ids_to_delete) . "\n";
    } else {
        echo "Error: " . mysqli_error($con) . "\n";
    }
} else {
    echo "Tidak ada ulasan tentang sejarah di buku Arwah\n";
}

mysqli_close($con);
