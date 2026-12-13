<?php
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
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
    $gambar_nama = 'default.jpg';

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
                    $gambar_nama = $nama_file;
                } else {
                    $error = "Gagal mengunggah gambar produk.";
                }
            }
        }

        if ($error === "") {
            $gambar_sql = mysqli_real_escape_string($conn, $gambar_nama);
            $sql = "INSERT INTO produk (nama_produk, kategori, harga, stok, deskripsi, gambar)
                    VALUES ('$nama_produk', '$kategori', $harga, $stok, '$deskripsi', '$gambar_sql')";

            if (mysqli_query($conn, $sql)) {
                $pesan = "Produk buket baru berhasil ditambahkan.";
            } else {
                $error = "Gagal menambahkan produk: " . mysqli_error($conn);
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
    <title>Tambah Produk - Admin BloomCraft</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=101">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
</head>
<body class="admin-body">
    <?php include __DIR__ . '/components/navbar_admin.php'; ?>

    <div class="admin-wrapper">
        <?php include __DIR__ . '/components/sidebar.php'; ?>

        <main class="admin-content">
            <div class="admin-page-header">
                <div>
                    <h1>Tambah Produk Buket</h1>
                    <p>Tambahkan katalog buket baru ke database.</p>
                </div>
                <a href="produk.php" class="btn-secondary-admin">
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
                        <input type="text" id="nama_produk" name="nama_produk" class="form-control" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="kategori">Kategori</label>
                            <select id="kategori" name="kategori" class="form-control" required>
                                <option value="Fresh Flowers">Fresh Flowers</option>
                                <option value="Money Bouquet">Money Bouquet</option>
                                <option value="Snack Bouquet">Snack Bouquet</option>
                                <option value="Artificial Flowers">Artificial Flowers</option>
                                <option value="Custom Bouquet">Custom Bouquet</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="harga">Harga (Rp)</label>
                            <input type="number" id="harga" name="harga" class="form-control" min="1000" required>
                        </div>

                        <div class="form-group">
                            <label for="stok">Stok</label>
                            <input type="number" id="stok" name="stok" class="form-control" min="0" value="10" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="gambar">Foto Buket</label>
                        <input type="file" id="gambar" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi Buket</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control"></textarea>
                    </div>

                    <button type="submit" class="btn-primary-admin">
                        <i class="fa-solid fa-plus"></i> Simpan Produk
                    </button>
                </form>
            </div>
        </main>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>