<?php
$con = mysqli_connect('localhost', 'root', '', 'iperpus_new');

// Hapus ulasan lama Max Havelaar
mysqli_query($con, "DELETE FROM ulasans WHERE buku_id = 1");

// Tambah ulasan baru yang sesuai untuk Max Havelaar
$reviews = [
    [
        'buku_id' => 1,
        'nama_pemberi' => 'Dr. Bambang Setiawan',
        'inisial' => 'BS',
        'rating' => 5,
        'komentar' => 'Karya master Multatuli yang tetap relevan hingga kini. Kritik sosialnya terhadap sistem kolonial sangat tajam dan menginspirasi perubahan.',
        'tanggal' => '2026-02-22 10:00:00'
    ],
    [
        'buku_id' => 1,
        'nama_pemberi' => 'Hendra Kusuma',
        'inisial' => 'HK',
        'rating' => 5,
        'komentar' => 'Buku ini adalah fondasi literatur Indonesia. Max Havelaar menunjukkan bagaimana satu individu dapat melawan ketidakadilan sistem kolonia yang besar.',
        'tanggal' => '2026-02-21 14:30:00'
    ],
    [
        'buku_id' => 1,
        'nama_pemberi' => 'Siti Widiastuti',
        'inisial' => 'SW',
        'rating' => 4,
        'komentar' => 'Narasi yang kuat tentang moralitas dan tanggung jawab sosial. Meskipun ditulis lama, pesan tentang kemanusiaan masih sangat hangat dan relevan.',
        'tanggal' => '2026-02-20 09:45:00'
    ],
    [
        'buku_id' => 1,
        'nama_pemberi' => 'Anton Prayogi',
        'inisial' => 'AP',
        'rating' => 5,
        'komentar' => 'Penggambaran kehidupan masyarakat Lebak di bawah pemerintahan kolonial sangat realistis. Ini adalah dokumentasi sekaligus karya fiksi yang brilian.',
        'tanggal' => '2026-02-19 11:20:00'
    ],
    [
        'buku_id' => 1,
        'nama_pemberi' => 'Lina Marlina',
        'inisial' => 'LM',
        'rating' => 5,
        'komentar' => 'Sebagai pembaca kontemporer, saya terpukau dengan cara Multatuli menceritakan ketidakadilan dengan penuh empati dan kemarahan yang terukur.',
        'tanggal' => '2026-02-18 16:00:00'
    ],
    [
        'buku_id' => 1,
        'nama_pemberi' => 'Rudi Hermanto',
        'inisial' => 'RH',
        'rating' => 4,
        'komentar' => 'Walaupun cukup panjang dan detail, setiap bagian penting untuk memahami kompleksitas isu-isu sosial yang diangkat Multatuli.',
        'tanggal' => '2026-02-17 13:15:00'
    ],
    [
        'buku_id' => 1,
        'nama_pemberi' => 'Vita Nirmala',
        'inisial' => 'VN',
        'rating' => 5,
        'komentar' => 'Karya humanis yang mengajarkan kita untuk tidak apatis terhadap penderitaan orang lain. Max Havelaar adalah inspirasi bagi semua aktivis sosial.',
        'tanggal' => '2026-02-16 15:40:00'
    ]
];

foreach ($reviews as $review) {
    $buku_id = $review['buku_id'];
    $nama = mysqli_real_escape_string($con, $review['nama_pemberi']);
    $inisial = $review['inisial'];
    $rating = $review['rating'];
    $komentar = mysqli_real_escape_string($con, $review['komentar']);
    $tanggal = $review['tanggal'];
    
    $sql = "INSERT INTO ulasans (buku_id, nama_pemberi, inisial, rating, komentar, tanggal) 
            VALUES ('$buku_id', '$nama', '$inisial', '$rating', '$komentar', '$tanggal')";
    
    $result = mysqli_query($con, $sql);
    if (!$result) {
        echo "Error: " . mysqli_error($con) . "\n";
    }
}

echo "✓ 7 ulasan untuk Max Havelaar berhasil diperbarui dengan tema sosial & kritis yang sesuai\n";

mysqli_close($con);
