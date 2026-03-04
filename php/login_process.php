<?php
session_start();

$host = 'localhost';
$dbname = 'bk_db';
$user = 'bkuser';
$password_db = '12345';

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=bk_db;charset=utf8mb4",
        "bkuser",
        "12345"
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT id_mahasiswa AS id, nim, email, password, nama FROM mahasiswa WHERE nim = :username OR email = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $user = $stmt->fetch();

    if ($user) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama_mahasiswa'] = $user['nama'];
            header("Location: $baseUrl/mhs/beranda.html");
            exit();
        } else {
            $error = "Password salah.";
        }
    } else {
        $error = "NIM atau Email tidak ditemukan.";
    }

    if (isset($error)) {
        echo "<p style='color:red;'>$error</p>";
        echo "<p><a href='/mhs/login_mhs.html'>Kembali ke halaman login</a></p>";
    }
} else {
    header("Location: /mhs/login_mhs.html");
    exit();
}
?>