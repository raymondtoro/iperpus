@extends('layout.petugass')

@section('title', 'Ulasan')

@section('css')
<style>
    .page-header {
        margin-bottom: 20px;
    }
    
    .page-header h1 {
        font-size: 24px;
        color: #a78bfa;
        margin-bottom: 5px;
    }
    
    .alert-success {
        background: #d4edda;
        color: #155724;
        padding: 12px 16px;
        border-radius: 6px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .alert-error {
        background: #f8d7da;
        color: #721c24;
        padding: 12px 16px;
        border-radius: 6px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .filter-container {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }
    
    .filter-btn {
        padding: 8px 16px;
        border: 1px solid #667eea;
        background: white;
        color: #667eea;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
        font-size: 13px;
        transition: all 0.3s;
    }
    
    .filter-btn:hover {
        background: #667eea;
        color: white;
    }
    
    .filter-btn.active {
        background: #667eea;
        color: white;
    }
    
    .table-container {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .book-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .book-table thead {
        background: linear-gradient(180deg, #667eea, #5568d3);
        color: white;
    }

    .book-table th {
        padding: 14px 12px;
        text-align: left;
        font-weight: 600;
        color: white;
        font-size: 13px;
        letter-spacing: 0.5px;
        border-bottom: none;
        border-bottom: 1px solid #ddd;
    }
    
    .book-table td {
        padding: 12px;
        border-bottom: 1px solid #eee;
        font-size: 13px;
    }
    
    .book-table tr:hover {
        background: #f9f9f9;
    }
    
    .rating {
        color: #ffc107;
    }
    
    .komentar {
        max-width: 250px;
        color: #666;
        font-size: 13px;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }
    
    .btn-action {
        padding: 6px 12px;
        background: #fee2e2;
        color: #dc2626;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-action:hover {
        background: #dc2626;
        color: white;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }
    
    .empty-state i {
        font-size: 48px;
        margin-bottom: 15px;
        display: block;
        color: #ddd;
    }
    
    .badge-kategori {
        padding: 4px 10px;
        background: #f3e8ff;
        color: #7c3aed;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>Ulasan Pembaca</h1>
    <p class="sub">Kelola ulasan dari pembaca</p>
</div>

@if (session('success'))
    <div class="alert-success">
        <i class='fas fa-check-circle'></i> {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert-error">
        <i class='fas fa-exclamation-circle'></i> {{ session('error') }}
    </div>
@endif

<!-- Filter Buttons -->
<div class="filter-container">
    <a href="{{ route('petugas.ulasan') }}" class="filter-btn {{ $kategoriFilter === '' ? 'active' : '' }}">
        <i class='fas fa-list'></i> Semua
    </a>
    @foreach($kategoris as $kat)
        <a href="{{ route('petugas.ulasan', ['kategori' => $kat->id]) }}" class="filter-btn {{ $kategoriFilter == $kat->id ? 'active' : '' }}">
            {{ $kat->nama_kategori }}
        </a>
    @endforeach
</div>

@if($ulasanList->count() > 0)
    <div class="table-container">
        <table class='book-table'>
            <thead>
                <tr>
                    <th>Buku</th>
                    <th>Kategori</th>
                    <th>Pemberi Ulasan</th>
                    <th style="text-align: center;">Rating</th>
                    <th>Komentar</th>
                    <th style="text-align: center;">Tanggal</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ulasanList as $u)
                    <tr>
                        <td><strong>{{ $u->buku->judul ?? 'N/A' }}</strong></td>
                        <td>
                            <span class="badge-kategori">{{ $u->buku->kategori->nama_kategori ?? '-' }}</span>
                        </td>
                        <td>{{ $u->nama_pemberi }}</td>
                        <td style="text-align: center;">
                            <span class="rating">
                                @for($i = 0; $i < $u->rating; $i++)
                                    <i class='fas fa-star'></i>
                                @endfor
                                @for($i = $u->rating; $i < 5; $i++)
                                    <i class='far fa-star'></i>
                                @endfor
                            </span>
                        </td>
                        <td>
                            <p class="komentar">{{ $u->komentar }}</p>
                        </td>
                        <td style="text-align: center; color: #999; font-size: 12px;">{{ $u->tanggal ? \Carbon\Carbon::parse($u->tanggal)->format('d/m/Y H:i') : '-' }}</td>
                        <td style="text-align: center;">
                            <button class='btn-action' onclick='openDeleteModal({{ $u->id }})'>
                                <i class='fas fa-trash'></i> Hapus
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="empty-state">
        <i class='fas fa-inbox'></i>
        <p>Belum ada ulasan</p>
    </div>
@endif

<!-- Delete Modal -->
<div id='deleteModal' style='display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;'>
    <div style='background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2); max-width: 400px; width: 90%;'>
        <h3 style='margin: 0 0 10px 0;'><i class="fas fa-exclamation-triangle" style="color: #f5576c;"></i> Hapus Ulasan</h3>
        <p style='color: #666; margin: 0 0 20px 0;'>Apakah Anda yakin ingin menghapus ulasan ini?</p>
        <div style='display: flex; gap: 10px; margin-top: 20px;'>
            <button type='button' onclick='closeDeleteModal()' style='flex: 1; padding: 10px 16px; background: #e2e8f0; color: #7f8c8d; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;'>Batal</button>
            <form id='deleteForm' method='POST' style='flex: 1;'>
                @csrf
                @method('DELETE')
                <button type='submit' style='width: 100%; padding: 10px 16px; background: #f5576c; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;'>Hapus</button>
            </form>
        </div>
    </div>
</div>

<script>
    function openDeleteModal(id) {
        document.getElementById('deleteModal').style.display = 'flex';
        document.getElementById('deleteForm').action = `/petugas/ulasan/${id}`;
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }

    // Close modal when clicking outside
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
</script>

@endsection