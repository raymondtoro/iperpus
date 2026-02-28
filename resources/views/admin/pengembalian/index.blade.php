@extends('admin.layout')
@section('title', 'Pengembalian')

@section('content')
<style>
    .pengembalian-header {
        display: flex;
        gap: 20px;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }
    
    .pengembalian-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .pengembalian-table thead {
        background: linear-gradient(180deg, #667eea, #5568d3);
        color: white;
    }
    
    .pengembalian-table th {
        padding: 14px 16px;
        text-align: left;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    
    .pengembalian-table tbody tr {
        border-bottom: 1px solid #e9ecef;
        transition: background 0.2s;
    }
    
    .pengembalian-table tbody tr:hover {
        background: #f8f9fa;
    }
    
    .pengembalian-table td {
        padding: 14px 16px;
        font-size: 13px;
    }
    
    .btn-container {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    
    .btn-selesaikan {
        background: #31c36b;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        font-family: 'Poppins', sans-serif;
    }
    
    .btn-selesaikan:hover {
        background: #2aab57;
        transform: translateY(-1px);
    }
    
    .btn-hapus {
        background: #f5576c;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        font-family: 'Poppins', sans-serif;
    }
    
    .btn-hapus:hover {
        background: #e03f52;
        transform: translateY(-1px);
    }
</style>

<h1 style="margin-bottom: 20px; color: #333;">Pengembalian Buku</h1>

@if (session('success'))
    <div style='background: #d4edda; color: #155724; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #155724;'>
        <i class='fas fa-check-circle'></i> {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div style='background: #f8d7da; color: #721c24; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #721c24;'>
        <i class='fas fa-exclamation-circle'></i> {{ session('error') }}
    </div>
@endif

<div class='pengembalian-header'>
    <form method='GET' style='display: flex; gap: 10px; align-items: center; flex: 1; min-width: 300px;'>
        <input type='text' name='search' placeholder='Cari peminjam atau buku...' value='{{ request("search") }}' style='padding: 10px 14px; border: 1px solid #ddd; border-radius: 6px; font-family: "Poppins", sans-serif; flex: 1; max-width: 350px; transition: all 0.2s;' onfocus="this.style.borderColor='#667eea';" onblur="this.style.borderColor='#ddd';">
        <button type='submit' style='background: #667eea; padding: 10px 20px; border: none; border-radius: 6px; color: white; cursor: pointer; font-weight: 600; white-space: nowrap; transition: all 0.2s; font-family: "Poppins", sans-serif;' onmouseover="this.style.background='#5568d3';" onmouseout="this.style.background='#667eea';">Cari</button>
    </form>
</div>

@if($peminjaman->count() > 0)
    <div style="overflow-x: auto; border-radius: 8px;">
        <table class='pengembalian-table'>
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Tgl Mulai</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peminjaman as $pinjam)
                    <tr>
                        <td><strong style="color: #333;">{{ $pinjam->user->nama_lengkap ?? 'N/A' }}</strong></td>
                        <td>{{ $pinjam->buku->judul ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_peminjaman)->format('d M Y') }}</td>
                        <td>{{ $pinjam->tanggal_pengembalian ? \Carbon\Carbon::parse($pinjam->tanggal_pengembalian)->format('d M Y') : '-' }}</td>
                        <td>
                            <span style='padding: 6px 10px; border-radius: 5px; font-size: 11px; font-weight: 600; display: inline-block;
                                @if($pinjam->status_peminjaman === 'dipinjam') background: #e3f2fd; color: #1565c0;
                                @elseif($pinjam->status_peminjaman === 'dikembalikan') background: #e8f5e9; color: #2e7d32;
                                @else background: #f5f5f5; color: #616161;
                                @endif'>
                                @if($pinjam->status_peminjaman === 'dipinjam') 
                                    <i class="fas fa-book"></i> Aktif
                                @elseif($pinjam->status_peminjaman === 'dikembalikan')
                                    <i class="fas fa-check"></i> Dikembalikan
                                @else
                                    {{ ucwords(str_replace('_', ' ', $pinjam->status_peminjaman)) }}
                                @endif
                            </span>
                        </td>
                        <td>
                            @if($pinjam->denda && $pinjam->denda > 0)
                                <span style='color: #f5576c; font-weight: 600;'><i class="fas fa-rupiah-sign"></i> {{ number_format($pinjam->denda, 0, ',', '.') }}</span>
                            @else
                                <span style='color: #999; font-size: 12px;'>Tidak ada</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-container">
                                @if($pinjam->status_peminjaman === 'dipinjam')
                                    <button class='btn-selesaikan' onclick='completeRequest({{ $pinjam->id }})'><i class="fas fa-check"></i> Selesai</button>
                                @endif
                                <button class='btn-hapus' onclick='deleteRiwayat({{ $pinjam->id }})'><i class="fas fa-trash-alt"></i> Hapus</button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        {{ $peminjaman->links() }}
    </div>
@else
    <div style='text-align: center; padding: 60px 20px; color: #999; background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);'>
        <i class='fas fa-inbox' style='font-size: 48px; margin-bottom: 15px; display: block; opacity: 0.5;'></i>
        <p style="font-size: 14px; margin: 0;">Belum ada pengembalian atau peminjaman aktif</p>
    </div>
@endif

<script>
    function completeRequest(id) {
        if (confirm('Tandai peminjaman ini sebagai selesai?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/pengembalian/${id}/complete`;
            form.innerHTML = '@csrf';
            document.body.appendChild(form);
            form.submit();
        }
    }
    
    function deleteRiwayat(id) {
        if (confirm('Hapus riwayat peminjaman ini? Tindakan ini tidak dapat dibatalkan.')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/pengembalian/${id}/delete`;
            form.innerHTML = '@csrf @method("DELETE")';
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>
@endsection
