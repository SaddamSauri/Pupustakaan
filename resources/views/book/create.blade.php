<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Input Buku</title>

    <style>
        body {
            background: #f0f4fa;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .form-container {
            width: 480px;
            margin: 40px auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        label {
            font-weight: bold;
            color: #444;
            display: block;
            margin-bottom: 6px;
            margin-top: 15px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #cfcfcf;
            outline: none;
            font-size: 14px;
            transition: 0.3s;
            background: #fafbff;
        }

        input:focus,
        select:focus {
            border-color: #4a8dff;
            box-shadow: 0 0 6px rgba(74, 141, 255, 0.4);
        }

        select[multiple] {
            height: 120px;
            cursor: pointer;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 12px;
            background: #4a8dff;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover {
            background: #1e74ff;
            transform: translateY(-2px);
        }
    </style>
</head>

<body>

<div class="form-container">
    <h2>Input Data Buku</h2>

    <form method="POST" action="/books/store">
        @csrf

        <label>Judul Buku</label>
        <input type="text" name="judul" placeholder="Masukkan judul buku">

        <label>Penulis</label>
        <input type="text" name="penulis" placeholder="Nama penulis buku">

        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit" placeholder="contoh: 2020">

        <label>Kategori Buku</label>
        <select name="categories[]" multiple>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->nama }}</option>
            @endforeach
        </select>



        <button type="submit">Simpan Buku</button>
    </form>
</div>

</body>
</html>
