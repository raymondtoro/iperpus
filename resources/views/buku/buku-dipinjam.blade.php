<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman | iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/user-buku-dipinjam.css') }}">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="navbar-logo">
        <img src="{{ asset('assets/logolanding.jpg') }}" alt="Logo IPerpus" style="height: 20px; width: auto;">
        <span>IPerpus</span>
    </div>

    <ul class="nav-menu">
        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Beranda</a></li>
        <li><a href="{{ route('koleksi.buku') }}"><i class="fas fa-book-open"></i> Koleksi Buku</a></li>
        <li><a href="{{ route('buku.dipinjam') }}" class="active"><i class="fas fa-history"></i> Riwayat</a></li>
        <li><a href="{{ route('profile') }}"><i class="fas fa-user-circle"></i> Profile</a></li>
    </ul>
</nav>

<!-- Container -->
<div class="container">
    <!-- Page Title -->
    <h1 class="page-title">Riwayat Peminjaman</h1>

    <!-- Filter & Search -->
    <div class="filter-section">
        <div class="filter-buttons">
            <a href="{{ route('buku.dipinjam', ['status' => 'menunggu_konfirmasi']) }}" class="filter-btn {{ $currentStatus === 'menunggu_konfirmasi' ? 'active' : '' }}">
                Menunggu Konfirmasi
            </a>
            <a href="{{ route('buku.dipinjam', ['status' => 'dipinjam']) }}" class="filter-btn {{ $currentStatus === 'dipinjam' ? 'active' : '' }}">
                Peminjaman Aktif
            </a>
            <a href="{{ route('buku.dipinjam', ['status' => 'dikembalikan']) }}" class="filter-btn {{ $currentStatus === 'dikembalikan' ? 'active' : '' }}">
                Peminjaman Dikembalikan
            </a>
        </div>

        <form action="{{ route('buku.dipinjam') }}" method="GET" class="search-box">
            @if($currentStatus !== '')
                <input type="hidden" name="status" value="{{ $currentStatus }}">
            @endif
            <input type="text" name="search" placeholder="Cari Riwayat" value="{{ $searchQuery }}">
            <button type="submit">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>

    <!-- Table Container -->
    <div class="table-container">
        @if($borrowedBooks->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Cover</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($borrowedBooks as $book)
                        @php
                            $statusClass = 'status-menunggu';
                            $statusText = 'Menunggu Konfirmasi';
                            
                            if ($book->status_peminjaman === 'dipinjam') {
                                $statusClass = 'status-aktif';
                                $statusText = 'Aktif';
                                if ($book->tanggal_pengembalian && $book->tanggal_pengembalian < now()->toDateString()) {
                                    $statusClass = 'status-terlambat';
                                    $statusText = 'Terlambat';
                                }
                            } elseif ($book->status_peminjaman === 'dikembalikan') {
                                $statusClass = 'status-selesai';
                                $statusText = 'Dikembalikan';
                            }
                        @endphp
                        <tr>
                            <td>
                                @if($book->buku->cover)
                                    <img src="{{ asset('assets/' . $book->buku->cover) }}" alt="{{ $book->buku->judul }}" style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px;">
                                @else
                                    <div style="width: 50px; height: 70px; background: #f0f0f0; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-book" style="font-size: 24px; color: #ddd;"></i>
                                    </div>
                                @endif
                            </td>
                            <td><strong>{{ $book->buku->judul }}</strong></td>
                            <td>{{ $book->buku->penulis ?? '-' }}</td>
                            <td>{{ $book->tanggal_peminjaman ? $book->tanggal_peminjaman->format('d M Y') : '-' }}</td>
                            <td>{{ $book->tanggal_pengembalian ? $book->tanggal_pengembalian->format('d M Y') : '-' }}</td>
                            <td>
                                <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                            </td>
                            <td>
                                @if($book->status_peminjaman === 'menunggu_konfirmasi')
                                    <form method="POST" action="{{ route('buku.batalkan', $book->id) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-small btn-batalkan" onclick="return confirm('Batalkan peminjaman ini?')">
                                            Batalkan
                                        </button>
                                    </form>
                                @elseif($book->status_peminjaman === 'dipinjam')
                                    <a href="{{ route('bukti-peminjaman', $book->id) }}" class="btn-small btn-lihat">Lihat Bukti</a>
                                    <form method="POST" action="{{ route('buku.kembalikan', $book->id) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-small btn-kembalikan" onclick="return confirm('Kembalikan buku ini?')">
                                            Kembalikan
                                        </button>
                                    </form>
                                @elseif($book->status_peminjaman === 'dikembalikan')
                                    <a href="{{ route('rating-form', $book->buku->id) }}" style="background: #ffc107; color: #333; padding: 8px 14px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-family: 'Poppins', sans-serif; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                                        <i class="fas fa-star"></i> Rating
                                    </a>
                                @else
                                    <span style="color: #999; font-size: 12px;">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>Belum ada riwayat peminjaman</p>
            </div>
        @endif

    </div>

</div>

</body>
</html>
