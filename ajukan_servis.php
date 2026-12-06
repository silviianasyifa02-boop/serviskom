<?php
session_start();
include 'koneksi.php';

// Pastikan pelanggan sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";

if (isset($_POST['submit'])) {
    $id_user = $_SESSION['id_user'];
    $nama = trim($_POST['nama_perangkat']);
    $jenis = $_POST['jenis_perangkat'];
    $keluhan = trim($_POST['keluhan']);

    if ($nama == "" || $jenis == "" || $keluhan == "") {
        $pesan = "Semua kolom wajib diisi!";
    } else {
        $query = "INSERT INTO tb_servis
                  (id_user, nama_perangkat, jenis_perangkat, keluhan, status)
                  VALUES (?, ?, ?, ?, 'Menunggu')";
        
        $stmt = mysqli_prepare($koneksi, $query);

        mysqli_stmt_bind_param(
            $stmt, "isss",
            $id_user, $nama, $jenis, $keluhan
        );

       if (mysqli_stmt_execute($stmt)) {
    header("Location: berhasil.php");
    exit;
} else {
    echo "Pengajuan gagal dikirim!";
}
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ajukan Servis - ServisKom</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        h2 {
            color: #193f73;
            margin-top: 0;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 8px;
            font-weight: bold;
            color: #344054;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            box-sizing: border-box;
            font-size: 14px;
        }

        textarea {
            height: 120px;
            resize: vertical;
        }

        button {
            margin-top: 22px;
            background: #193f73;
            color: white;
            border: none;
            padding: 13px 20px;
            border-radius: 7px;
            cursor: pointer;
        }

        button:hover {
            background: #28558e;
        }

        .kembali {
            display: inline-block;
            margin-left: 10px;
            color: #193f73;
            text-decoration: none;
        }

        .pesan {
            color: #c0392b;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Ajukan Servis Baru</h2>
    <p>Silakan isi data perangkat yang ingin diperbaiki.</p>

    <?php if ($pesan != ""): ?>
        <div class="pesan">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Nama Perangkat</label>
        <input type="text"
               name="nama_perangkat"
               placeholder="Contoh: ASUS VivoBook"
               required>

        <label>Jenis Perangkat</label>
        <select name="jenis_perangkat" required>
            <option value="">-- Pilih Jenis Perangkat --</option>
            <option value="Laptop">Laptop</option>
            <option value="Komputer">Komputer</option>
            <option value="Printer">Printer</option>
            <option value="Lainnya">Lainnya</option>
        </select>

        <label>Keluhan / Kerusakan</label>
        <textarea name="keluhan"
                  placeholder="Jelaskan kerusakan perangkat..."
                  required></textarea>

        <button type="submit" name="submit">
            Kirim Pengajuan
        </button>

        <a href="dashboard.php" class="kembali">
            Kembali
        </a>

    </form>

</div>

</body>
</html>