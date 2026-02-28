@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
<style>
    .header-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        gap: 20px;
        flex-wrap: wrap;
    }

    .header-section h1 {
        font-size: 32px;
        font-weight: 700;
        color: #2c3e50;
        margin: 0;
    }

    .header-section p {
        font-size: 14px;
        color: #7f8c8d;
        margin: 0;
    }

    .search-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        justify-content: space-between;
    }

    .search-input {
        padding: 11px 15px 11px 38px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        width: 100%;
        max-width: 350px;
        background: white;
        position: relative;
        transition: all 0.2s;
        flex: 1;
        min-width: 250px;
    }

    .search-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .btn-tambah {
        /* Warna ungu seperti sidebar */
        background: linear-gradient(135deg, #a78bfa 0%, #d8b4fe 100%);
        color: white;
        padding: 11px 24px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        box-shadow: 0 2px 8px rgba(167, 139, 250, 0.25);
        font-family: 'Poppins', sans-serif;
        white-space: nowrap;
    }

    .btn-tambah:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(167, 139, 250, 0.35);
    }

    .alert {
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border-left: 4px solid #28a745;
    }

    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border-left: 4px solid #dc3545;
    }

    .kategori-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .kategori-table thead {
        background: linear-gradient(180deg, #667eea, #5568d3);
        color: white;
    }

    .kategori-table th {
        padding: 14px 16px;
        text-align: left;
        font-size: 13px;
        font-weight: 600;
        color: white;
        letter-spacing: 0.5px;
        border-bottom: none;
    }

    .kategori-table td {
        padding: 15px 16px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 14px;
        color: #2c3e50;
    }

    .kategori-table tbody tr:hover {
        background: #f8f9fa;
    }

    .kategori-table tbody tr {
        border-bottom: 1px solid #e9ecef;
        transition: background 0.2s;
    }

    .kategori-table tbody tr:last-child td {
        border-bottom: none;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        /* Selalu warna hijau aktif */
        background: #d4edda;
        color: #155724;
    }

    .btn-edit, .btn-delete {
        padding: 8px 14px;
        margin-right: 6px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-block;
        font-family: 'Poppins', sans-serif;
    }

    .btn-edit {
        background: #e3f2fd;
        color: #1976d2;
    }

    .btn-edit:hover {
        background: #bbdefb;
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(25, 118, 210, 0.2);
    }

    .btn-delete {
        background: #ffebee;
        color: #c62828;
    }

    .btn-delete:hover {
        background: #ffcdd2;
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(198, 40, 40, 0.2);
    }

    .empty-state {
        text-align: center;
        padding: 60px 40px;
        background: white;
        border-radius: 8px;
        border: 2px dashed #ddd;
    }

    .empty-state i {
        font-size: 64px;
        color: #ccc;
        margin-bottom: 15px;
        display: block;
    }

    .empty-state p {
        color: #7f8c8d;
        font-size: 16px;
        margin: 0;
    }

    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.4);
    }

    .modal.active {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-content {
        background: white;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        max-width: 400px;
        width: 90%;
    }

    .modal-header h3 {
        margin: 0 0 8px 0;
        font-size: 20px;
        color: #2c3e50;
    }

    .modal-header p {
        margin: 0;
        color: #7f8c8d;
        font-size: 13px;
    }

    .modal-actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .modal-btn {
        flex: 1;
        padding: 10px 16px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
    }

    .modal-btn-cancel {
        background: #e2e8f0;
        color: #7f8c8d;
    }

    .modal-btn-cancel:hover {
        background: #cbd5e0;
    }

    .modal-btn-confirm {
        background: linear-gradient(135deg, #f5576c 0%, #ef2d3f 100%);
        color: white;
    }

    .modal-btn-confirm:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(245, 87, 108, 0.3);
    }
</style>

<div class="header-section">
    <div>
        <h1>Kategori</h1>
        <p>Kelola semua kategori buku perpustakaan</p>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
@endif

<div class="search-wrapper">
    <input type="text" id="searchKategori" class="search-input" placeholder="Cari kategori...">
    <a href="{{ route('kategori.create') }}" class="btn-tambah">
        <i class="fas fa-plus"></i> Tambah Kategori
    </a>
</div>

@if($kategori->count() > 0)
<table class="kategori-table">
    <thead>
        <tr>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kategori as $k)
            <tr class="kategori-row" data-kategori="{{ strtolower($k->nama_kategori) }}">
                <td><strong>{{ $k->nama_kategori }}</strong></td>
                <td>{{ Str::limit($k->deskripsi, 50) }}</td>
                <td>
                    <span class="status-badge">Aktif</span>
                </td>
                <td>
                    <a href="{{ route('kategori.edit', $k->id) }}" class="btn-edit">Edit</a>
                    <button class="btn-delete" onclick="deleteKategori('{{ route('kategori.destroy', $k->id) }}')">Hapus</button>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@else
    <div class="empty-state">
        <i class="fas fa-inbox"></i>
        <p>Belum ada kategori</p>
    </div>
@endif

<div id="deleteModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Hapus Kategori?</h3>
            <p>Data ini akan dihapus secara permanen</p>
        </div>
        <div class="modal-actions">
            <button class="modal-btn modal-btn-cancel" onclick="closeDeleteModal()">Batal</button>
            <form id="deleteForm" method="POST" style="flex: 1;">
                @csrf
                @method('DELETE')
                <button type="submit" class="modal-btn modal-btn-confirm" style="width: 100%;">Hapus</button>
            </form>
        </div>
    </div>
</div>

<script>
    function deleteKategori(url) {
        document.getElementById('deleteModal').classList.add('active');
        document.getElementById('deleteForm').action = url;
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('active');
    }

    document.getElementById('searchKategori').addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.kategori-row').forEach(row => {
            row.style.display = row.dataset.kategori.includes(query) ? '' : 'none';
        });
    });

    window.onclick = function(event) {
        const modal = document.getElementById('deleteModal');
        if (event.target == modal) {
            closeDeleteModal();
        }
    }
</script>
@endsection