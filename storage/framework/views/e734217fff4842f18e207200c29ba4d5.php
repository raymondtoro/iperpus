

<?php $__env->startSection('title', 'Dashboard Petugas'); ?>

<?php $__env->startSection('css'); ?>
<style>
    .page-header {
        margin-bottom: 35px;
    }

    .page-title {
        font-size: 32px;
        font-weight: 700;
        color: #a78bfa;
        margin: 0 0 8px 0;
    }

    .greeting {
        color: #7f8c8d;
        font-size: 15px;
        margin: 0;
    }

    .greeting span {
        color: #a78bfa;
        font-weight: 600;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
        margin-bottom: 35px;
    }

    .stat-card {
        background: white;
        padding: 28px;
        border-radius: 14px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        display: flex;
        align-items: center;
        gap: 20px;
        transition: all 0.3s ease;
        border-left: 5px solid;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
    }

    .stat-card.orange {
        border-left-color: #ff9800;
    }

    .stat-card.blue {
        border-left-color: #667eea;
    }

    .stat-card.green {
        border-left-color: #31c36b;
    }

    .stat-icon {
        font-size: 40px;
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        flex-shrink: 0;
    }

    .stat-card.orange .stat-icon {
        background: linear-gradient(135deg, #fff3e0, #ffe0b2);
        color: #ff9800;
    }

    .stat-card.blue .stat-icon {
        background: linear-gradient(135deg, #e0e7ff, #d0deff);
        color: #667eea;
    }

    .stat-card.green .stat-icon {
        background: linear-gradient(135deg, #dcfce7, #c1ffc1);
        color: #31c36b;
    }

    .stat-content {
        flex: 1;
    }

    .stat-label {
        color: #a0aec0;
        font-size: 14px;
        margin-bottom: 6px;
        font-weight: 500;
    }

    .stat-number {
        font-size: 32px;
        font-weight: 700;
        color: #2c3e50;
    }

    .section {
        background: white;
        padding: 28px;
        border-radius: 14px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        margin-bottom: 28px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #2c3e50;
        margin: 0 0 20px 0;
        padding-bottom: 14px;
        border-bottom: 2px solid #f5f5f5;
    }

    .confirmation-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #f0f2f5 100%);
        padding: 24px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 24px;
        margin-bottom: 0;
    }

    .confirmation-icon {
        font-size: 48px;
        color: #a78bfa;
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(167, 139, 250, 0.15);
        flex-shrink: 0;
    }

    .confirmation-content {
        flex: 1;
    }

    .confirmation-label {
        color: #a0aec0;
        font-size: 14px;
        margin-bottom: 6px;
        font-weight: 500;
    }

    .confirmation-number {
        font-size: 36px;
        font-weight: 700;
        color: #2c3e50;
    }

    .confirmation-button {
        background: linear-gradient(135deg, #a78bfa 0%, #8b5cf6 100%);
        color: white;
        padding: 12px 28px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(167, 139, 250, 0.25);
        white-space: nowrap;
        flex-shrink: 0;
    }

    .confirmation-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(167, 139, 250, 0.35);
    }

    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }

    .quick-action {
        background: linear-gradient(135deg, #a78bfa 0%, #8b5cf6 100%);
        color: white;
        padding: 24px;
        border-radius: 12px;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 18px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(167, 139, 250, 0.2);
    }

    .quick-action:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(167, 139, 250, 0.3);
    }

    .quick-action-icon {
        font-size: 36px;
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.25);
        border-radius: 12px;
        flex-shrink: 0;
    }

    .quick-action-text {
        flex: 1;
    }

    .quick-action-title {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .quick-action-desc {
        font-size: 13px;
        opacity: 0.9;
        font-weight: 500;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1 class="page-title">Dashboard</h1>
        <p class="greeting">Selamat Datang, <span><?php echo e(Auth::user()->nama_lengkap); ?></span></p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card orange">
            <div class="stat-icon">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Buku</div>
                <div class="stat-number"><?php echo e($totalBuku ?? 0); ?></div>
            </div>
        </div>

        <div class="stat-card blue">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Pengguna</div>
                <div class="stat-number"><?php echo e($totalPengguna ?? 0); ?></div>
            </div>
        </div>

        <div class="stat-card green">
            <div class="stat-icon">
                <i class="fas fa-book-reader"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Peminjaman Aktif</div>
                <div class="stat-number"><?php echo e($peminjamanAktif ?? 0); ?></div>
            </div>
        </div>
    </div>

    <!-- Konfirmasi Peminjaman Section -->
    <div class="section">
        <h2 class="section-title">Konfirmasi Peminjaman</h2>
        <div class="confirmation-card">
            <div class="confirmation-icon">
                <i class="fas fa-check-square"></i>
            </div>
            <div class="confirmation-content">
                <div class="confirmation-label">Permintaan Menunggu Persetujuan</div>
                <div class="confirmation-number"><?php echo e($menungguVerifikasi); ?></div>
            </div>
            <a href="<?php echo e(route('petugas.konfirmasi')); ?>" class="confirmation-button">
                <i class="fas fa-arrow-right"></i> Lihat Detail
            </a>
        </div>
    </div>

    <!-- Aksi Cepat Section -->
    <div class="section">
        <h2 class="section-title">Aksi Cepat</h2>
        <div class="quick-actions-grid">
            <a href="<?php echo e(route('petugas.pengembalian')); ?>" class="quick-action">
                <div class="quick-action-icon">
                    <i class="fas fa-undo"></i>
                </div>
                <div class="quick-action-text">
                    <div class="quick-action-title">Pengembalian</div>
                    <div class="quick-action-desc">Kelola pengembalian buku</div>
                </div>
            </a>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.petugass', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\iperpus\resources\views/petugas/dashboard.blade.php ENDPATH**/ ?>