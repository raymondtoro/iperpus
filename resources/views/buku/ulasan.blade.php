<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan {{ $buku->judul }}</title>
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

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 32px;
            color: #a78bfa;
            font-weight: 700;
        }

        .btn-back {
            padding: 12px 24px;
            background: #999;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            background: #888;
            transform: translateY(-2px);
        }

        .book-header {
            background: white;
            padding: 25px;
            border-radius: 16px;
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        .book-header img {
            width: 150px;
            height: 220px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .book-info-header {
            flex: 1;
        }

        .book-info-header h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 5px;
        }

        .book-info-header .author {
            font-size: 14px;
            color: #999;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .rating-display {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .rating-display .stars {
            font-size: 18px;
            color: #ffc107;
        }

        .rating-display .score {
            font-size: 20px;
            font-weight: 700;
            color: #333;
        }

        .rating-display .count {
            font-size: 14px;
            color: #999;
        }

        .reviews-section {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        .reviews-section h3 {
            font-size: 20px;
            color: #333;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .review-item {
            padding: 20px;
            border: 1px solid #f0f0f0;
            border-radius: 12px;
            margin-bottom: 20px;
            transition: all 0.3s;
        }

        .review-item:hover {
            border-color: #c7d2fe;
            background: #f8f9ff;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
            gap: 15px;
        }

        .reviewer-info {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            flex: 1;
        }

        .reviewer-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #a78bfa 0%, #d8b4fe 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(167, 139, 250, 0.3);
        }

        .reviewer-details {
            flex: 1;
        }

        .reviewer-name {
            font-weight: 600;
            color: #333;
            font-size: 15px;
        }

        .review-rating {
            display: flex;
            gap: 4px;
            font-size: 14px;
        }

        .review-rating i {
            color: #ffc107;
        }

        .review-date {
            font-size: 12px;
            color: #ccc;
            margin-top: 4px;
        }

        .review-text {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 20px;
            opacity: 0.5;
            display: block;
        }

        .empty-state p {
            font-size: 16px;
        }

        @media (max-width: 600px) {
            .book-header {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .header {
                flex-direction: column;
                gap: 15px;
            }

            .header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-comments"></i> Ulasan Pembaca</h1>
            <a href="{{ route('detail-buku', $buku->id) }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali ke Detail
            </a>
        </div>

        <!-- BUKU INFO -->
        <div class="book-header">
            <img src="{{ asset(strpos($buku->cover, 'assets/') === 0 ? $buku->cover : 'assets/' . $buku->cover) }}" alt="{{ $buku->judul }}">
            <div class="book-info-header">
                <h2>{{ $buku->judul }}</h2>
                <div class="author">{{ $buku->penulis }}</div>
                
                <div class="rating-display">
    <div class="stars">
        @for ($i = 0; $i < 5; $i++)
            <i class="fa-solid fa-star{{ $i < round($ratingAverage) ? '' : '-empty' }}"></i>
        @endfor
    </div>
    <div class="score">{{ $ratingCount > 0 ? round($ratingAverage, 1) : '-' }}</div>
    <div class="count">({{ $ratingCount }} ulasan)</div>
</div>

                <div style="font-size: 14px; color: #666; line-height: 1.8;">
                    <div><strong>Penerbit:</strong> {{ $buku->penerbit ?? '-' }}</div>
                    <div><strong>Tahun Terbit:</strong> {{ $buku->tahun_terbit ?? '-' }}</div>
                    <div><strong>Halaman:</strong> {{ $buku->halaman ?? '-' }}</div>
                    <div><strong>Kategori:</strong> {{ $buku->kategori->nama_kategori ?? '-' }}</div>
                </div>
            </div>
        </div>

        <!-- REVIEWS -->
        <div class="reviews-section">
            <h3><i class="fas fa-comment-dots"></i> Ulasan Pembaca</h3>

            @if($ulasans->count() > 0)
                @foreach($ulasans as $ulasan)
                    @php
                        $stars = $ulasan->rating;
                    @endphp
                    <div class="review-item">
                        <div class="review-header">
                            <div class="reviewer-info">
                                <div class="reviewer-avatar">{{ $ulasan->inisial }}</div>
                                <div class="reviewer-details">
                                    <div class="reviewer-name">{{ $ulasan->nama_pemberi }}</div>
                                    <div class="review-rating">
                                        @for ($i = 0; $i < $stars; $i++)
                                            <i class="fa-solid fa-star"></i>
                                        @endfor
                                        @for ($i = $stars; $i < 5; $i++)
                                            <i class="fa-regular fa-star"></i>
                                        @endfor
                                    </div>
                                    <div class="review-date">{{ $ulasan->tanggal->format('d M Y H:i') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="review-text">
                            {{ $ulasan->komentar }}
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state" style="padding: 40px 20px;">
                    <i class="fas fa-inbox"></i>
                    <p style="margin-top: 15px;">Belum ada ulasan untuk buku ini</p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
