<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi | iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/user-home.css') }}">
    <style>
        .notifikasi-container {
            max-width: 800px;
            margin: 40px auto;
        }

        .notifikasi-item {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }

        .notifikasi-icon {
            font-size: 28px;
            color: #818cf8;
            flex-shrink: 0;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f4ff;
            border-radius: 12px;
        }

        .notifikasi-content {
            flex: 1;
        }

        .notifikasi-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .notifikasi-message {
            font-size: 14px;
            color: #666;
            margin-bottom: 8px;
        }

        .notifikasi-time {
            font-size: 12px;
            color: #999;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            margin-top: 8px;
        }

        .status-dipinjam {
            background: #dcfce7;
            color: #16a34a;
        }

        .status-menunggu {
            background: #fef08a;
            color: #ca8a04;
        }

        .status-ditolak {
            background: #fee2e2;
            color: #dc2626;
        }

        .status-dikembalikan {
            background: #e0e7ff;
            color: #818cf8;
        }

        .status-gagal_pengambilan {
            background: #fee2e2;
            color: #dc2626;
        }

        .status-danger {
            background: #fee2e2;
            color: #dc2626;
        }

        .notifikasi-item.alert-danger {
            border-left: 4px solid #dc2626;
            background: #fef2f2;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 20px;
            display: block;
            opacity: 0.5;
        }
    </style>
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
        <li><a href="{{ route('buku.dipinjam') }}"><i class="fas fa-history"></i> Riwayat</a></li>
        <li><a href="{{ route('profile') }}"><i class="fas fa-user-circle"></i> Profile</a></li>
    </ul>
</nav>

<!-- Main Content -->
<div class="container">
    <div class="notifikasi-container">
        <h2 class="section-title">Notifikasi</h2>

        @forelse($notifikasi as $item)
            <div class="notifikasi-item {{ $item->status_peminjaman == 'gagal_pengambilan' || ($item->denda > 0 && $item->notifikasi_denda_sent) ? 'alert-danger' : '' }}">
                <div class="notifikasi-icon" style="{{ $item->status_peminjaman == 'gagal_pengambilan' || ($item->denda > 0 && $item->notifikasi_denda_sent) ? 'background: #fee2e2; color: #dc2626;' : '' }}">
                    <i class="fas {{ $item->status_peminjaman == 'gagal_pengambilan' ? 'fa-exclamation-circle' : ($item->denda > 0 && $item->notifikasi_denda_sent ? 'fa-money-bill' : 'fa-bell') }}"></i>
                </div>
                <div class="notifikasi-content">
                    <div class="notifikasi-title">{{ $item->buku->judul }}</div>
                    <div class="notifikasi-message">
                        @if($item->status_peminjaman == 'menunggu_konfirmasi')
                            Permohonan peminjaman sedang dalam proses
                        @elseif($item->status_peminjaman == 'gagal_pengambilan')
                            <strong style="color: #dc2626;">⚠️ Batas waktu pengambilan buku telah terlewat!</strong> Buku tidak bisa diambil lagi. Silakan lakukan pengajuan peminjaman ulang.
                        @elseif($item->denda > 0 && $item->notifikasi_denda_sent)
                            <strong style="color: #dc2626;">💰 Anda memiliki denda sebesar Rp {{ number_format($item->denda, 0, ',', '.') }}</strong> untuk buku ini. Silakan melakukan pembayaran denda.
                        @elseif($item->status_peminjaman == 'dipinjam')
                            Buku sedang dipinjam - Tanggal kembali: {{ $item->tanggal_pengembalian ? $item->tanggal_pengembalian->format('d M Y') : '-' }}
                        @elseif($item->status_peminjaman == 'dikembalikan')
                            Buku telah dikembalikan
                        @elseif($item->status_peminjaman == 'ditolak')
                            Permohonan peminjaman ditolak
                        @elseif($item->status_peminjaman == 'terlambat')
                            Buku terlambat dikembalikan
                        @endif
                    </div>
                    <span class="status-badge {{ $item->denda > 0 && $item->notifikasi_denda_sent ? 'status-danger' : 'status-' . $item->status_peminjaman }}">
                        @if($item->status_peminjaman == 'menunggu_konfirmasi')
                            Pending
                        @elseif($item->status_peminjaman == 'gagal_pengambilan')
                            Gagal Pengambilan
                        @elseif($item->denda > 0 && $item->notifikasi_denda_sent)
                            Tagihan Denda
                        @elseif($item->status_peminjaman == 'dipinjam')
                            Aktif
                        @elseif($item->status_peminjaman == 'dikembalikan')
                            Dikembalikan
                        @elseif($item->status_peminjaman == 'ditolak')
                            Ditolak
                        @elseif($item->status_peminjaman == 'terlambat')
                            Terlambat
                        @else
                            {{ ucfirst($item->status_peminjaman) }}
                        @endif
                    </span>
                    <div class="notifikasi-time">
                        {{ $item->created_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="fas fa-bell"></i>
                <p>Tidak ada notifikasi</p>
            </div>
        @endforelse
    </div>
</div>

</body>
</html>
