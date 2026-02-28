<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Peminjaman - {{ $buku->judul }}</title>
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
            background: linear-gradient(135deg, #e8d5f5 0%, #f0e4ff 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .form-wrapper {
            max-width: 1000px;
            margin: 0 auto;
        }

        .title-with-back {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .back-btn {
            background: none;
            border: none;
            font-size: 28px;
            color: #a78bfa;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
        }

        .back-btn:hover {
            opacity: 0.8;
        }

        .title-with-back h1 {
            color: #a78bfa;
            font-size: 32px;
            font-weight: 700;
            margin: 0;
        }

        .form-card {
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 50px;
            align-items: start;
        }

        .book-cover {
            text-align: center;
        }

        .book-cover img {
            width: 280px;
            height: 400px;
            border-radius: 8px;
            object-fit: cover;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .book-title {
            font-size: 20px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 4px;
        }

        .book-author {
            font-size: 14px;
            color: #999;
        }

        .form-section {
            flex: 1;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #a78bfa;
            box-shadow: 0 0 0 3px rgba(167, 139, 250, 0.1);
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            display: none;
        }

        .checkbox-group {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 20px 0;
            font-size: 13px;
            color: #666;
        }

        .checkbox-group input[type="checkbox"] {
            margin-top: 2px;
            cursor: pointer;
            width: auto;
        }

        .checkbox-group label {
            margin: 0;
            cursor: pointer;
            font-weight: 400;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            padding: 14px 32px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-confirm {
            background: linear-gradient(135deg, #a78bfa 0%, #d8b4fe 100%);
            color: white;
            flex: 1;
        }

        .btn-confirm:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(167, 139, 250, 0.3);
        }

        .btn-confirm:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-danger {
            background: #ffebee;
            color: #c62828;
            border-left: 4px solid #c62828;
        }

        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #2e7d32;
        }

        @media (max-width: 768px) {
            .form-card {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="form-wrapper">
        <div class="title-with-back">
            <a href="{{ route('detail-buku', $buku->id) }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1>Formulir Peminjaman</h1>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Error:</strong>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="form-card">
            <!-- LEFT: BOOK COVER -->
            <div class="book-cover">
                @if(strpos($buku->cover, 'assets/') === 0)
                    <img src="{{ asset($buku->cover) }}" alt="{{ $buku->judul }}">
                @else
                    <img src="{{ asset('assets/' . $buku->cover) }}" alt="{{ $buku->judul }}">
                @endif
                <div class="book-title">{{ $buku->judul }}</div>
                <div class="book-author">{{ $buku->penulis ?? 'Penulis' }}</div>
            </div>

            <!-- RIGHT: FORM -->
            <div class="form-section">
                <form method="POST" action="{{ route('pinjam.proses', $buku->id) }}">
                    @csrf

                    <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 20px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <label style="font-weight: 600; color: #000; min-width: 140px;">Penerbit</label>
                            <span style="font-weight: 600;">:</span>
                            <span style="font-size: 15px; color: #333;">{{ $buku->penerbit ?? '-' }}</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <label style="font-weight: 600; color: #000; min-width: 140px;">Tahun Terbit</label>
                            <span style="font-weight: 600;">:</span>
                            <span style="font-size: 15px; color: #333;">{{ $buku->tahun_terbit ?? '-' }}</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <label style="font-weight: 600; color: #000; min-width: 140px;">Jumlah Halaman</label>
                            <span style="font-weight: 600;">:</span>
                            <span style="font-size: 15px; color: #333;">{{ $buku->halaman ?? '-' }}</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <label style="font-weight: 600; color: #000; min-width: 140px;">ISBN</label>
                            <span style="font-weight: 600;">:</span>
                            <span style="font-size: 15px; color: #333;">{{ $buku->isbn ?? '-' }}</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <label style="font-weight: 600; color: #000; min-width: 140px;">Kategori</label>
                            <span style="font-weight: 600;">:</span>
                            <span style="font-size: 15px; color: #333;">{{ $buku->kategori->nama_kategori ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap <span style="color: #999; font-size: 12px; font-weight: 400;">(Bisa diubah jika berbeda)</span></label>
                        <input type="text" id="nama_lengkap" name="nama_peminjam" value="{{ Auth::user()->nama ?? '' }}" placeholder="Masukkan nama peminjam" required>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label for="tanggal_peminjaman">Tanggal Peminjaman</label>
                            <input type="date" id="tanggal_peminjaman" value="{{ date('Y-m-d') }}" readonly style="background: #f5f5f5; cursor: not-allowed;">
                        </div>

                        <div class="form-group">
                            <label for="tanggal_pengembalian">Tanggal Pengembalian</label>
                            <input type="date" id="tanggal_pengembalian" name="tanggal_pengembalian" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="durasi_peminjaman">Durasi Peminjaman</label>
                        <select id="durasi_peminjaman" required>
                            <option value="">-- Pilih Durasi --</option>
                            <option value="3">3 Hari</option>
                            <option value="5">5 Hari</option>
                            <option value="7">7 Hari</option>
                            <option value="14">14 Hari</option>
                            <option value="30">30 Hari</option>
                        </select>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" id="agree" name="agree" required>
                        <label for="agree">Saya bersedia membayar denda sebesar Rp5.000 jika mengembalikan buku melewati batas waktu pengembalian yang telah ditentukan.</label>
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn btn-confirm" id="submitBtn">Konfirmasi Peminjaman</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const durationSelect = document.getElementById('durasi_peminjaman');
        const returnDateInput = document.getElementById('tanggal_pengembalian');
        const borrowDateInput = document.getElementById('tanggal_peminjaman');
        const borrowForm = document.querySelector('form');

        function calculateReturnDate() {
            const duration = parseInt(durationSelect.value);
            if (!duration) {
                returnDateInput.value = '';
                return;
            }

            const borrowDate = new Date(borrowDateInput.value);
            const returnDate = new Date(borrowDate);
            returnDate.setDate(returnDate.getDate() + duration);

            const year = returnDate.getFullYear();
            const month = String(returnDate.getMonth() + 1).padStart(2, '0');
            const day = String(returnDate.getDate()).padStart(2, '0');
            returnDateInput.value = `${year}-${month}-${day}`;
        }

        durationSelect.addEventListener('change', calculateReturnDate);

        borrowForm.addEventListener('submit', function(e) {
            const agree = document.getElementById('agree');
            if (!agree.checked) {
                e.preventDefault();
                alert('Anda harus menyetujui ketentuan denda untuk melanjutkan peminjaman.');
            }
        });
    </script>
</body>
</html>