<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

$query = mysqli_prepare(
    $koneksi,
    "SELECT id_user, username, no_hp FROM tb_user WHERE username = ?"
);

mysqli_stmt_bind_param($query, "s", $username);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("Data pengguna tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya - ServisKom</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            margin: 0;
            padding: 40px;
        }

        .profil {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #ddd;
        }

        h2 {
            color: #193f73;
        }

        .avatar {
            width: 90px;
            height: 90px;
            background: #193f73;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            margin: 20px auto;
        }

        .data {
            background: #f4f6fb;
            padding: 15px;
            margin-top: 15px;
            border-radius: 8px;
        }

        .data p {
            margin: 5px 0;
            color: #193f73;
            font-weight: bold;
        }

        a {
            display: inline-block;
            margin-top: 25px;
            background: #193f73;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 7px;
        }
    </style>
</head>

<body>

<div class="profil">

    <h2>Profil Saya</h2>
    <p>Informasi akun ServisKom kamu.</p>

    <div class="avatar">
        <?= strtoupper(substr($user['username'], 0, 1)) ?>
    </div>

    <div class="data">
        <p>ID Pengguna</p>
        <?= htmlspecialchars($user['id_user']) ?>
    </div>

    <div class="data">
        <p>Username</p>
        <?= htmlspecialchars($user['username']) ?>
    </div>

    <div class="data">
        <p>Nomor HP</p>
        <?= htmlspecialchars($user['no_hp']) ?>
    </div>

    <a href="dashboard.php">Kembali ke Dashboard</a>

</div>

</body>
</html>