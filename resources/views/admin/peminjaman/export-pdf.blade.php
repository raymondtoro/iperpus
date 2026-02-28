<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Export Peminjaman</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 11px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        
        .header h1 {
            font-size: 18px;
            color: #667eea;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 10px;
            color: #666;
            margin: 2px 0;
        }
        
        .meta-info {
            margin-bottom: 15px;
            font-size: 10px;
            color: #666;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        thead {
            background-color: #667eea;
            color: white;
        }
        
        th {
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #667eea;
        }
        
        td {
            padding: 10px 8px;
            border: 1px solid #ddd;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        tbody tr:hover {
            background-color: #f0f0f0;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: bold;
        }
        
        .status-active {
            background-color: #d1ecf1;
            color: #0c5460;
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: bold;
        }
        
        .status-returned {
            background-color: #d4edda;
            color: #155724;
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: bold;
        }
        
        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: bold;
        }
        
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 Laporan Data Peminjaman</h1>
        <p>Perpustakaan iPerpus</p>
        <p>Tanggal: {{ date('d/m/Y H:i') }}</p>
    </div>
    
    <div class="meta-info">
        <p><strong>Total Data: {{ $peminjaman->count() }}</strong></p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 12%;">Peminjam</th>
                <th style="width: 15%;">Buku</th>
                <th style="width: 10%;">Tgl Mulai</th>
                <th style="width: 10%;">Tgl Kembali</th>
                <th style="width: 8%;">Durasi</th>
                <th style="width: 15%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $pinjam)
                <tr>
                    <td>{{ $pinjam->user->nama_lengkap ?? 'N/A' }}</td>
                    <td>{{ $pinjam->buku->judul ?? 'N/A' }}</td>
                    <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_peminjaman)->format('d/m/Y') }}</td>
                    <td>{{ $pinjam->tanggal_pengembalian ? \Carbon\Carbon::parse($pinjam->tanggal_pengembalian)->format('d/m/Y') : '-' }}</td>
                    <td>
                        @if($pinjam->tanggal_pengembalian)
                            {{ \Carbon\Carbon::parse($pinjam->tanggal_peminjaman)->diffInDays(\Carbon\Carbon::parse($pinjam->tanggal_pengembalian)) }} hari
                        @else
                            {{ \Carbon\Carbon::parse($pinjam->tanggal_peminjaman)->diffInDays(\Carbon\Carbon::now()) }} hari
                        @endif
                    </td>
                    <td>
                        @if($pinjam->status_peminjaman === 'menunggu_konfirmasi')
                            <span class="status-pending">Menunggu</span>
                        @elseif($pinjam->status_peminjaman === 'dipinjam')
                            <span class="status-active">Dipinjam</span>
                        @elseif($pinjam->status_peminjaman === 'dikembalikan')
                            <span class="status-returned">Dikembalikan</span>
                        @elseif($pinjam->status_peminjaman === 'ditolak')
                            <span class="status-rejected">Ditolak</span>
                        @else
                            <span>{{ ucwords(str_replace('_', ' ', $pinjam->status_peminjaman)) }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #999;">Tidak ada data peminjaman</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dicetak oleh sistem iPerpus pada {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
