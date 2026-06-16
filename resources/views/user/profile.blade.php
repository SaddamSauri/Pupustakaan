<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profil User</title>

    <style>
        body {
            background: #f2f6fc;
            font-family: Arial, sans-serif;
            padding: 30px;
            margin: 0;
        }

        .profile-container {
            width: 480px;
            margin: 40px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        .info-group {
            margin-bottom: 15px;
        }

        .info-label {
            font-weight: bold;
            color: #555;
            display: block;
        }

        .info-value {
            font-size: 16px;
            color: #333;
            margin-top: 5px;
            padding: 10px;
            background: #f8faff;
            border-radius: 10px;
            border-left: 4px solid #4a8dff;
        }

        .back-btn {
            display: block;
            margin-top: 20px;
            text-align: center;
            padding: 12px;
            background: #4a8dff;
            color: white;
            text-decoration: none;
            border-radius: 10px;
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

<div class="profile-container">
    <h2>Profil User</h2>

    <div class="info-group">
        <span class="info-label">Nama</span>
        <div class="info-value">{{ $user->name }}</div>
    </div>

    <div class="info-group">
        <span class="info-label">Email</span>
        <div class="info-value">{{ $user->email }}</div>
    </div>

    <div class="info-group">
        <span class="info-label">Alamat</span>
        <div class="info-value">{{ $user->profile->alamat }}</div>
    </div>

    <div class="info-group">
        <span class="info-label">Telepon</span>
        <div class="info-value">{{ $user->profile->telepon }}</div>
    </div>

    <div class="info-group">
        <span class="info-label">Tanggal Lahir</span>
        <div class="info-value">{{ $user->profile->tanggal_lahir }}</div>
    </div>

    <a href="/user" class="back-btn">← Kembali</a>
</div>

</body>
</html>
