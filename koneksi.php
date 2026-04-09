<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "cleanhub_db"; // GANTI DARI db_cleanhub MENJADI cleanhub_db

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>