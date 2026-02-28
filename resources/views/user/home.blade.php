<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/user-home.css?v=' . time()) }}">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="navbar-logo">
        <img src="{{ asset('assets/logolanding.jpg') }}" alt="Logo IPerpus" style="height: 20px; width: auto;">
        <span>IPerpus</span>
    </div>

    <ul class="nav-menu">
        <li><a href="#" class="active"><i class="fas fa-home"></i> Beranda</a></li>
        <li><a href="{{ route('koleksi.buku') }}"><i class="fas fa-book-open"></i> Koleksi Buku</a></li>
        <li><a href="{{ route('buku.dipinjam') }}"><i class="fas fa-history"></i> Riwayat</a></li>
        <li><a href="{{ route('profile') }}"><i class="fas fa-user-circle"></i> Profile</a></li>
    </ul>
</nav>

<!-- Main Content -->
<div class="container">
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="hero-content">
            <h1>Halo, Selamat Datang 👋</h1>
            <p>Temukan buku favorit dan rekomendasi terbaik untukmu</p>
            
            <div class="hero-buttons">
                <div class="btn-hero btn-primary">
                    <i class="fas fa-book"></i>
                    <span>{{ $borrowedCount }} Buku Dipinjam</span>
                </div>
                <a href="{{ route('notifikasi') }}" class="btn-hero btn-secondary" style="position: relative;">
                    <i class="fas fa-bell"></i>
                    <span>Notifikasi</span>
                    @if($totalNotifikasiCount > 0)
                        <span style="position: absolute; top: 5px; right: 8px; background: #ff4757; color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold;">
                            {{ $totalNotifikasiCount }}
                        </span>
                    @endif
                </a>
            </div>
        </div>

        <div class="hero-image">
            <img src="{{ asset('assets/gambaruse.jpg') }}" alt="Ilustrasi">
        </div>
    </div>

    <!-- Rekomendasi Buku Populer -->
    <h2 class="section-title" style="font-size: 22px; font-weight: 700; color: #333; margin-bottom: 20px;">Rekomendasi Buku Terpopuler</h2>

    <!-- Book Grid -->
    <div class="book-grid">
        @forelse($rekomendasiBuku as $buku)
            <div class="book-card-wrapper">
                <div class="book-card">
                    @if($buku->cover)
                        <img src="{{ asset('assets/' . $buku->cover) }}" alt="{{ $buku->judul }}" class="book-image">
                    @else
                        <div class="book-image" style="background: #f0f0f0; display: flex; align-items: center; justify-content: center; font-size: 48px; color: #ddd;">
                            <i class="fas fa-book"></i>
                        </div>
                    @endif
                    <div class="book-info">
                        <div class="book-title">{{ $buku->judul }}</div>
                        <div class="book-author">{{ $buku->penulis }}</div>
                        
                        @if($buku->kategori)
                            @php
                                $kategoriName = strtolower($buku->kategori->nama_kategori);
                                $categoryClass = match($kategoriName) {
                                    'fiksi' => 'category-fiksi',
                                    'nonfiksi', 'non-fiksi' => 'category-nonfiksi',
                                    'sastra' => 'category-sastra',
                                    'sejarah' => 'category-sejarah',
                                    default => 'category-default'
                                };
                            @endphp
                            <span class="category-label {{ $categoryClass }}">{{ $buku->kategori->nama_kategori }}</span>
                        @endif

                        @if($buku->stok > 0)
                            <span class="book-status status-available">Tersedia ({{ $buku->stok }})</span>
                        @else
                            <span class="book-status status-unavailable">Stok Habis</span>
                        @endif
                        <a href="{{ route('detail-buku', $buku->id) }}" class="btn-detail">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 60px 20px; color: #999;">
                <i class="fas fa-book" style="font-size: 48px; margin-bottom: 20px; display: block; opacity: 0.5;"></i>
                <p style="font-size: 16px;">Tidak ada buku yang tersedia</p>
            </div>
        @endforelse
    </div>

    <!-- Info Perpustakaan -->
    <h2 style="margin-top: 50px; margin-bottom: 20px; font-size: 22px; font-weight: 700; color: #333;">Info Perpustakaan</h2>
    <div class="info-section" style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <div class="info-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px;">
            <div class="info-item" style="display: flex; gap: 15px; align-items: flex-start;">
                <div class="info-icon" style="font-size: 24px; color: #936bb8; flex-shrink: 0; margin-top: 2px;">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="info-text">
                    <div class="info-label" style="font-size: 12px; color: #999; font-weight: 500; margin-bottom: 4px;">Jam Buka</div>
                    <div class="info-value" style="font-size: 13px; color: #333; font-weight: 600;">Senin - Kamis : 08.00-17.00</div>
                </div>
            </div>
            <div class="info-item" style="display: flex; gap: 15px; align-items: flex-start;">
                <div class="info-icon" style="font-size: 24px; color: #936bb8; flex-shrink: 0; margin-top: 2px;">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="info-text">
                    <div class="info-label" style="font-size: 12px; color: #999; font-weight: 500; margin-bottom: 4px;">Jam Tutup</div>
                    <div class="info-value" style="font-size: 13px; color: #333; font-weight: 600;">Jumat-Minggu</div>
                </div>
            </div>
            <div class="info-item" style="display: flex; gap: 15px; align-items: flex-start;">
                <div class="info-icon" style="font-size: 24px; color: #936bb8; flex-shrink: 0; margin-top: 2px;">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="info-text">
                    <div class="info-label" style="font-size: 12px; color: #999; font-weight: 500; margin-bottom: 4px;">Lokasi</div>
                    <div class="info-value" style="font-size: 13px; color: #333; font-weight: 600;">{{ $infoPerpus->lokasi ?? 'Perpustakaan IPerpus' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/home.js') }}"></script>
</body>
</html>
