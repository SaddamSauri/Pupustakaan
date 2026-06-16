<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku</title>

    <style>
        body {
            background: #eef2f7;
            margin: 0;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-top: 10px;
            font-size: 28px;
            color: #333;
        }

        .book-list {
            width: 900px;
            margin: 30px auto;
        }

        .book-card {
            background: #fff;
            padding: 20px;
            border-radius: 14px;
            margin-bottom: 18px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .book-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }

        .book-title {
            font-size: 20px;
            font-weight: bold;
            color: #1e2a47;
            margin-bottom: 8px;
        }

        .info {
            margin: 6px 0;
            color: #555;
            font-size: 15px;
        }

        .categories span {
            background: #4a8dff;
            color: #fff;
            border-radius: 6px;
            padding: 4px 10px;
            margin-right: 4px;
            font-size: 13px;
            display: inline-block;
        }

        .detail-btn {
            display: inline-block;
            margin-top: 12px;
            background: #4a8dff;
            padding: 10px 18px;
            border-radius: 8px;
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .detail-btn:hover {
            background: #1e74ff;
            transform: translateY(-2px);
        }

        .empty {
            text-align: center;
            color: #888;
            font-style: italic;
            margin-top: 50px;
        }
    </style>
</head>

<body>

<h2>Daftar Buku</h2>

<div class="book-list">

    @forelse($books as $book)
        <div class="book-card">

            <div class="book-title">{{ $book->judul }}</div>

            <div class="info">
                <strong>Kategori:</strong><br>
                <div class="categories">
                    @foreach($book->categories as $cat)
                        <span>{{ $cat->nama }}</span>
                    @endforeach
                </div>
            </div>

            <div class="info">
                <strong>Jumlah Peminjaman:</strong> {{ $book->loans->count() }}
            </div>

            <a class="detail-btn" href="/books/{{ $book->id }}">Lihat Detail</a>

        </div>
    @empty
        <div class="empty">Belum ada data buku.</div>
    @endforelse

</div>

</body>
</html>
