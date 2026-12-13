<?php
require_once __DIR__ . '/../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Your Own Bouquet | BloomCraft</title>

    <link rel="stylesheet" href="../assets/css/style.css?v=302">

    <style>
        /* =====================================================
           BLOOMCRAFT CUSTOM BOUQUET
           Tema Blush, Coral Rose & Crimson (Selaras Admin)
        ===================================================== */

        .custom-page {
            --custom-ink: #511010;
            --custom-body: #8B1E1E;
            --custom-muted: #8B1E1E;
            --custom-primary: #8B1E1E;
            --custom-accent: #C74D4D;
            --custom-rose: #C74D4D;
            --custom-border: rgba(199, 77, 77, 0.28);
            --custom-gradient: linear-gradient(135deg, #8B1E1E 0%, #C74D4D 100%);

            width: 100%;
            min-height: 85vh;
            padding: 42px 5.5% 85px;
            box-sizing: border-box;
            background:
                radial-gradient(circle at 85% 80%, rgba(248, 215, 215, .85), transparent 42%),
                radial-gradient(circle at 10% 10%, rgba(199, 77, 77, .22), transparent 45%),
                linear-gradient(135deg, #F8D7D7 0%, #FCE9E9 52%, #FDEFEF 100%);
            color: var(--custom-ink);
            font-family: 'Plus Jakarta Sans', 'Poppins', 'Segoe UI', sans-serif;
        }

        .custom-page *,
        .custom-page *::before,
        .custom-page *::after {
            box-sizing: border-box;
        }

        .custom-container {
            max-width: 1050px;
            margin: 0 auto;
        }

        /* Heading */

        .custom-heading {
            text-align: center;
            max-width: 760px;
            margin: 0 auto 28px;
            animation: customFadeDown .65s ease both;
        }

        .custom-eyebrow {
            display: inline-block;
            padding: 7px 16px;
            margin-bottom: 13px;
            border: 1px solid var(--custom-border);
            border-radius: 999px;
            background: rgba(253, 239, 239, .92);
            color: var(--custom-primary);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .custom-heading h1 {
            margin: 0 0 12px;
            color: var(--custom-ink);
            font-family: Georgia, serif;
            font-size: clamp(30px, 4vw, 43px);
            font-weight: 600;
            line-height: 1.2;
        }

        .custom-heading h1 span {
            color: var(--custom-rose);
        }

        .custom-heading p {
            max-width: 720px;
            margin: auto;
            color: var(--custom-body);
            font-size: 13.5px;
            line-height: 1.85;
        }

        /* Informasi Custom */

        .custom-info {
            position: relative;
            overflow: hidden;
            margin-bottom: 23px;
            padding: 23px 26px;
            border: 1px solid #f4d8d8;
            border-radius: 19px;
            background: linear-gradient(135deg, rgba(253, 239, 239, .96), rgba(252, 233, 233, .95));
            box-shadow: 0 10px 26px rgba(81, 16, 16, .09);
            color: var(--custom-body);
            font-size: 13px;
            line-height: 1.8;
            animation: customFadeUp .65s ease .1s both;
        }

        .custom-info::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: var(--custom-gradient);
        }

        .custom-info strong {
            display: inline-block;
            margin-bottom: 5px;
            color: var(--custom-primary);
            font-size: 14px;
        }

        /* Form */

        .custom-form {
            padding: 34px;
            border: 1px solid #f4d8d8;
            border-radius: 24px;
            background: rgba(253, 239, 239, .96);
            box-shadow: 0 16px 38px rgba(81, 16, 16, .12);
            animation: customFadeUp .7s ease .16s both;
        }

        .form-section {
            margin-bottom: 31px;
        }

        .form-section:last-of-type {
            margin-bottom: 24px;
        }

        .form-section h3 {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 21px;
            padding-bottom: 13px;
            border-bottom: 1px solid #ecc6c6;
            color: var(--custom-primary);
            font-family: Georgia, serif;
            font-size: 19px;
            font-weight: 600;
        }

        .form-section h3::before {
            content: "✿";
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 10px;
            background: #FCE9E9;
            color: var(--custom-accent);
            font-family: sans-serif;
            font-size: 16px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            min-width: 0;
            margin-bottom: 19px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #511010;
            font-size: 12.5px;
            font-weight: 700;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            display: block;
            width: 100%;
            min-height: 45px;
            padding: 12px 14px;
            border: 1.5px solid #ecc6c6;
            border-radius: 11px;
            outline: none;
            background: #FCE9E9;
            color: var(--custom-ink);
            font-family: inherit;
            font-size: 13px;
            transition: border-color .22s ease, box-shadow .22s ease, background .22s ease;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #C74D4D;
            opacity: 0.75;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--custom-primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(199, 77, 77, .14);
        }

        .form-group textarea {
            min-height: 115px;
            resize: vertical;
            line-height: 1.7;
        }

        .form-group input[type="file"] {
            min-height: auto;
            padding: 12px;
            background: #FCE9E9;
            cursor: pointer;
        }

        .form-group input[type="file"]::file-selector-button {
            margin-right: 12px;
            padding: 9px 14px;
            border: 0;
            border-radius: 8px;
            background: #F8D7D7;
            color: var(--custom-primary);
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .upload-info {
            margin: 8px 0 0;
            color: var(--custom-muted);
            font-size: 11.5px;
            line-height: 1.6;
        }

        /* Tombol Kirim */

        .custom-submit {
            display: block;
            width: 100%;
            min-height: 50px;
            padding: 14px 20px;
            border: none;
            border-radius: 13px;
            background: var(--custom-gradient);
            color: #fff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .2px;
            cursor: pointer;
            box-shadow: 0 9px 20px rgba(139, 30, 30, .25);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .custom-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 13px 25px rgba(81, 16, 16, .32);
        }

        .custom-submit:active {
            transform: translateY(0) scale(.99);
        }

        .custom-bottom-note {
            margin: 18px 0 0;
            text-align: center;
            color: var(--custom-muted);
            font-size: 11.5px;
            line-height: 1.7;
        }

        /* Animasi */

        @keyframes customFadeDown {
            from {
                opacity: 0;
                transform: translateY(-18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes customFadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */

        @media (max-width: 768px) {
            .custom-page {
                padding: 28px 4% 60px;
            }

            .custom-form {
                padding: 24px 20px;
                border-radius: 19px;
            }

            .custom-info {
                padding: 19px 20px;
            }
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .custom-page {
                padding: 24px 4% 50px;
            }

            .custom-heading h1 {
                font-size: 29px;
            }

            .custom-heading p {
                font-size: 12.5px;
            }

            .custom-form {
                padding: 21px 16px;
            }

            .form-section h3 {
                font-size: 17px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .custom-page *,
            .custom-page *::before,
            .custom-page *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

<?php include __DIR__ . '/../components/novbar.php'; ?>

<main class="custom-page">
    <div class="custom-container">

        <header class="custom-heading">
            <span class="custom-eyebrow">SPECIAL FOR EVERY MOMENT</span>

            <h1>Create Your Own Bouquet <span>♡</span></h1>

            <p>
                Wujudkan buket impianmu! Unggah foto referensi,
                tentukan warna, pilih isi buket, dan sampaikan desain
                yang kamu inginkan. Tim BloomCraft akan membantu mewujudkannya.
            </p>
        </header>

        <div class="custom-info">
            <strong>♡ Punya desain buket sendiri?</strong><br>
            Tidak perlu khawatir jika buket yang kamu inginkan belum tersedia
            di katalog. Kirimkan foto inspirasi dan detail desainnya kepada kami.
            Tim BloomCraft akan memeriksa ketersediaan bahan dan memberikan
            penawaran harga sesuai permintaanmu.
        </div>

        <form class="custom-form"
              method="POST"
              action="../proses/proses_custom_bouquet.php"
              enctype="multipart/form-data">

            <section class="form-section">
                <h3>Informasi Pelanggan</h3>

                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Lengkap *</label>
                        <input type="text"
                               name="nama_pelanggan"
                               placeholder="Masukkan nama lengkap"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Nomor WhatsApp *</label>
                        <input type="tel"
                               name="no_whatsapp"
                               placeholder="Contoh: 08xxxxxxxxxx"
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Email (Opsional)</label>
                    <input type="email"
                           name="email"
                           placeholder="Masukkan alamat email">
                </div>
            </section>

            <section class="form-section">
                <h3>Detail Desain Buket</h3>

                <div class="form-row">
                    <div class="form-group">
                        <label>Warna Buket</label>
                        <input type="text"
                               name="warna_buket"
                               placeholder="Contoh: Pink, putih, pastel">
                    </div>

                    <div class="form-group">
                        <label>Jenis Bunga</label>
                        <select name="jenis_bunga">
                            <option value="">Pilih jenis buket</option>
                            <option value="Bunga Segar">Bunga Segar</option>
                            <option value="Bunga Artifisial">Bunga Artifisial</option>
                            <option value="Buket Uang">Buket Uang</option>
                            <option value="Buket Snack">Buket Snack</option>
                            <option value="Kombinasi">Kombinasi</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Ukuran Buket</label>
                    <select name="ukuran_buket">
                        <option value="">Pilih ukuran</option>
                        <option value="Kecil">Kecil</option>
                        <option value="Menengah">Menengah</option>
                        <option value="Besar">Besar</option>
                        <option value="Sesuai Referensi">Sesuai Referensi</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Isi Buket yang Diinginkan</label>
                    <textarea name="isi_buket"
                              placeholder="Contoh: 5 tangkai mawar, boneka kecil, cokelat, uang, dan lainnya..."></textarea>
                </div>

                <div class="form-group">
                    <label>Foto Referensi Buket</label>
                    <input type="file"
                           name="foto_referensi[]"
                           accept="image/jpeg,image/png,image/webp"
                           multiple>

                    <p class="upload-info">
                        Unggah satu atau beberapa foto inspirasi (JPG, PNG, atau WEBP).
                    </p>
                </div>

                <div class="form-group">
                    <label>Catatan Desain Tambahan</label>
                    <textarea name="catatan_desain"
                              placeholder="Jelaskan detail desain, tulisan pada buket, atau permintaan khusus lainnya..."></textarea>
                </div>
            </section>

            <section class="form-section">
                <h3>Anggaran</h3>

                <div class="form-group">
                    <label>Perkiraan Anggaran (Rp)</label>
                    <input type="number"
                           name="budget"
                           min="0"
                           step="1000"
                           placeholder="Contoh: 150000">

                    <p class="upload-info">
                        Anggaran ini menjadi acuan awal. Harga akhir akan ditentukan
                        oleh admin setelah memeriksa desain dan bahan.
                    </p>
                </div>
            </section>

            <button type="submit" class="custom-submit">
                ♡ Kirim Permintaan Custom Bouquet
            </button>

            <p class="custom-bottom-note">
                Tim BloomCraft akan memeriksa permintaanmu dan memberikan
                informasi penawaran harga melalui proses selanjutnya.
            </p>

        </form>

    </div>
</main>

<?php include __DIR__ . '/../components/footer.php'; ?>

</body>
</html>