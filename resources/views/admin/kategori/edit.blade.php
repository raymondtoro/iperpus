@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin-kategori-form.css') }}">
@endsection

@section('content')
        <h1> Edit Kategori</h1>
        <p class="sub">Ubah data kategori buku</p>

        <div class="form-container">
            <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input 
                        type="text" 
                        id="nama_kategori" 
                        name="nama_kategori" 
                        placeholder="Contoh: Fiksi, Non-Fiksi, Biografi"
                        value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                        required
                    >
                    @error('nama_kategori')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea 
                        id="deskripsi" 
                        name="deskripsi" 
                        placeholder="Masukkan deskripsi kategori (opsional)">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="aktif" {{ old('status', $kategori->status ? 'aktif' : 'tidak_aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="tidak_aktif" {{ old('status', $kategori->status ? 'aktif' : 'tidak_aktif') == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('status')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('kategori.index') }}" class="btn btn-cancel">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-submit">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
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
@endsection
