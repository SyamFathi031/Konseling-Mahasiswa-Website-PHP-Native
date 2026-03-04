<?php
$host = "localhost";
$user = "bkuser";   // ganti kalau pakai user lain
$pass = "12345";       // password MySQL kamu
$db   = "bk_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
