@extends('layouts.admin')

@section('title', 'Kelola Akun')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin-manajemen-akun.css') }}">
@endsection

@section('content')
        <h1 style="font-size: 26px;"> Kelola Akun</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <!-- TABS -->
        <div class="tabs-container">
            <div class="tabs">
                <button class="tab-button {{ $tabAktif === 'petugas' ? 'active' : '' }}" onclick="switchTab('petugas')">
                    <i class="fas fa-user-tie"></i> Kelola akun petugas
                </button>
                <button class="tab-button {{ $tabAktif === 'user' ? 'active' : '' }}" onclick="switchTab('user')">
                    <i class="fas fa-users"></i> Kelola akun user
                </button>
            </div>

            @if($tabAktif === 'petugas')
                <a href="{{ route('admin.petugas.create') }}" class="btn-tambah-akun">
                    <i class="fas fa-plus"></i> Tambah akun Petugas
                </a>
            @endif
        </div>

        <!-- TABLE -->
        @if($accounts->count() > 0)
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Terdaftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($accounts as $user)
                            <tr>
                                <td>
                                    <div class="user-name">
                                        <strong>{{ $user->nama_lengkap ?? $user->username }}</strong>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge badge-role">
                                        @if($user->role === 'peminjam')
                                            User
                                        @else
                                            {{ ucfirst($user->role) }}
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-status">Active</span>
                                </td>
                                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="actions">
                                        @if($user->role === 'petugas')
                                            <button class="btn-icon btn-edit" title="Edit" onclick="editAkun({{ $user->id }}, '{{ $user->username }}')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        @endif
                                        <button class="btn-icon btn-delete" title="Hapus" onclick="openDeleteModal({{ $user->id }}, '{{ $user->role }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div style="margin-top: 20px; text-align: center;">
                {{ $accounts->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>Tidak ada data akun</h3>
                <p>Belum ada {{ $tabAktif === 'petugas' ? 'petugas' : 'user' }} yang terdaftar</p>
            </div>
        @endif
<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal" style="display: none;">
    <div class="modal-overlay" onclick="closeDeleteModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="deleteModalTitle">Hapus Akun?</h2>
        </div>
        <div class="modal-body">
            <div class="modal-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <p>Anda akan menghapus akun ini beserta semua data pribadinya.<br>Tindakan ini tidak bisa dikembalikan</p>
        </div>
        <div class="modal-footer">
            <button class="btn-modal btn-cancel" onclick="closeDeleteModal()">Batal</button>
            <button class="btn-modal btn-delete-confirm" onclick="confirmDelete()">Ya, Hapus</button>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="{{ asset('js/admin.js') }}"></script>
<script>
let deleteUserId = null;
let deleteUserRole = null;

function switchTab(tab) {
    window.location.href = "{{ route('admin.manajemen.akun') }}?tab=" + tab;
}

function editAkun(userId, username) {
    window.location.href = '/admin/petugas/' + userId + '/edit';
}

function openDeleteModal(userId, userRole) {
    deleteUserId = userId;
    deleteUserRole = userRole;
    
    const modalTitle = document.getElementById('deleteModalTitle');
    if (userRole === 'petugas') {
        modalTitle.textContent = 'Hapus Akun Petugas?';
    } else if (userRole === 'peminjam') {
        modalTitle.textContent = 'Hapus Akun User?';
    }
    
    document.getElementById('deleteModal').style.display = 'flex';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
    deleteUserId = null;
    deleteUserRole = null;
}

function confirmDelete() {
    if (deleteUserId) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/akun/' + deleteUserId + '/delete';
        form.innerHTML = '<input type="hidden" name="_token" value="{{ csrf_token() }}">';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection
