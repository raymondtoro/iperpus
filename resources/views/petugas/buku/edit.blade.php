@extends('layout.petugass')

@section('title', 'Edit Buku')

@section('css')
<style>
    .user-icon { display: none !important; }
    .page-header { margin-bottom: 20px; }
    .page-header h1 { font-size: 24px; color: #333; margin-bottom: 5px; }
    .breadcrumb { margin-bottom: 20px; font-size: 14px; }
    .breadcrumb a { color: #667eea; text-decoration: none; }
    .breadcrumb span { margin: 0 8px; color: #999; }
    .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
    .alert-error { background: #fee2e2; border: 1px solid #fecaca; color: #dc2626; }
    .alert-success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; }
    
    .form-container { display: flex; flex-wrap: wrap; gap: 30px; }
    
    /* Cover Section */
    .cover-section { flex: 0 0 220px; display: flex; flex-direction: column; align-items: center; }
    .cover-preview { width: 180px; height: 260px; border: 2px dashed #d1d5db; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #f9fafb; overflow: hidden; margin-bottom: 12px; }
    .cover-preview img { width: 100%; height: 100%; object-fit: cover; }
    .cover-preview-empty { font-size: 48px; color: #d1d5db; }
    .cover-actions { display: flex; flex-direction: column; gap: 8px; width: 100%; }
    .btn-cover { padding: 10px 14px; border: none; border-radius: 5px; cursor: pointer; font-weight: 500; font-size: 12px; display: flex; align-items: center; justify-content: center; gap: 6px; width: 100%; }
    .btn-upload { background: linear-gradient(135deg, #a78bfa, #d8b4fe); color: white; }
    .btn-delete-cover { background: #dc2626; color: white; }
    
    .form-section { flex: 1; min-width: 300px; }
    .deskripsi-container { width: 100%; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; font-weight: 500; color: #333; font-size: 13px; margin-bottom: 6px; }
    .required { color: #dc2626; }
    .form-row { display: flex; gap: 15px; }
    .form-row .form-group { flex: 1; }
    .form-input { width: 100%; padding: 8px 10px; border: 1px solid #e0e0e0; border-radius: 5px; font-size: 13px; box-sizing: border-box; }
    .form-input:focus { outline: none; border-color: #667eea; }
    .form-group textarea { width: 100%; padding: 8px 10px; border: 1px solid #e0e0e0; border-radius: 5px; font-size: 13px; min-height: 80px; resize: vertical; box-sizing: border-box; }
    
    /* Stok Control - PLUS MINUS */
    .stok-control { display: flex; align-items: center; gap: 8px; }
    .stok-btn { width: 32px; height: 32px; border: 1px solid #e0e0e0; border-radius: 5px; background: white; cursor: pointer; font-size: 16px; font-weight: bold; color: #333; display: flex; align-items: center; justify-content: center; }
    .stok-btn:hover { background: #f3f4f6; border-color: #667eea; }
    .stok-control input { width: 70px; text-align: center; padding: 8px; border: 1px solid #e0e0e0; border-radius: 5px; font-size: 13px; }
    
    .form-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
    .btn { padding: 8px 18px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; display: flex; align-items: center; gap: 6px; text-decoration: none; }
    .btn-cancel { background: #6b7280; color: white; }
    .btn-submit { background: linear-gradient(135deg, #a78bfa, #d8b4fe); color: white; }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>Edit Buku</h1>
    <p class="sub">Edit data buku</p>
</div>

<div class="breadcrumb">
    <a href="{{ route('petugas.buku') }}">Buku</a> <span>/</span> Edit Buku
</div>

@if($errors->any())
    <div class="alert alert-error">
        <ul style="margin: 0; padding-left: 18px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('petugas.buku.update', $buku->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-container">
        <!-- Cover Section -->
        <div class="cover-section">
            <div class="cover-preview" id="coverPreview">
                @if($buku->cover)
                    <img src="{{ asset('assets/' . $buku->cover) }}" alt="Cover Buku">
                @else
                    <i class="fas fa-image cover-preview-empty"></i>
                @endif
            </div>
            <div class="cover-actions">
                <button type="button" class="btn-cover btn-upload" onclick="document.getElementById('cover').click()">
                    <i class="fas fa-edit"></i> Ubah Cover
                </button>
                @if($buku->cover)
                <button type="button" class="btn-cover btn-delete-cover" onclick="deleteCover()">
                    <i class="fas fa-trash"></i> Hapus Cover
                </button>
                @endif
            </div>
            <input type="file" id="cover" name="cover" accept="image/*" style="position: absolute; left: -9999px; opacity: 0;">
        </div>

        <!-- Form Section -->
        <div class="form-section">
            <div class="form-group">
                <label for="judul">Judul Buku <span class="required">*</span></label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}" required class="form-input">
            </div>

            <div class="form-group">
                <label for="penulis">Penulis <span class="required">*</span></label>
                <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $buku->penulis) }}" required class="form-input">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="kategori_id">Kategori <span class="required">*</span></label>
                    <select id="kategori_id" name="kategori_id" required class="form-input">
                        <option value="">-- Pilih --</option>
                        @foreach($kategoris ?? [] as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $buku->kategori_id) == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="penerbit">Penerbit <span class="required">*</span></label>
                    <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" required class="form-input">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="genre">Genre</label>
                    <input type="text" id="genre" name="genre" value="{{ old('genre', $buku->genre) }}" class="form-input">
                </div>
                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit <span class="required">*</span></label>
                    <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" min="1900" max="{{ date('Y') }}" required class="form-input">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="halaman">Halaman <span class="required">*</span></label>
                    <input type="number" id="halaman" name="halaman" value="{{ old('halaman', $buku->halaman) }}" min="1" required class="form-input">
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
                    <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $buku->isbn) }}" class="form-input">
                </div>
                <div class="form-group">
                    <label for="kode_buku">Kode Buku</label>
                    <input type="text" id="kode_buku" name="kode_buku" value="{{ old('kode_buku', $buku->kode_buku) }}" class="form-input">
                </div>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_populer" value="1" {{ old('is_populer', $buku->is_populer) ? 'checked' : '' }}>
                    <span style="margin-left: 6px; font-weight: 500; font-size: 13px;">Terpopuler</span>
                </label>
            </div>
        </div>

        <div class="deskripsi-container">
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
            </div>
            <div class="form-actions">
                <a href="{{ route('petugas.buku') }}" class="btn btn-cancel"><i class="fas fa-times"></i> Batal</a>
                <button type="submit" class="btn btn-submit"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </div>
    </div>
</form>
@endsection

@section('js')
<script>
document.getElementById('cover').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('coverPreview').innerHTML = '<img src="' + event.target.result + '" alt="Cover Preview">';
        };
        reader.readAsDataURL(file);
    }
});

function deleteCover() {
    document.getElementById('cover').value = '';
    document.getElementById('coverPreview').innerHTML = '<i class="fas fa-image cover-preview-empty"></i>';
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