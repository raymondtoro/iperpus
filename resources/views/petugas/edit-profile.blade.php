@extends('layout.petugass')

@section('title', 'Edit Profile Petugas')

@section('css')
<style>
    /* Hide user icon in top right */
    .user-icon {
        display: none !important;
    }

    .edit-profile-content {
        padding: 40px 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .edit-profile-box {
        background: white;
        border-radius: 14px;
        padding: 40px;
        max-width: 500px;
        width: 100%;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .back-arrow {
        display: none;
    }

    .avatar-section {
        text-align: center;
        margin-bottom: 40px;
    }

    .profile-avatar-wrapper {
        position: relative;
        width: 120px;
        height: 120px;
        margin: 0 auto 15px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #c8c4f4 0%, #d4cafe 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        font-size: 48px;
        color: white;
        background-size: cover;
        background-position: center;
    }

    .profile-avatar-edit-icon {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 38px;
        height: 38px;
        background: #a78bfa;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 16px;
        cursor: pointer;
        border: 3px solid white;
        transition: all 0.3s;
        text-decoration: none;
    }

    .profile-avatar-edit-icon:hover {
        background: #8b5cf6;
        transform: scale(1.1);
    }

    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .photo-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        margin-bottom: 30px;
    }

    .photo-actions button {
        color: #dc2626;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        user-select: none;
        background: none;
        border: none;
        font-family: 'Poppins', sans-serif;
        padding: 0;
    }

    .photo-actions button:hover {
        opacity: 0.8;
        text-decoration: underline;
    }

    .delete-photo-btn {
        color: #dc2626 !important;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: flex;
        justify-content: space-between;
        font-weight: 500;
        color: #333;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .label-separator {
        color: #666;
    }

    .form-input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        color: #333;
        background: white;
        transition: 0.3s;
        box-sizing: border-box;
    }

    .form-input:focus {
        outline: none;
        border-color: #a78bfa;
        box-shadow: 0 0 0 2px rgba(167, 139, 250, 0.1);
    }

    .form-input:disabled {
        background: #f5f5f5;
        color: #999;
        cursor: not-allowed;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 30px;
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

    .btn-save {
        background: linear-gradient(135deg, #a78bfa, #d8b4fe);
        color: white;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(167, 139, 250, 0.3);
    }

    .btn-cancel {
        background: #6b7280;
        color: white;
    }

    .btn-cancel:hover {
        background: #4b5563;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(107, 114, 128, 0.3);
    }
</style>
@endsection

@section('content')
<div class="main-header">
    <h1>Edit Profile</h1>
    <p class="sub">Perbarui informasi akun Anda</p>
</div>

<div class="edit-profile-content">
    <div class="edit-profile-box">
        <a href="{{ route('petugas.profile') }}" class="back-arrow">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>

        <div class="avatar-section">
            <div class="profile-avatar-wrapper">
                <div class="profile-avatar">
                    @if($user->foto_profil)
                        <img src="{{ asset('storage/profile/' . $user->foto_profil) }}" alt="Foto Profil" id="avatarPreview">
                    @else
                        <i class="fas fa-user"></i>
                    @endif
                </div>
                <a href="#" class="profile-avatar-edit-icon" id="changePhotoBtn" title="Edit Foto">
                    <i class="fas fa-camera"></i>
                </a>
            </div>
            <div class="photo-actions">
                @if($user->foto_profil)
                    <button type="button" class="delete-photo-btn" id="deleteProfileBtn"><i class="fas fa-trash"></i> Hapus</button>
                @endif
            </div>
        </div>

        <form method="POST" action="{{ route('petugas.profile.update') }}" enctype="multipart/form-data" id="profileForm">
            @csrf
            
            <input type="file" id="fotoProfileInput" name="foto_profil" accept="image/*" style="position: absolute; left: -9999px; opacity: 0;">
            
            <div class="form-group">
                <label class="form-label">
                    <span class="label-separator">Nama Lengkap</span>
                </label>
                <input type="text" class="form-input" name="nama_lengkap" value="{{ $user->nama_lengkap }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">
                    <span class="label-separator">Email</span>
                </label>
                <input type="email" class="form-input" name="email" value="{{ $user->email }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">
                    <span class="label-separator">Role</span>
                </label>
                <input type="text" class="form-input" value="Petugas" disabled>
            </div>

            <div class="form-group">
                <label class="form-label">
                    <span class="label-text">Status</span>
                    <span class="label-separator">:</span>
                </label>
                <input type="text" class="form-input" value="Aktif" disabled style="color: #16a34a; font-weight: 600;">
            </div>

            <div class="form-actions">
                <a href="{{ route('petugas.profile') }}" class="btn-profile btn-cancel">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn-profile btn-save">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>

        @if($user->foto_profil)
        <form method="POST" action="{{ route('petugas.profile.delete-photo') }}" id="deletePhotoForm" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
        @endif
    </div>
</div>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fotoInput = document.getElementById('fotoProfileInput');
    const changePhotoBtn = document.getElementById('changePhotoBtn');
    const deleteProfileBtn = document.getElementById('deleteProfileBtn');
    const profileAvatar = document.querySelector('.profile-avatar');
    const profileForm = document.getElementById('profileForm');
    
    // Trigger file input when clicking icon
    if (changePhotoBtn && fotoInput) {
        changePhotoBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            fotoInput.click();
        });
    }
    
    // Handle file selection
    if (fotoInput) {
        fotoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validasi tipe file
                if (!file.type.startsWith('image/')) {
                    alert('Harap pilih file gambar!');
                    fotoInput.value = '';
                    return;
                }

                // Validasi ukuran file (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar! Maksimal 2MB');
                    fotoInput.value = '';
                    return;
                }

                // Preview
                const reader = new FileReader();
                reader.onload = function(event) {
                    profileAvatar.innerHTML = '<img src="' + event.target.result + '" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">';
                };
                reader.readAsDataURL(file);
            }
        });
    }

    if (deleteProfileBtn) {
        deleteProfileBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Apakah Anda yakin ingin menghapus foto profile?')) {
                document.getElementById('deletePhotoForm').submit();
            }
        });
    }
});
</script>
@endsection