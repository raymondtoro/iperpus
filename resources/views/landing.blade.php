<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>IPerpus | Perpustakaan Digital</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="logo">
        <img src="{{ asset('assets/logolanding.jpg') }}" alt="IPerpus">
        <span>iPerpus</span>
    </div>
</header>

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-text">
        <h1>Selamat Datang di<br>Perpustakaan Digital!</h1>
        <p>
            platform perpustakaan digital yang menyediakan berbagai koleksi 
            buku dari berbagai genre untuk mendukung kegiatan belajar dan
            membaca secara mudah dan efisien.
        </p>
        <!-- Mulai Sekarang → ke halaman registrasi -->
        <a href="{{ route('login') }}" class="btn-primary">Mulai Sekarang</a>
    </div>

    <div class="hero-image">
        <img src="{{ asset('assets/gambarlanding.png') }}" alt="Perpustakaan Digital">
        <div class="hero-base"></div>
    </div>
</section>

<!-- BEST SELLER -->
<section class="best-seller">
    <h2 class="section-title">Buku Best Seller</h2>

    <div class="book-list">
        <div class="book-card">
            <span class="badge">BEST SELLER</span>
            <img src="{{ asset('assets/Ivanna.jpg') }}">
            <p>Ivanna</p>
        </div>

        <div class="book-card">
            <span class="badge">BEST SELLER</span>
            <img src="{{ asset('assets/Bumi.jpg') }}">
            <p>Bumi</p>
        </div>

        <div class="book-card">
            <span class="badge">BEST SELLER</span>
            <img src="{{ asset('assets/Cantik Itu Luka.jpg') }}">
            <p>Cantik Itu Luka</p>
        </div>

        <div class="book-card">
            <span class="badge">BEST SELLER</span>
            <img src="{{ asset('assets/Laskar Pelangi.jpg') }}">
            <p>Laskar Pelangi</p>
        </div>

        <div class="book-card">
            <span class="badge">BEST SELLER</span>
            <img src="{{ asset('assets/Dilan.jpg') }}">
            <p>Dilan</p>
        </div>

        <div class="book-card">
            <span class="badge">BEST SELLER</span>
            <img src="{{ asset('assets/gentayangan.jpg') }}">
            <p>Gentayangan</p>
        </div>
    </div>
</section>

</body>
</html>
