@extends('layouts.admin')
@section('title', 'Ulasan')

@section('content')
<h1>Ulasan Pembaca</h1>

@if (session('success'))
    <div style='background: #d4edda; color: #155724; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px;'>
        <i class='fas fa-check-circle'></i> {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div style='background: #f8d7da; color: #721c24; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px;'>
        <i class='fas fa-exclamation-circle'></i> {{ session('error') }}
    </div>
@endif

<!-- Filter Buttons -->
<div style='display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px;'>
    <a href="{{ route('admin.ulasan') }}" class='filter-btn' style='padding: 8px 16px; border: 1px solid #667eea; background: {{ $kategoriFilter === "" ? "#667eea" : "white" }}; color: {{ $kategoriFilter === "" ? "white" : "#667eea" }}; border-radius: 6px; cursor: pointer; font-weight: 600; text-decoration: none; font-size: 13px; transition: all 0.3s;'>
        <i class='fas fa-list'></i> Semua
    </a>
    @foreach($kategoris as $kat)
        <a href="{{ route('admin.ulasan', ['kategori' => $kat->id]) }}" class='filter-btn' style='padding: 8px 16px; border: 1px solid #667eea; background: {{ $kategoriFilter == $kat->id ? "#667eea" : "white" }}; color: {{ $kategoriFilter == $kat->id ? "white" : "#667eea" }}; border-radius: 6px; cursor: pointer; font-weight: 600; text-decoration: none; font-size: 13px; transition: all 0.3s;'>
            {{ $kat->nama_kategori }}
        </a>
    @endforeach
</div>

@if($ulasanList->count() > 0)
    <table class='book-table' style='width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08);'>
        <thead>
            <tr style='background: linear-gradient(180deg, #667eea, #5568d3);'>
                <th style='padding: 14px 16px; text-align: left; border-bottom: none; color: white; font-size: 13px; font-weight: 600; letter-spacing: 0.5px;'>Buku</th>
                <th style='padding: 14px 16px; text-align: left; border-bottom: none; color: white; font-size: 13px; font-weight: 600;'>Kategori</th>
                <th style='padding: 14px 16px; text-align: left; border-bottom: none; color: white; font-size: 13px; font-weight: 600;'>Pemberi Ulasan</th>
                <th style='padding: 14px 16px; text-align: center; border-bottom: none; color: white; font-size: 13px; font-weight: 600;'>Rating</th>
                <th style='padding: 14px 16px; text-align: left; border-bottom: none; color: white; font-size: 13px; font-weight: 600;'>Komentar</th>
                <th style='padding: 14px 16px; text-align: center; border-bottom: none; color: white; font-size: 13px; font-weight: 600;'>Tanggal</th>
                <th style='padding: 14px 16px; text-align: center; border-bottom: none; color: white; font-size: 13px; font-weight: 600;'>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ulasanList as $u)
                <tr style='border-bottom: 1px solid #ddd;'>
                    <td style='padding: 12px; font-size: 13px;'>{{ $u->buku->judul ?? 'N/A' }}</td>
                    <td style='padding: 12px; font-size: 13px;'><span style='padding: 4px 10px; background: #f3e8ff; color: #7c3aed; border-radius: 20px; font-size: 11px; font-weight: 600;'>{{ $u->buku->kategori->nama_kategori ?? '-' }}</span></td>
                    <td style='padding: 12px; font-size: 13px;'>{{ $u->nama_pemberi }}</td>
                    <td style='padding: 12px; text-align: center; color: #ffc107; font-weight: 600;'>
                        @for($i = 0; $i < $u->rating; $i++)
                            <i class='fas fa-star'></i>
                        @endfor
                        @for($i = $u->rating; $i < 5; $i++)
                            <i class='far fa-star'></i>
                        @endfor
                    </td>
                    <td style='padding: 12px; max-width: 250px;'>
                        <p style='margin: 0; color: #666; font-size: 13px; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;'>
                            {{ $u->komentar }}
                        </p>
                    </td>
                    <td style='padding: 12px; text-align: center; font-size: 13px; color: #999;'>{{ $u->tanggal ? \Carbon\Carbon::parse($u->tanggal)->format('d/m/Y H:i') : '-' }}</td>
                    <td style='padding: 12px; text-align: center;'>
                        <button onclick='openDeleteModal({{ $u->id }})' style='padding: 6px 12px; background: #f8d7da; color: #721c24; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600;'>
                            <i class='fas fa-trash'></i> Hapus
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <div style='text-align: center; padding: 60px 20px; color: #999;'>
        <i class='fas fa-inbox' style='font-size: 48px; margin-bottom: 15px; display: block;'></i>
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
        document.getElementById('deleteForm').action = `/admin/ulasan/${id}`;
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
