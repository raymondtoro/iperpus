@extends('layout.petugass')

@section('title', 'Kelola Buku')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin-buku-index.css') }}">
<style>
    /* --- Tabel LEBIH KE ATAS --- */
    
    /* Button - tanpa margin */
    .header-actions {
        margin-bottom: 0;
    }
    
    /* Search box - tanpa margin */
    #searchInput {
        margin-bottom: 0;
    }
    
    /* Table container - tanpa margin atas */
    .table-container {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #fff;
        margin-top: 0;
    }

    /* Atur lebar tabel */
    table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    /* Ukuran gambar cover buku */
    .cover-thumb, 
    .cover-thumb-placeholder {
        width: 60px !important;
        height: 90px !important;
        min-width: 60px !important;
        object-fit: cover;
        margin-right: 10px;
        border-radius: 4px;
    }

    /* Rapikan cell padding dan font */
    table th, table td {
        padding: 12px 15px;
        white-space: nowrap;
        vertical-align: middle;
    }

    /* Penjajaran kolom aksi */
    .actions {
        display: flex;
        gap: 5px;
        justify-content: center;
    }

    /* Container untuk search dan buttons sejajar */
    .search-actions-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .search-actions-row .search-box {
        width: 280px;
        flex-shrink: 0;
        margin-bottom: 0;
    }

    .search-actions-row .header-actions {
        display: flex;
        gap: 10px;
        margin-bottom: 0;
        flex-shrink: 0;
    }
</style>
@endsection

@section('content')
<h1 style="color: #a78bfa;">Kelola Buku</h1>
<p class="sub">Manajemen data buku perpustakaan</p>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<!-- Search dan Button dalam 1 baris -->
<div class="search-actions-row">
    <input type="text" class="search-box" id="searchInput" placeholder="Cari buku...">
    
    <div class="header-actions">
        <a href="{{ route('petugas.buku.export-pdf') }}" class="btn-tambah" style="background: #31c36b;">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>
        <a href="{{ route('buku.create') }}" class="btn-tambah">
            <i class="fas fa-plus"></i> Tambah Buku
        </a>
    </div>
</div>

<!-- Tabel langsung di bawah (tanpa jarak) -->
@if($bukus->count() > 0)
    <div class="table-container">
        <table id="booksTable">
            <thead>
                <tr>
                    <th>Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun Terbit</th>
                    <th>Jumlah Halaman</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bukus as $buku)
                    <tr>
                        <td class="book-cell">
                            @if($buku->cover)
                                <img src="{{ asset('assets/' . $buku->cover) }}" alt="Cover" class="cover-thumb">
                            @else
                                <div class="cover-thumb-placeholder">
                                    <i class="fas fa-book"></i>
                                </div>
                            @endif
                            <div class="book-info">
                                <strong>{{ $buku->judul }}</strong>
                                @if($buku->is_populer)
                                    <span class="popular-badge" title="Buku Populer"><i class="fas fa-star"></i> Populer</span>
                                @endif
                                @if($buku->kategori)
                                    <span class="category-badge">{{ $buku->kategori->nama_kategori }}</span>
                                @endif
                            </div>
                        </td>
                        <td>{{ $buku->penulis }}</td>
                        <td>{{ $buku->penerbit }}</td>
                        <td>{{ $buku->tahun_terbit ?? '—' }}</td>
                        <td>{{ $buku->halaman ?? '—' }}</td>
                        <td>
                            <strong>{{ $buku->stok ?? 0 }}</strong>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('buku.edit', $buku->id) }}" class="btn-edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="btn-delete" onclick="openDeleteModal('{{ route('buku.destroy', $buku->id) }}', '{{ $buku->judul }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="empty-state">
        <i class="fas fa-inbox"></i>
        <h3>Tidak ada data buku</h3>
        <p>Mulai dengan menambahkan buku pertama Anda</p>
    </div>
@endif

<!-- Delete Modal -->
<div class="modal" id="deleteModal">
    <div class="modal-content">
        <div class="modal-icon">
            <i class="fas fa-exclamation"></i>
        </div>
        <h2>Hapus</h2>
        <p>Apakah anda ingin menghapus buku ini?</p>
        <div class="modal-actions">
            <button class="modal-btn modal-btn-cancel" onclick="closeDeleteModal()">Batal</button>
            <button class="modal-btn modal-btn-delete" id="confirmDeleteBtn">Hapus</button>
        </div>
    </div>
</div>

<script>
    let deleteUrl = '';

    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#booksTable tbody tr');

        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

    function openDeleteModal(url, bukuTitle) {
        deleteUrl = url;
        document.getElementById('deleteModal').classList.add('active');
        const modalP = document.querySelector('.modal p');
        modalP.textContent = 'Apakah anda ingin menghapus buku "' + bukuTitle + '" ini?';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('active');
        deleteUrl = '';
    }

    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (deleteUrl) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = deleteUrl;
            form.innerHTML = '<input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="DELETE">';
            document.body.appendChild(form);
            form.submit();
        }
    });

    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDeleteModal();
        }
    });
</script>
@endsection