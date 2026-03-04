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
        $telepon = $_POST['telepon'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        
        if (empty($nama) || empty($telepon) || empty($email) || empty($password)) {
            die("Semua field wajib diisi.");
        }

        
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        try {
            
            $stmtCheckEmail = $pdo->prepare("SELECT email FROM satgas WHERE email = :email");
            $stmtCheckEmail->bindParam(':email', $email);
            $stmtCheckEmail->execute();

            if ($stmtCheckEmail->rowCount() > 0) {
                die("Email sudah terdaftar.");
            }

            
            $stmt = $pdo->prepare("INSERT INTO satgas (nama, no_telepon, email, password)
                                VALUES (:nama, :telepon, :email, :password)");
            $stmt->bindParam(':nama', $nama);
            $stmt->bindParam(':telepon', $telepon);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->execute();

            echo "✅ Pendaftaran SATGAS berhasil. <a href='/satgas/login_stgs.html'>Kembali ke Login</a>";
            exit();

        } catch (PDOException $e) {
            die("❌ Terjadi kesalahan saat mendaftar: " . $e->getMessage());
        }
    } else {
        
        header("Location: ../../html/satgas/daftar_stgs.html");
        exit();
    }
    ?>
