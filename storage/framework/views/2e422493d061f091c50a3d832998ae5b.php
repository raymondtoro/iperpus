<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('css/profile.css')); ?>">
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
        <li><a href="<?php echo e(route('buku.dipinjam')); ?>"><i class="fas fa-history"></i> Riwayat</a></li>
        <li><a href="<?php echo e(route('profile')); ?>" class="active"><i class="fas fa-user-circle"></i> Profile</a></li>
    </ul>
</nav>

<!-- Container -->
<div class="container">
    <div class="profile-card">
        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <!-- Photo Section -->
        <div class="photo-section">
            <div class="profile-photo-circle">
                <?php if($user->foto_profil): ?>
                    <img src="<?php echo e($user->getFotoProfilePath()); ?>" alt="Foto Profil">
                <?php else: ?>
                    <i class="fas fa-user"></i>
                <?php endif; ?>
            </div>
        </div>

        <!-- Profile Info (View Only) -->
        <div class="profile-info">
            <!-- Nama Lengkap -->
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <div class="info-value"><?php echo e(Auth::user()->nama_lengkap); ?></div>
            </div>

            <!-- Username -->
            <div class="form-group">
                <label class="form-label">Username</label>
                <div class="info-value"><?php echo e(Auth::user()->username); ?></div>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label class="form-label">Email</label>
                <div class="info-value"><?php echo e(Auth::user()->email); ?></div>
            </div>

            <!-- Alamat -->
            <div class="form-group">
                <label class="form-label">Alamat</label>
                <div class="info-value"><?php echo e(Auth::user()->alamat ?? '-'); ?></div>
            </div>
        </div>

        <!-- Button Group -->
        <div class="button-group">
            <form method="POST" action="<?php echo e(route('logout')); ?>" id="logoutForm" style="display: inline;">
                <?php echo csrf_field(); ?>
                <button type="button" class="btn btn-logout" id="logoutBtn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
            <a href="<?php echo e(route('profile.edit')); ?>" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit Profile
            </a>
        </div>
    </div>
</div>

<!-- Logout Confirmation Modal -->
<div class="modal" id="logoutModal">
    <div class="modal-content">
        <div class="modal-icon">
            <i class="fas fa-exclamation-circle"></i>
        </div>
        <h2 class="modal-title">Logout</h2>
        <p class="modal-message">apakah anda yakin ingin keluar?</p>
        <div class="modal-buttons">
            <button type="button" class="btn btn-secondary" id="cancelBtn">
                Cancel
            </button>
            <button type="button" class="btn btn-logout" id="confirmLogoutBtn">
                Logout
            </button>
        </div>
    </div>
</div>

<script>
    const logoutBtn = document.getElementById('logoutBtn');
    const logoutModal = document.getElementById('logoutModal');
    const cancelBtn = document.getElementById('cancelBtn');
    const confirmLogoutBtn = document.getElementById('confirmLogoutBtn');
    const logoutForm = document.getElementById('logoutForm');

    // Show modal when logout button clicked
    logoutBtn.addEventListener('click', function() {
        logoutModal.style.display = 'flex';
    });

    // Close modal when cancel clicked
    cancelBtn.addEventListener('click', function() {
        logoutModal.style.display = 'none';
    });

    // Close modal if click outside
    logoutModal.addEventListener('click', function(e) {
        if (e.target === logoutModal) {
            logoutModal.style.display = 'none';
        }
    });

    // Submit form when confirm clicked
    confirmLogoutBtn.addEventListener('click', function() {
        logoutForm.submit();
    });
</script>

</body>
</html>

<?php /**PATH C:\xampp\htdocs\iperpus\resources\views/user/profile.blade.php ENDPATH**/ ?>