<?php
date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/../config/koneksi.php';

$kode = isset($_GET['kode']) ? trim($_GET['kode']) : '';

if ($kode === '') {
    header("Location: katalog.php");
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM custom_bouquet WHERE kode_custom = ? LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "s", $kode);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$custom = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$custom) {
    die("Pengajuan Custom Bouquet tidak ditemukan.");
}

if (
    $custom['status_custom'] !== 'diterima' ||
    $custom['harga_penawaran'] === null ||
    (float)$custom['harga_penawaran'] <= 0
) {
    die("Pengajuan ini belum dapat dilanjutkan ke checkout.");
}

// Mengambil daftar zona ongkir yang masih aktif
$zona_ongkir = [];

$query_zona = mysqli_query(
    $conn,
    "SELECT id_zona, nama_zona, jarak_min, jarak_max, biaya_ongkir
     FROM zona_ongkir
     WHERE status_zona = 'aktif'
     ORDER BY jarak_min ASC"
);

if ($query_zona) {
    while ($row = mysqli_fetch_assoc($query_zona)) {
        $zona_ongkir[] = $row;
    }
}

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$harga_penawaran = (float)$custom['harga_penawaran'];
?>

<?php include __DIR__ . '/../components/novbar.php'; ?>

<style>
.checkout-custom {
    max-width: 750px;
    margin: 45px auto;
    padding: 30px;
    background: #FDEFEF;
    border: 1px solid #f4d8d8;
    border-radius: 16px;
    box-shadow: 0 5px 25px rgba(81, 16, 16, 0.08);
    font-family: Arial, sans-serif;
    color: #511010;
}

.checkout-custom h2 {
    color: #8B1E1E;
    margin-bottom: 10px;
}

.checkout-custom .deskripsi {
    color: #8B1E1E;
    line-height: 1.6;
    margin-bottom: 25px;
}

.checkout-custom .ringkasan {
    background: #FCE9E9;
    border: 1px solid #ecc6c6;
    padding: 18px;
    border-radius: 10px;
    margin-bottom: 25px;
}

.checkout-custom .ringkasan p {
    margin: 8px 0;
}

.checkout-custom label {
    display: block;
    font-weight: bold;
    margin: 17px 0 8px;
    color: #511010;
}

.checkout-custom input,
.checkout-custom textarea,
.checkout-custom select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ecc6c6;
    border-radius: 8px;
    font-size: 14px;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
    background: #FCE9E9;
    color: #511010;
}

.checkout-custom textarea {
    min-height: 100px;
    resize: vertical;
}

.checkout-custom button {
    margin-top: 22px;
    padding: 13px 22px;
    border: none;
    border-radius: 8px;
    background: #8B1E1E;
    color: white;
    font-weight: bold;
    cursor: pointer;
    font-size: 14px;
}

.checkout-custom button:hover {
    background: #511010;
}

.checkout-custom button:disabled {
    background: #F8D7D7;
    color: #8B1E1E;
    cursor: not-allowed;
}

.checkout-custom .catatan {
    color: #8B1E1E;
    font-size: 13px;
    line-height: 1.5;
    margin-top: 10px;
}

.checkout-custom .bagian-pengiriman {
    display: none;
}

.checkout-custom .bagian-pengiriman.aktif {
    display: block;
}

.checkout-custom .ringkasan-biaya {
    background: #FCE9E9;
    border: 1px solid #ecc6c6;
    border-radius: 10px;
    padding: 18px;
    margin-top: 22px;
}

.checkout-custom .ringkasan-biaya p {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    margin: 10px 0;
}

.checkout-custom .ringkasan-biaya .total {
    border-top: 1px solid #ecc6c6;
    padding-top: 13px;
    margin-top: 13px;
    font-size: 17px;
    font-weight: bold;
    color: #8B1E1E;
}

.checkout-custom .pesan-zona {
    color: #511010;
    font-size: 13px;
    margin-top: 8px;
}
</style>

<div class="checkout-custom">

    <h2>Detail Pengiriman Custom Bouquet</h2>

    <p class="deskripsi">
        Penawaran buket kamu sudah diterima.
        Lengkapi informasi pengiriman berikut agar pesanan dapat diproses.
    </p>

    <div class="ringkasan">
        <p><strong>Kode Custom:</strong> <?= e($custom['kode_custom']); ?></p>

        <p><strong>Nama Pelanggan:</strong>
            <?= e($custom['nama_pelanggan']); ?>
        </p>

        <p><strong>Nomor WhatsApp:</strong>
            <?= e($custom['no_whatsapp']); ?>
        </p>

        <p><strong>Harga Penawaran:</strong>
            <strong style="color:#8B1E1E;">
                Rp <?= number_format($harga_penawaran, 0, ',', '.'); ?>
            </strong>
        </p>
    </div>

    <form action="../proses/proses_checkout_custom.php" method="POST">

        <input
            type="hidden"
            name="kode_custom"
            value="<?= e($custom['kode_custom']); ?>"
        >

        <label for="tanggal_pengiriman">Tanggal Pengiriman</label>

        <input
            type="date"
            id="tanggal_pengiriman"
            name="tanggal_pengiriman"
            min="<?= date('Y-m-d'); ?>"
            required
        >

        <label for="metode_pengiriman">Metode Pengiriman</label>

        <select
            id="metode_pengiriman"
            name="metode_pengiriman"
            required
        >
            <option value="">-- Pilih Metode Pengiriman --</option>

            <option value="ambil_sendiri">
                Ambil Sendiri (Tanpa Ongkir)
            </option>

            <option
                value="diantar"
                <?= empty($zona_ongkir) ? 'disabled' : ''; ?>
            >
                Diantar ke Alamat Tujuan
            </option>
        </select>

        <?php if (empty($zona_ongkir)): ?>
            <p class="pesan-zona">
                Saat ini zona pengiriman belum tersedia.
                Kamu masih bisa memilih metode ambil sendiri.
            </p>
        <?php endif; ?>

        <div id="bagianAlamat" class="bagian-pengiriman">

            <label for="alamat_pengiriman">Alamat Pengiriman</label>

            <textarea
                id="alamat_pengiriman"
                name="alamat_pengiriman"
                placeholder="Masukkan alamat lengkap tujuan pengiriman..."
                maxlength="2000"
            ></textarea>

        </div>

        <div id="bagianZona" class="bagian-pengiriman">

            <label for="id_zona">Pilih Zona Pengiriman</label>

            <select id="id_zona" name="id_zona">

                <option value="">-- Pilih Zona Ongkir --</option>

                <?php foreach ($zona_ongkir as $zona): ?>

                    <?php
                    $jarak_min = (float)$zona['jarak_min'];
                    $jarak_max = (float)$zona['jarak_max'];

                    if ($jarak_min == 0) {
                        $label_jarak = '0–' . $jarak_max . ' km';
                    } else {
                        $label_jarak = '>' . $jarak_min . '–' . $jarak_max . ' km';
                    }
                    ?>

                    <option
                        value="<?= (int)$zona['id_zona']; ?>"
                        data-ongkir="<?= (float)$zona['biaya_ongkir']; ?>"
                    >
                        <?= e($zona['nama_zona']); ?>
                        (<?= e($label_jarak); ?>)
