
<?php
session_start();
include 'koneksi.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $no_hp = $_POST['no_hp'];
    $password = $_POST['password'];

   $stmt = mysqli_prepare(
    $koneksi,
    "SELECT id_user, username, password, no_hp
     FROM tb_user
     WHERE username = ? AND no_hp = ?"
);

mysqli_stmt_bind_param($stmt, "ss", $username, $no_hp);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($hasil);

if ($user) {

    $cocok = password_verify($password, $user['password']);

    // Untuk akun lama yang belum di-hash
    if (!$cocok && $password === $user['password']) {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $update = mysqli_prepare(
            $koneksi,
            "UPDATE tb_user SET password = ? WHERE id_user = ?"
        );

        mysqli_stmt_bind_param(
            $update, "si", $hash, $user['id_user']
        );

        mysqli_stmt_execute($update);
        $cocok = true;
    }

    if ($cocok) {

        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];

        header("Location: dashboard.php");
        exit;

    } else {
        $pesan = "Password salah!";
    }

} else {
    $pesan = "Username atau nomor HP tidak ditemukan!";
}

if (password_verify($password, $user['password'])) {

        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];

        header("Location: dashboard.php");
        exit;

    } else {
        $pesan = "Username atau password salah!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login ServisKom</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #eef4ff;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.container {
    width: 850px;
    min-height: 500px;
    display: flex;
    background: white;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 35px rgba(0,0,0,0.10);
}

.left {
    width: 50%;
    background: linear-gradient(
        145deg,
        #1769d2,
        #0b3d91,
        #082b65
    );
    color: white;
    padding: 55px 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
/* BAGIAN KANAN */
.right {
    width: 50%;
    padding: 55px 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.logo {
    width: 85px;
    height: 85px;
    object-fit: contain;
    margin-bottom: 15px;
}

.right h2 {
    color: #1769d2;
    margin-bottom: 10px;
}

.subtitle {
    color: #777;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 18px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #333;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
}

input:focus {
    border-color: #1769d2;
}

button {
    width: 100%;
    padding: 13px;
    background: #1769d2;
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    font-size: 15px;
}

button:hover {
    background: #1055ad;
}

.pesan {
    color: red;
    margin-bottom: 15px;
    font-size: 14px;
}

.register {
    text-align: center;
    margin-top: 20px;
    color: #777;
    font-size: 14px;
}

.register a {
    color: #1769d2;
    text-decoration: none;
    font-weight: bold;
}

@media (max-width: 650px) {
    .container {
        flex-direction: column;
    }

    .left, .right {
        width: 100%;
        padding: 35px 25px;
    }
}
</style>
</head>

<body>

<div class="container">

   <!-- BAGIAN KIRI -->
<div class="left">
    <h1>ServisKom</h1>

    <p>
        Selamat Datang di ServisKom.
        Sistem pencatatan servis komputer
        yang mudah, praktis, dan terorganisir.
    </p>

    <img src="Logo ServisKom.png"
         alt="Logo ServisKom"
         class="logo-kiri">
</div>
    <!-- BAGIAN KANAN -->
    <div class="right">

        <h2>Login</h2>

        <p class="subtitle">
            Silakan masuk untuk melanjutkan.
        </p>

        <?php if ($pesan != "") { ?>
            <p class="pesan">
                <?php echo htmlspecialchars($pesan); ?>
            </p>
        <?php } ?>

        <form method="POST" action="">

            <div class="form-group">
                <label>Username</label>

                <input type="text"
                       name="username"
                       placeholder="Masukkan username"
                       required>
            </div>

            <div class="form-group">
                <label>Password</label>

                <input type="password"
                       name="password"
                       placeholder="Masukkan password"
                       required>
            </div>
            <div class="form-group">
              <input type="text" name="no_hp"
                placeholder="Nomor HP" required>
            </div>
            <button type="submit">
                Masuk
            </button>

        </form>

        <div class="register">
            Belum punya akun?
            <a href="register.php">Daftar sekarang</a>
        </div>

    </div>

</div>

</body>
</html>
