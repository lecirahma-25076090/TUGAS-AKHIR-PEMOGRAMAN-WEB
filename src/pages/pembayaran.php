<?php
require_once __DIR__ . '/../config/koneksi.php';

$kode_default = isset($_GET['kode']) ? trim($_GET['kode']) : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
$pesan = isset($_GET['pesan']) ? $_GET['pesan'] : '';

include __DIR__ . '/../components/novbar.php';
?>



<style>
/* =====================================================
   BLOOMCRAFT — KONFIRMASI PEMBAYARAN
   ELEGANT BLUSH & CREAM
   Palet konsisten dengan halaman checkout
===================================================== */

.bc-pay-page {
    --pay-blush: #FCE9E9;
    --pay-coral: #C74D4D;
    --pay-crimson: #8B1E1E;
    --pay-mahogany: #511010;
    --pay-cream: #FFF9F6;
    --pay-white: #FFFFFF;
    --pay-border: #F0D1D1;
    --pay-muted: #8B5555;
    --pay-shadow: rgba(81, 16, 16, .08);
    --pay-ease: cubic-bezier(0.22, 1, 0.36, 1);
    --pay-spring: cubic-bezier(0.34, 1.2, 0.64, 1);

    min-height: 75vh;
    padding: 36px 6% 78px;
    background: var(--pay-cream);
    font-family: 'DM Sans', 'Segoe UI', sans-serif;
    color: var(--pay-mahogany);
    overflow-x: clip;
}

.bc-pay-page *,
.bc-pay-page *::before,
.bc-pay-page *::after {
    box-sizing: border-box;
}

.bc-pay-page .container {
    max-width: 760px;
    margin: 0 auto;
    padding: 0;
}

/* HEADER */
.bc-pay-page .page-head {
    position: relative;
    overflow: hidden;
    padding: 28px 32px;
    margin-bottom: 22px;
    border-radius: 24px;
    background: var(--pay-blush);
    border: 1px solid var(--pay-border);
    box-shadow: 0 12px 30px var(--pay-shadow);
    animation: bcPayFromTop .68s var(--pay-ease) both;
}

.bc-pay-page .page-head::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: var(--pay-crimson);
}

.bc-pay-page .page-head::after {
    content: "✿";
    position: absolute;
    right: 22px;
    bottom: -30px;
    font-size: 100px;
    color: rgba(199, 77, 77, .09);
    pointer-events: none;
}

.bc-pay-page .page-head h1 {
    position: relative;
    z-index: 1;
    margin: 0 0 8px;
    font-family: 'Playfair Display', Georgia, serif;
    font-size: clamp(28px, 3.8vw, 38px);
    font-weight: 700;
    line-height: 1.2;
    color: var(--pay-mahogany);
    animation: bcPayFromLeft .65s var(--pay-ease) .1s both;
}

.bc-pay-page .page-head p {
    position: relative;
    z-index: 1;
    margin: 0;
    font-size: 13.5px;
    line-height: 1.65;
    color: var(--pay-muted);
    font-weight: 500;
    animation: bcPayFromRight .65s var(--pay-ease) .14s both;
}

/* PESAN BERHASIL */
.bc-pay-page .alert-ok {
    padding: 14px 18px;
    margin-bottom: 18px;
    border-radius: 14px;
    background: var(--pay-blush);
    border: 1px solid var(--pay-coral);
    color: var(--pay-crimson);
    font-size: 13px;
    font-weight: 700;
    animation: bcPayFromTop .55s var(--pay-ease) both;
}

/* PESAN ERROR */
.bc-pay-page .alert-err {
    padding: 14px 18px;
    margin-bottom: 18px;
    border-radius: 14px;
    background: #FFF0EE;
    border: 1px solid var(--pay-crimson);
    color: var(--pay-crimson);
    font-size: 13px;
    font-weight: 700;
    animation: bcPayFromTop .55s var(--pay-ease) both;
}

