
<?php
require_once __DIR__ . '/../config/koneksi.php';

// Proses logout harus dijalankan terlebih dahulu
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();

    header("Location: login.php");
    exit;
}

// Jika admin sudah login, arahkan ke dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Username dan password wajib diisi.";
    } else {
        $query = "SELECT id_admin, username, password, nama_admin
                  FROM admin
                  WHERE username = ?
                  LIMIT 1";

        $stmt = mysqli_prepare($conn, $query);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $admin = mysqli_fetch_assoc($result);

            mysqli_stmt_close($stmt);

            if ($admin && password_verify($password, $admin['password'])) {
                session_regenerate_id(true);

                $_SESSION['admin_id'] = $admin['id_admin'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_nama'] = $admin['nama_admin'];

                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Username atau password tidak sesuai.";
            }
        } else {
            $error = "Terjadi kesalahan saat memproses login.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - BloomCraft</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-page">
    <div class="login-box">
        <div class="login-header">
            <i class="fa-solid fa-spa"></i>
            <h1>BloomCraft Admin</h1>
            <p>Masuk untuk mengelola produk dan pesanan buket</p>
        </div>

        <?php if ($error): ?>
            <div class="alert-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="admin-form">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                       class="form-control" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       class="form-control" required>
            </div>

            <button type="submit" class="btn-primary-admin btn-full">
                <i class="fa-solid fa-right-to-bracket"></i> Masuk
            </button>
        </form>

        <div class="login-footer">
            <a href="../index.php">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali ke Halaman Pelanggan
            </a>
        </div>
    </div>
</body>
</html>
