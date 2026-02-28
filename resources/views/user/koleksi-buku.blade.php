<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Buku | iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/user-koleksi-buku.css?v=' . time()) }}">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="navbar-logo">
        <img src="{{ asset('assets/logolanding.jpg') }}" alt="Logo IPerpus" style="height: 20px; width: auto;">
        <span>IPerpus</span>
    </div>

    <ul class="nav-menu">
        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Beranda</a></li>
        <li><a href="{{ route('koleksi.buku') }}" class="active"><i class="fas fa-book-open"></i> Koleksi Buku</a></li>
        <li><a href="{{ route('buku.dipinjam') }}"><i class="fas fa-history"></i> Riwayat</a></li>
        <li><a href="{{ route('profile') }}"><i class="fas fa-user-circle"></i> Profile</a></li>
    </ul>
</nav>

<!-- MAIN CONTENT -->
<div class="main-content">
    <!-- Filter & Search -->
    <div class="filter-section">
        <div class="filter-buttons">
            <a href="{{ route('koleksi.buku') }}" class="filter-btn {{ $activeKategori == 'semua' ? 'active' : '' }}">All</a>
            @foreach($kategoris as $kat)
                <a href="{{ route('koleksi.buku', ['kategori' => strtolower($kat->nama_kategori)]) }}" class="filter-btn {{ $activeKategori == strtolower($kat->nama_kategori) ? 'active' : '' }}">{{ ucfirst($kat->nama_kategori) }}</a>
            @endforeach
        </div>
        <form action="{{ route('koleksi.buku') }}" method="GET" class="search-box">
            <input type="text" name="search" placeholder="Cari Buku" value="{{ $searchQuery }}">
            <button type="submit">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>

    <!-- Book Grid -->
    <div class="book-grid">
        @forelse($bukus as $book)
            <div class="book-card-wrapper">
                <div class="book-card">
                    @if($book->cover)
                        <img src="{{ asset('assets/' . $book->cover) }}" alt="{{ $book->judul }}" class="book-image">
                    @else
                        <div class="book-image" style="background: #f0f0f0; display: flex; align-items: center; justify-content: center; font-size: 48px; color: #ddd;">
                            <i class="fas fa-book"></i>
                        </div>
                    @endif
                    <div class="book-info">
                        <div class="book-title">{{ $book->judul }}</div>
                        <div class="book-author">{{ $book->penulis }}</div>
                        
                        @if($book->kategori)
                            @php
                                $kategoriName = strtolower($book->kategori->nama_kategori);
                                $categoryClass = match($kategoriName) {
                                    'fiksi' => 'category-fiksi',
                                    'nonfiksi', 'non-fiksi' => 'category-nonfiksi',
                                    'sastra' => 'category-sastra',
                                    'sejarah' => 'category-sejarah',
                                    default => 'category-default'
                                };
                            @endphp
                            <span class="category-label {{ $categoryClass }}">{{ $book->kategori->nama_kategori }}</span>
                        @endif

                        <span class="book-status {{ $book->stok > 0 ? 'status-available' : 'status-unavailable' }}">
                            {{ $book->stok > 0 ? 'Tersedia (' . $book->stok . ')' : 'Stok Habis' }}
                        </span>

                        <a href="{{ route('detail-buku', $book->id) }}" class="btn-detail">Lihat Detail</a>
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
</div>

</body>
</html>
