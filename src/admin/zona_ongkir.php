<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';

// Memastikan admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Mengambil seluruh data zona ongkir
$query = mysqli_query(
    $conn,
    "SELECT * FROM zona_ongkir ORDER BY jarak_min ASC"
);

if (!$query) {
    die("Gagal mengambil data zona ongkir: " . mysqli_error($conn));
}

$pesan = $_GET['pesan'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zona Ongkir | BloomCraft Admin</title>

    <link rel="stylesheet" href="../assets/css/admin.css?v=102">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
</head>

<body class="admin-body ongkir-page">

<?php include __DIR__ . '/components/sidebar.php'; ?>
<?php include __DIR__ . '/components/navbar_admin.php'; ?>

<main class="ongkir-main">

    <div class="ongkir-header anim-ongkir-enter">
        <div>
            <h1>Pengelolaan Zona Ongkir</h1>
            <p>Atur wilayah jarak dan biaya pengiriman BloomCraft.</p>
        </div>
    </div>

    <?php if ($pesan === 'tambah_berhasil'): ?>
        <div class="ongkir-alert alert-success-ongkir anim-ongkir-enter">
            <i class="fas fa-check-circle"></i>
            <span>Zona ongkir berhasil ditambahkan.</span>
        </div>

    <?php elseif ($pesan === 'ubah_berhasil'): ?>
        <div class="ongkir-alert alert-success-ongkir anim-ongkir-enter">
            <i class="fas fa-check-circle"></i>
            <span>Zona ongkir berhasil diperbarui.</span>
        </div>

    <?php elseif ($pesan === 'status_berhasil'): ?>
        <div class="ongkir-alert alert-success-ongkir anim-ongkir-enter">
            <i class="fas fa-check-circle"></i>
            <span>Status zona ongkir berhasil diperbarui.</span>
        </div>

    <?php elseif ($pesan === 'zona_bentrok'): ?>
        <div class="ongkir-alert alert-warn-ongkir anim-ongkir-enter">
            <i class="fas fa-exclamation-triangle"></i>
            <span>Rentang jarak bertabrakan dengan zona aktif lainnya.</span>
        </div>

    <?php elseif ($pesan === 'data_tidak_valid'): ?>
        <div class="ongkir-alert alert-error-ongkir anim-ongkir-enter">
            <i class="fas fa-times-circle"></i>
            <span>Data tidak valid. Periksa kembali isian formulir.</span>
        </div>

    <?php elseif ($pesan === 'zona_tidak_ditemukan'): ?>
        <div class="ongkir-alert alert-error-ongkir anim-ongkir-enter">
            <i class="fas fa-times-circle"></i>
            <span>Zona ongkir tidak ditemukan.</span>
        </div>

    <?php elseif ($pesan === 'gagal'): ?>
        <div class="ongkir-alert alert-error-ongkir anim-ongkir-enter">
            <i class="fas fa-times-circle"></i>
            <span>Proses gagal. Silakan coba kembali.</span>
        </div>
    <?php endif; ?>

    <!-- FORM TAMBAH ZONA -->
    <section class="ongkir-card anim-ongkir-enter" style="--delay: 0.08s;">
        <h2><i class="fas fa-plus-circle"></i> Tambah Zona Ongkir</h2>

        <form action="../proses/proses_zona_ongkir.php" method="POST">

            <input type="hidden" name="aksi" value="tambah">

            <div class="ongkir-form-grid">

                <div class="ongkir-field">
                    <label>Nama Zona</label>
                    <input
                        type="text"
                        name="nama_zona"
                        placeholder="Contoh: Zona 1 (0–3 km)"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="ongkir-field">
                    <label>Jarak Minimum (km)</label>
                    <input
                        type="number"
                        name="jarak_min"
                        min="0"
                        step="0.01"
                        placeholder="0.00"
                        required
                    >
                </div>

                <div class="ongkir-field">
                    <label>Jarak Maksimum (km)</label>
                    <input
                        type="number"
                        name="jarak_max"
                        min="0.01"
                        step="0.01"
                        placeholder="3.00"
                        required
                    >
                </div>

                <div class="ongkir-field">
                    <label>Biaya Ongkir (Rp)</label>
                    <input
                        type="number"
                        name="biaya_ongkir"
                        min="0"
                        step="500"
                        placeholder="5000"
                        required
                    >
                </div>

            </div>

            <button type="submit" class="ongkir-button ongkir-button-primary">
                <i class="fas fa-save"></i> Simpan Zona
            </button>

        </form>
    </section>

    <!-- DAFTAR ZONA -->
    <section class="ongkir-card anim-ongkir-enter" style="--delay: 0.16s;">

        <h2><i class="fas fa-map-marked-alt"></i> Daftar Zona Pengiriman</h2>

        <div class="ongkir-table-wrapper">

            <table class="ongkir-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Zona</th>
                        <th>Jarak Minimum</th>
                        <th>Jarak Maksimum</th>
                        <th>Biaya Ongkir</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (mysqli_num_rows($query) > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($zona = mysqli_fetch_assoc($query)): ?>

                        <tr class="ongkir-row-anim" style="--row-delay: <?= min(($no - 1) * 0.05, 0.35); ?>s;">
                            <td class="ongkir-no"><?= $no++; ?></td>

                            <td>
                                <strong><?= htmlspecialchars($zona['nama_zona']); ?></strong>
                            </td>

                            <td>
                                <?= number_format((float)$zona['jarak_min'], 2, ',', '.'); ?> km
                            </td>

                            <td>
                                <?= number_format((float)$zona['jarak_max'], 2, ',', '.'); ?> km
                            </td>

                            <td class="ongkir-price">
                                Rp <?= number_format((float)$zona['biaya_ongkir'], 0, ',', '.'); ?>
                            </td>

                            <td>
                                <?php if ($zona['status_zona'] === 'aktif'): ?>
                                    <span class="ongkir-status status-aktif">
                                        Aktif
                                    </span>
                                <?php else: ?>
                                    <span class="ongkir-status status-nonaktif">
                                        Nonaktif
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td class="ongkir-aksi-cell">

                                <form
                                    action="../proses/proses_zona_ongkir.php"
                                    method="POST"
                                    class="ongkir-edit-form"
                                >

                                    <input type="hidden" name="aksi" value="ubah">

                                    <input
                                        type="hidden"
                                        name="id_zona"
                                        value="<?= (int)$zona['id_zona']; ?>"
                                    >

                                    <div class="ongkir-edit-fields">
                                        <div class="ongkir-edit-item ongkir-edit-item--wide">
                                            <span>Nama Zona</span>
                                            <input
                                                type="text"
                                                name="nama_zona"
                                                value="<?= htmlspecialchars($zona['nama_zona']); ?>"
                                                maxlength="100"
                                                required
                                            >
                                        </div>

                                        <div class="ongkir-edit-item">
                                            <span>Min (km)</span>
                                            <input
                                                type="number"
                                                name="jarak_min"
                                                value="<?= htmlspecialchars($zona['jarak_min']); ?>"
                                                min="0"
                                                step="0.01"
                                                required
                                            >
                                        </div>

                                        <div class="ongkir-edit-item">
                                            <span>Max (km)</span>
                                            <input
                                                type="number"
                                                name="jarak_max"
                                                value="<?= htmlspecialchars($zona['jarak_max']); ?>"
                                                min="0.01"
                                                step="0.01"
                                                required
                                            >
                                        </div>

                                        <div class="ongkir-edit-item">
                                            <span>Biaya (Rp)</span>
                                            <input
                                                type="number"
                                                name="biaya_ongkir"
                                                value="<?= htmlspecialchars($zona['biaya_ongkir']); ?>"
                                                min="0"
                                                step="500"
                                                required
                                            >
                                        </div>
                                    </div>

                                    <div class="ongkir-action-row">
                                        <button
                                            type="submit"
                                            class="ongkir-button ongkir-button-edit"
                                        >
                                            <i class="fas fa-check"></i> Simpan Perubahan
                                        </button>
                                    </div>

                                </form>

                                <form
                                    action="../proses/proses_zona_ongkir.php"
                                    method="POST"
                                    class="ongkir-status-form"
                                    onsubmit="return confirm('Ubah status zona ini?');"
                                >

                                    <input type="hidden" name="aksi" value="ubah_status">

                                    <input
                                        type="hidden"
                                        name="id_zona"
                                        value="<?= (int)$zona['id_zona']; ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="status_baru"
                                        value="<?= $zona['status_zona'] === 'aktif' ? 'nonaktif' : 'aktif'; ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="ongkir-button <?= $zona['status_zona'] === 'aktif' ? 'ongkir-button-off' : 'ongkir-button-on'; ?>"
                                    >
                                        <i class="fas <?= $zona['status_zona'] === 'aktif' ? 'fa-ban' : 'fa-power-off'; ?>"></i>
                                        <?= $zona['status_zona'] === 'aktif'
                                            ? 'Nonaktifkan'
                                            : 'Aktifkan'; ?>
                                    </button>

                                </form>

                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="ongkir-empty">Belum ada zona ongkir.</td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>
    </section>

</main>

<script src="../assets/js/script.js"></script>
</body>
</html>