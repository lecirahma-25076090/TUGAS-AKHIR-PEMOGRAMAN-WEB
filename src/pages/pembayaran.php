<?php
require_once __DIR__ . '/../config/koneksi.php';

$kode_default = isset($_GET['kode']) ? trim($_GET['kode']) : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
$pesan = isset($_GET['pesan']) ? $_GET['pesan'] : '';

include __DIR__ . '/../components/novbar.php';
?>

<style>
/* =====================================================
   BLOOMCRAFT KONFIRMASI PEMBAYARAN — SOFT LAVENDER & MULTI-SIDE
   (Selaras dengan Admin • Tanpa mengubah struktur & logika)
===================================================== */

.bc-pay-page {
    --lav-bg: #d8c3f8;
    --lav-bg-grad: linear-gradient(135deg, #cbb2f5 0%, #e2d1fc 52%, #f5d9ec 100%);
    --lav-banner-grad: linear-gradient(145deg, rgba(252, 248, 255, 0.94) 0%, rgba(242, 228, 252, 0.92) 56%, rgba(232, 212, 248, 0.92) 100%);
    --lav-card: rgba(251, 246, 255, 0.92);
    --lav-soft-card: rgba(243, 232, 255, 0.88);
    --lav-border: rgba(139, 92, 246, 0.32);
    --lav-border-soft: rgba(255, 255, 255, 0.78);
    --lav-ink: #190830;
    --lav-body: #361863;
    --lav-muted: #5b3a8c;
    --lav-primary: #6d28d9;
    --lav-accent: #c026d3;
    --lav-rose: #be185d;
    --lav-btn: linear-gradient(135deg, #6d28d9 0%, #c026d3 100%);
    --lav-ease: cubic-bezier(0.22, 1, 0.36, 1);
    --lav-spring: cubic-bezier(0.34, 1.45, 0.64, 1);

    min-height: 75vh;
    background-color: var(--lav-bg);
    background-image:
        radial-gradient(circle at 82% 85%, rgba(255, 228, 242, 0.85) 0%, transparent 45%),
        radial-gradient(circle at 18% 15%, rgba(167, 139, 250, 0.55) 0%, transparent 50%),
        var(--lav-bg-grad);
    padding: 36px 6% 78px;
    font-family: 'Plus Jakarta Sans', 'Poppins', 'Segoe UI', system-ui, sans-serif;
    color: var(--lav-ink);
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

.bc-pay-page .page-head {
    position: relative;
    overflow: hidden;
    padding: 28px 32px;
    margin-bottom: 22px;
    border-radius: 24px;
    background: var(--lav-banner-grad);
    border: 1.5px solid var(--lav-border-soft);
    box-shadow: 0 16px 34px rgba(88, 28, 135, 0.14);
    animation: bcPayFromTop 0.68s var(--lav-ease) both;
}

.bc-pay-page .page-head::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #6d28d9, #c026d3, #be185d);
}

.bc-pay-page .page-head h1 {
    margin: 0 0 8px;
    font-family: Georgia, serif;
    font-size: clamp(28px, 3.8vw, 38px);
    font-weight: 700;
    line-height: 1.2;
    color: var(--lav-ink);
    animation: bcPayFromLeft 0.65s var(--lav-ease) 0.1s both;
}

.bc-pay-page .page-head p {
    margin: 0;
    font-size: 13.5px;
    line-height: 1.65;
    color: var(--lav-body);
    font-weight: 500;
    animation: bcPayFromRight 0.65s var(--lav-ease) 0.14s both;
}

.bc-pay-page .alert-ok {
    padding: 14px 18px;
    margin-bottom: 18px;
    border-radius: 16px;
    background: var(--lav-soft-card);
    border: 1.5px solid var(--lav-primary);
    color: var(--lav-primary);
    font-size: 13px;
    font-weight: 700;
    animation: bcPayFromTop 0.55s var(--lav-ease) both;
}

.bc-pay-page .alert-err {
    padding: 14px 18px;
    margin-bottom: 18px;
    border-radius: 16px;
    background: rgba(252, 231, 243, 0.94);
    border: 1.5px solid var(--lav-rose);
    color: #831843;
    font-size: 13px;
    font-weight: 700;
    animation: bcPayFromTop 0.55s var(--lav-ease) both;
}

.bc-pay-page .form-card.narrow-card {
    position: relative;
    overflow: hidden;
    padding: 30px 32px;
    border-radius: 24px;
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    box-shadow: 0 16px 34px rgba(88, 28, 135, 0.12);
    animation: bcPayFromBottom 0.68s var(--lav-ease) 0.12s both;
}

.bc-pay-page .form-group {
    margin-bottom: 18px;
    transition: transform 0.22s var(--lav-ease);
}

.bc-pay-page .form-group:nth-of-type(odd) {
    animation: bcPayFromLeft 0.65s var(--lav-ease) 0.16s both;
}

.bc-pay-page .form-group:nth-of-type(even) {
    animation: bcPayFromRight 0.65s var(--lav-ease) 0.2s both;
}

.bc-pay-page .form-group:focus-within {
    transform: translate3d(4px, 0, 0);
}

.bc-pay-page .form-group label {
    display: block;
    margin-bottom: 7px;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--lav-body);
}

.bc-pay-page .form-input {
    width: 100%;
    padding: 11px 15px;
    border-radius: 14px;
    border: 1.5px solid var(--lav-border);
    background: rgba(255, 255, 255, 0.9);
    color: var(--lav-ink);
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    outline: none;
    transition: border-color 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease;
}

.bc-pay-page .form-input:hover {
    border-color: var(--lav-primary);
}

.bc-pay-page .form-input:focus {
    background: #ffffff;
    border-color: var(--lav-primary);
    box-shadow: 0 0 0 4px rgba(109, 40, 217, 0.16);
}

.bc-pay-page select.form-input {
    cursor: pointer;
}

.bc-pay-page input[type="file"].form-input {
    padding: 9px 12px;
    font-size: 12.5px;
    cursor: pointer;
}

.bc-pay-preview {
    display: none;
    margin-top: 10px;
    padding: 12px 14px;
    border-radius: 16px;
    background: var(--lav-soft-card);
    border: 1px dashed var(--lav-primary);
    align-items: center;
    gap: 12px;
    animation: bcPayFromBottom 0.45s var(--lav-ease) both;
}

.bc-pay-preview.is-visible {
    display: flex;
}

.bc-pay-preview img {
    width: 64px;
    height: 64px;
    object-fit: cover;
    border-radius: 12px;
    border: 1.5px solid var(--lav-border);
    flex-shrink: 0;
}

.bc-pay-preview-meta {
    min-width: 0;
    font-size: 12px;
    font-weight: 600;
    color: var(--lav-body);
}

.bc-pay-preview-meta strong {
    display: block;
    color: var(--lav-ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.bc-pay-page .btn-primary {
    position: relative;
    overflow: hidden;
    width: 100%;
    min-height: 48px;
    margin-top: 6px;
    padding: 0 24px;
    border: none;
    border-radius: 999px;
    background: var(--lav-btn);
    color: #ffffff;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 10px 22px -5px rgba(109, 40, 217, 0.42);
    animation: bcPayFromBottom 0.68s var(--lav-ease) 0.24s both;
    transition: transform 0.28s var(--lav-spring), box-shadow 0.25s ease, filter 0.22s ease;
}

.bc-pay-page .btn-primary:hover {
    transform: translate3d(0, -2px, 0) scale(1.015);
    box-shadow: 0 14px 26px -5px rgba(192, 38, 211, 0.5);
    filter: brightness(1.04);
}

.bc-pay-page .btn-primary:active {
    transform: translate3d(0, 1px, 0) scale(0.96);
}

/* Visual Feedback Toast */
.bc-pay-toast {
    position: fixed;
    right: 24px;
    bottom: 24px;
    z-index: 9999;
    padding: 12px 18px;
    border-radius: 999px;
    background: var(--lav-ink);
    color: #ffffff;
    border: 1.5px solid rgba(255, 255, 255, 0.75);
    box-shadow: 0 12px 26px rgba(25, 8, 48, 0.28);
    font-size: 12.5px;
    font-weight: 600;
    opacity: 0;
    transform: translate3d(0, 14px, 0);
    pointer-events: none;
    transition: opacity 0.28s var(--lav-ease), transform 0.28s var(--lav-ease);
}

.bc-pay-toast.show {
    opacity: 1;
    transform: translate3d(0, 0, 0);
}

@keyframes bcPayFromTop {
    from { opacity: 0; transform: translate3d(0, -24px, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcPayFromBottom {
    from { opacity: 0; transform: translate3d(0, 24px, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcPayFromLeft {
    from { opacity: 0; transform: translate3d(-32px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcPayFromRight {
    from { opacity: 0; transform: translate3d(32px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@media (prefers-reduced-motion: reduce) {
    .bc-pay-page,
    .bc-pay-page *,
    .bc-pay-page *::before,
    .bc-pay-page *::after {
        animation: none !important;
        transition: none !important;
    }
}

@media (max-width: 600px) {
    .bc-pay-page {
        padding: 22px 4.5% 60px;
    }

    .bc-pay-page .page-head,
    .bc-pay-page .form-card.narrow-card {
        padding: 22px 18px;
        border-radius: 20px;
    }
}

/* INFORMASI REKENING PEMBAYARAN - TAMBAHAN */
.bc-rekening-box {
    display: none;
    margin: 0 0 20px;
    padding: 20px;
    border-radius: 18px;
    background: linear-gradient(135deg, #f3e8ff, #fce7f3);
    border: 1.5px solid var(--lav-border);
    animation: bcPayFromBottom 0.4s var(--lav-ease) both;
}

.bc-rekening-box.is-visible {
    display: block;
}

.bc-rekening-box h3 {
    margin: 0 0 12px;
    color: var(--lav-ink);
    font-size: 16px;
}

.bc-rekening-box p {
    margin: 5px 0;
    color: var(--lav-body);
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
    background: #ffffff;
    border: 1px solid var(--lav-border);
}

.bc-rekening-number strong {
    font-size: 19px;
    color: var(--lav-primary);
    letter-spacing: 1px;
    overflow-wrap: anywhere;
}

.bc-copy-btn {
    border: none;
    border-radius: 9px;
    padding: 9px 13px;
    background: var(--lav-btn);
    color: #ffffff;
    font-weight: 700;
    cursor: pointer;
    flex-shrink: 0;
}

.bc-rekening-warning {
    margin-top: 12px !important;
    padding: 10px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.7);
    font-weight: 700;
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

<?php include __DIR__ . '/../components/footer.php'; ?>