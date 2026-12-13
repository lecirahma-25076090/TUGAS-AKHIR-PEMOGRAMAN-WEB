<?php
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$id_produk = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id_produk <= 0) {
    header("Location: produk.php");
    exit;
}

$q_produk = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = $id_produk");
$produk = mysqli_fetch_assoc($q_produk);
if (!$produk) {
    header("Location: produk.php");
    exit;
}

$error = "";
$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_produk = mysqli_real_escape_string($conn, trim($_POST['nama_produk'] ?? ''));
    $kategori    = mysqli_real_escape_string($conn, trim($_POST['kategori'] ?? ''));
    $harga       = (int)($_POST['harga'] ?? 0);
    $stok        = (int)($_POST['stok'] ?? 0);
    $deskripsi   = mysqli_real_escape_string($conn, trim($_POST['deskripsi'] ?? ''));
    $gambar_baru = $produk['gambar'];

    if ($nama_produk === '' || $kategori === '' || $harga <= 0) {
        $error = "Nama produk, kategori, dan harga wajib diisi dengan benar.";
    } else {
        if (!empty($_FILES['gambar']['name']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
            if (!in_array($ext, $allowed_ext, true)) {
                $error = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
            } else {
                $folder_upload = __DIR__ . '/../assets/images/';
                if (!is_dir($folder_upload)) {
                    mkdir($folder_upload, 0777, true);
                }
                $nama_file = 'buket_' . time() . '_' . rand(100, 999) . '.' . $ext;
                if (move_uploaded_file($_FILES['gambar']['tmp_name'], $folder_upload . $nama_file)) {
                    if ($produk['gambar'] !== 'default.jpg' && file_exists($folder_upload . $produk['gambar'])) {
                        @unlink($folder_upload . $produk['gambar']);
                    }
                    $gambar_baru = $nama_file;
                } else {
                    $error = "Gagal mengunggah gambar baru.";
                }
            }
        }

        if ($error === "") {
            $gambar_sql = mysqli_real_escape_string($conn, $gambar_baru);
            $sql = "UPDATE produk SET
                        nama_produk = '$nama_produk',
                        kategori = '$kategori',
                        harga = $harga,
                        stok = $stok,
                        deskripsi = '$deskripsi',
                        gambar = '$gambar_sql'
                    WHERE id_produk = $id_produk";

            if (mysqli_query($conn, $sql)) {
                $pesan = "Data produk berhasil diperbarui.";
                $q_produk = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = $id_produk");
                $produk = mysqli_fetch_assoc($q_produk);
            } else {
                $error = "Gagal memperbarui produk: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Admin BloomCraft</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=102">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

    <style>
        body.admin-body {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            background-color: #FCE9E9 !important;
            background-image:
                radial-gradient(circle at 82% 85%, rgba(199, 77, 77, 0.24) 0%, transparent 45%),
                radial-gradient(circle at 18% 15%, rgba(139, 30, 30, 0.14) 0%, transparent 50%),
                linear-gradient(135deg, #FCE9E9 0%, #FDEFEF 55%, #F8D7D7 100%) !important;
            color: #511010 !important;
        }

        .admin-navbar {
            background: rgba(252, 233, 233, 0.92) !important;
            border-bottom-color: rgba(139, 30, 30, 0.24) !important;
        }

        .admin-sidebar {
            background:
                radial-gradient(circle at 0% 20%, rgba(199, 77, 77, 0.22) 0%, transparent 56%),
                radial-gradient(circle at 12% 78%, rgba(139, 30, 30, 0.16) 0%, transparent 62%),
                linear-gradient(180deg, rgba(252, 233, 233, 0.97) 0%, rgba(255, 255, 255, 0.94) 100%) !important;
            border-right-color: rgba(139, 30, 30, 0.24) !important;
        }

        .sidebar-menu li a {
            color: #8B1E1E !important;
        }

        .sidebar-menu li a i {
            color: #C74D4D !important;
            background: rgba(252, 233, 233, 0.90) !important;
        }

        .sidebar-menu li a:hover {
            background: rgba(252, 233, 233, 0.92) !important;
            border-color: rgba(139, 30, 30, 0.24) !important;
            color: #511010 !important;
        }

        .sidebar-menu li a.active {
            background: linear-gradient(135deg, #8B1E1E 0%, #511010 100%) !important;
            color: #FCE9E9 !important;
            box-shadow: 0 10px 22px -5px rgba(81, 16, 16, 0.35) !important;
        }

        .sidebar-menu li a.active i {
            color: #511010 !important;
            background: #FCE9E9 !important;
        }

        .admin-page-header,
        .admin-card {
            background: linear-gradient(155deg, rgba(255, 255, 255, 0.95) 0%, rgba(252, 233, 233, 0.90) 100%) !important;
            border-color: rgba(199, 77, 77, 0.28) !important;
            color: #511010 !important;
        }

        .admin-page-header::before {
            background: linear-gradient(90deg, #C74D4D, #8B1E1E, #511010) !important;
        }

        .admin-page-header h1,
        .admin-card h2,
        .admin-form .form-group label {
            color: #511010 !important;
        }

        .admin-page-header p {
            color: #8B1E1E !important;
        }

        .admin-form .form-control {
            border-color: rgba(139, 30, 30, 0.24) !important;
            background: rgba(255, 255, 255, 0.88) !important;
            color: #511010 !important;
        }

        .admin-form .form-control:hover {
            background: #ffffff !important;
            border-color: #C74D4D !important;
        }

        .admin-form .form-control:focus {
            background: #ffffff !important;
            border-color: #C74D4D !important;
            box-shadow: 0 0 0 4px rgba(199, 77, 77, 0.16) !important;
        }

        .btn-secondary-admin {
            background: rgba(252, 233, 233, 0.92) !important;
            border-color: rgba(139, 30, 30, 0.25) !important;
            color: #511010 !important;
        }

        .btn-secondary-admin:hover {
            background: #C74D4D !important;
            border-color: #C74D4D !important;
            color: #FCE9E9 !important;
        }

        .btn-primary-admin {
            background: linear-gradient(135deg, #C74D4D, #8B1E1E) !important;
            color: #FCE9E9 !important;
            box-shadow: 0 8px 20px -4px rgba(139, 30, 30, 0.35) !important;
        }

        .btn-primary-admin:hover {
            background: linear-gradient(135deg, #8B1E1E, #511010) !important;
            color: #FCE9E9 !important;
        }

        .thumb-preview {
            border-color: rgba(139, 30, 30, 0.25) !important;
        }

        .edit-parallax-frame {
            display: inline-block;
            overflow: hidden;
            border-radius: 18px;
        }

        .edit-parallax-frame .thumb-preview {
            transform: translate3d(var(--parallax-x, 0px), var(--parallax-y, 0px), 0) scale(1.03);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }
    </style>
</head>
<body class="admin-body">
    <div id="pageTransitionOverlay" class="page-transition-overlay is-active" aria-hidden="true"></div>

    <?php include __DIR__ . '/components/navbar_admin.php'; ?>

    <div class="admin-wrapper">
        <?php include __DIR__ . '/components/sidebar.php'; ?>

        <main class="admin-content">
            <div class="admin-page-header">
                <div>
                    <span class="mask-text-box">
                        <h1 class="mask-text-item">Edit Produk Buket</h1>
                    </span>
                    <span class="mask-text-box">
                        <p class="mask-text-item" style="animation-delay: 0.12s;">Perbarui informasi produk #<?= (int)$produk['id_produk'] ?></p>
                    </span>
                </div>
                <a href="produk.php" class="btn-secondary-admin js-page-transition-link">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>

            <?php if ($pesan): ?>
                <div class="alert-success"><?= htmlspecialchars($pesan) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="admin-card">
                <form method="POST" enctype="multipart/form-data" class="admin-form">
                    <div class="form-group">
                        <label for="nama_produk">Nama Buket</label>
                        <input type="text" id="nama_produk" name="nama_produk" class="form-control" value="<?= htmlspecialchars($produk['nama_produk']) ?>" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="kategori">Kategori</label>
                            <select id="kategori" name="kategori" class="form-control" required>
                                <?php
                                $kategori_list = ['Fresh Flowers', 'Money Bouquet', 'Snack Bouquet', 'Artificial Flowers', 'Custom Bouquet'];
                                foreach ($kategori_list as $kat):
                                ?>
                                    <option value="<?= htmlspecialchars($kat) ?>" <?= $produk['kategori'] === $kat ? 'selected' : '' ?>><?= htmlspecialchars($kat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="harga">Harga (Rp)</label>
                            <input type="number" id="harga" name="harga" class="form-control" min="1000" value="<?= (int)$produk['harga'] ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="stok">Stok</label>
                            <input type="number" id="stok" name="stok" class="form-control" min="0" value="<?= (int)$produk['stok'] ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Gambar Saat Ini</label>
                        <div class="edit-parallax-frame" id="editParallaxBox">
                            <img src="../assets/images/<?= htmlspecialchars($produk['gambar']) ?>" alt="<?= htmlspecialchars($produk['nama_produk']) ?>" class="thumb-preview parallax-img" id="editParallaxImg">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="gambar">Ganti Gambar (Opsional)</label>
                        <input type="file" id="gambar" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi Buket</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control"><?= htmlspecialchars($produk['deskripsi']) ?></textarea>
                    </div>

                    <button type="submit" class="btn-primary-admin">
                        <i class="fa-solid fa-save"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </main>
    </div>

    <script src="../assets/js/script.js"></script>
    <script>
        (function () {
            const overlay = document.getElementById('pageTransitionOverlay');

            function hideTransitionOverlay() {
                if (!overlay) return;
                overlay.classList.remove('is-leaving');
                requestAnimationFrame(() => {
                    overlay.classList.remove('is-active');
                });
            }

            window.addEventListener('DOMContentLoaded', hideTransitionOverlay);
            window.addEventListener('pageshow', hideTransitionOverlay);

            document.addEventListener('click', function (e) {
                const link = e.target.closest('a.js-page-transition-link[href]');
                if (!link) return;
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || link.target === '_blank') return;

                const href = link.getAttribute('href');
                if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;

                if (!overlay) return;
                e.preventDefault();
                overlay.classList.add('is-active', 'is-leaving');
                setTimeout(function () {
                    window.location.href = href;
                }, 320);
            });

            const box = document.getElementById('editParallaxBox');
            const img = document.getElementById('editParallaxImg');
            if (box && img) {
                const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                if (!prefersReduced) {
                    box.addEventListener('mousemove', function (e) {
                        const rect = box.getBoundingClientRect();
                        const relX = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
                        const relY = ((e.clientY - rect.top) / rect.height - 0.5) * 2;
                        img.style.setProperty('--parallax-x', (relX * 8).toFixed(1) + 'px');
                        img.style.setProperty('--parallax-y', (relY * 8).toFixed(1) + 'px');
                    });

                    box.addEventListener('mouseleave', function () {
                        img.style.setProperty('--parallax-x', '0px');
                        img.style.setProperty('--parallax-y', '0px');
                    });

                    window.addEventListener('scroll', function () {
                        const rect = box.getBoundingClientRect();
                        const winH = window.innerHeight || 1;
                        const progress = Math.max(-1, Math.min(1, (rect.top + rect.height / 2 - winH / 2) / winH));
                        img.style.setProperty('--parallax-y', (progress * 10).toFixed(1) + 'px');
                    }, { passive: true });
                }
            }
        })();
    </script>
</body>
</html>