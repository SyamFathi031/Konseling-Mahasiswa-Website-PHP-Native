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

        $stmt = $pdo->prepare("SELECT id_instansi AS id, nama_instansi, email_instansi, nip_instansi, no_telepon_instansi, password_instansi 
                            FROM instansi 
                            WHERE email_instansi = :username OR nip_instansi = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch();

        if ($user) {
            if (password_verify($password, $user['password_instansi'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama_instansi'] = $user['nama_instansi'];
                header("Location: $baseUrl/instansi/dashboard.html");
                exit();
            } else {
                $error = "Password salah.";
            }
        } else {
            $error = "Email atau NIP tidak ditemukan.";
        }

        if (isset($error)) {
            echo "<p style='color:red;'>$error</p>";
            echo "<p><a href='../../html/instansi/login_instansi.html'>Kembali ke halaman login</a></p>";
        }
    } else {
        header("Location: ../../html/instansi/login_instansi.html");
        exit();
    }
    ?>