/* KARTU FORM PEMBAYARAN */
.bc-pay-page .form-card.narrow-card {
    position: relative;
    overflow: hidden;
    padding: 30px 32px;
    border-radius: 24px;
    background: var(--pay-blush);
    border: 1px solid var(--pay-border);
    box-shadow: 0 14px 32px var(--pay-shadow);
    animation: bcPayFromBottom .68s var(--pay-ease) .12s both;
}

/* FORM GROUP */
.bc-pay-page .form-group {
    margin-bottom: 18px;
    transition: transform .22s var(--pay-ease);
}

.bc-pay-page .form-group:nth-of-type(odd) {
    animation: bcPayFromLeft .65s var(--pay-ease) .16s both;
}

.bc-pay-page .form-group:nth-of-type(even) {
    animation: bcPayFromRight .65s var(--pay-ease) .2s both;
}

.bc-pay-page .form-group:focus-within {
    transform: translate3d(3px, 0, 0);
}

/* LABEL */
.bc-pay-page .form-group label {
    display: block;
    margin-bottom: 7px;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--pay-mahogany);
}

/* INPUT DAN SELECT */
.bc-pay-page .form-input {
    width: 100%;
    padding: 11px 15px;
    border-radius: 13px;
    border: 1px solid var(--pay-border);
    background: var(--pay-cream);
    color: var(--pay-mahogany);
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    outline: none;
    transition: border-color .22s ease,
                box-shadow .22s ease,
                background-color .22s ease;
}

.bc-pay-page .form-input:hover {
    border-color: var(--pay-coral);
}

.bc-pay-page .form-input:focus {
    background: var(--pay-white);
    border-color: var(--pay-coral);
    box-shadow: 0 0 0 4px rgba(199, 77, 77, .12);
}

.bc-pay-page .form-input::placeholder {
    color: #AD8585;
}

.bc-pay-page select.form-input {
    cursor: pointer;
}

.bc-pay-page input[type="file"].form-input {
    padding: 9px 12px;
    font-size: 12.5px;
    cursor: pointer;
}

/* TOMBOL PILIH FILE */
.bc-pay-page input[type="file"]::file-selector-button {
    padding: 8px 13px;
    margin-right: 10px;
    border: 0;
    border-radius: 8px;
    background: var(--pay-blush);
    color: var(--pay-crimson);
    font-weight: 700;
    cursor: pointer;
}

.bc-pay-page input[type="file"]::file-selector-button:hover {
    background: var(--pay-coral);
    color: var(--pay-white);
}

/* PREVIEW BUKTI TRANSFER */
.bc-pay-preview {
    display: none;
    margin-top: 10px;
    padding: 12px 14px;
    border-radius: 14px;
    background: var(--pay-cream);
    border: 1px dashed var(--pay-coral);
    align-items: center;
    gap: 12px;
    animation: bcPayFromBottom .45s var(--pay-ease) both;
}

.bc-pay-preview.is-visible {
    display: flex;
}

.bc-pay-preview img {
    width: 64px;
    height: 64px;
    object-fit: cover;
    border-radius: 12px;
    border: 1px solid var(--pay-border);
    flex-shrink: 0;
}

.bc-pay-preview-meta {
    min-width: 0;
    font-size: 12px;
    font-weight: 600;
    color: var(--pay-muted);
}

