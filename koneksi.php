
<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_serviskom");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
