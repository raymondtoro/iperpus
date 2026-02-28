@extends('layouts.admin')

@section('title', 'Edit Petugas')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin-kategori-form.css') }}">
@endsection

@section('content')
        <h1 style="color: #000;">Edit Petugas</h1>
        <p class="sub">Update data petugas</p>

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
            <form action="{{ route('admin.petugas.update', $petugas->id) }}" method="POST">
                @csrf
                @method('POST')

                <div class="form-group">
                    <label for="nama_lengkap">Nama</label>
                    <input 
                        type="text" 
                        id="nama_lengkap" 
                        name="nama_lengkap" 
                        value="{{ old('nama_lengkap', $petugas->nama_lengkap) }}"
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
                        value="{{ old('email', $petugas->email) }}" 
                        required
                    >
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <input 
                        type="text" 
                        id="role" 
                        value="Petugas" 
                        disabled
                        style="background: #f5f5f5; color: #999; cursor: not-allowed;"
                    >
                </div>

                <div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #e0e0e0;">
                    <h3 style="margin: 0 0 20px 0; color: #333; font-size: 15px; font-weight: 600;">Ubah Password (Opsional)</h3>
                    
                    <div class="form-group">
                        <label for="password">Password Baru</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Kosongkan jika tidak ingin diubah"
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
                            placeholder="Konfirmasi password baru"
                        >
                        @error('password_confirmation')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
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
@endsection
