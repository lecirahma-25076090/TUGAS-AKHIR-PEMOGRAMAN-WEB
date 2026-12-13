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
    <link rel="stylesheet" href="../assets/css/admin.css?v=111">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
</head>
<body class="split-login-body">
    <!-- Gelembung Bokeh Soft Rose Bergerak -->
    <div class="bg-bokeh-layer">
        <div class="bokeh-circle"></div>
        <div class="bokeh-circle"></div>
        <div class="bokeh-circle"></div>
        <div class="bokeh-circle"></div>
        <div class="bokeh-circle"></div>
    </div>

    <!-- Kartu Split-Screen Utama -->
    <div class="split-login-card">
        <!-- SISI KIRI: GAMBAR BUNGA LILY DARI FOLDER IMAGES & GELOMBANG -->
        <div class="split-left-art">
            <div class="art-brand anim-from-top-left">
                <div class="art-brand-icon">
                    <i class="fa-solid fa-spa"></i>
                </div>
                <div class="art-brand-text">
                    <strong>BLOOMCRAFT</strong>
                    <span>Floral Studio & Admin</span>
                </div>
            </div>

            <div class="art-center-stage anim-zoom-in">
                <div class="organic-blob"></div>
                <div class="lily-photo-frame">
                    <img src="../assets/images/bg-login-lily.jpg.jpeg" alt="BloomCraft Lily">
                </div>
                <span class="floating-petal p-1">❀</span>
                <span class="floating-petal p-2">✿</span>
                <span class="floating-petal p-3">❀</span>
            </div>

            <div class="art-footer-info anim-from-bottom">
                &copy; <?= date('Y') ?> BloomCraft Florist<br>
                Sistem Manajemen Buket & Pesanan
            </div>

            <!-- Gelombang Pemisah Organik -->
            <svg class="wave-divider-svg" viewBox="0 0 100 600" preserveAspectRatio="none">
                <path d="M0,0 L28,0 C75,130 -10,260 45,390 C82,480 42,550 18,600 L0,600 Z" fill="#FCE9E9"/>
            </svg>
        </div>

        <!-- SISI KANAN: FORM LOGIN -->
        <div class="split-right-form">
            <div class="form-content-wrap">
                <div class="form-heading anim-from-top">
                    <h1>Login</h1>
                    <p>Masuk untuk mengelola produk dan pesanan buket</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert-error-soft">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span><?= htmlspecialchars($error) ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" id="splitLoginForm">
                    <div class="pill-group anim-from-right">
                        <label for="username">Username</label>
                        <div class="pill-input-wrap">
                            <i class="fa-solid fa-user left-icon"></i>
                            <input type="text" id="username" name="username"
                                   class="pill-control" placeholder="Masukkan username admin"
                                   required autofocus>
                        </div>
                    </div>

                    <div class="pill-group anim-from-left">
                        <label for="password">Password</label>
                        <div class="pill-input-wrap">
                            <i class="fa-solid fa-lock left-icon"></i>
                            <input type="password" id="password" name="password"
                                   class="pill-control" placeholder="Masukkan password"
                                   required>
                            <button type="button" class="toggle-pass-btn" id="togglePasswordBtn" title="Tampilkan Password">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-pill-submit anim-from-bottom-btn" id="loginSubmitBtn">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span>Masuk</span>
                    </button>
                </form>

                <div class="form-links-bottom anim-from-bottom-link">
                    <a href="../index.php">
                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali ke Halaman Pelanggan
                    </a>
                </div>
            </div>

            <div class="right-bottom-contact anim-from-right-slow">
                Butuh bantuan akses? <span>admin@bloomcraft.id</span>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>