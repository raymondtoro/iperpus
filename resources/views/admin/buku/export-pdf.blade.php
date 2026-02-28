<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Export Buku</title>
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
            word-wrap: break-word;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        tbody tr:hover {
            background-color: #f0f0f0;
        }
        
        .category-badge {
            background-color: #e0e7ff;
            color: #667eea;
            padding: 3px 6px;
            border-radius: 3px;
            font-weight: bold;
            font-size: 9px;
        }
        
        .populer-badge {
            background-color: #fef08a;
            color: #b45309;
            padding: 3px 6px;
            border-radius: 3px;
            font-weight: bold;
            font-size: 9px;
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
        <h1>📚 Laporan Data Buku</h1>
        <p>Perpustakaan iPerpus</p>
        <p>Tanggal: {{ date('d/m/Y H:i') }}</p>
    </div>
    
    <div class="meta-info">
        <p><strong>Total Buku: {{ $bukus->count() }}</strong></p>
        <p><strong>Total Stok: {{ $bukus->sum('stok') }} unit</strong></p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 18%;">Judul Buku</th>
                <th style="width: 12%;">Penulis</th>
                <th style="width: 12%;">Penerbit</th>
                <th style="width: 8%;">Tahun</th>
                <th style="width: 8%;">Halaman</th>
                <th style="width: 8%;">Stok</th>
                <th style="width: 12%;">Kategori</th>
                <th style="width: 8%;">Rating</th>
                <th style="width: 6%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bukus as $buku)
                <tr>
                    <td>
                        <strong>{{ $buku->judul }}</strong>
                        @if($buku->is_populer)
                            <br><span class="populer-badge">★ Populer</span>
                        @endif
                    </td>
                    <td>{{ $buku->penulis ?? '-' }}</td>
                    <td>{{ $buku->penerbit ?? '-' }}</td>
                    <td>{{ $buku->tahun_terbit ?? '-' }}</td>
                    <td>{{ $buku->halaman ?? '-' }}</td>
                    <td><strong>{{ $buku->stok ?? 0 }}</strong></td>
                    <td>
                        @if($buku->kategori)
                            <span class="category-badge">{{ $buku->kategori->nama_kategori }}</span>
                        @else
                            <span style="color: #999;">-</span>
                        @endif
                    </td>
                    <td>{{ $buku->rating ?? '-' }}/5</td>
                    <td>
                        @if(($buku->stok ?? 0) > 0)
                            <span style="color: #31c36b; font-weight: bold;">Tersedia</span>
                        @else
                            <span style="color: #f5576c; font-weight: bold;">Habis</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; color: #999;">Tidak ada data buku</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dicetak oleh sistem iPerpus pada {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
