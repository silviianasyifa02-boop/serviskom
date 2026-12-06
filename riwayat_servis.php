
<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$id_user = (int) $_SESSION['id_user'];

// Mengambil riwayat servis pelanggan
$data = mysqli_query($koneksi,
    "SELECT * FROM tb_servis
     WHERE id_user = $id_user
     ORDER BY id_servis DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Servis - ServisKom</title>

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
    width: 250px;
    height: 100vh;
    background: #173d78;
    position: fixed;
    padding: 25px 18px;
    color: white;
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

.menu .btn-logout {
    background: #dc3545;
    margin-top: 20px;
}

/* KONTEN */
.main {
    margin-left: 250px;
    padding: 35px;
}

.header {
    margin-bottom: 30px;
}

.header h1 {
    color: #173d78;
    margin-bottom: 10px;
}

.header p {
    color: #718096;
}

/* PANEL */
.panel {
    background: white;
    padding: 25px;
    border-radius: 13px;
    border: 1px solid #e0e6f0;
}

.panel h3 {
    color: #173d78;
    margin-bottom: 20px;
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
    color: #173d78;
}

.status {
    display: inline-block;
    background: #e1e9f5;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 12px;
}

/* RESPONSIVE */
@media(max-width: 700px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .main {
        margin-left: 0;
        padding: 15px;
    }

    .panel {
        overflow-x: auto;
    }

    table {
        min-width: 650px;
    }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">ServisKom</div>

    <div class="menu">
        <a href="dashboard.php"> Dashboard</a>
        <a href="ajukan_servis.php"> Ajukan Servis</a>
        <a href="riwayat_servis.php" class="active"> Riwayat Servis</a>
        <a href="profil.php"> Profil Saya</a>
        <a href="logout.php" class="btn-logout">⇥ Logout</a>
    </div>
</div>

<!-- KONTEN UTAMA -->
<div class="main">

    <div class="header">
        <h1>Riwayat Servis</h1>
        <p>Catatan seluruh pengajuan servis komputer kamu.</p>
    </div>

    <div class="panel">
        <h3>Riwayat Pengerjaan Servis</h3>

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

            if ($data && mysqli_num_rows($data) > 0) {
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
                echo "<tr><td colspan='5'>Belum ada riwayat servis.</td></tr>";
            }
            ?>
        </table>
    </div>

</div>

</body>
</html>
