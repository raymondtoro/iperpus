@extends('layouts.admin')

@section('title', 'Edit Buku')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin-buku-create.css') }}">
@endsection

@section('content')
        <div class="breadcrumb">
            <a href="{{ route('buku.index') }}">Buku</a> / Edit Buku
        </div>

        <h1>Edit Buku</h1>

        @if($errors->any())
            <div class="alert alert-error">
                <ul class="error-list">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('buku.update', $buku->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-container">
                <!-- Cover Section -->
                <div class="cover-section">
                    <div class="cover-preview" id="coverPreview">
                        @if($buku->cover)
                            <img src="{{ asset('assets/' . $buku->cover) }}" alt="Cover">
                        @else
                            <i class="fas fa-image cover-preview-empty"></i>
                        @endif
                    </div>
                    <div class="cover-actions">
                        <button type="button" class="btn-cover btn-upload" onclick="document.getElementById('cover').click()">
                            <i class="fas fa-upload"></i> Unggah Gambar
                        </button>
                        <button type="button" class="btn-cover btn-delete-cover" id="deleteCoverBtn" onclick="deleteCover()" style="{{ $buku->cover ? 'display:block;' : 'display:none;' }}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <input type="file" id="cover" name="cover" accept="image/*">
                </div>

                <!-- Form Section -->
                <div class="form-section">
                    <div class="form-group">
                        <label for="judul">Judul Buku <span class="required">*</span></label>
                        <input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}" required placeholder="Masukkan judul buku">
                    </div>

                    <div class="form-group">
                        <label for="penulis">Penulis <span class="required">*</span></label>
                        <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $buku->penulis) }}" required placeholder="Nama penulis">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="kategori_id">Kategori <span class="required">*</span></label>
                            <select id="kategori_id" name="kategori_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ old('kategori_id', $buku->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="penerbit">Penerbit <span class="required">*</span></label>
                            <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" required placeholder="Nama penerbit">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="genre">Genre</label>
                            <input type="text" id="genre" name="genre" value="{{ old('genre', $buku->genre) }}" placeholder="Contoh: Mystery, Romance, Sci-Fi">
                        </div>

                        <div class="form-group">
                            <label for="tahun_terbit">Tahun Terbit <span class="required">*</span></label>
                            <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" min="1900" max="{{ now()->year }}" required placeholder="YYYY">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="halaman">Jumlah Halaman <span class="required">*</span></label>
                            <input type="number" id="halaman" name="halaman" value="{{ old('halaman', $buku->halaman) }}" min="1" required placeholder="0">
                        </div>

                        <div class="form-group">
                            <label for="stok">Stok <span class="required">*</span></label>
                            <div class="stok-control">
                                <button type="button" class="stok-btn" onclick="decreaseStok()">−</button>
                                <input type="number" id="stok" name="stok" value="{{ old('stok', $buku->stok) }}" min="0" required>
                                <button type="button" class="stok-btn" onclick="increaseStok()">+</button>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="isbn">ISBN</label>
                            <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $buku->isbn) }}" placeholder="ISBN">
                        </div>

                        <div class="form-group">
                            <label for="kode_buku">Kode Buku</label>
                            <input type="text" id="kode_buku" name="kode_buku" value="{{ old('kode_buku', $buku->kode_buku) }}" placeholder="Contoh: BK-CIL04">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="is_populer" value="1" {{ old('is_populer', $buku->is_populer) ? 'checked' : '' }}>
                            <span style="margin-left: 8px; font-weight: 500;">Tandai sebagai Terpopuler</span>
                        </label>
                    </div>

                </div>

                <!-- Deskripsi - Full Width -->
                <div class="deskripsi-container">
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" placeholder="Tuliskan deskripsi atau sinopsis buku...">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('buku.index') }}" class="btn btn-cancel">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-save"></i> Simpan Perubahan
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
@endsection