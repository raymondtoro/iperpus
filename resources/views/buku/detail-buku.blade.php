<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Buku</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/detail-buku.css') }}">
</head>
<body>

<div class="detail-wrapper">
    <div class="title-page">Detail Buku</div>

    <div class="detail-card">

        <!-- LEFT SIDE: COVER + RATING -->
        <div class="book-left-side">
            <!-- COVER -->
            <div class="book-cover">
                @if(strpos($buku->cover, 'assets/') === 0)
                    <img src="{{ asset($buku->cover) }}" alt="{{ $buku->judul }}">
                @else
                    <img src="{{ asset('assets/' . $buku->cover) }}" alt="{{ $buku->judul }}">
                @endif
            </div>

            <!-- RATING & REVIEW -->
            <div class="book-cover-info">
                <div class="rating">
                    <strong>{{ $ratingCount > 0 ? round($ratingAverage, 1) : '-' }}</strong>
                    @if($ratingCount > 0)
                        <i class="fa-solid fa-star"></i>
                    @endif
                </div>
                <div class="rating-label">
                    @if($ratingCount > 0)
                        {{ $ratingCount }} Penilaian Pembaca
                    @else
                        Belum ada penilaian
                    @endif
                </div>
                <a href="{{ route('ulasan-buku', $buku->id) }}" class="ulasan-link">Lihat Ulasan ></a>
            </div>
        </div>

        <!-- RIGHT SIDE: INFO -->
        <div class="book-info">
            <h1>{{ $buku->judul }}</h1>
            <div class="subtitle">{{ $buku->penulis }}</div>
            <div class="genre">{{ $buku->kategori->nama_kategori ?? 'Horor' }}</div>
            
            <div class="info-list">
                <div><span>Penerbit</span><span class="divider">:</span> <span>{{ $buku->penerbit ?? '-' }}</span></div>
                <div><span>Tahun Terbit</span><span class="divider">:</span> <span>{{ $buku->tahun_terbit ?? '-' }}</span></div>
                <div><span>Jumlah Halaman</span><span class="divider">:</span> <span>{{ $buku->halaman ?? '-' }}</span></div>
                <div><span>ISBN</span><span class="divider">:</span> <span>{{ $buku->isbn ?? '-' }}</span></div>
                <div><span>Kategori</span><span class="divider">:</span> <span>{{ $buku->kategori->nama_kategori ?? '-' }}</span></div>
            </div>

            <div style="margin-bottom: 20px;">
                <div style="font-weight: 600; color: #333; margin-bottom: 8px;">Deskripsi :</div>
                <div style="color: #666; font-size: 14px; line-height: 1.6;">{{ $buku->deskripsi }}</div>
            </div>

            {{-- STATUS STOK --}}
            @if($buku->stok > 0)
                <div class="available status-available">Tersedia</div>
            @else
                <div class="available">Stok Habis</div>
            @endif

            <div class="btn-group">
                <a href="{{ route('koleksi.buku') }}" class="btn btn-back">Kembali</a>
                @if($buku->stok > 0)
                    <a href="{{ route('pinjam.form', $buku->id) }}" class="btn btn-pinjam">Pinjam</a>
                @else
                    <button class="btn btn-pinjam" disabled style="opacity: 0.6; cursor: not-allowed;">Pinjam</button>
                @endif
            </div>
        </div>

    </div>
</div>

</body>
</html>