- Rp <?= number_format((float)$zona['biaya_ongkir'], 0, ',', '.'); ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <p class="catatan">
                Pilih zona berdasarkan perkiraan jarak lokasi tujuan
                dari toko. Admin akan memeriksa kembali alamat dan zona
                yang kamu pilih sebelum pembayaran dapat dilakukan.
            </p>

        </div>

        <label for="catatan_kartu">Pesan pada Kartu (Opsional)</label>

        <textarea
            id="catatan_kartu"
            name="catatan_kartu"
            placeholder="Tuliskan pesan yang ingin disertakan pada buket..."
            maxlength="1000"
        ></textarea>

        <div class="ringkasan-biaya">

            <p>
                <span>Harga Penawaran</span>
                <strong>
                    Rp <?= number_format($harga_penawaran, 0, ',', '.'); ?>
                </strong>
            </p>

            <p>
                <span>Ongkos Kirim</span>
                <strong id="tampilanOngkir">Rp 0</strong>
            </p>

            <p class="total">
                <span>Total Pembayaran</span>
                <strong id="tampilanTotal">
                    Rp <?= number_format($harga_penawaran, 0, ',', '.'); ?>
                </strong>
            </p>

        </div>

        <p class="catatan">
            Pastikan tanggal, metode pengiriman, dan alamat tujuan
            sudah benar sebelum melanjutkan. Jika memilih pengiriman,
            admin akan memeriksa kesesuaian alamat dan ongkir terlebih dahulu.
        </p>

        <button type="submit" id="tombolLanjut">
            Lanjutkan Pesanan
        </button>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const metodePengiriman = document.getElementById('metode_pengiriman');
    const bagianAlamat = document.getElementById('bagianAlamat');
    const bagianZona = document.getElementById('bagianZona');

    const alamatPengiriman = document.getElementById('alamat_pengiriman');
    const idZona = document.getElementById('id_zona');

    const tampilanOngkir = document.getElementById('tampilanOngkir');
    const tampilanTotal = document.getElementById('tampilanTotal');

    const tombolLanjut = document.getElementById('tombolLanjut');

    const hargaPenawaran = <?= json_encode($harga_penawaran); ?>;

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID', {
            maximumFractionDigits: 0
        });
    }

    function perbaruiPengiriman() {

        const metode = metodePengiriman.value;

        let ongkir = 0;

        // Sembunyikan bagian pengiriman terlebih dahulu
        bagianAlamat.classList.remove('aktif');
        bagianZona.classList.remove('aktif');

        alamatPengiriman.required = false;
        alamatPengiriman.disabled = true;

        idZona.required = false;
        idZona.disabled = true;

        if (metode === 'diantar') {

            bagianAlamat.classList.add('aktif');
            bagianZona.classList.add('aktif');

            alamatPengiriman.disabled = false;
            alamatPengiriman.required = true;

            idZona.disabled = false;
            idZona.required = true;

            const pilihanZona = idZona.options[idZona.selectedIndex];

            if (pilihanZona && pilihanZona.dataset.ongkir) {
                ongkir = Number(pilihanZona.dataset.ongkir);
            }

        }

        if (metode === 'ambil_sendiri') {
            ongkir = 0;
        }

        const total = hargaPenawaran + ongkir;

        tampilanOngkir.textContent = formatRupiah(ongkir);
        tampilanTotal.textContent = formatRupiah(total);

    }

    metodePengiriman.addEventListener('change', perbaruiPengiriman);

    idZona.addEventListener('change', perbaruiPengiriman);

    perbaruiPengiriman();

    document.querySelector('form').addEventListener('submit', function (event) {

        if (metodePengiriman.value === '') {
            event.preventDefault();
            alert('Silakan pilih metode pengiriman terlebih dahulu.');
            metodePengiriman.focus();
            return;
        }

        if (metodePengiriman.value === 'diantar') {

            if (alamatPengiriman.value.trim() === '') {
                event.preventDefault();
                alert('Silakan masukkan alamat pengiriman.');
                alamatPengiriman.focus();
                return;
            }

            if (idZona.value === '') {
                event.preventDefault();
                alert('Silakan pilih zona pengiriman terlebih dahulu.');
                idZona.focus();
                return;
            }

        }

    });

});
</script>