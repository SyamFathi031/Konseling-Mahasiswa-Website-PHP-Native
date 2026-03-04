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

    $stmt = $pdo->prepare("SELECT id_satgas AS id, nama, email, no_telepon, password FROM satgas WHERE email = :username OR no_telepon = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $user = $stmt->fetch();

    if ($user) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama_satgas'] = $user['nama'];
            header("Location: $baseUrl/satgas/dashboard_stgs.html");
            exit();
        } else {
            $error = "Password salah.";
        }
    } else {
        $error = "Email atau No. Telepon tidak ditemukan.";
    }

    if (isset($error)) {
        echo "<p style='color:red;'>$error</p>";
        echo "<p><a href='../../html/satgas/login_stgs.html'>Kembali ke halaman login</a></p>";
    }
} else {
    header("Location: ../../html/satgas/login_stgs.html");
    exit();
}
?>
