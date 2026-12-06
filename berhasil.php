
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Berhasil - ServisKom</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            width: 350px;
            padding: 35px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 5px 20px #ddd;
        }

        .icon {
            font-size: 65px;
            color: #28a745;
        }

        h2 {
            color: #222;
        }

        p {
            color: #777;
            line-height: 1.6;
        }

        .status {
            background: #fff3cd;
            color: #856404;
            padding: 10px;
            border-radius: 8px;
            margin: 20px 0;
        }

        a {
            display: block;
            background: #3157d5;
            color: white;
            padding: 13px;
            border-radius: 8px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="icon">✓</div>

    <h2>Pengajuan Berhasil!</h2>

    <p>
        Terima kasih telah menggunakan ServisKom.
        Pengajuan servis kamu berhasil dikirim.
    </p>

    <div class="status">
        Status: Menunggu Konfirmasi
    </div>

    <p>
        Admin akan memeriksa pengajuan servis kamu.
    </p>

    <a href="dashboard.php">Kembali ke Dashboard</a>

</div>

</body>
</html>
