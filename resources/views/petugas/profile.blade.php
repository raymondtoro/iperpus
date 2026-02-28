@extends('layout.petugass')

@section('title', 'Profile Petugas')

@section('css')
<style>
    /* Hide user icon in top right */
    .user-icon {
        display: none !important;
    }

    .profile-content {
        padding: 40px 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .profile-box {
        background: white;
        border-radius: 12px;
        padding: 40px;
        max-width: 500px;
        width: 100%;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        margin: 0 auto 15px;
        background: linear-gradient(135deg, #c8c4f4 0%, #d4cafe 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        font-size: 48px;
        color: white;
        transition: all 0.3s;
        position: relative;
        background-size: cover;
        background-position: center;
    }

    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-info-table {
        width: 100%;
        margin-bottom: 30px;
    }

    .profile-row {
        display: flex;
        justify-content: space-between;
        padding: 15px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .profile-row:last-child {
        border-bottom: none;
    }

    .profile-label {
        color: #666;
        font-size: 14px;
        font-weight: 500;
        min-width: 120px;
    }

    .profile-separator {
        color: #999;
        margin: 0 10px;
        flex-shrink: 0;
    }

    .profile-value {
        color: #333;
        font-size: 14px;
        text-align: right;
        flex: 1;
        word-break: break-word;
    }

    .profile-actions {
        display: flex;
        gap: 12px;
        justify-content: center;
    }

    .btn-profile {
        padding: 10px 24px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-edit {
        background: linear-gradient(135deg, #a78bfa, #d8b4fe);
        color: white;
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(167, 139, 250, 0.3);
    }

    .btn-logout {
        background: #dc2626;
        color: white;
    }

    .btn-logout:hover {
        background: #b91c1c;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
    }

    /* Modal Styles */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.75);
        z-index: 1000;
        display: none;
        align-items: center;
        justify-content: center;
    }

    .modal-content {
        background: white;
        border-radius: 18px;
        padding: 40px;
        max-width: 380px;
        width: 85%;
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        text-align: center;
    }

    .modal-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #936bb8, #b896d4);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 28px;
        color: white;
    }

    .modal-title {
        color: #936bb8;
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
        padding: 12px 35px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        font-weight: 600;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        transition: 0.3s;
    }

    .modal-btn-cancel {
        background: linear-gradient(135deg, #936bb8, #b896d4);
        color: white;
    }

    .modal-btn-cancel:hover {
        background: linear-gradient(135deg, #854ba8, #a878c4);
    }

    .modal-btn-confirm {
        background: linear-gradient(135deg, #936bb8, #b896d4);
        color: white;
    }

    .modal-btn-confirm:hover {
        background: linear-gradient(135deg, #854ba8, #a878c4);
    }
</style>
@endsection

@section('content')
<div class="main-header">
    <h1>Profile Petugas</h1>
    <p class="sub">Informasi akun petugas</p>
</div>

<div class="profile-content">
    <div class="profile-box">
        <div class="profile-avatar">
            @if($user->foto_profil)
                <img src="{{ asset('storage/profile/' . $user->foto_profil) }}" alt="Foto Profil">
            @else
                <i class="fas fa-user"></i>
            @endif
        </div>

        <div class="profile-info-table">
            <div class="profile-row">
                <span class="profile-label">Nama Lengkap</span>
                <span class="profile-separator">:</span>
                <span class="profile-value">{{ $user->nama_lengkap ?? $user->username }}</span>
            </div>
            <div class="profile-row">
                <span class="profile-label">Email</span>
                <span class="profile-separator">:</span>
                <span class="profile-value">{{ $user->email }}</span>
            </div>
            <div class="profile-row">
                <span class="profile-label">Role</span>
                <span class="profile-separator">:</span>
                <span class="profile-value">Petugas</span>
            </div>
            <div class="profile-row" style="padding: 13px 0;">
                <span class="profile-label">Status</span>
                <span class="profile-separator">:</span>
                <span class="profile-value" style="color: #16a34a; font-weight: 600; font-size: 13px;">Aktif</span>
            </div>
        </div>

        <div class="profile-actions">
            <a href="{{ route('petugas.profile.edit') }}" class="btn-profile btn-edit">
                <i class="fas fa-edit"></i> Edit Profile
            </a>
            <button class="btn-profile btn-logout" onclick="openLogoutModal()">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </div>

        <!-- Modal Logout Confirmation -->
        <div id="logoutModal" class="modal-overlay">
            <div class="modal-content">
                <div class="modal-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                
                <h3 class="modal-title">Keluar dari Sistem?</h3>
                
                <p class="modal-text">Anda akan keluar dari akun petugas.</p>
                
                <div class="modal-buttons">
                    <button onclick="closeLogoutModal()" class="modal-btn modal-btn-cancel">
                        Batal
                    </button>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="modal-btn modal-btn-confirm">
                            Ya, Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
function openLogoutModal() {
    document.getElementById('logoutModal').style.display = 'flex';
}

function closeLogoutModal() {
    document.getElementById('logoutModal').style.display = 'none';
}

document.getElementById('logoutModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeLogoutModal();
    }
});
</script>
@endsection