@extends('layouts,admin')

@section('title', 'Tambah Petugas')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin-kategori-form.css') }}">
@endsection

@section('content')
<h1 style="color: #000;">Tambah Petugas</h1>
        <p class="sub">Buat akun petugas baru</p>

        @if($errors->any())
            <div class="alert alert-error">
                <ul class="error-list">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-container">
            <form action="{{ route('admin.petugas.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nama_lengkap">Nama</label>
                    <input 
                        type="text" 
                        id="nama_lengkap" 
                        name="nama_lengkap" 
                        value="{{ old('nama_lengkap') }}"
                        placeholder="Nama lengkap petugas"
                        required
                    >
                    @error('nama_lengkap')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        placeholder="Email petugas"
                        required
                    >
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <select 
                        id="role" 
                        name="role"
                        required
                    >
                        <option value="">Pilih Role</option>
                        <option value="petugas">Petugas</option>
                        <option value="peminjam">User</option>
                    </select>
                    @error('role')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea 
                        id="alamat" 
                        name="alamat"
                        placeholder="Alamat lengkap"
                    >{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Minimal 6 karakter"
                        required
                    >
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        placeholder="Konfirmasi password"
                        required
                    >
                    @error('password_confirmation')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.manajemen.akun', ['tab' => 'petugas']) }}" class="btn btn-cancel">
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
