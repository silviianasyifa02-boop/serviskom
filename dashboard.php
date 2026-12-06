
<?php
session_start();

// Cek login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$id_user = (int) $_SESSION['id_user'];

// Menghitung total servis
$total = mysqli_query($koneksi,
    "SELECT COUNT(*) AS jumlah FROM tb_servis
     WHERE id_user = $id_user");
$total_servis = mysqli_fetch_assoc($total)['jumlah'];

// Servis diproses
$proses = mysqli_query($koneksi,
    "SELECT COUNT(*) AS jumlah FROM tb_servis
     WHERE id_user = $id_user AND status = 'Diproses'");
$total_proses = mysqli_fetch_assoc($proses)['jumlah'];

// Servis selesai
$selesai = mysqli_query($koneksi,
    "SELECT COUNT(*) AS jumlah FROM tb_servis
     WHERE id_user = $id_user AND status = 'Selesai'");
$total_selesai = mysqli_fetch_assoc($selesai)['jumlah'];

// Riwayat servis
$data = mysqli_query($koneksi,
    "SELECT * FROM tb_servis
     WHERE id_user = $id_user
     ORDER BY id_servis DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard ServisKom</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f6fb;
    color: #263653;
}

/* SIDEBAR */
.sidebar {
    width: 260px;
    height: 100vh;
    background: #173d78;
    color: white;
    position: fixed;
    padding: 25px 18px;
}

.logo {
    text-align: center;
    font-size: 25px;
    font-weight: bold;
    padding: 20px 0 35px;
    border-bottom: 1px solid #6680a5;
    margin-bottom: 25px;
}

.menu a {
    display: block;
    padding: 15px;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    margin-bottom: 8px;
}

.menu a:hover,
.menu .active {
    background: #315b94;
}

/* TOMBOL LOGOUT */
.menu a.btn-logout {
    display: block;
    background-color: #dc3545;
    color: white !important;
    padding: 13px 15px;
    border-radius: 8px;
    text-decoration: none;
    margin-top: 20px;
    text-align: left;
    font-weight: bold;
}

.menu a.btn-logout:hover {
    background-color: #b02a37;
}

/* KONTEN */
.main {
    margin-left: 260px;
    padding: 35px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.header h1 {
    color: #173d78;
    margin-bottom: 10px;
}

.header p {
    color: #718096;
}

/* KARTU */
.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 13px;
    border: 1px solid #e0e6f0;
}

.card h2 {
    font-size: 30px;
    color: #173d78;
    margin-bottom: 10px;
}

.card p {
    color: #718096;
}

/* PANEL */
.panel {
    background: white;
    padding: 25px;
    border-radius: 13px;
    border: 1px solid #e0e6f0;
    margin-bottom: 25px;
}

.panel h3 {
    margin-bottom: 18px;
    color: #173d78;
}

.btn {
    display: inline-block;
    background: #173d78;
    color: white;
    padding: 13px 20px;
    border-radius: 7px;
    text-decoration: none;
    margin-top: 15px;
}

/* TABEL */
table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #e5eaf2;
}

th {
    background: #edf2fa;
}

.status {
    background: #e1e9f5;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
}

/* RESPONSIVE */
@media(max-width: 800px) {
    .sidebar {
        width: 190px;
    }

    .main {
        margin-left: 190px;
        padding: 20px;
    }

    .cards {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 550px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .main {
        margin-left: 0;
        padding: 15px;
    }

    .header {
        gap: 10px;
    }

    .panel {
        overflow-x: auto;
    }

    table {
        min-width: 550px;
    }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">ServisKom</div>

    <div class="menu">
        <a href="dashboard.php" class="active"> Dashboard</a>
        <a href="ajukan_servis.php"> Ajukan Servis</a>
        <a href="riwayat_servis.php"> Riwayat Servis</a>
        <a href="profil.php">Profil Saya</a>

        <!-- LOGOUT -->
        <a href="logout.php" class="btn-logout">⇥ Logout</a>
    </div>
</div>

<!-- KONTEN UTAMA -->
<div class="main">

    <div class="header">
        <div>
            <h1>Dashboard</h1>
            <p>Selamat datang di ServisKom!</p>
        </div>
        <p>👤 Pelanggan</p>
    </div>

    <!-- RINGKASAN SERVIS -->
    <div class="cards">

        <div class="card">
            <h2><?= $total_servis; ?></h2>
            <p>Total Servis</p>
        </div>

        <div class="card">
            <h2><?= $total_proses; ?></h2>
            <p>Sedang Diproses</p>
        </div>

        <div class="card">
            <h2><?= $total_selesai; ?></h2>
            <p>Servis Selesai</p>
        </div>

    </div>

    <!-- AJUKAN SERVIS -->
    <div class="panel">
        <h3>Ajukan Servis Baru</h3>
        <p>Komputer kamu mengalami masalah?</p>

        <a href="ajukan_servis.php" class="btn">
            + Tambah Pengajuan Servis
        </a>
    </div>

    <!-- RIWAYAT SERVIS -->
    <div class="panel">
        <h3>Riwayat Servis Terbaru</h3>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Perangkat</th>
                <th>Jenis Perangkat</th>
                <th>Keluhan</th>
                <th>Status</th>
            </tr>

            <?php
            $no = 1;

            if (mysqli_num_rows($data) > 0) {
                while ($row = mysqli_fetch_assoc($data)) {
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama_perangkat']); ?></td>
                <td><?= htmlspecialchars($row['jenis_perangkat']); ?></td>
                <td><?= htmlspecialchars($row['keluhan']); ?></td>
                <td>
                    <span class="status">
                        <?= htmlspecialchars($row['status']); ?>
                    </span>
                </td>
            </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='5'>Belum ada data servis.</td></tr>";
            }
            ?>
        </table>
    </div>

</div>

</body>
</html>
