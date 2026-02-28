@extends('layout.petugass')

@section('title', 'Pengembalian Buku')

@section('content')
<style>
    .konfirmasi-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .konfirmasi-table thead {
        background: linear-gradient(180deg, #667eea, #5568d3);
        color: white;
    }
    
    .konfirmasi-table th {
        padding: 14px 16px;
        text-align: left;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    
    .konfirmasi-table tbody tr {
        border-bottom: 1px solid #e9ecef;
        transition: background 0.2s;
    }
    
    .konfirmasi-table tbody tr:hover {
        background: #f8f9fa;
    }
    
    .konfirmasi-table td {
        padding: 14px 16px;
        font-size: 13px;
    }
    
    .btn-action-group {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .input-form-container {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        margin-bottom: 30px;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
        margin-bottom: 15px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        font-size: 12px;
        font-weight: 700;
        color: #7f8c8d;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-group input,
    .form-group select {
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-family: "Poppins", sans-serif;
        font-size: 13px;
        transition: all 0.2s;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #667eea;
        outline: none;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-row-buttons {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-top: 20px;
    }

    .btn-submit {
        background: #667eea;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        font-family: "Poppins", sans-serif;
    }

    .btn-submit:hover {
        background: #5568d3;
        transform: translateY(-1px);
    }

    .btn-reset {
        background: #e2e8f0;
        color: #7f8c8d;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        font-family: "Poppins", sans-serif;
    }

    .btn-reset:hover {
        background: #cbd5e0;
    }

    .btn-export {
        background: #8b5cf6;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        font-family: "Poppins", sans-serif;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .btn-export:hover {
        background: #7c3aed;
        transform: translateY(-1px);
    }
</style>

<h1 style="margin-bottom: 20px; color: #a78bfa;">Pengembalian Buku</h1>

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

<div style='display: flex; gap: 20px; align-items: center; justify-content: space-between; flex-wrap: wrap; margin-bottom: 20px;'>
    <form method='GET' style='display: flex; gap: 10px; align-items: center; flex: 1; min-width: 300px;'>
        <input type='text' name='search' placeholder='Cari peminjam atau buku...' value='{{ request("search") }}' style='padding: 10px 14px; border: 1px solid #ddd; border-radius: 6px; font-family: "Poppins", sans-serif; flex: 1; max-width: 350px; transition: all 0.2s;' onfocus="this.style.borderColor='#667eea';" onblur="this.style.borderColor='#ddd';">
        <button type='submit' style='background: #667eea; padding: 10px 20px; border: none; border-radius: 6px; color: white; cursor: pointer; font-weight: 600; white-space: nowrap; transition: all 0.2s; font-family: "Poppins", sans-serif;' onmouseover="this.style.background='#5568d3';" onmouseout="this.style.background='#667eea';">Cari</button>
    </form>
    <a href='{{ route("petugas.pengembalian.export") }}' style='background: #10b981; color: white; padding: 10px 20px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; transition: all 0.2s; font-family: "Poppins", sans-serif; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; white-space: nowrap;' onmouseover="this.style.background='#059669'; this.style.transform='translateY(-1px)';" onmouseout="this.style.background='#10b981'; this.style.transform='none';"><i class='fas fa-file-pdf'></i> Export PDF</a>
</div>

@if($pengembalian->count() > 0)
<div style="overflow-x: auto; border-radius: 8px;">
    <table class='konfirmasi-table'>
        <thead>
            <tr>
                <th>Peminjam</th>
                <th>Buku</th>
                <th>Tgl Mulai Pinjam</th>
                <th>Tgl Pengembalian</th>
                <th>Kondisi Buku</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengembalian as $kembali)
                <tr>
                    <td><strong style="color: #333;">{{ $kembali->user->nama_lengkap ?? 'N/A' }}</strong></td>
                    <td>{{ $kembali->buku->judul ?? 'N/A' }}</td>
                    <td>{{ \Carbon\Carbon::parse($kembali->tanggal_peminjaman)->format('d M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($kembali->tanggal_pengembalian)->format('d M Y') }}</td>
                    <td>
                        @php
                            $kondisi = 'baik';
                            if (strpos($kembali->catatan_admin ?? '', 'Kondisi: rusak_berat') !== false) {
                                $kondisi = 'rusak_berat';
                            } elseif (strpos($kembali->catatan_admin ?? '', 'Kondisi: rusak_ringan') !== false) {
                                $kondisi = 'rusak_ringan';
                            }
                        @endphp
                        <span style='padding: 6px 10px; border-radius: 5px; font-size: 11px; font-weight: 600; display: inline-block;
                            @if($kondisi === 'baik') background: #dcfce7; color: #166534;
                            @elseif($kondisi === 'rusak_ringan') background: #fef3c7; color: #92400e;
                            @elseif($kondisi === 'rusak_berat') background: #fee2e2; color: #991b1b;
                            @endif'>
                            @if($kondisi === 'baik')
                                <i class="fas fa-check-circle"></i> Baik
                            @elseif($kondisi === 'rusak_ringan')
                                <i class="fas fa-exclamation-circle"></i> Rusak Ringan
                            @elseif($kondisi === 'rusak_berat')
                                <i class="fas fa-times-circle"></i> Rusak Berat
                            @endif
                        </span>
                    </td>
                    <td>
                        @if($kembali->denda > 0)
                            <span style='color: #b45309; font-weight: 700;'>Rp {{ number_format($kembali->denda, 0, ',', '.') }}</span>
                        @else
                            <span style='color: #999;'>Rp 0</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div style="margin-top: 20px;">
    {{ $pengembalian->links() }}
</div>
@else
    <div style='text-align: center; padding: 60px 20px; color: #999; background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);'>
        <i class='fas fa-inbox' style='font-size: 48px; margin-bottom: 15px; display: block; opacity: 0.5;'></i>
        <p style="font-size: 14px; margin: 0;">Belum ada pengembalian buku</p>
    </div>
@endif

@endsection
