<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku - Petugas iPerpus</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin-buku-create.css') }}">
</head>
<body>
<div class="navbar" style="position: fixed; top: 0; right: 0; height: 70px; background: linear-gradient(180deg, #a78bfa, #d8b4fe); padding: 15px 25px; display: flex; align-items: center; gap: 15px; z-index: 100; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
    <a href="{{ route('petugas.profile') }}" style="color: white; font-size: 28px; text-decoration: none; display: flex; align-items: center; transition: all 0.3s;">
        <i class="fas fa-user-circle"></i>
    </a>
</div>
<div class="container" style="margin-top: 70px;">
    <div class="sidebar" id="sidebar">
        <button id="menuToggle" onclick="toggleSidebar()" style="position: absolute; top: 15px; left: 10px; background: rgba(255,255,255,0.2); border: none; color: white; font-size: 18px; padding: 6px 8px; border-radius: 6px; cursor: pointer; z-index: 10;"><i class="fas fa-bars"></i></button>
        <div class="logo"><img src="{{ asset('assets/logolanding.jpg') }}" alt="Logo IPerpus"> <span>IPerpus</span></div>
        <ul class="menu">
            <li><a href="{{ route('petugas.dashboard') }}"><i class="fas fa-home"></i> Dashboard</a></li>
            <li class="active"><a href="{{ route('petugas.buku') }}"><i class="fas fa-book"></i> Buku</a></li>
            <li><a href="{{ route('petugas.pengembalian') }}"><i class="fas fa-undo"></i> Pengembalian</a></li>
            <li><a href="{{ route('petugas.konfirmasi') }}"><i class="fas fa-check-square"></i> Konfirmasi</a></li>
            <li><a href="{{ route('petugas.denda') }}"><i class="fas fa-money-bill-wave"></i> Denda</a></li>
        </ul>
        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </div>

    <div class="main">
        <div class="breadcrumb">
            <a href="{{ route('petugas.buku') }}">Buku</a> / Tambah Buku
        </div>

        <h1>Tambah Buku</h1>

        @if($errors->any())
            <div class="alert alert-error">
                <ul class="error-list">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('buku.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-container">
                <!-- Cover Section -->
                <div class="cover-section">
                    <div class="cover-preview" id="coverPreview">
                        <i class="fas fa-image cover-preview-empty"></i>
                    </div>
                    <div class="cover-actions">
                        <button type="button" class="btn-cover btn-upload" onclick="document.getElementById('cover').click()">
                            <i class="fas fa-upload"></i> Unggah Gambar
                        </button>
                        <button type="button" class="btn-cover btn-delete-cover" id="deleteCoverBtn" onclick="deleteCover()" style="display:none;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <input type="file" id="cover" name="cover" accept="image/*">
                </div>

                <!-- Form Section -->
                <div class="form-section">
                    <div class="form-group">
                        <label for="judul">Judul Buku <span class="required">*</span></label>
                        <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required placeholder="Masukkan judul buku">
                    </div>

                    <div class="form-group">
                        <label for="penulis">Penulis <span class="required">*</span></label>
                        <input type="text" id="penulis" name="penulis" value="{{ old('penulis') }}" required placeholder="Nama penulis">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="kategori_id">Kategori <span class="required">*</span></label>
                            <select id="kategori_id" name="kategori_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris ?? [] as $kategori)
                                    <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="penerbit">Penerbit <span class="required">*</span></label>
                            <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit') }}" required placeholder="Nama penerbit">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="genre">Genre</label>
                            <input type="text" id="genre" name="genre" value="{{ old('genre') }}" placeholder="Contoh: Mystery, Romance, Sci-Fi">
                        </div>

                        <div class="form-group">
                            <label for="tahun_terbit">Tahun Terbit <span class="required">*</span></label>
                            <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit') }}" min="1900" max="{{ now()->year }}" required placeholder="YYYY">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="halaman">Jumlah Halaman <span class="required">*</span></label>
                            <input type="number" id="halaman" name="halaman" value="{{ old('halaman') }}" min="1" required placeholder="0">
                        </div>

                        <div class="form-group">
                            <label for="stok">Stok <span class="required">*</span></label>
                            <div class="stok-control">
                                <button type="button" class="stok-btn" onclick="decreaseStok()">−</button>
                                <input type="number" id="stok" name="stok" value="{{ old('stok', 1) }}" min="0" required>
                                <button type="button" class="stok-btn" onclick="increaseStok()">+</button>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="isbn">ISBN</label>
                            <input type="text" id="isbn" name="isbn" value="{{ old('isbn') }}" placeholder="ISBN">
                        </div>

                        <div class="form-group">
                            <label for="kode_buku">Kode Buku</label>
                            <input type="text" id="kode_buku" name="kode_buku" value="{{ old('kode_buku') }}" placeholder="Contoh: BK-CIL04">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="is_populer" value="1" {{ old('is_populer') ? 'checked' : '' }}>
                            <span style="margin-left: 8px; font-weight: 500;">Tandai sebagai Terpopuler</span>
                        </label>
                    </div>

                </div>

                <!-- Deskripsi - Full Width -->
                <div class="deskripsi-container">
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" placeholder="Tuliskan deskripsi atau sinopsis buku...">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('petugas.buku') }}" class="btn btn-cancel">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-save"></i> Tambah
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('cover').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const preview = document.getElementById('coverPreview');
            preview.innerHTML = '<img src="' + event.target.result + '" alt="Cover Preview">';
            document.getElementById('deleteCoverBtn').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

function deleteCover() {
    document.getElementById('cover').value = '';
    const preview = document.getElementById('coverPreview');
    preview.innerHTML = '<i class="fas fa-image cover-preview-empty"></i>';
    document.getElementById('deleteCoverBtn').style.display = 'none';
}

function increaseStok() {
    const input = document.getElementById('stok');
    input.value = parseInt(input.value) + 1;
}

function decreaseStok() {
    const input = document.getElementById('stok');
    if (parseInt(input.value) > 0) {
        input.value = parseInt(input.value) - 1;
    }
}
</script>

<script src="{{ asset('js/admin.js') }}"></script>
<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        sidebar.classList.toggle('hide');
        if (sidebar.classList.contains('hide')) {
            sessionStorage.setItem('sidebarState', 'hidden');
        } else {
            sessionStorage.setItem('sidebarState', 'visible');
        }
    }
}
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        const sidebarState = sessionStorage.getItem('sidebarState');
        if (sidebarState === 'hidden') {
            sidebar.classList.add('hide');
        }
    }
});
</script>
</body>
</html>
