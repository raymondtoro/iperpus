<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengembalian Buku</title>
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
            padding: 12px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #667eea;
            font-size: 11px;
        }
        table td {
            padding: 10px 12px;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        table tbody tr:nth-child(odd) {
            background: #f9f9f9;
        }
        table tbody tr:hover {
            background: #f0f0f0;
        }
        .status-good {
            background: #dcfce7;
            color: #166534;
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: bold;
            display: inline-block;
        }
        .status-warning {
            background: #fef3c7;
            color: #92400e;
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: bold;
            display: inline-block;
        }
        .status-danger {
            background: #fee2e2;
            color: #991b1b;
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: bold;
            display: inline-block;
        }
        .footer {
            text-align: right;
            margin-top: 30px;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .summary {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .summary-item {
            display: table-cell;
            width: 25%;
            padding: 15px;
            text-align: center;
            border-right: 1px solid #ddd;
        }
        .summary-item:last-child {
            border-right: none;
        }
        .summary-item strong {
            display: block;
            font-size: 18px;
            color: #667eea;
            margin-bottom: 5px;
        }
        .summary-item span {
            font-size: 11px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 Laporan Pengembalian Buku</h1>
            <p>iPerpus - Sistem Informasi Perpustakaan</p>
            <p>Tanggal Laporan: {{ date('d F Y') }}</p>
        </div>

        <div class="info-section">
            <div class="info-col">
                <strong>Total Pengembalian:</strong> {{ $pengembalian->count() }} item
            </div>
            <div class="info-col">
                <strong>Total Denda Tertagih:</strong> Rp {{ number_format($pengembalian->sum('denda'), 0, ',', '.') }}
            </div>
        </div>

        <div class="summary">
            <div class="summary-item">
                <strong>{{ $pengembalian->count() }}</strong>
                <span>Total Pengembalian</span>
            </div>
            <div class="summary-item">
                <strong>{{ $pengembalian->where('denda', '>', 0)->count() }}</strong>
                <span>Dengan Denda</span>
            </div>
            <div class="summary-item">
                <strong>Rp {{ number_format($pengembalian->sum('denda'), 0, ',', '.') }}</strong>
                <span>Total Denda</span>
            </div>
            <div class="summary-item">
                <strong>{{ $pengembalian->where('denda', 0)->count() }}</strong>
                <span>Bebas Denda</span>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 25%;">Peminjam</th>
                    <th style="width: 25%;">Buku</th>
                    <th style="width: 12%;">Tgl Pinjam</th>
                    <th style="width: 12%;">Tgl Kembali</th>
                    <th style="width: 12%;">Kondisi</th>
                    <th style="width: 12%;">Denda</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengembalian as $key => $kembali)
                    @php
                        $kondisi = 'baik';
                        if (strpos($kembali->catatan_admin ?? '', 'Kondisi: rusak_berat') !== false) {
                            $kondisi = 'rusak_berat';
                        } elseif (strpos($kembali->catatan_admin ?? '', 'Kondisi: rusak_ringan') !== false) {
                            $kondisi = 'rusak_ringan';
                        }
                    @endphp
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $kembali->user->nama_lengkap ?? 'N/A' }}</td>
                        <td>{{ $kembali->buku->judul ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($kembali->tanggal_peminjaman)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($kembali->tanggal_pengembalian)->format('d/m/Y') }}</td>
                        <td>
                            @if($kondisi === 'baik')
                                <span class="status-good">✓ Baik</span>
                            @elseif($kondisi === 'rusak_ringan')
                                <span class="status-warning">⚠ Ringan</span>
                            @elseif($kondisi === 'rusak_berat')
                                <span class="status-danger">✗ Berat</span>
                            @endif
                        </td>
                        <td style="text-align: right; font-weight: bold;">
                            @if($kembali->denda > 0)
                                Rp {{ number_format($kembali->denda, 0, ',', '.') }}
                            @else
                                Rp 0
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 20px;">Tidak ada data pengembalian</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer">
            <p>Laporan ini dihasilkan secara otomatis dari Sistem Informasi Perpustakaan iPerpus</p>
            <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
        </div>
    </div>
</body>
</html>
