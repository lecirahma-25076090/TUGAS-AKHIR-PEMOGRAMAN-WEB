
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/koneksi.php';

// Format rupiah
if (!function_exists('formatRupiah')) {
    function formatRupiah($angka)
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

// Mengambil zona ongkir yang masih aktif
$query_zona = mysqli_query(
    $conn,
    "SELECT id_zona, nama_zona, jarak_min, jarak_max, biaya_ongkir
     FROM zona_ongkir
     WHERE status_zona = 'aktif'
     ORDER BY jarak_min ASC"
);

if (!$query_zona) {
    die("Gagal mengambil data zona ongkir: " . mysqli_error($conn));
}

$daftar_zona = [];

while ($zona = mysqli_fetch_assoc($query_zona)) {
    $daftar_zona[] = $zona;
}

// Memastikan keranjang tersedia
if (
    empty($_SESSION['keranjang']) ||
    !is_array($_SESSION['keranjang'])
) {
    header("Location: keranjang.php");
    exit;
}

// Membaca keranjang sesuai format id_produk_ukuran
$items = [];
$total_harga = 0;

$stmt_produk = mysqli_prepare(
    $conn,
    "SELECT id_produk, nama_produk, harga, stok, gambar, status_produk
     FROM produk
     WHERE id_produk = ?
     LIMIT 1"
);

if (!$stmt_produk) {
    die("Gagal menyiapkan query produk: " . mysqli_error($conn));
}

foreach ($_SESSION['keranjang'] as $key_keranjang => $item) {

    // Mendapatkan ID produk
    if (is_array($item)) {
        $id_produk = (int) ($item['id_produk'] ?? 0);
    } else {
        $bagian_key = explode('_', (string) $key_keranjang, 2);
        $id_produk = (int) ($bagian_key[0] ?? 0);
    }

    if ($id_produk <= 0) {
        continue;
    }

    // Mendapatkan ukuran buket
    $ukuran = strtolower(trim((string) (
        is_array($item)
            ? ($item['ukuran'] ?? '')
            : ''
    )));

    if ($ukuran === '') {
        $bagian_key = explode('_', (string) $key_keranjang, 2);
        $ukuran = strtolower(trim($bagian_key[1] ?? 'kecil'));
    }

    if (!in_array($ukuran, ['kecil', 'menengah', 'besar'], true)) {
        $ukuran = 'kecil';
    }

    // Mengambil jumlah produk
    $qty = is_array($item)
        ? (int) ($item['jumlah'] ?? 1)
        : (int) $item;

    if ($qty <= 0) {
        continue;
    }

    // Mengambil data produk terbaru dari database
    mysqli_stmt_bind_param($stmt_produk, "i", $id_produk);
    mysqli_stmt_execute($stmt_produk);

    $hasil_produk = mysqli_stmt_get_result($stmt_produk);
    $produk = $hasil_produk
        ? mysqli_fetch_assoc($hasil_produk)
        : null;

    if (
        !$produk ||
        $produk['status_produk'] !== 'tersedia' ||
        (int) $produk['stok'] <= 0
    ) {
        continue;
    }

    // Menyesuaikan jumlah dengan stok terbaru
    $qty = min($qty, (int) $produk['stok']);

    // Menghitung harga berdasarkan ukuran
    $pengali_ukuran = [
        'kecil' => 1.0,
        'menengah' => 1.3,
        'besar' => 1.6
    ];

    $pengali = $pengali_ukuran[$ukuran];

    $harga = (float) round(
        ((float) $produk['harga'] * $pengali) / 5000
    ) * 5000;

    $subtotal = $harga * $qty;
    $total_harga += $subtotal;

    // Menyiapkan data untuk ringkasan checkout
    $produk['ukuran'] = $ukuran;
    $produk['harga'] = $harga;
    $produk['qty'] = $qty;
    $produk['subtotal'] = $subtotal;

    $items[] = $produk;
}

mysqli_stmt_close($stmt_produk);

// Jika tidak ada produk yang valid
if (empty($items)) {
    header("Location: keranjang.php");
    exit;
}

// Tanggal pilihan
$tgl_besok = date('Y-m-d', strtotime('+1 day'));
$tgl_lusa = date('Y-m-d', strtotime('+2 days'));
$tgl_3hari = date('Y-m-d', strtotime('+3 days'));

// Memanggil navbar
include __DIR__ . '/../components/novbar.php';
?>


<div class="container bc-co-gift">

    <div class="bc-co-hero">
        <h1>Checkout & Kartu Ucapan Buket</h1>
        <p>Rangkai detail pengiriman dan pesan spesial untuk buket pilihanmu.</p>
    </div>

    <!-- SKELETON SCREEN -->
    <div class="bc-co-skel is-active" id="bcCoSkel" aria-hidden="true">
        <div class="bc-co-skel-panel">
            <div class="bc-co-bar h"></div>
            <div class="bc-co-bar f"></div>
            <div class="bc-co-bar f"></div>
            <div class="bc-co-bar f"></div>
            <div class="bc-co-bar b"></div>
        </div>

        <div class="bc-co-skel-panel">
            <div class="bc-co-bar h"></div>
            <div class="bc-co-bar f"></div>
            <div class="bc-co-bar f"></div>
        </div>
    </div>

    <div class="bc-co-body is-loading" id="bcCoBody">

        <div class="checkout-layout">

            <!-- FORM DATA PELANGGAN -->
            <form
                method="POST"
                action="../proses/proses_checkout.php"
                class="form-card"
                id="bcGiftForm"
            >

                <!-- NAMA PELANGGAN -->
                <div class="form-group">
                    <label for="nama_pelanggan">
                        Nama Lengkap Penerima / Pemesan
                    </label>

                    <input
                        type="text"
                        id="nama_pelanggan"
                        name="nama_pelanggan"
                        class="form-input"
                        required
                    >
                </div>

                <!-- NOMOR HP -->
                <div class="form-group">
                    <label for="no_hp">No. HP / WhatsApp</label>

                    <input
                        type="text"
                        id="no_hp"
                        name="no_hp"
                        class="form-input"
                        required
                    >
                </div>

                <!-- TANGGAL PENGIRIMAN -->
                <div class="form-group">
                    <label for="tanggal_kirim">Tanggal Pengiriman</label>

                    <input
                        type="date"
                        id="tanggal_kirim"
                        name="tanggal_kirim"
                        class="form-input"
                        min="<?= date('Y-m-d') ?>"
                        required
                    >

                    <div class="bc-date-chips">
                        <button
                            type="button"
                            class="bc-date-chip"
                            data-date="<?= $tgl_besok ?>"
                            data-label="Besok"
                        >
                            Besok
                        </button>

                        <button
                            type="button"
                            class="bc-date-chip"
                            data-date="<?= $tgl_lusa ?>"
                            data-label="Lusa"
                        >
                            Lusa
                        </button>

                        <button
                            type="button"
                            class="bc-date-chip"
                            data-date="<?= $tgl_3hari ?>"
                            data-label="3 Hari Lagi"
                        >
                            3 Hari Lagi
                        </button>
                    </div>
                </div>

                <!-- 3.2 PILIHAN METODE PENGIRIMAN -->
                <div class="form-group">
                    <label for="metode_pengiriman">
                        Metode Pengiriman
                    </label>

                    <select
                        name="metode_pengiriman"
                        id="metode_pengiriman"
                        class="form-input"
                        required
                    >
                        <option value="">
                            -- Pilih Metode Pengiriman --
                        </option>

                        <option value="ambil_sendiri">
                            Ambil Sendiri (Gratis)
                        </option>

                        <option value="diantar">
                            Diantar ke Alamat
                        </option>
                    </select>

                    <small>
                        Silakan pilih cara menerima buket pesananmu.
                    </small>
                </div>

                <!-- PILIHAN ZONA ONGKIR -->
                <div
                    class="form-group"
                    id="bagian-zona-ongkir"
                    style="display: none;"
                >
                    <label for="id_zona">
                        Pilih Zona Pengiriman
                    </label>

                    <select
                        name="id_zona"
                        id="id_zona"
                        class="form-input"
                        disabled
                    >
                        <option value="">
                            -- Pilih Zona Ongkir --
                        </option>

                        <?php foreach ($daftar_zona as $zona): ?>

                            <option
                                value="<?= (int) $zona['id_zona']; ?>"
                                data-biaya="<?= (float) $zona['biaya_ongkir']; ?>"
                            >
                                <?= htmlspecialchars($zona['nama_zona']); ?>
                                (<?= formatRupiah($zona['biaya_ongkir']); ?>)
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <small>
                        Pilih zona berdasarkan perkiraan jarak alamat
                        pengiriman dari toko. Admin akan memeriksa
                        kembali kesesuaian alamat dan zona yang dipilih.
                    </small>
                </div>

                <!-- ALAMAT PENGIRIMAN -->
                <div class="form-group">
                    <label for="alamat_pengiriman">
                        Alamat Pengiriman Lengkap
                    </label>

                    <textarea
                        id="alamat_pengiriman"
                        name="alamat_pengiriman"
                        rows="3"
                        class="form-input"
                        placeholder="Masukkan alamat lengkap jika memilih pengiriman diantar."
                    ></textarea>

                    <small id="keterangan-alamat">
                        Alamat wajib diisi jika memilih metode diantar.
                    </small>
                </div>

                <!-- INFORMASI ONGKIR -->
                <div
                    id="informasi-ongkir"
                    style="
                        display: none;
                        padding: 16px;
                        margin-bottom: 20px;
                        border-radius: 10px;
                        background: #fff7ed;
                        border: 1px solid #fed7aa;
                    "
                >
                    <div style="margin-bottom: 8px;">
                        Biaya Pengiriman:
                        <strong id="nilai-ongkir">Rp 0</strong>
                    </div>

                    <div>
                        Total Sementara:
                        <strong id="total-setelah-ongkir">
                            <?= formatRupiah($total_harga); ?>
                        </strong>
                    </div>

                    <small style="display: block; margin-top: 8px;">
                        Total akhir dapat berubah jika admin melakukan
                        penyesuaian zona dan biaya pengiriman.
                    </small>
                </div>

                <!-- CATATAN KARTU UCAPAN -->
                <div class="form-group">
                    <label for="catatan_kartu">
                        Catatan Kartu Ucapan (Opsional)
                    </label>

                    <textarea
                        id="catatan_kartu"
                        name="catatan_kartu"
                        rows="3"
                        class="form-input"
                        placeholder="Contoh: Selamat wisuda ya, semoga sukses selalu!"
                    ></textarea>
                </div>

                <!-- TOMBOL SUBMIT -->
                <button
                    type="submit"
                    class="btn-primary"
                    id="bcGiftSubmit"
                >
                    Buat Pesanan
                </button>

            </form>

            <!-- RINGKASAN PESANAN -->
            <div class="summary-card">

                <h3>Ringkasan Pesanan</h3>

                <!-- PRATINJAU KARTU UCAPAN -->
                <div class="bc-gift-preview">

                    <span class="bc-gift-preview-tag">
                        KARTU UCAPAN BUKET
                    </span>

                    <div
                        class="bc-gift-preview-to"
                        id="bcPreviewTo"
                    >
                        Untuk: Penerima Spesial
                    </div>

                    <div
                        class="bc-gift-preview-msg"
                        id="bcPreviewMsg"
                    >
                        "Selamat wisuda ya, semoga sukses selalu!"
                    </div>

                </div>

                <!-- DAFTAR PRODUK -->
                <?php foreach ($items as $it): ?>

                    <div class="summary-row">

                        <span>
                            <?= htmlspecialchars($it['nama_produk']); ?>
                            (x<?= (int) $it['qty']; ?>)
                        </span>

                        <strong>
                            <?= formatRupiah($it['subtotal']); ?>
                        </strong>

                    </div>

                <?php endforeach; ?>

                <hr class="sep">

                <!-- SUBTOTAL PRODUK -->
                <div class="summary-row">
                    <span>Subtotal Produk</span>

                    <strong>
                        <?= formatRupiah($total_harga); ?>
                    </strong>
                </div>

                <!-- ONGKIR PADA RINGKASAN -->
                <div class="summary-row">
                    <span>Biaya Pengiriman</span>

                    <strong id="ringkasan-ongkir">
                        Rp 0
                    </strong>
                </div>

                <hr class="sep">

                <!-- TOTAL BAYAR -->
                <div class="summary-row total-row">
                    <span>Total Bayar</span>

                    <strong id="ringkasan-total">
                        <?= formatRupiah($total_harga); ?>
                    </strong>
                </div>

            </div>

        </div>

    </div>

</div>

<!-- TOAST NOTIFIKASI -->
<div
    class="bc-co-toast"
    id="bcCoToast"
    role="status"
    aria-live="polite"
></div>

<script>
(function () {

    // Elemen checkout
    const skel = document.getElementById('bcCoSkel');
    const body = document.getElementById('bcCoBody');

    const namaInput = document.getElementById('nama_pelanggan');
    const catatanInput = document.getElementById('catatan_kartu');
    const tglInput = document.getElementById('tanggal_kirim');

    const previewTo = document.getElementById('bcPreviewTo');
    const previewMsg = document.getElementById('bcPreviewMsg');

    const form = document.getElementById('bcGiftForm');
    const submitBtn = document.getElementById('bcGiftSubmit');
    const toast = document.getElementById('bcCoToast');

    // Elemen pengiriman
    const pilihanPengiriman = document.getElementById('metode_pengiriman');
    const bagianZona = document.getElementById('bagian-zona-ongkir');
    const pilihanZona = document.getElementById('id_zona');
    const alamatPengiriman = document.getElementById('alamat_pengiriman');
    const keteranganAlamat = document.getElementById('keterangan-alamat');

    // Elemen informasi ongkir
    const informasiOngkir = document.getElementById('informasi-ongkir');
    const nilaiOngkir = document.getElementById('nilai-ongkir');
    const totalSetelahOngkir = document.getElementById('total-setelah-ongkir');

    const ringkasanOngkir = document.getElementById('ringkasan-ongkir');
    const ringkasanTotal = document.getElementById('ringkasan-total');

    // Subtotal produk dari PHP
    const subtotalProduk = <?= json_encode((float) $total_harga); ?>;

    // Format rupiah
    function formatRupiah(nilai) {
        return 'Rp ' + Number(nilai).toLocaleString('id-ID', {
            maximumFractionDigits: 0
        });
    }

    // Toast notifikasi
    function showCoToast(msg) {
        if (!toast) return;

        toast.textContent = msg + ' ♡';
        toast.classList.add('show');

        clearTimeout(showCoToast._t);

        showCoToast._t = setTimeout(function () {
            toast.classList.remove('show');
        }, 2100);
    }

    // Mengatur tampilan berdasarkan metode pengiriman
    function perbaruiPengiriman() {

        const metode = pilihanPengiriman.value;

        let biayaOngkir = 0;

        if (metode === 'diantar') {

            // Tampilkan pilihan zona
            bagianZona.style.display = 'block';
            pilihanZona.disabled = false;
            pilihanZona.required = true;

            // Alamat wajib diisi
            alamatPengiriman.required = true;

            keteranganAlamat.textContent =
                'Masukkan alamat lengkap tujuan pengiriman.';

            // Ambil biaya zona yang dipilih
            const opsiZona = pilihanZona.options[pilihanZona.selectedIndex];

            if (opsiZona && opsiZona.dataset.biaya) {
                biayaOngkir = Number(opsiZona.dataset.biaya) || 0;
            }

            informasiOngkir.style.display = 'block';

        } else if (metode === 'ambil_sendiri') {

            // Sembunyikan zona
            bagianZona.style.display = 'none';
            pilihanZona.disabled = true;
            pilihanZona.required = false;
            pilihanZona.value = '';

            // Alamat tidak wajib
            alamatPengiriman.required = false;

            keteranganAlamat.textContent =
                'Alamat tidak wajib diisi karena pesanan akan diambil sendiri.';

            // Ongkir gratis
            biayaOngkir = 0;

            informasiOngkir.style.display = 'none';

        } else {

            // Belum memilih metode
            bagianZona.style.display = 'none';
            pilihanZona.disabled = true;
            pilihanZona.required = false;
            pilihanZona.value = '';

            alamatPengiriman.required = false;

            keteranganAlamat.textContent =
                'Alamat wajib diisi jika memilih metode diantar.';

            informasiOngkir.style.display = 'none';
        }

        // Hitung total sementara
        const total = subtotalProduk + biayaOngkir;

        // Perbarui informasi ongkir
        nilaiOngkir.textContent = formatRupiah(biayaOngkir);

        totalSetelahOngkir.textContent = formatRupiah(total);

        // Perbarui ringkasan pesanan
        ringkasanOngkir.textContent = formatRupiah(biayaOngkir);

        ringkasanTotal.textContent = formatRupiah(total);
    }

    // Perubahan metode pengiriman
    pilihanPengiriman.addEventListener('change', function () {
        perbaruiPengiriman();

        if (this.value === 'ambil_sendiri') {
            showCoToast('Metode ambil sendiri dipilih');
        } else if (this.value === 'diantar') {
            showCoToast('Silakan pilih zona pengiriman');
        }
    });

    // Perubahan zona ongkir
    pilihanZona.addEventListener('change', function () {
        perbaruiPengiriman();

        if (this.value !== '') {
            showCoToast('Zona pengiriman dipilih');
        }
    });

    // Jalankan saat halaman pertama kali dibuka
    perbaruiPengiriman();

    // Skeleton screen
    requestAnimationFrame(function () {
        setTimeout(function () {

            if (skel && body) {
                skel.classList.remove('is-active');
                body.classList.remove('is-loading');
            }

        }, 180);
    });

    // Pratinjau nama penerima
    if (namaInput && previewTo) {

        namaInput.addEventListener('input', function () {

            const val = this.value.trim();

            previewTo.textContent =
                'Untuk: ' + (val || 'Penerima Spesial');

        });
    }

    // Pratinjau kartu ucapan
    if (catatanInput && previewMsg) {

        catatanInput.addEventListener('input', function () {

            const val = this.value.trim();

            previewMsg.textContent =
                '"' + (val || 'Selamat wisuda ya, semoga sukses selalu!') + '"';

        });
    }

    // Pilihan tanggal cepat
    document.querySelectorAll('.bc-date-chip').forEach(function (chip) {

        chip.addEventListener('click', function () {

            const chosen = this.getAttribute('data-date');
            const label = this.getAttribute('data-label') || chosen;

            if (tglInput && chosen) {
                tglInput.value = chosen;
            }

            document.querySelectorAll('.bc-date-chip').forEach(function (c) {
                c.classList.remove('is-active');
            });

            this.classList.add('is-active');

            showCoToast('Tanggal kirim: ' + label);

        });

    });

    // Proses submit checkout
    if (form) {

        form.addEventListener('submit', function (event) {

            const metode = pilihanPengiriman.value;

            // Pastikan metode sudah dipilih
            if (metode !== 'ambil_sendiri' && metode !== 'diantar') {

                event.preventDefault();

                showCoToast('Silakan pilih metode pengiriman');

                pilihanPengiriman.focus();

                return;
            }

            // Validasi zona jika diantar
            if (metode === 'diantar' && pilihanZona.value === '') {

                event.preventDefault();

                showCoToast('Silakan pilih zona pengiriman');

                pilihanZona.focus();

                return;
            }

            // Validasi alamat jika diantar
            if (
                metode === 'diantar' &&
                alamatPengiriman.value.trim() === ''
            ) {

                event.preventDefault();

                showCoToast('Silakan isi alamat pengiriman');

                alamatPengiriman.focus();

                return;
            }

            if (submitBtn) {
                submitBtn.textContent = 'Membuat Pesanan...';
                submitBtn.disabled = true;
            }

            showCoToast('Menyimpan pesanan BloomCraft...');

        });

    }

})();
</script>

<?php include __DIR__ . '/../components/footer.php'; ?>
