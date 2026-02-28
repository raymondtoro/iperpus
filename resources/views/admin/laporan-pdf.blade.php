<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Perpustakaan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            color: #333;
            font-size: 11px;
            line-height: 1.5;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        
        .header h1 {
            font-size: 20px;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 10px;
            color: #666;
        }
        
        .stats-section {
            margin-bottom: 30px;
        }
        
        .stats-title {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
            background: #f0f0f0;
            padding: 8px;
            border-left: 3px solid #333;
        }
        
        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        
        .stat-item {
            display: table-cell;
            width: 33.33%;
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        
        .stat-label {
            font-size: 10px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .stat-value {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }
        
        .table-section {
            margin-top: 30px;
        }
        
        .table-title {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
            background: #f0f0f0;
            padding: 8px;
            border-left: 3px solid #333;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        thead {
            background: #f0f0f0;
        }
        
        th {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            font-size: 10px;
        }
        
        td {
            border: 1px solid #ddd;
            padding: 8px;
            font-size: 10px;
        }
        
        tbody tr:nth-child(even) {
            background: #f9f9f9;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 9px;
            color: #999;
            text-align: center;
        }
        
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        
        .status-menunggu {
            background: #fef08a;
            color: #ca8a04;
        }
        
        .status-dipinjam {
            background: #dcfce7;
            color: #16a34a;
        }
        
        .status-dikembalikan {
            background: #e0e7ff;
            color: #4f46e5;
        }
        
        .text-danger {
            color: #dc2626;
        }
        
        .text-success {
            color: #16a34a;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PERPUSTAKAAN</h1>
        <p>Periode: {{ date('d Maret Y') }}</p>
    </div>
    
    <div class="stats-section">
        <div class="stats-title">STATISTIK UMUM</div>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-label">Total Buku</div>
                <div class="stat-value">{{ $totalBuku }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Total Pengguna</div>
                <div class="stat-value">{{ $totalUser }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Total Peminjaman</div>
                <div class="stat-value">{{ $totalPeminjaman }}</div>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-label">Peminjaman Aktif</div>
                <div class="stat-value">{{ $peminjamanAktif }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Dikembalikan</div>
                <div class="stat-value">{{ $peminjamanDikembalikan }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Total Denda</div>
                <div class="stat-value">Rp {{ number_format($totalDenda, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    
    <div class="table-section">
        <div class="table-title">PEMINJAMAN TERBARU</div>
        <table>
            <thead>
                <tr>
                    <th>Nama Pengguna</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Denda</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peminjamanTerbaru as $pinjam)
                    <tr>
                        <td>{{ $pinjam->user->nama_lengkap }}</td>
                        <td>{{ $pinjam->buku->judul }}</td>
                        <td>{{ $pinjam->tanggal_peminjaman ? $pinjam->tanggal_peminjaman->format('d/m/Y') : '-' }}</td>
                        <td>{{ $pinjam->tanggal_pengembalian ? $pinjam->tanggal_pengembalian->format('d/m/Y') : '-' }}</td>
                        <td>
                            @if($pinjam->status_peminjaman == 'menunggu_konfirmasi')
                                <span class="badge status-menunggu">Menunggu</span>
                            @elseif($pinjam->status_peminjaman == 'dipinjam')
                                <span class="badge status-dipinjam">Dipinjam</span>
                            @elseif($pinjam->status_peminjaman == 'dikembalikan')
                                <span class="badge status-dikembalikan">Dikembalikan</span>
                            @else
                                <span>{{ ucfirst($pinjam->status_peminjaman) }}</span>
                            @endif
                        </td>
                        <td>
                            @if($pinjam->denda > 0)
                                <span class="text-danger">Rp {{ number_format($pinjam->denda, 0, ',', '.') }}</span>
                            @else
                                <span class="text-success">Rp 0</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="footer">
        Laporan ini dihasilkan oleh Sistem Manajemen Perpustakaan iPerpus pada {{ date('d-m-Y H:i') }}
    </div>
</body>
</html>
