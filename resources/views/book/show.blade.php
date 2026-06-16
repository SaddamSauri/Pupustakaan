<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Buku</title>

    <style>
        body {
            background: #eef2f7;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .container {
            width: 850px;
            margin: 40px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        h2 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #22314f;
        }

        .info {
            margin: 8px 0;
            font-size: 16px;
            color: #444;
        }

        .section-title {
            margin-top: 25px;
            font-size: 20px;
            color: #1e2a47;
            border-left: 5px solid #4a8dff;
            padding-left: 10px;
        }

        .categories span {
            background: #4a8dff;
            color: white;
            padding: 6px 12px;
            border-radius: 8px;
            margin-right: 6px;
            font-size: 13px;
            display: inline-block;
        }

        .loan-card {
            background: #f8faff;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 12px;
            border-left: 5px solid #4a8dff;
            box-shadow: 0 3px 10px rgba(0,0,0,0.07);
        }

        .loan-card p {
            margin: 5px 0;
            font-size: 15px;
            color: #444;
        }

        .no-data {
            background: #fff0f0;
            color: #c43a3a;
            padding: 15px;
            border-radius: 10px;
            margin-top: 10px;
            text-align: center;
            font-style: italic;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            background: #4a8dff;
            padding: 12px 18px;
            color: white;
            border-radius: 8px;
            font-size: 15px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #1e74ff;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="container">

    <h2>{{ $book->judul }}</h2>

    <p class="info"><strong>Penulis:</strong> {{ $book->penulis }}</p>
    <p class="info"><strong>Tahun Terbit:</strong> {{ $book->tahun_terbit }}</p>

    <div class="section-title">Kategori</div>
    <div class="categories">
        @foreach($book->categories as $cat)
            <span>{{ $cat->nama }}</span>
        @endforeach
    </div>

    <div class="section-title">Riwayat Peminjaman</div>

    @forelse($book->loans as $loan)
        <div class="loan-card">
            <p><strong>Peminjam:</strong> {{ $loan->user->name }}</p>
            <p><strong>Tanggal Pinjam:</strong> {{ $loan->tanggal_pinjam }}</p>
            <p><strong>Tanggal Kembali:</strong> {{ $loan->tanggal_kembali ?? 'Belum dikembalikan' }}</p>
        </div>
    @empty
        <div class="no-data">Belum ada riwayat peminjaman.</div>
    @endforelse

    <a href="/books" class="back-btn">← Kembali ke Daftar Buku</a>

</div>

</body>
</html>
