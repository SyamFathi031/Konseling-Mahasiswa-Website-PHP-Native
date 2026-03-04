<?php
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
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jurusan = $_POST['jurusan'];
    $prodi = $_POST['prodi'];
    $kelas = $_POST['kelas'];
    $telepon = $_POST['telepon'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $password = $_POST['password'];

    if (empty($nama) || empty($nim) || empty($email) || empty($password)) {
        die("Semua field wajib diisi.");
    }

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    try {
        $stmtCheckNim = $pdo->prepare("SELECT nim FROM mahasiswa WHERE nim = :nim");
        $stmtCheckNim->bindParam(':nim', $nim);
        $stmtCheckNim->execute();
        if ($stmtCheckNim->rowCount() > 0) {
            die("NIM sudah terdaftar.");
        }

        $stmtCheckEmail = $pdo->prepare("SELECT email FROM mahasiswa WHERE email = :email");
        $stmtCheckEmail->bindParam(':email', $email);
        $stmtCheckEmail->execute();
        if ($stmtCheckEmail->rowCount() > 0) {
            die("Email sudah terdaftar.");
        }

        $stmt = $pdo->prepare("INSERT INTO mahasiswa (nama, nim, jurusan, prodi, kelas, no_telepon, email, alamat, password) VALUES (:nama, :nim, :jurusan, :prodi, :kelas, :telepon, :email, :alamat, :password)");
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':nim', $nim);
        $stmt->bindParam(':jurusan', $jurusan);
        $stmt->bindParam(':prodi', $prodi);
        $stmt->bindParam(':kelas', $kelas);
        $stmt->bindParam(':telepon', $telepon);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':alamat', $alamat);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->execute();

        echo "Pendaftaran berhasil. Silakan <a href='/mhs/login_mhs.html'>login</a>.";
        exit();

    } catch (PDOException $e) {
        die("Terjadi kesalahan saat mendaftar: " . $e->getMessage());
    }
} else {
    header("Location: ../mhs/daftar.html");
    exit();
}
?>