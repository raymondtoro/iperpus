<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Peminjaman | iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f4ff 0%, #ffffff 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(167, 139, 250, 0.15);
            padding: 0;
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #a78bfa 0%, #d8b4fe 100%);
            text-align: center;
            padding: 30px 40px 40px 40px;
            color: white;
            position: relative;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="30" r="15" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="70" r="25" fill="rgba(255,255,255,0.08)"/><path d="M30 50 Q50 40 70 50" stroke="rgba(255,255,255,0.1)" stroke-width="2" fill="none"/></svg>');
            opacity: 0.5;
        }

        .header-content {
            position: relative;
            z-index: 1;
        }

        .header h1 {
            font-size: 32px;
            margin-bottom: 8px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .header h1 i {
            font-size: 36px;
        }

        .header p {
            font-size: 14px;
            opacity: 0.95;
            font-weight: 500;
        }

        .content {
            padding: 40px;
        }

        .section {
            margin-bottom: 35px;
        }

        .section:last-child {
            margin-bottom: 0;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 3px solid #a78bfa;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: #a78bfa;
            font-size: 18px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .info-grid-single {
            display: grid;
            grid-template-columns: 1fr;
            gap: 25px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            padding: 15px;
            background: #f8f9ff;
            border-radius: 10px;
            border-left: 4px solid #a78bfa;
        }

        .info-label {
            font-size: 11px;
            color: #999;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .info-value {
            font-size: 15px;
            color: #333;
            font-weight: 600;
        }

        .book-detail {
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f4ff 100%);
            padding: 30px;
            border-radius: 12px;
            margin-top: 20px;
            border: 2px solid #e0e7ff;
            position: relative;
        }

        .book-header {
            display: none;
        }

        .book-cover-placeholder {
            display: none;
        }

        .book-header-info {
            display: none;
        }

        .book-author {
            display: none;
        }

        .book-title {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            margin-bottom: 12px;
            line-height: 1.3;
        }

        .book-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            font-size: 14px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #d4d9e6;
        }

        .book-info-item {
            display: flex;
            flex-direction: column;
        }

        .book-info-label {
            color: #999;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .book-info-value {
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        .footer {
            margin-top: 30px;
            padding-top: 25px;
            padding: 25px 40px;
            border-top: 2px solid #f0f0f0;
            text-align: center;
            background: #f8f9ff;
            color: #999;
            font-size: 12px;
        }

        .footer p {
            margin-bottom: 5px;
        }

        .footer p:last-child {
            margin-bottom: 0;
            font-weight: 600;
            color: #667eea;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 35px;
            justify-content: center;
            padding-bottom: 20px;
        }

        .btn {
            padding: 13px 32px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-print {
            background: linear-gradient(135deg, #a78bfa, #d8b4fe);
            color: white;
            box-shadow: 0 4px 15px rgba(167, 139, 250, 0.4);
        }

        .btn-print:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(167, 139, 250, 0.5);
        }

        .btn-back {
            background: #f0f0f0;
            color: #333;
            border: 2px solid #e0e0e0;
        }

        .btn-back:hover {
            background: #e8e8e8;
            border-color: #d0d0d0;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-dipinjam {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            box-shadow: 0 2px 8px rgba(21, 87, 36, 0.1);
        }

        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .action-buttons {
                display: none !important;
            }

            .container {
                box-shadow: none !important;
                padding: 0 !important;
                max-width: 100% !important;
                border-radius: 0 !important;
                margin: 0 !important;
            }

            .header {
                background: linear-gradient(135deg, #a78bfa 0%, #d8b4fe 100%) !important;
                color: white !important;
                page-break-after: avoid !important;
                padding: 30px !important;
            }

            .header h1 {
                color: white !important;
                font-size: 28px !important;
                margin: 15px 0 8px 0 !important;
            }

            .header p {
                color: white !important;
                opacity: 1 !important;
            }

            .content {
                padding: 30px !important;
            }

            .section {
                page-break-inside: avoid !important;
                margin-bottom: 25px !important;
            }

            .section-title {
                font-size: 14px !important;
                font-weight: 700 !important;
                color: #333 !important;
                margin-bottom: 20px !important;
                padding-bottom: 10px !important;
                border-bottom: 2px solid #a78bfa !important;
                display: flex !important;
                align-items: center !important;
                gap: 8px !important;
            }

            .section-title i {
                color: #a78bfa !important;
                font-size: 16px !important;
            }

            .info-grid,
            .info-grid-single {
                display: grid !important;
                grid-template-columns: 1fr !important;
                gap: 12px !important;
                width: 100% !important;
            }

            .info-item {
                background: white !important;
                border-left: 4px solid #a78bfa !important;
                padding: 12px !important;
                margin-bottom: 8px !important;
                page-break-inside: avoid !important;
                width: 100% !important;
                display: flex !important;
                flex-direction: column !important;
            }

            .info-label {
                font-size: 11px !important;
                color: #999 !important;
                font-weight: 600 !important;
                text-transform: uppercase !important;
                letter-spacing: 0.5px !important;
                margin-bottom: 6px !important;
            }

            .info-value {
                font-size: 14px !important;
                color: #333 !important;
                font-weight: 600 !important;
            }

            .book-detail {
                background: white !important;
                border: 1px solid #ddd !important;
                padding: 20px !important;
                page-break-inside: avoid !important;
            }

            .book-title {
                font-size: 16px !important;
                font-weight: 700 !important;
                color: #333 !important;
                margin-bottom: 10px !important;
            }

            .book-info {
                display: grid !important;
                grid-template-columns: 1fr !important;
                gap: 10px !important;
                font-size: 12px !important;
                margin-top: 15px !important;
                padding-top: 15px !important;
                border-top: 1px solid #ddd !important;
                width: 100% !important;
            }

            .book-info-item {
                display: flex !important;
                flex-direction: column !important;
                page-break-inside: avoid !important;
                width: 100% !important;
            }

            .book-info-label {
                color: #999 !important;
                font-size: 10px !important;
                font-weight: 600 !important;
                text-transform: uppercase !important;
                letter-spacing: 0.5px !important;
                margin-bottom: 4px !important;
            }

            .book-info-value {
                color: #333 !important;
                font-weight: 600 !important;
                font-size: 12px !important;
            }

            .footer {
                background: white !important;
                border-top: 1px solid #ddd !important;
                padding: 15px 30px !important;
                font-size: 11px !important;
                page-break-inside: avoid !important;
            }

            .btn {
                display: none !important;
            }

            .status-badge {
                display: inline-block !important;
                padding: 6px 12px !important;
                border-radius: 20px !important;
                font-size: 11px !important;
                font-weight: 700 !important;
                text-transform: uppercase !important;
                letter-spacing: 0.5px !important;
            }

            .status-dipinjam {
                background: #d4edda !important;
                color: #155724 !important;
            }
        }

        @media (max-width: 768px) {
            .container {
                border-radius: 8px;
            }

            .header {
                padding: 25px;
            }

            .header h1 {
                font-size: 24px;
            }

            .content {
                padding: 25px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .info-grid-single {
                grid-template-columns: 1fr;
            }

            .book-info {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-wrap: wrap;
                gap: 10px;
            }

            .btn {
                flex: 1;
                min-width: 120px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <h1><i class="fas fa-certificate"></i> Bukti Peminjaman Buku</h1>
                <p>iPerpus - Sistem Manajemen Perpustakaan Digital</p>
            </div>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Informasi Peminjam -->
            <div class="section">
                <div class="section-title"><i class="fas fa-user"></i> Informasi Peminjam</div>
                <div class="info-grid-single">
                    <div class="info-item">
                        <div class="info-label">Nama Lengkap</div>
                        <div class="info-value">{{ $peminjaman->user->nama_lengkap }}</div>
                    </div>
                </div>
            </div>

            <!-- Informasi Peminjaman -->
            <div class="section">
                <div class="section-title"><i class="fas fa-calendar-alt"></i> Informasi Peminjaman</div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Tanggal Peminjaman</div>
                        <div class="info-value">
                            @if($peminjaman->tanggal_peminjaman)
                                {{ $peminjaman->tanggal_peminjaman->format('d M Y') }}
                            @else
                                -
                            @endif
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal Pengembalian</div>
                        <div class="info-value">
                            @if($peminjaman->tanggal_pengembalian)
                                {{ $peminjaman->tanggal_pengembalian->format('d M Y') }}
                            @else
                                -
                            @endif
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Durasi Peminjaman</div>
                        <div class="info-value">
                            @if($peminjaman->tanggal_peminjaman && $peminjaman->tanggal_pengembalian)
                                {{ $peminjaman->tanggal_peminjaman->diffInDays($peminjaman->tanggal_pengembalian) }} hari
                            @else
                                -
                            @endif
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Status Peminjaman</div>
                        <div class="info-value">
                            <span class="status-badge status-dipinjam"><i class="fas fa-check-circle"></i> Sedang Dipinjam</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Buku -->
            <div class="section">
                <div class="section-title"><i class="fas fa-book"></i> Detail Buku yang Dipinjam</div>
                <div class="book-detail">
                    <div style="margin-bottom: 25px;">
                        <div class="book-title">{{ $peminjaman->buku->judul }}</div>
                        <div style="font-size: 13px; color: #999; margin-top: 8px;">{{ $peminjaman->buku->penulis ?? '-' }}</div>
                    </div>
                    <div class="book-info">
                        <div class="book-info-item">
                            <span class="book-info-label">Penerbit:</span>
                            <span class="book-info-value">{{ $peminjaman->buku->penerbit ?? '-' }}</span>
                        </div>
                        <div class="book-info-item">
                            <span class="book-info-label">Tahun Terbit:</span>
                            <span class="book-info-value">{{ $peminjaman->buku->tahun_terbit ?? '-' }}</span>
                        </div>
                        <div class="book-info-item">
                            <span class="book-info-label">Jumlah Halaman:</span>
                            <span class="book-info-value">{{ $peminjaman->buku->halaman ?? '-' }}</span>
                        </div>
                        <div class="book-info-item">
                            <span class="book-info-label">ISBN:</span>
                            <span class="book-info-value">{{ $peminjaman->buku->isbn ?? '-' }}</span>
                        </div>
                        <div class="book-info-item">
                            <span class="book-info-label">Kode Buku:</span>
                            <span class="book-info-value">{{ $peminjaman->buku->kode_buku ?? '-' }}</span>
                        </div>
                        <div class="book-info-item">
                            <span class="book-info-label">Kategori:</span>
                            <span class="book-info-value">{{ $peminjaman->buku->kategori->nama_kategori ?? '-' }}</span>
                        </div>
                        @if($peminjaman->buku->genre)
                        <div class="book-info-item">
                            <span class="book-info-label">Genre:</span>
                            <span class="book-info-value">{{ $peminjaman->buku->genre }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><i class="fas fa-shield-alt"></i> Dokumen ini adalah bukti resmi peminjaman buku dari sistem perpustakaan iPerpus.</p>
            <p>Dicetak pada: {{ now()->format('d M Y - H:i:s') }}</p>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <button type="button" class="btn btn-print" onclick="printDocument()">
                <i class="fas fa-print"></i> Cetak Bukti
            </button>
            <a href="{{ route('buku.dipinjam', ['status' => 'dipinjam']) }}" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <script>
        function printDocument() {
            window.print();
        }
    </script>
</body>
</html>
