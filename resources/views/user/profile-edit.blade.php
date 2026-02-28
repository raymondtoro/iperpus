<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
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
        <li><a href="{{ route('profile') }}" class="active"><i class="fas fa-user-circle"></i> Profile</a></li>
    </ul>
</nav>

<!-- Container -->
<div class="container">
    <div class="profile-card">
        <h2 style="text-align: center; margin-bottom: 30px; color: #333;">Edit Profil</h2>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> 
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- Photo Section -->
        <div class="photo-section">
            <div class="profile-photo-circle-wrapper" id="photoWrapper">
                <div class="profile-photo-circle editable" id="photoPreview">
                    @if($user->foto_profil)
                        <img src="{{ $user->getFotoProfilePath() }}" alt="Foto Profil">
                    @else
                        <i class="fas fa-user"></i>
                    @endif
                </div>
                <label for="foto_profil" class="profile-photo-edit-icon" title="Edit Foto">
                    <i class="fas fa-camera"></i>
                </label>
            </div>
            <div id="photoActions" style="margin-top: 10px; text-align: center;">
                @if($user->foto_profil)
                    <a href="#" class="photo-label" id="deletePhotoButton" style="color: #ef4444; text-decoration: none;">
                        <i class="fas fa-trash"></i> Hapus Foto
                    </a>
                @endif
            </div>
        </div>

        <!-- Edit Form -->
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="profileForm">
            @csrf
            
            <!-- File Input HARUS DALAM FORM -->
            <input type="file" name="foto_profil" id="foto_profil" accept="image/*" style="display: none;">

            <!-- Nama Lengkap -->
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-input @error('nama_lengkap') error @enderror" 
                    value="{{ old('nama_lengkap', Auth::user()->nama_lengkap) }}" placeholder="Masukkan nama lengkap">
                @error('nama_lengkap')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <!-- Username -->
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-input @error('username') error @enderror" 
                    value="{{ old('username', Auth::user()->username) }}" placeholder="Masukkan username">
                @error('username')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input @error('email') error @enderror" 
                    value="{{ old('email', Auth::user()->email) }}" placeholder="Masukkan email">
                @error('email')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <!-- Alamat -->
            <div class="form-group">
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-input @error('alamat') error @enderror" 
                    value="{{ old('alamat', Auth::user()->alamat ?? '') }}" placeholder="Masukkan alamat">
                @error('alamat')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <!-- Button Group: Batal dan Simpan -->
            <div class="button-group">
                <a href="{{ route('profile') }}" class="btn btn-cancel">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const photoPreview = document.getElementById('photoPreview');
    const deletePhotoButton = document.getElementById('deletePhotoButton');
    const profileForm = document.getElementById('profileForm');
    const fotoInput = document.getElementById('foto_profil');
    let isPhotoDeleted = false;

    // Delete photo
    if (deletePhotoButton) {
        deletePhotoButton.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Hapus foto profil?')) {
                photoPreview.innerHTML = '<i class="fas fa-user"></i>';
                photoPreview.classList.remove('has-image');
                deletePhotoButton.style.display = 'none';
                isPhotoDeleted = true;
                // Reset file input
                fotoInput.value = '';
                // Add hidden input untuk tandai foto dihapus
                let deleteInput = document.getElementById('deletePhotoInput');
                if (!deleteInput) {
                    deleteInput = document.createElement('input');
                    deleteInput.type = 'hidden';
                    deleteInput.id = 'deletePhotoInput';
                    deleteInput.name = 'delete_photo';
                    deleteInput.value = '1';
                    profileForm.appendChild(deleteInput);
                }
            }
        });
    }

    // Handle file input change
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
                    photoPreview.innerHTML = '<img src="' + event.target.result + '" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">';
                    photoPreview.classList.add('has-image');
                    if (deletePhotoButton) {
                        deletePhotoButton.style.display = 'inline-block';
                    }
                    isPhotoDeleted = false;
                    // Remove delete input jika ada
                    let deleteInput = document.getElementById('deletePhotoInput');
                    if (deleteInput) {
                        deleteInput.remove();
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Trigger file input when clicking photo
    if (photoPreview) {
        photoPreview.addEventListener('click', function() {
            fotoInput.click();
        });
    }
</script>

</body>
</html>
