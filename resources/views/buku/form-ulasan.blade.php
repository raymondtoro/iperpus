<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beri Rating - {{ $buku->judul }}</title>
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
            max-width: 600px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 28px;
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

        .form-container {
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        .book-display {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-bottom: 1px solid #f0f0f0;
        }

        .book-display img {
            width: 100px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .book-details {
            flex: 1;
        }

        .book-details h2 {
            font-size: 18px;
            color: #333;
            margin-bottom: 5px;
        }

        .book-details .author {
            font-size: 13px;
            color: #999;
            margin-bottom: 10px;
        }

        .book-details .desc {
            font-size: 12px;
            color: #666;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 12px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .star-rating {
            display: flex;
            gap: 20px;
            font-size: 40px;
        }

        .star-rating i {
            color: #ddd;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .star-rating i:hover,
        .star-rating i.active {
            color: #ffc107;
            transform: scale(1.1);
        }

        .rating-value {
            margin-top: 12px;
            font-size: 14px;
            color: #999;
            font-weight: 600;
        }

        textarea {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            resize: vertical;
            min-height: 150px;
            transition: all 0.3s;
        }

        textarea:focus {
            outline: none;
            border-color: #a78bfa;
            box-shadow: 0 0 0 3px rgba(167, 139, 250, 0.1);
        }

        .form-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-cancel {
            background: #f5f5f5;
            color: #333;
            border: 1px solid #ddd;
        }

        .btn-cancel:hover {
            background: #efefef;
        }

        .btn-submit {
            background: linear-gradient(135deg, #a78bfa 0%, #d8b4fe 100%);
            color: white;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(167, 139, 250, 0.3);
        }

        .disclaimer {
            background: #f8f9ff;
            padding: 15px;
            border-radius: 8px;
            font-size: 12px;
            color: #666;
            margin-bottom: 25px;
            border-left: 4px solid #a78bfa;
        }

        @media (max-width: 600px) {
            .header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .form-container {
                padding: 25px;
            }

            .book-display {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-star"></i> Beri Rating</h1>
            <a href="{{ route('buku.dipinjam') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="form-container">
            <!-- Book Info -->
            <div class="book-display">
                <img src="{{ asset(strpos($buku->cover, 'assets/') === 0 ? $buku->cover : 'assets/' . $buku->cover) }}" alt="{{ $buku->judul }}">
                <div class="book-details">
                    <h2>{{ $buku->judul }}</h2>
                    <div class="author">{{ $buku->penulis }}</div>
                    <div class="desc">{{ Str::limit($buku->deskripsi, 100) }}</div>
                </div>
            </div>

            <!-- Disclaimer -->
            <div class="disclaimer">
                <i class="fas fa-info-circle"></i> Ulasan Anda akan membantu pembaca lain menemukan buku yang tepat. Silakan jujur dan objektif dalam memberikan rating.
            </div>

            <!-- Rating Form -->
            <form method="POST" action="{{ route('ulasan.store', $buku->id) }}">
                @csrf

                <!-- Star Rating -->
                <div class="form-group">
                    <label><i class="fas fa-star"></i> Berikan Rating</label>
                    <div class="star-rating" id="starRating">
                        <i class="fas fa-star" data-rating="1"></i>
                        <i class="fas fa-star" data-rating="2"></i>
                        <i class="fas fa-star" data-rating="3"></i>
                        <i class="fas fa-star" data-rating="4"></i>
                        <i class="fas fa-star" data-rating="5"></i>
                    </div>
                    <input type="hidden" id="ratingInput" name="rating" value="0">
                    <div class="rating-value">Rating: <span id="ratingText">0</span>/5</div>
                </div>

                <!-- Comment -->
                <div class="form-group">
                    <label><i class="fas fa-comment"></i> Ulasan (Wajib)</label>
                    <textarea name="komentar" placeholder="Tuliskan pengalaman Anda membaca buku ini. Apa yang Anda suka? Apa yang perlu diperbaiki?" required></textarea>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <a href="{{ route('buku.dipinjam') }}" class="btn btn-cancel">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-submit" id="submitBtn" disabled>
                        <i class="fas fa-check"></i> Kirim Rating
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const stars = document.querySelectorAll('.star-rating i');
        const ratingInput = document.getElementById('ratingInput');
        const ratingText = document.getElementById('ratingText');
        const submitBtn = document.getElementById('submitBtn');

        stars.forEach(star => {
            star.addEventListener('click', () => {
                const rating = star.getAttribute('data-rating');
                ratingInput.value = rating;
                ratingText.textContent = rating;
                submitBtn.disabled = false;

                // Update star colors
                stars.forEach(s => {
                    if (s.getAttribute('data-rating') <= rating) {
                        s.classList.add('active');
                    } else {
                        s.classList.remove('active');
                    }
                });
            });

            // Hover effect
            star.addEventListener('mouseenter', () => {
                const hoverRating = star.getAttribute('data-rating');
                stars.forEach(s => {
                    if (s.getAttribute('data-rating') <= hoverRating) {
                        s.style.color = '#ffc107';
                    } else {
                        s.style.color = '#ddd';
                    }
                });
            });
        });

        // Reset on mouse leave
        document.getElementById('starRating').addEventListener('mouseleave', () => {
            const currentRating = ratingInput.value;
            stars.forEach(star => {
                if (star.getAttribute('data-rating') <= currentRating) {
                    star.style.color = '#ffc107';
                } else {
                    star.style.color = '#ddd';
                }
            });
        });
    </script>
</body>
</html>
