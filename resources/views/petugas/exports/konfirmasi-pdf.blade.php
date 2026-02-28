<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Konfirmasi Peminjaman</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .container {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 15px;
        }
        .header h1 {
            font-size: 24px;
            color: #667eea;
            margin-bottom: 5px;
        }
        .header p {
            font-size: 11px;
            color: #999;
            margin-bottom: 3px;
        }
        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            font-size: 11px;
        }
        .info-col {
            display: table-cell;
            width: 50%;
            padding: 5px 10px;
        }
        .info-col strong {
            color: #667eea;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table thead {
            background: #667eea;
            color: white;
        }
        table th {
            padding: 10px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        table td {
            padding: 8px 10px;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 10px;
        }
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .footer {
            margin-top: 40px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #999;
            text-align: center;
        }
        .total-section {
            background: #f0f4ff;
            padding: 10px;
            margin: 15px 0;
            border-left: 4px solid #667eea;
        }
        .total-section p {
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>📋 Laporan Konfirmasi Peminjaman</h1>
            <p>iPerpus - Sistem Manajemen Perpustakaan</p>
            <p>Tanggal Cetak: {{ date('d F Y | H:i:s', strtotime(now())) }}</p>
        </div>

        <!-- Info Section -->
        <div class="info-section">
            <div class="info-col">
                <strong>Nama Sistem:</strong><br>
                iPerpus - Perpustakaan
            </div>
            <div class="info-col">
                <strong>Total Permintaan:</strong><br>
                {{ $peminjaman->count() }} Permintaan
            </div>
        </div>

        <!-- Total Section -->
        <div class="total-section">
            <p>Total Permintaan Menunggu Konfirmasi: {{ $peminjaman->count() }} items</p>
        </div>

        <!-- Table -->
        @if($peminjaman->count() > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 20%;">Peminjam</th>
                    <th style="width: 25%;">Buku</th>
                    <th style="width: 15%;">Tgl Mulai</th>
                    <th style="width: 15%;">Tgl Kembali</th>
                    <th style="width: 15%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peminjaman as $index => $pinjam)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $pinjam->user->nama_lengkap ?? 'N/A' }}</strong></td>
                    <td>{{ $pinjam->buku->judul ?? 'N/A' }}</td>
                    <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_peminjaman)->format('d/m/Y') }}</td>
                    <td>{{ $pinjam->tanggal_pengembalian ? \Carbon\Carbon::parse($pinjam->tanggal_pengembalian)->format('d/m/Y') : '-' }}</td>
                    <td>
                        <span class="status-badge status-pending">
                            ⏳ Menunggu
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div style="text-align: center; padding: 40px; color: #999; background: #f9f9f9; border-radius: 4px;">
            <p>Tidak ada permintaan peminjaman menunggu konfirmasi</p>
        </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <p>Laporan ini dihasilkan oleh sistem iPerpus otomatis pada {{ date('d F Y H:i', strtotime(now())) }}</p>
            <p>Untuk keperluan official perpustakaan. Harap simpan dengan baik.</p>
        </div>
    </div>
</body>
</html>
