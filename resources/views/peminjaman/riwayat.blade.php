<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/peminjaman-riwayat.css') }}">
    <style>
        body { padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; }
        th { background: linear-gradient(180deg, #667eea, #5568d3); color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #ddd; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 6px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Riwayat Peminjaman</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if($peminjaman && $peminjaman->count() > 0)
            <p><strong>Total: {{ $peminjaman->total() }} peminjaman</strong></p>
            <table border="1">
                <thead>
                    <tr>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjaman as $p)
                        <tr>
                            <td>{{ $p->buku->judul ?? 'N/A' }}</td>
                            <td>{{ $p->buku->penulis ?? '-' }}</td>
                            <td>{{ $p->tanggal_peminjaman->format('d M Y') }}</td>
                            <td>{{ $p->tanggal_pengembalian ? $p->tanggal_pengembalian->format('d M Y') : '-' }}</td>
                            <td>
                                @if($p->status_peminjaman == 'menunggu_konfirmasi')
                                    <span style="background: #fef3c7; padding: 4px 8px; border-radius: 4px;">Menunggu Konfirmasi</span>
                                @elseif($p->status_peminjaman == 'dipinjam')
                                    <span style="background: #dbeafe; padding: 4px 8px; border-radius: 4px;">Dipinjam</span>
                                @elseif($p->status_peminjaman == 'dikembalikan')
                                    <span style="background: #e0ffe0; padding: 4px 8px; border-radius: 4px;">Dikembalikan</span>
                                @else
                                    <span>{{ $p->status_peminjaman }}</span>
                                @endif
                            </td>
                            <td>
                                @if($p->status_peminjaman == 'dipinjam')
                                    <a href="{{ route('bukti-peminjaman', $p->id) }}" style="color: #667eea; text-decoration: none;">Bukti</a> | 
                                    <a href="#" onclick="return confirm('Kembalikan buku ini?')" style="color: #f5576c; text-decoration: none;">Kembalikan</a>
                                @elseif($p->status_peminjaman == 'dikembalikan')
                                    <a href="#" style="color: #ffc107; text-decoration: none;">Rating</a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="margin-top: 20px;">
                {{ $peminjaman->links() }}
            </div>
        @else
            <p style="background: #f5f5f5; padding: 20px; border-radius: 6px; text-align: center;">Belum ada riwayat peminjaman. <a href="{{ route('koleksi-buku') }}">Pinjam buku sekarang</a></p>
        @endif

    </div>
</body>
</html>

    <!-- Modal Konfirmasi Pengembalian -->
    <div id="kembaliModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2); max-width: 400px; width: 90%;">
            <h3 style="margin: 0 0 10px 0;"><i class="fas fa-check"></i> Konfirmasi Pengembalian</h3>
            <p style="color: #666; margin: 0 0 20px 0;">Apakah Anda yakin ingin mengembalikan buku ini?</p>
            <form id="kembaliForm" method="POST">
                @csrf
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="button" onclick="closeKembaliModal()" style="flex: 1; padding: 10px 16px; background: #e2e8f0; color: #7f8c8d; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif;">Batal</button>
                    <button type="submit" style="flex: 1; padding: 10px 16px; background: #31c36b; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif;">Kembalikan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Rating/Ulasan -->
    <div id="ratingModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2); max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto;">
            <h3 style="margin: 0 0 10px 0;"><i class="fas fa-star"></i> Berikan Rating & Ulasan</h3>
            <p style="color: #666; margin: 0 0 20px 0;" id="bukuJudulText"></p>
            <form id="ratingForm" method="POST">
                @csrf
                
                <div style="margin: 20px 0;">
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #7f8c8d; margin-bottom: 10px;">Rating</label>
                    <div style="display: flex; gap: 10px; font-size: 28px;">
                        <button type="button" class="star-btn" onclick="setRating(1)" data-rating="1" style="background: none; border: none; cursor: pointer; color: #ddd; transition: all 0.3s;">
                            <i class="fas fa-star"></i>
                        </button>
                        <button type="button" class="star-btn" onclick="setRating(2)" data-rating="2" style="background: none; border: none; cursor: pointer; color: #ddd; transition: all 0.3s;">
                            <i class="fas fa-star"></i>
                        </button>
                        <button type="button" class="star-btn" onclick="setRating(3)" data-rating="3" style="background: none; border: none; cursor: pointer; color: #ddd; transition: all 0.3s;">
                            <i class="fas fa-star"></i>
                        </button>
                        <button type="button" class="star-btn" onclick="setRating(4)" data-rating="4" style="background: none; border: none; cursor: pointer; color: #ddd; transition: all 0.3s;">
                            <i class="fas fa-star"></i>
                        </button>
                        <button type="button" class="star-btn" onclick="setRating(5)" data-rating="5" style="background: none; border: none; cursor: pointer; color: #ddd; transition: all 0.3s;">
                            <i class="fas fa-star"></i>
                        </button>
                    </div>
                    <input type="hidden" id="ratingInput" name="rating" value="0">
                </div>

                <div style="margin: 20px 0;">
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #7f8c8d; margin-bottom: 6px;">Komentar</label>
                    <textarea name="komentar" id="komentarText" style="width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 6px; font-family: 'Poppins', sans-serif; font-size: 13px; resize: vertical;" rows="4" placeholder="Bagikan pengalaman Anda membaca buku ini..." required></textarea>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="button" onclick="closeRatingModal()" style="flex: 1; padding: 10px 16px; background: #e2e8f0; color: #7f8c8d; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif;">Batal</button>
                    <button type="submit" style="flex: 1; padding: 10px 16px; background: #ffc107; color: #333; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif;">Simpan Ulasan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentRating = 0;
        let currentBukuId = 0;
        let currentRatingValue = 0;

        function openKembaliModal(peminjamanId) {
            document.getElementById('kembaliModal').style.display = 'flex';
            document.getElementById('kembaliForm').action = `/kembalikan/${peminjamanId}`;
        }

        function closeKembaliModal() {
            document.getElementById('kembaliModal').style.display = 'none';
        }

        function openRatingModal(bukuId, bukuJudul) {
            currentBukuId = bukuId;
            document.getElementById('ratingModal').style.display = 'flex';
            document.getElementById('bukuJudulText').innerText = `Buku: "${bukuJudul}"`;
            document.getElementById('ratingForm').action = `/buku/${bukuId}/ulasan`;
            currentRating = 0;
            resetStars();
        }

        function closeRatingModal() {
            document.getElementById('ratingModal').style.display = 'none';
            resetStars();
            document.getElementById('komentarText').value = '';
        }

        function setRating(rating) {
            currentRating = rating;
            document.getElementById('ratingInput').value = rating;
            updateStars(rating);
        }

        function updateStars(rating) {
            document.querySelectorAll('.star-btn').forEach((btn, index) => {
                if (index < rating) {
                    btn.style.color = '#ffc107';
                } else {
                    btn.style.color = '#ddd';
                }
            });
        }

        function resetStars() {
            document.querySelectorAll('.star-btn').forEach(btn => {
                btn.style.color = '#ddd';
            });
            document.getElementById('ratingInput').value = '0';
        }

        window.onclick = function(event) {
            const kembaliModal = document.getElementById('kembaliModal');
            const ratingModal = document.getElementById('ratingModal');
            
            if (event.target === kembaliModal) {
                closeKembaliModal();
            }
            if (event.target === ratingModal) {
                closeRatingModal();
            }
        }
    </script>
</body>
</html>