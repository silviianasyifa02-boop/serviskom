
<?php
include 'koneksi.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $no_hp = trim($_POST['no_hp']);
    $password = $_POST['password'];

    // Cek username atau nomor HP
    $cek = mysqli_prepare(
        $koneksi,
        "SELECT id_user FROM tb_user
         WHERE username = ? OR no_hp = ?"
    );

    mysqli_stmt_bind_param($cek, "ss", $username, $no_hp);
    mysqli_stmt_execute($cek);

    $hasil = mysqli_stmt_get_result($cek);

    if (mysqli_num_rows($hasil) > 0) {

        $pesan = "Username atau nomor HP sudah digunakan!";

    } else {

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO tb_user (username, no_hp, password)
             VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt, "sss",
            $username, $no_hp, $password_hash
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: login.php?daftar=berhasil");
            exit;
        } else {
            $pesan = "Pendaftaran gagal!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Daftar - ServisKom</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f3f5fb;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.container {
    background: white;
    width: 380px;
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08);
}

h2 {
    text-align: center;
    color: #3157d5;
    margin-bottom: 10px;
}

.deskripsi {
    text-align: center;
    color: #777;
    font-size: 14px;
    margin-bottom: 25px;
}

input {
    width: 100%;
    padding: 13px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
}

input:focus {
    border-color: #3157d5;
}

button {
    width: 100%;
    padding: 13px;
    background: #3157d5;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
}

button:hover {
    background: #2444b5;
}

.pesan {
    color: #dc3545;
    text-align: center;
    font-size: 13px;
    margin-bottom: 15px;
}

.login {
    text-align: center;
    margin-top: 20px;
    font-size: 14px;
}

a {
    color: #3157d5;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="container">

    <h2>ServisKom</h2>

    <p class="deskripsi">Buat akun baru kamu</p>

    <?php if ($pesan != "") { ?>
        <div class="pesan">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php } ?>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Username"
               required>

        <input type="text"
               name="no_hp"
               placeholder="Nomor HP"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <button type="submit">Daftar Sekarang</button>

    </form>

    <div class="login">
        Sudah punya akun?
        <a href="login.php">Login</a>
    </div>

</div>

</body>
</html>
