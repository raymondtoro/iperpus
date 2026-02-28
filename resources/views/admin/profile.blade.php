@extends('layouts.admin')

@section('title', 'Profile Admin')

@section('css')
<style>
    .profile-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 80vh;
        padding: 40px 20px;
    }

    .profile-box {
        background: white;
        border-radius: 16px;
        padding: 50px 40px;
        max-width: 500px;
        width: 100%;
        box-shadow: 0 4px 25px rgba(167, 139, 250, 0.15);
        border: 1px solid rgba(167, 139, 250, 0.1);
    }

    .profile-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, #a78bfa 0%, #c084fc 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        font-size: 48px;
        color: white;
        box-shadow: 0 4px 15px rgba(167, 139, 250, 0.3);
    }

    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-name {
        font-size: 24px;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 8px;
    }

    .profile-role {
        font-size: 14px;
        color: #a78bfa;
        font-weight: 500;
    }

    .profile-info {
        display: flex;
        flex-direction: column;
        gap: 18px;
        margin-bottom: 35px;
    }

    .info-row {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(167, 139, 250, 0.1);
    }

    .info-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .info-label {
        font-weight: 600;
        color: #666;
        min-width: 90px;
        font-size: 14px;
    }

    .info-value {
        color: #2d3748;
        font-size: 14px;
        flex: 1;
        word-break: break-word;
    }

    .status-badge {
        display: inline-block;
        background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .profile-actions {
        display: flex;
        gap: 12px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-action {
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-edit {
        background: linear-gradient(135deg, #a78bfa 0%, #c084fc 100%);
        color: white;
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(167, 139, 250, 0.3);
    }

    .btn-password {
        background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
        color: white;
    }

    .btn-password:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(96, 165, 250, 0.3);
    }

    .btn-logout {
        background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
        color: white;
    }

    .btn-logout:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(239, 68, 68, 0.3);
    }

    /* Modal */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 1000;
        display: none;
        align-items: center;
        justify-content: center;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 16px;
        padding: 40px;
        max-width: 380px;
        width: 90%;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        text-align: center;
    }

    .modal-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 28px;
        color: white;
    }

    .modal-title {
        color: #2d3748;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .modal-text {
        color: #666;
        font-size: 14px;
        margin-bottom: 30px;
        line-height: 1.6;
    }

    .modal-buttons {
        display: flex;
        gap: 12px;
        justify-content: center;
    }

    .modal-btn {
        padding: 12px 30px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        transition: all 0.3s ease;
    }

    .modal-btn-cancel {
        background: #e5e7eb;
        color: #374151;
    }

    .modal-btn-cancel:hover {
        background: #d1d5db;
    }

    .modal-btn-confirm {
        background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
        color: white;
    }

    .modal-btn-confirm:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
    }
</style>
@endsection

@section('content')
<div class="profile-wrapper">
    <div class="profile-box">
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-avatar">
                @if($user->foto_profil)
                    <img src="{{ asset('storage/profile/' . $user->foto_profil) }}" alt="Foto Profil">
                @else
                    <i class="fas fa-user"></i>
                @endif
            </div>
            <div class="profile-name">{{ $user->nama_lengkap ?? $user->username }}</div>
            <div class="profile-role">Administrator</div>
        </div>

        <!-- Profile Info -->
        <div class="profile-info">
            <div class="info-row">
                <span class="info-label">Nama Lengkap</span>
                <span class="info-value">{{ $user->nama_lengkap ?? $user->username }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $user->email }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Username</span>
                <span class="info-value">{{ $user->username }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value">
                    <span class="status-badge">Aktif</span>
                </span>
            </div>
        </div>

        <!-- Actions -->
        <div class="profile-actions">
            <a href="{{ route('admin.profile.edit') }}" class="btn-action btn-edit">
                <i class="fas fa-edit"></i> Edit Profile
            </a>
            <a href="{{ route('admin.change-password') }}" class="btn-action btn-password">
                <i class="fas fa-lock"></i> Ganti Password
            </a>
            <button class="btn-action btn-logout" onclick="openLogoutModal()">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </div>
    </div>
</div>

<!-- Logout Modal -->
<div id="logoutModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-icon">
            <i class="fas fa-sign-out-alt"></i>
        </div>
        <h3 class="modal-title">Keluar dari Sistem?</h3>
        <p class="modal-text">Anda akan keluar dari akun admin.</p>
        <div class="modal-buttons">
            <button class="modal-btn modal-btn-cancel" onclick="closeLogoutModal()">
                Batal
            </button>
            <button class="modal-btn modal-btn-confirm" onclick="confirmLogout()">
                Ya, Logout
            </button>
        </div>
    </div>
</div>

<!-- Hidden Logout Form -->
<form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display: none;">
    @csrf
</form>

<script>
    function openLogoutModal() {
        document.getElementById('logoutModal').classList.add('active');
    }

    function closeLogoutModal() {
        document.getElementById('logoutModal').classList.remove('active');
    }

    function confirmLogout() {
        document.getElementById('logoutForm').submit();
    }

    // Close modal when clicking outside
    document.getElementById('logoutModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeLogoutModal();
        }
    });
</script>
@endsection
