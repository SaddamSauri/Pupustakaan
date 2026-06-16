<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form User & Profile</title>

    <style>
        body {
            background: #f2f6fc;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .form-container {
            width: 450px;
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
            margin-bottom: 5px;
            margin-top: 15px;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
            font-size: 14px;
            transition: 0.3s;
        }

        input:focus {
            border-color: #4a8dff;
            box-shadow: 0 0 6px rgba(0,123,255,0.3);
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
    <h2>Input User & Profile</h2>

    <form method="POST" action="/user/store">
        @csrf

        <label>Nama</label>
        <input type="text" name="name" placeholder="Masukkan nama">

        <label>Email</label>
        <input type="email" name="email" placeholder="Masukkan email">

        <label>Alamat</label>
        <input type="text" name="alamat" placeholder="Masukkan alamat">

        <label>Telepon</label>
        <input type="text" name="telepon" placeholder="Masukkan nomor telepon">

        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir">

        <button type="submit">Simpan Data</button>
    </form>
</div>

</body>
</html>