.bc-pay-preview-meta strong {
    display: block;
    color: var(--pay-mahogany);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* TOMBOL KIRIM */
.bc-pay-page .btn-primary {
    position: relative;
    overflow: hidden;
    width: 100%;
    min-height: 48px;
    margin-top: 6px;
    padding: 0 24px;
    border: none;
    border-radius: 999px;
    background: var(--pay-crimson);
    color: var(--pay-white);
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 8px 18px rgba(139, 30, 30, .17);
    animation: bcPayFromBottom .68s var(--pay-ease) .24s both;
    transition: transform .28s var(--pay-spring),
                box-shadow .25s ease,
                background .22s ease;
}

.bc-pay-page .btn-primary:hover {
    transform: translate3d(0, -2px, 0);
    background: var(--pay-coral);
    box-shadow: 0 12px 22px rgba(139, 30, 30, .2);
}

.bc-pay-page .btn-primary:active {
    transform: translate3d(0, 1px, 0) scale(.98);
}

.bc-pay-page .btn-primary:disabled {
    opacity: .7;
    cursor: wait;
}

/* INFORMASI REKENING */
.bc-rekening-box {
    display: none;
    margin: 0 0 20px;
    padding: 20px;
    border-radius: 16px;
    background: var(--pay-cream);
    border: 1px solid var(--pay-border);
    animation: bcPayFromBottom .4s var(--pay-ease) both;
}

.bc-rekening-box.is-visible {
    display: block;
}

.bc-rekening-box h3 {
    margin: 0 0 12px;
    color: var(--pay-mahogany);
    font-size: 16px;
}

.bc-rekening-box p {
    margin: 5px 0;
    color: var(--pay-muted);
    font-size: 12px;
}

.bc-rekening-number {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin: 14px 0;
    padding: 13px;
    border-radius: 12px;
    background: var(--pay-blush);
    border: 1px solid var(--pay-border);
}

.bc-rekening-number strong {
    font-size: 19px;
    color: var(--pay-crimson);
    letter-spacing: 1px;
    overflow-wrap: anywhere;
}

.bc-copy-btn {
    border: none;
    border-radius: 9px;
    padding: 9px 13px;
    background: var(--pay-crimson);
    color: var(--pay-white);
    font-weight: 700;
    cursor: pointer;
    flex-shrink: 0;
    transition: background .2s ease;
}

.bc-copy-btn:hover {
    background: var(--pay-coral);
}

.bc-rekening-warning {
    margin-top: 12px !important;
    padding: 10px;
    border-radius: 10px;
    background: var(--pay-blush);
    color: var(--pay-crimson) !important;
    font-weight: 700;
}

/* TOAST NOTIFIKASI */
.bc-pay-toast {
    position: fixed;
    right: 24px;
    bottom: 24px;
    z-index: 9999;
    padding: 12px 18px;
    border-radius: 999px;
    background: var(--pay-mahogany);
    color: var(--pay-white);
    border: 1px solid var(--pay-blush);
    box-shadow: 0 12px 26px rgba(81, 16, 16, .2);
    font-size: 12.5px;
    font-weight: 600;
    opacity: 0;
    transform: translate3d(0, 14px, 0);
    pointer-events: none;
    transition: opacity .28s var(--pay-ease),
                transform .28s var(--pay-ease);
}

.bc-pay-toast.show {
    opacity: 1;
    transform: translate3d(0, 0, 0);
}

/* ANIMASI */
@keyframes bcPayFromTop {
    from {
        opacity: 0;
        transform: translate3d(0, -24px, 0);
    }
    to {
        opacity: 1;
        transform: translate3d(0, 0, 0);
    }
}

@keyframes bcPayFromBottom {
    from {
        opacity: 0;
        transform: translate3d(0, 24px, 0);
    }
    to {
        opacity: 1;
        transform: translate3d(0, 0, 0);
    }
}

@keyframes bcPayFromLeft {
    from {
        opacity: 0;
        transform: translate3d(-24px, 0, 0);
    }
    to {
        opacity: 1;
        transform: translate3d(0, 0, 0);
    }
}

@keyframes bcPayFromRight {
    from {
        opacity: 0;
        transform: translate3d(24px, 0, 0);
    }
    to {
        opacity: 1;
        transform: translate3d(0, 0, 0);
    }
}

/* RESPONSIVE */
@media (max-width: 600px) {
    .bc-pay-page {
        padding: 22px 4.5% 60px;
    }

    .bc-pay-page .page-head,
    .bc-pay-page .form-card.narrow-card {
        padding: 22px 18px;
        border-radius: 20px;
    }

    .bc-pay-page .page-head h1 {
        font-size: 27px;
    }

    .bc-rekening-number {
        flex-wrap: wrap;
    }

    .bc-pay-toast {
        right: 14px;
        bottom: 14px;
        left: 14px;
        text-align: center;
    }
}

/* AKSESIBILITAS */
@media (prefers-reduced-motion: reduce) {
    .bc-pay-page *,
    .bc-pay-page *::before,
    .bc-pay-page *::after,
    .bc-pay-toast {
        animation: none !important;
        transition: none !important;
    }
}
</style>

<div class="bc-pay-page">
    <div class="container">
        <div class="page-head">
            <h1>Konfirmasi Pembayaran</h1>
            <p>Unggah bukti transfer agar pesanan buket segera diproses.</p>
        </div>

        <?php if ($pesan): ?>
            <div class="alert-ok">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert-err">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form
            method="POST"
            action="../proses/proses_pembayaran.php"
            enctype="multipart/form-data"
            class="form-card narrow-card"
            id="bcPayForm"
        >
            <div class="form-group">
                <label for="kode_pesanan">Kode Pesanan</label>
                <input
                    type="text"
                    id="kode_pesanan"
                    name="kode_pesanan"
                    class="form-input"
                    value="<?= htmlspecialchars($kode_default) ?>"
                    placeholder="Contoh: BKT-261129-XXXX"
                    required
                >
            </div>

            <div class="form-group">
                <label for="metode_pembayaran">Metode Pembayaran</label>
                <select
                    id="metode_pembayaran"
                    name="metode_pembayaran"
                    class="form-input"
                    required
                >
                    <option value="">-- Pilih Metode Pembayaran --</option>
                    <option value="Transfer BCA">Transfer BCA</option>
                    <option value="Transfer BRI">Transfer BRI</option>
                    <option value="Transfer Mandiri">Transfer Mandiri</option>
                    <option value="DANA / OVO / GoPay">DANA / OVO / GoPay</option>
                </select>
            </div>

            <div class="bc-rekening-box" id="bcRekeningBox" aria-live="polite">
                <h3>Informasi Rekening Tujuan</h3>
                <p>Metode pembayaran:</p>
                <strong id="bcNamaBank">-</strong>
                <div class="bc-rekening-number">
                    <strong id="bcNomorRekening">-</strong>
                    <button type="button" class="bc-copy-btn" id="bcCopyRekening">
                        <i class="fa-regular fa-copy"></i> Salin
                    </button>
                </div>
                <p>Atas nama: <strong>BloomCraft (Simulasi)</strong></p>
                <p class="bc-rekening-warning">
                    ⚠️ Nomor rekening/akun ini hanya untuk simulasi tugas akhir.
                    Jangan melakukan transfer sungguhan.
                </p>
            </div>

            <div class="form-group">
                <label for="nama_pengirim">
                    Nama Pemilik Rekening / Akun Pengirim
                </label>
                <input
                    type="text"
                    id="nama_pengirim"
                    name="nama_pengirim"
                    class="form-input"
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-group">
                <label for="bukti_transfer">
                    Bukti Transfer (JPG, PNG, WEBP)
                </label>
                <input
                    type="file"
                    id="bukti_transfer"
                    name="bukti_transfer"
                    class="form-input"
                    accept=".jpg,.jpeg,.png,.webp"
                    required
                >
                <div class="bc-pay-preview" id="bcPayPreview">
                    <img id="bcPayImg" alt="Pratinjau bukti transfer">
                    <div class="bc-pay-preview-meta">
                        <strong id="bcPayFileName">-</strong>
                        <span id="bcPayFileSize">-</span>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-primary" id="bcPaySubmit">
                Kirim Bukti Pembayaran
            </button>
        </form>
    </div>
</div>

<div class="bc-pay-toast" id="bcPayToast" role="status" aria-live="polite"></div>

<script>
(function () {
    const fileInput = document.getElementById('bukti_transfer');
    const previewBox = document.getElementById('bcPayPreview');
    const previewImg = document.getElementById('bcPayImg');
    const previewName = document.getElementById('bcPayFileName');
    const previewSize = document.getElementById('bcPayFileSize');
    const form = document.getElementById('bcPayForm');
    const submitBtn = document.getElementById('bcPaySubmit');
    const toast = document.getElementById('bcPayToast');


    // INFORMASI REKENING DUMMY UNTUK SIMULASI
    const metodeSelect = document.getElementById('metode_pembayaran');
    const rekeningBox = document.getElementById('bcRekeningBox');
    const namaBank = document.getElementById('bcNamaBank');
    const nomorRekening = document.getElementById('bcNomorRekening');
    const copyRekening = document.getElementById('bcCopyRekening');

    const dataRekening = {
        'Transfer BCA': {
            bank: 'Bank BCA (Simulasi)',
            nomor: '123456789'
        },
        'Transfer BRI': {
            bank: 'Bank BRI (Simulasi)',
            nomor: '987654321'
        },
        'Transfer Mandiri': {
            bank: 'Bank Mandiri (Simulasi)',
            nomor: '1122334455'
        },
        'DANA / OVO / GoPay': {
            bank: 'E-Wallet (Simulasi)',
            nomor: '0808080808'
        }
    };

    if (metodeSelect && rekeningBox && namaBank && nomorRekening) {
        metodeSelect.addEventListener('change', function () {
            const rekening = dataRekening[this.value];

            if (rekening) {
                namaBank.textContent = rekening.bank;
                nomorRekening.textContent = rekening.nomor;
                rekeningBox.classList.add('is-visible');
            } else {
                rekeningBox.classList.remove('is-visible');
            }
        });
    }

    if (copyRekening && nomorRekening) {
        copyRekening.addEventListener('click', async function () {
            const nomor = nomorRekening.textContent.trim();

            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(nomor);
                } else {
                    const temporaryInput = document.createElement('textarea');
                    temporaryInput.value = nomor;
                    temporaryInput.style.position = 'fixed';
                    temporaryInput.style.opacity = '0';
                    document.body.appendChild(temporaryInput);
                    temporaryInput.select();
                    document.execCommand('copy');
                    temporaryInput.remove();
                }
                showPayToast('Nomor rekening berhasil disalin');
            } catch (error) {
                showPayToast('Nomor rekening gagal disalin');
            }
        });
    }


    function showPayToast(msg) {
        if (!toast) return;
        toast.textContent = msg + ' ♡';
        toast.classList.add('show');
        clearTimeout(showPayToast._t);
        showPayToast._t = setTimeout(() => toast.classList.remove('show'), 2100);
    }

    if (fileInput && previewBox && previewImg && previewName && previewSize) {
        fileInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) {
                previewBox.classList.remove('is-visible');
                return;
            }
            previewName.textContent = file.name;
            previewSize.textContent = Math.max(1, Math.round(file.size / 1024)) + ' KB';
            const reader = new FileReader();
            reader.onload = function (ev) {
                previewImg.src = ev.target && ev.target.result ? ev.target.result : '';
                previewBox.classList.add('is-visible');
            };
            reader.readAsDataURL(file);
            showPayToast('Bukti transfer siap dikirim');
        });
    }

    if (form) {
        form.addEventListener('submit', function () {
            if (submitBtn) {
                submitBtn.textContent = 'Mengirim Bukti Pembayaran...';
                submitBtn.disabled = true;
            }
            showPayToast('Mengunggah bukti pembayaran...');
        });
    }
})();
</script>

<script>
/* =====================================================
   PERBAIKAN TOMBOL SCROLL TURUN HALAMAN PEMBAYARAN
===================================================== */

document.addEventListener('click', function (event) {
    const tombol = event.target.closest('#bcGlobalScrollDown');

    if (!tombol) return;

    event.preventDefault();
    event.stopImmediatePropagation();

    const footer = document.querySelector('.bc-footer')
        || document.querySelector('footer');

    if (footer) {
        footer.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
}, true);
</script>


<?php include __DIR__ . '/../components/footer.php'; ?>