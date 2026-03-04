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
        $nama_instansi = $_POST['nama_instansi'];
        $nip_instansi = $_POST['nip_instansi'];
        $no_telepon_instansi = $_POST['no_telepon_instansi'];
        $email_instansi = $_POST['email_instansi'];
        $password_instansi = $_POST['password_instansi'];

        if (empty($nama_instansi) || empty($nip_instansi) || empty($no_telepon_instansi) || empty($email_instansi) || empty($password_instansi)) {
            die("❌ Semua field wajib diisi.");
        }

        $hashedPassword = password_hash($password_instansi, PASSWORD_BCRYPT);

        try {
            $stmtCheck = $pdo->prepare("SELECT 1 FROM instansi WHERE email_instansi = :email OR nip_instansi = :nip");
            $stmtCheck->execute([
                ':email' => $email_instansi,
                ':nip' => $nip_instansi
            ]);

            if ($stmtCheck->rowCount() > 0) {
                die("⚠️ NIP atau email sudah terdaftar.");
            }

            $stmt = $pdo->prepare("INSERT INTO instansi (nama_instansi, nip_instansi, email_instansi, password_instansi, no_telepon_instansi)
                                VALUES (:nama, :nip, :email, :password, :telepon)");
            $stmt->execute([
                ':nama' => $nama_instansi,
                ':nip' => $nip_instansi,
                ':email' => $email_instansi,
                ':password' => $hashedPassword,
                ':telepon' => $no_telepon_instansi
            ]);

            echo "✅ Pendaftaran instansi berhasil. <a href='/instansi/login_instansi.html'>Kembali ke Login</a>";
            exit();

        } catch (PDOException $e) {
            die("❌ Terjadi kesalahan saat mendaftar: " . $e->getMessage());
        }
    } else {

        header("Location: ../../html/instansi/daftar_instansi.html");
        exit();
    }
    ?>
