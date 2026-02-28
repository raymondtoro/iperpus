<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman | iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('css/user-buku-dipinjam.css')); ?>">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="navbar-logo">
        <img src="<?php echo e(asset('assets/logolanding.jpg')); ?>" alt="Logo IPerpus" style="height: 20px; width: auto;">
        <span>IPerpus</span>
    </div>

    <ul class="nav-menu">
        <li><a href="<?php echo e(route('home')); ?>"><i class="fas fa-home"></i> Beranda</a></li>
        <li><a href="<?php echo e(route('koleksi.buku')); ?>"><i class="fas fa-book-open"></i> Koleksi Buku</a></li>
        <li><a href="<?php echo e(route('buku.dipinjam')); ?>" class="active"><i class="fas fa-history"></i> Riwayat</a></li>
        <li><a href="<?php echo e(route('profile')); ?>"><i class="fas fa-user-circle"></i> Profile</a></li>
    </ul>
</nav>

<!-- Container -->
<div class="container">
    <!-- Page Title -->
    <h1 class="page-title">Riwayat Peminjaman</h1>

    <!-- Filter & Search -->
    <div class="filter-section">
        <div class="filter-buttons">
            <a href="<?php echo e(route('buku.dipinjam', ['status' => 'menunggu_konfirmasi'])); ?>" class="filter-btn <?php echo e($currentStatus === 'menunggu_konfirmasi' ? 'active' : ''); ?>">
                Menunggu Konfirmasi
            </a>
            <a href="<?php echo e(route('buku.dipinjam', ['status' => 'dipinjam'])); ?>" class="filter-btn <?php echo e($currentStatus === 'dipinjam' ? 'active' : ''); ?>">
                Peminjaman Aktif
            </a>
            <a href="<?php echo e(route('buku.dipinjam', ['status' => 'dikembalikan'])); ?>" class="filter-btn <?php echo e($currentStatus === 'dikembalikan' ? 'active' : ''); ?>">
                Peminjaman Dikembalikan
            </a>
        </div>

        <form action="<?php echo e(route('buku.dipinjam')); ?>" method="GET" class="search-box">
            <?php if($currentStatus !== ''): ?>
                <input type="hidden" name="status" value="<?php echo e($currentStatus); ?>">
            <?php endif; ?>
            <input type="text" name="search" placeholder="Cari Riwayat" value="<?php echo e($searchQuery); ?>">
            <button type="submit">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>

    <!-- Table Container -->
    <div class="table-container">
        <?php if($borrowedBooks->count() > 0): ?>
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
                    <?php $__currentLoopData = $borrowedBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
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
                        ?>
                        <tr>
                            <td>
                                <?php if($book->buku->cover): ?>
                                    <img src="<?php echo e(asset('assets/' . $book->buku->cover)); ?>" alt="<?php echo e($book->buku->judul); ?>" style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px;">
                                <?php else: ?>
                                    <div style="width: 50px; height: 70px; background: #f0f0f0; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-book" style="font-size: 24px; color: #ddd;"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo e($book->buku->judul); ?></strong></td>
                            <td><?php echo e($book->buku->penulis ?? '-'); ?></td>
                            <td><?php echo e($book->tanggal_peminjaman ? $book->tanggal_peminjaman->format('d M Y') : '-'); ?></td>
                            <td><?php echo e($book->tanggal_pengembalian ? $book->tanggal_pengembalian->format('d M Y') : '-'); ?></td>
                            <td>
                                <span class="status-badge <?php echo e($statusClass); ?>"><?php echo e($statusText); ?></span>
                            </td>
                            <td>
                                <?php if($book->status_peminjaman === 'menunggu_konfirmasi'): ?>
                                    <form method="POST" action="<?php echo e(route('buku.batalkan', $book->id)); ?>" style="display: inline;">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn-small btn-batalkan" onclick="return confirm('Batalkan peminjaman ini?')">
                                            Batalkan
                                        </button>
                                    </form>
                                <?php elseif($book->status_peminjaman === 'dipinjam'): ?>
                                    <a href="<?php echo e(route('bukti-peminjaman', $book->id)); ?>" class="btn-small btn-lihat">Lihat Bukti</a>
                                    <form method="POST" action="<?php echo e(route('buku.kembalikan', $book->id)); ?>" style="display: inline;">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn-small btn-kembalikan" onclick="return confirm('Kembalikan buku ini?')">
                                            Kembalikan
                                        </button>
                                    </form>
                                <?php elseif($book->status_peminjaman === 'dikembalikan'): ?>
                                    <a href="<?php echo e(route('rating-form', $book->buku->id)); ?>" style="background: #ffc107; color: #333; padding: 8px 14px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-family: 'Poppins', sans-serif; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                                        <i class="fas fa-star"></i> Rating
                                    </a>
                                <?php else: ?>
                                    <span style="color: #999; font-size: 12px;">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>Belum ada riwayat peminjaman</p>
            </div>
        <?php endif; ?>

    </div>

</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\iperpus\resources\views/buku/buku-dipinjam.blade.php ENDPATH**/ ?>