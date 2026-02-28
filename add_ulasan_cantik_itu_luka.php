<?php
$con = mysqli_connect('localhost', 'root', '', 'iperpus_new');

$reviews = [
    [
        'buku_id' => 3,
        'nama_pemberi' => 'Siti Nurhaliza',
        'inisial' => 'SN',
        'rating' => 5,
        'komentar' => 'Novel yang sangat menyentuh hati. Penggambaran trauma dan kesadaran diri yang mendalam. Eka Kurniawan berhasil menampilkan kompleksitas emosi perempuan dengan sempurna.',
        'tanggal' => '2026-02-20 14:30:00'
    ],
    [
        'buku_id' => 3,
        'nama_pemberi' => 'Bambang Sutrisno',
        'inisial' => 'BS',
        'rating' => 5,
        'komentar' => 'Kualitas literatur yang luar biasa. Cerita Dewi sangat relevan untuk dibaca generasi muda agar memahami bagaimana patriarki telah merusak kehidupan perempuan.',
        'tanggal' => '2026-02-18 09:15:00'
    ],
    [
        'buku_id' => 3,
        'nama_pemberi' => 'Ratna Wijaya',
        'inisial' => 'RW',
        'rating' => 4,
        'komentar' => 'Sangat powerful dalam menggambarkan perjalanan emosional tokoh utama. Meskipun berat untuk dibaca, buku ini penting untuk kesadaran sosial.',
        'tanggal' => '2026-02-17 16:45:00'
    ],
    [
        'buku_id' => 3,
        'nama_pemberi' => 'Harun Imam',
        'inisial' => 'HI',
        'rating' => 5,
        'komentar' => 'Masterpiece karya Eka Kurniawan. Cara penulisan yang apa adanya membuat pembaca turut merasakan setiap penderitaan dan keseimbangan psikis Dewi.',
        'tanggal' => '2026-02-15 11:00:00'
    ],
    [
        'buku_id' => 3,
        'nama_pemberi' => 'Maya Kusuma',
        'inisial' => 'MK',
        'rating' => 5,
        'komentar' => 'Buku yang mengubah perspektif saya tentang identitas dan tubuh. Narasi yang jujur dan tanpa menyembunyikan realitas kehidupan perempuan di masa lalu.',
        'tanggal' => '2026-02-14 13:20:00'
    ],
    [
        'buku_id' => 3,
        'nama_pemberi' => 'Andri Susanto',
        'inisial' => 'AS',
        'rating' => 4,
        'komentar' => 'Cerita yang kompleks dan tidak mudah untuk dicerna. Namun itulah yang membuat karya ini begitu bermakna dan menggugah introspeksi diri.',
        'tanggal' => '2026-02-12 10:30:00'
    ],
    [
        'buku_id' => 3,
        'nama_pemberi' => 'Nur Aini',
        'inisial' => 'NA',
        'rating' => 5,
        'komentar' => 'Apresiasi tinggi untuk keberanian Eka Kurniawan mengangkat tema-tema sensitif. Setiap halaman penuh dengan makna dan kekuatan yang luar biasa.',
        'tanggal' => '2026-02-11 15:00:00'
    ]
];

foreach ($reviews as $review) {
    $buku_id = $review['buku_id'];
    $nama = $review['nama_pemberi'];
    $inisial = $review['inisial'];
    $rating = $review['rating'];
    $komentar = $review['komentar'];
    $tanggal = $review['tanggal'];
    
    $sql = "INSERT INTO ulasans (buku_id, nama_pemberi, inisial, rating, komentar, tanggal) 
            VALUES ('$buku_id', '$nama', '$inisial', '$rating', '$komentar', '$tanggal')";
    
    $result = mysqli_query($con, $sql);
    if (!$result) {
        echo "Error: " . mysqli_error($con) . "\n";
    }
}

echo "✓ 7 ulasan untuk buku Cantik Itu Luka berhasil ditambahkan\n";

mysqli_close($con);
