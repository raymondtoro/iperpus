@extends('layouts.admin')

@section('title', 'Edit Profile Admin')

@section('css')
<style>
        .logo {
            gap: 2px !important;
        }

        .main {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            min-height: 100vh;
            padding: 30px;
            padding-top: 40px;
        }

        .edit-profile-box {
            background: white;
            border-radius: 22px;
            padding: 45px;
            max-width: 520px;
            width: 100%;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .back-header {
            display: none;
        }

        .back-arrow {
            display: none;
        }

        .back-text {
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

        .change-photo-text {
            color: #936bb8;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            user-select: none;
        }

        .change-photo-text:hover {
            opacity: 0.8;
            text-decoration: underline;
        }

        .photo-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .photo-actions a,
        .photo-actions button {
            color: #936bb8;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            user-select: none;
        }

        .photo-actions a:hover,
        .photo-actions button:hover {
            opacity: 0.8;
        }

        .delete-photo-btn {
            background: none;
            border: none;
            color: #dc2626;
            font-family: 'Poppins', sans-serif;
            padding: 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .label-text {
            color: #5a6c7d;
            font-size: 13px;
            font-weight: 500;
        }

        .label-separator {
            color: #999;
        }

        .form-input {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #e0e0e0;
            border-radius: 7px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #2d3748;
            background: white;
            transition: 0.3s;
        }

        .form-input:focus {
            outline: none;
            border-color: #936bb8;
            box-shadow: 0 0 0 3px rgba(147, 107, 184, 0.1);
        }

        .form-input:disabled {
            background: #f8f9fa;
            color: #999;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 35px;
        }

        .btn-save {
            background: linear-gradient(135deg, #936bb8, #b896d4);
            color: white;
            padding: 11px 35px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: 0.3s;
            display: inline-block;
            margin-right: 10px;
        }

        .btn-save:hover {
            background: linear-gradient(135deg, #854ba8, #a878c4);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(147, 107, 184, 0.3);
        }

        .btn-delete {
            background: #dc2626;
            color: white;
            padding: 11px 35px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-delete:hover {
            background: #b91c1c;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        .form-actions {
            text-align: center;
        }
</style>
@endsection

@section('content')
        <div class="edit-profile-box">
            <a href="{{ route('admin.profile') }}" class="back-header" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                <span class="back-arrow"><i class="fas fa-arrow-left"></i></span>
                <span class="back-text">Edit Profile</span>
            </a>

            <div class="avatar-section">
                <div class="profile-avatar-wrapper">
                    <div class="profile-avatar">
                        @if($user->foto_profil)
                            <img src="{{ asset('storage/profile/' . $user->foto_profil) }}" alt="Foto Profil">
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

            <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" id="editProfileForm">
                @csrf
                
                <input type="file" id="foto_profil" name="foto_profil" accept="image/*" style="display: none;">

                <div class="form-group">
                    <div class="form-label">
                        <span class="label-text">Nama Lengkap</span>
                        <span class="label-separator">:</span>
                    </div>
                    <input type="text" name="nama_lengkap" class="form-input" value="{{ $user->nama_lengkap ?? $user->username }}" required>
                </div>

                <div class="form-group">
                    <div class="form-label">
                        <span class="label-text">Email</span>
                        <span class="label-separator">:</span>
                    </div>
                    <input type="email" name="email" class="form-input" value="{{ $user->email }}" required>
                </div>

                <div class="form-group">
                    <div class="form-label">
                        <span class="label-text">Role</span>
                        <span class="label-separator">:</span>
                    </div>
                    <input type="text" class="form-input" value="Admin" disabled style="background: #f5f5f5; color: #999; cursor: not-allowed;">
                </div>

                <div class="form-group">
                    <div class="form-label">
                        <span class="label-text">Status</span>
                        <span class="label-separator">:</span>
                    </div>
                    <input type="text" class="form-input" value="Aktif" disabled style="background: #f5f5f5; color: #16a34a; font-weight: 600;">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fotoInput = document.getElementById('foto_profil');
    const changePhotoBtn = document.getElementById('changePhotoBtn');
    const deleteProfileBtn = document.getElementById('deleteProfileBtn');
    const profileAvatar = document.querySelector('.profile-avatar');
    const editProfileForm = document.getElementById('editProfileForm');
    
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
                console.log('File selected:', file.name);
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
                    console.log('File loaded, showing preview');
                    profileAvatar.innerHTML = '<img src="' + event.target.result + '" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">';
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Hide delete button if exists
    if (deleteProfileBtn) {
        deleteProfileBtn.style.display = 'none';
    }
});
</script>
@endsection
