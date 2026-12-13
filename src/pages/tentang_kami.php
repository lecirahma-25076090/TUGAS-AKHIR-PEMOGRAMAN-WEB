<?php
require_once __DIR__ . '/../config/koneksi.php';

// Nomor WhatsApp admin
$nomor_admin = '6281234567890';
$pesan_wa = 'Halo Admin BloomCraft, saya ingin bertanya mengenai pemesanan buket.';
$link_wa = 'https://wa.me/' . $nomor_admin . '?text=' . urlencode($pesan_wa);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FCE9E9">
    <title>Tentang Kami | BloomCraft</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

    <style>
    /* =====================================================
       BLOOMCRAFT - TENTANG KAMI
       Palet asli dipertahankan: pink, crimson rose, marun
       Fitur: masking text, scroll reveal, parallax,
              page transition, tombol navigasi scroll
    ===================================================== */

    :root {
        --rose-bg: #FCE9E9;
        --rose-primary: #C74D4D;
        --rose-deep: #8B1E1E;
        --rose-dark: #511010;
        --rose-text: #511010;
        --rose-body: #633535;
        --rose-muted: #865B5B;
        --rose-white: #FFFDFC;
        --rose-soft: #FFF4F2;
        --rose-border: rgba(139, 30, 30, .15);
        --rose-gradient: linear-gradient(135deg, #C74D4D, #8B1E1E);
        --rose-background: linear-gradient(135deg, #FFF8F6 0%, #FCE9E9 50%, #F9DCDC 100%);
        --ease: cubic-bezier(.22, 1, .36, 1);
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    html {
        scroll-behavior: smooth;
        scroll-padding-top: 105px;
    }

    body {
        font-family: 'DM Sans', sans-serif;
        background: var(--rose-background);
        color: var(--rose-text);
        overflow-x: hidden;
        -webkit-tap-highlight-color: transparent;
    }

    a { color: inherit; }
    button { font: inherit; }

    .scroll-progress {
        position: fixed;
        top: 0; left: 0;
        width: 0; height: 4px;
        z-index: 10001;
        background: var(--rose-gradient);
        box-shadow: 0 2px 10px rgba(139,30,30,.25);
        transform-origin: left;
    }

    /* Transisi halaman saat membuka halaman internal */
    .page-transition {
        position: fixed;
        inset: 0;
        z-index: 10000;
        background: var(--rose-dark);
        pointer-events: none;
        transform: translateY(100%);
        transition: transform .58s var(--ease);
    }

    .page-transition.active { transform: translateY(0); }

    .page-transition::after {
        content: 'BloomCraft';
        position: absolute;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-size: 34px;
        letter-spacing: 1px;
        white-space: nowrap;
    }

    .about-page {
        position: relative;
        min-height: 100vh;
        isolation: isolate;
        background:
            radial-gradient(circle at 10% 20%, rgba(255,255,255,.9), transparent 32%),
            radial-gradient(circle at 90% 65%, rgba(199,77,77,.10), transparent 35%),
            var(--rose-background);
    }

    .about-page::before,
    .about-page::after {
        content: '';
        position: absolute;
        z-index: -1;
        width: 300px; height: 300px;
        border-radius: 50%;
        filter: blur(90px);
        pointer-events: none;
    }

    .about-page::before {
        top: 500px; left: -180px;
        background: rgba(199,77,77,.12);
    }

    .about-page::after {
        top: 1500px; right: -180px;
        background: rgba(139,30,30,.10);
    }

    /* NAVBAR */
    .about-navbar {
        position: sticky;
        top: 12px;
        z-index: 100;
        width: 92%;
        max-width: 1250px;
        min-height: 68px;
        margin: 14px auto 0;
        padding: 12px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        background: rgba(255,253,252,.92);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(139,30,30,.13);
        border-radius: 18px;
        box-shadow: 0 8px 30px rgba(81,16,16,.08);
        animation: navbarEnter .8s var(--ease) both;
    }

    .about-logo {
        text-decoration: none;
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-weight: 700;
        font-size: 25px;
        color: var(--rose-dark);
        white-space: nowrap;
    }

    .about-logo span { color: var(--rose-primary); }

    .about-nav-links {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 5px;
    }

    .about-nav-links a {
        padding: 10px 13px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        color: var(--rose-body);
        border-radius: 30px;
        transition: .3s var(--ease);
    }

    .about-nav-links a:hover,
    .about-nav-links a.active {
        color: var(--rose-deep);
        background: #FCE9E9;
    }

    .about-cart {
        padding: 12px 19px;
        background: var(--rose-gradient);
        color: white;
        border-radius: 30px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 800;
        box-shadow: 0 6px 15px rgba(139,30,30,.20);
        transition: .3s var(--ease);
        white-space: nowrap;
    }

    .about-cart:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(139,30,30,.30);
    }

    /* MASKING TEXT */
    .mask-text {
        display: block;
        overflow: hidden;
        padding-bottom: .12em;
    }

    .mask-text > span {
        display: block;
        transform: translateY(115%);
        opacity: 0;
        transition: transform 1s var(--ease), opacity .8s ease;
    }

    .mask-text.revealed > span {
        transform: translateY(0);
        opacity: 1;
    }

    .mask-text.delay-1 > span { transition-delay: .15s; }
    .mask-text.delay-2 > span { transition-delay: .3s; }

    /* HERO */
    .about-hero {
        position: relative;
        width: 92%;
        max-width: 1160px;
        min-height: 590px;
        margin: 45px auto 80px;
        display: grid;
        grid-template-columns: 1fr .9fr;
        align-items: center;
        gap: 60px;
        scroll-margin-top: 100px;
    }

    .hero-content { position: relative; z-index: 2; }

    .hero-label {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 24px;
        padding: 9px 15px;
        border-radius: 30px;
        background: rgba(255,255,255,.75);
        border: 1px solid var(--rose-border);
        color: var(--rose-deep);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .hero-label::before {
        content: '';
        width: 7px; height: 7px;
        border-radius: 50%;
        background: var(--rose-primary);
        box-shadow: 0 0 0 4px rgba(199,77,77,.12);
    }

    .hero-title {
        max-width: 650px;
        font-family: 'Playfair Display', serif;
        font-size: clamp(43px, 5.5vw, 72px);
        line-height: 1.12;
        font-weight: 600;
        letter-spacing: -2px;
        color: var(--rose-dark);
    }

    .hero-title em,
    .section-title em,
    .philosophy blockquote em,
    .about-final h2 em {
        color: var(--rose-primary);
        font-weight: 500;
    }

    .hero-description {
        max-width: 490px;
        margin-top: 24px;
        font-size: 16px;
        line-height: 1.9;
        color: var(--rose-body);
        font-weight: 500;
    }

    .hero-actions,
    .final-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 13px;
        margin-top: 30px;
    }

    .btn-primary,
    .btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 48px;
        padding: 0 23px;
        border-radius: 30px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 800;
        transition: .3s var(--ease);
    }

    .btn-primary {
        background: var(--rose-gradient);
        color: white;
        box-shadow: 0 8px 20px rgba(139,30,30,.20);
    }

    .btn-secondary {
        background: white;
        border: 1px solid var(--rose-border);
        color: var(--rose-deep);
    }

    .btn-primary:hover,
    .btn-secondary:hover { transform: translateY(-4px); }

    .hero-image-wrap {
        position: relative;
        width: 100%;
        max-width: 440px;
        height: 490px;
        margin: auto;
        border-radius: 220px 220px 25px 25px;
        overflow: hidden;
        box-shadow: 0 25px 55px rgba(81,16,16,.18);
        background: #EBC5C0;
    }

    .hero-image {
        position: absolute;
        inset: -8%;
        width: 116%; height: 116%;
        object-fit: cover;
        will-change: transform;
        transform: translate3d(0,0,0) scale(1.03);
    }

    .hero-image-wrap::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 55%, rgba(81,16,16,.35));
        pointer-events: none;
    }

    .hero-image-caption {
        position: absolute;
        bottom: 25px; left: 22px;
        z-index: 2;
        padding: 12px 17px;
        border-radius: 12px;
        color: white;
        background: rgba(81,16,16,.55);
        backdrop-filter: blur(10px);
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-size: 16px;
    }

    .hero-flower {
        position: absolute;
        top: 35px; right: -12px;
        z-index: 3;
        width: 75px; height: 75px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: white;
        color: var(--rose-primary);
        font-size: 36px;
        box-shadow: 0 8px 25px rgba(81,16,16,.12);
        animation: flowerFloat 4s ease-in-out infinite;
    }

    /* SECTION UMUM */
    .about-section {
        width: 92%;
        max-width: 1160px;
        margin: 0 auto 100px;
        scroll-margin-top: 105px;
    }

    .section-eyebrow {
        display: block;
        margin-bottom: 16px;
        color: var(--rose-primary);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
    }

    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(32px, 4vw, 48px);
        line-height: 1.25;
        font-weight: 600;
        color: var(--rose-dark);
    }

    .section-description {
        margin-top: 16px;
        font-size: 15px;
        line-height: 1.9;
        font-weight: 500;
        color: var(--rose-body);
    }

    /* CERITA */
    .story-section {
        padding: 65px 7%;
        border-radius: 30px;
        background: rgba(255,253,252,.88);
        border: 1px solid rgba(139,30,30,.10);
        box-shadow: 0 18px 50px rgba(81,16,16,.06);
        display: grid;
        grid-template-columns: .85fr 1.15fr;
        align-items: center;
        gap: 65px;
    }

    .story-heading { max-width: 390px; }
    .story-heading .section-title { font-size: clamp(38px, 4vw, 52px); }

    .story-content p {
        font-size: 15px;
        line-height: 2;
        color: var(--rose-body);
        font-weight: 500;
        margin-bottom: 20px;
    }

    .story-signature {
        display: block;
        margin-top: 30px;
        text-align: right;
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-size: 25px;
        font-weight: 600;
        color: var(--rose-deep);
    }

    /* FILOSOFI */
    .philosophy {
        position: relative;
        min-height: 330px;
        padding: 65px 8%;
        border-radius: 28px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        background: linear-gradient(110deg, rgba(81,16,16,.96), rgba(139,30,30,.93));
        box-shadow: 0 20px 45px rgba(81,16,16,.15);
    }

    .philosophy::before {
        content: '❀';
        position: absolute;
        right: 35px; bottom: -75px;
        font-size: 230px;
        color: rgba(255,255,255,.055);
        transform: rotate(-15deg);
        pointer-events: none;
    }

    .philosophy .section-eyebrow { color: #F5BDBD; }

    .philosophy blockquote {
        position: relative;
        z-index: 1;
        max-width: 800px;
        font-family: 'Playfair Display', serif;
        font-size: clamp(28px, 4vw, 43px);
        line-height: 1.4;
        color: white;
    }

    .philosophy blockquote em { color: #F4B4B4; }

    .philosophy p {
        position: relative;
        z-index: 1;
        max-width: 650px;
        margin-top: 22px;
        color: rgba(255,255,255,.90);
        font-size: 15px;
        line-height: 1.8;
    }

    /* PARALLAX */
    .parallax-banner {
        position: relative;
        width: 100%;
        height: 360px;
        border-radius: 25px;
        overflow: hidden;
        background: #A85B51;
        box-shadow: 0 20px 45px rgba(81,16,16,.12);
    }

    .parallax-banner img {
        position: absolute;
        top: -15%; left: 0;
        width: 100%; height: 130%;
        object-fit: cover;
        will-change: transform;
        transform: translate3d(0,0,0) scale(1.04);
    }

    .parallax-banner::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(81,16,16,.65), rgba(81,16,16,.08));
    }

    .parallax-caption {
        position: absolute;
        z-index: 2;
        top: 50%; left: 7%;
        max-width: 500px;
        transform: translateY(-50%);
        color: white;
    }

    .parallax-caption span {
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 3px;
        color: #FCE9E9;
    }

    .parallax-caption h2 {
        margin-top: 15px;
        font-family: 'Playfair Display', serif;
        font-size: clamp(32px, 4vw, 48px);
        line-height: 1.3;
    }

    /* NILAI */
    .values-heading {
        text-align: center;
        max-width: 650px;
        margin: 0 auto 45px;
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        gap: 22px;
    }

    .value-card {
        position: relative;
        min-height: 310px;
        padding: 32px 27px;
        border-radius: 22px;
        background: rgba(255,253,252,.94);
        border: 1px solid var(--rose-border);
        box-shadow: 0 12px 35px rgba(81,16,16,.055);
        overflow: hidden;
        transition: transform .4s var(--ease), box-shadow .4s ease, border-color .3s ease;
    }

    .value-card::after {
        content: '';
        position: absolute;
        width: 140px; height: 140px;
        right: -65px; bottom: -65px;
        border-radius: 50%;
        background: rgba(199,77,77,.08);
        transition: transform .5s var(--ease);
    }

    .value-card:hover {
        transform: translateY(-9px);
        border-color: rgba(199,77,77,.4);
        box-shadow: 0 22px 45px rgba(81,16,16,.12);
    }

    .value-card:hover::after { transform: scale(1.5); }

    .value-number {
        font-family: 'Playfair Display', serif;
        font-size: 38px;
        font-style: italic;
        color: rgba(199,77,77,.65);
        margin-bottom: 22px;
    }

    .value-icon {
        display: grid;
        place-items: center;
        width: 52px; height: 52px;
        margin-bottom: 20px;
        border-radius: 16px;
        background: #FCE9E9;
        border: 1px solid var(--rose-border);
        color: var(--rose-deep);
        font-size: 24px;
    }

    .value-card h3 {
        margin-bottom: 13px;
        font-family: 'Playfair Display', serif;
        font-size: 22px;
        color: var(--rose-dark);
    }

    .value-card p {
        position: relative;
        z-index: 1;
        font-size: 14px;
        line-height: 1.9;
        font-weight: 500;
        color: var(--rose-body);
    }

    /* PENUTUP */
    .about-final {
        position: relative;
        padding: 75px 30px;
        border-radius: 30px;
        text-align: center;
        background: rgba(255,253,252,.92);
        border: 1px solid var(--rose-border);
        box-shadow: 0 18px 45px rgba(81,16,16,.07);
        overflow: hidden;
    }

    .about-final::before,
    .about-final::after {
        content: '✿';
        position: absolute;
        color: rgba(199,77,77,.12);
        font-size: 130px;
        pointer-events: none;
    }

    .about-final::before { top: -30px; left: -15px; }
    .about-final::after { bottom: -45px; right: -15px; }

    .about-final h2 {
        position: relative;
        z-index: 1;
        max-width: 700px;
        margin: auto;
        font-family: 'Playfair Display', serif;
        font-size: clamp(32px, 4vw, 47px);
        line-height: 1.35;
        color: var(--rose-dark);
    }

    .about-final p {
        position: relative;
        z-index: 1;
        max-width: 600px;
        margin: 20px auto 27px;
        font-size: 15px;
        line-height: 1.9;
        color: var(--rose-body);
        font-weight: 500;
    }

    .final-actions {
        position: relative;
        z-index: 1;
        justify-content: center;
        margin-top: 0;
    }

    /* FOOTER */
    .about-footer {
        padding: 32px 20px;
        margin-top: 60px;
        text-align: center;
        background: var(--rose-dark);
        color: rgba(255,255,255,.92);
    }

    .about-footer strong {
        display: block;
        margin-bottom: 8px;
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-size: 22px;
        color: white;
    }

    .about-footer p { font-size: 13px; line-height: 1.8; }

    /* SCROLL REVEAL: elemen muncul setiap masuk viewport */
    .reveal {
        opacity: 0;
        transform: translate3d(0, 42px, 0);
        transition: opacity .75s ease, transform .85s var(--ease);
        will-change: opacity, transform;
    }

    .reveal.from-left { transform: translate3d(-42px, 0, 0); }
    .reveal.from-right { transform: translate3d(42px, 0, 0); }

    .reveal.visible {
        opacity: 1;
        transform: translate3d(0,0,0);
    }

    .values-grid .value-card:nth-child(2) { transition-delay: .10s; }
    .values-grid .value-card:nth-child(3) { transition-delay: .20s; }

    /* TOMBOL SCROLL TURUN / KEMBALI KE ATAS */
    .scroll-control {
        position: fixed;
        right: 27px;
        bottom: 28px;
        z-index: 500;
        width: 54px;
        height: 54px;
        display: grid;
        place-items: center;
        border: 1px solid rgba(255,255,255,.75);
        border-radius: 50%;
        background: var(--rose-gradient);
        color: white;
        font-size: 25px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 8px 25px rgba(81,16,16,.25);
        transition: transform .35s var(--ease), box-shadow .3s ease, opacity .3s ease;
        animation: buttonPulse 2.8s ease-in-out infinite;
    }

    .scroll-control:hover {
        transform: translateY(-5px) scale(1.06);
        box-shadow: 0 13px 30px rgba(81,16,16,.32);
    }

    .scroll-control:active { transform: scale(.92); }
    .scroll-control span { display: block; line-height: 1; }

    .scroll-control:focus-visible,
    a:focus-visible {
        outline: 3px solid rgba(199,77,77,.45);
        outline-offset: 4px;
    }

    @keyframes navbarEnter {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes flowerFloat {
        0%, 100% { transform: translateY(0) rotate(0); }
        50% { transform: translateY(-10px) rotate(8deg); }
    }

    @keyframes buttonPulse {
        0%, 100% { box-shadow: 0 8px 25px rgba(81,16,16,.25), 0 0 0 0 rgba(199,77,77,.18); }
        50% { box-shadow: 0 8px 25px rgba(81,16,16,.25), 0 0 0 8px rgba(199,77,77,0); }
    }

    /* TABLET */
    @media (max-width: 900px) {
        .about-hero { gap: 30px; min-height: 500px; }
        .hero-image-wrap { height: 390px; }
        .story-section { gap: 35px; padding: 45px 5%; }
        .values-grid { gap: 14px; }
        .value-card { padding: 25px 20px; }
    }

    /* MOBILE */
    @media (max-width: 650px) {
        html { scroll-padding-top: 145px; }

        .about-navbar {
            width: 94%;
            padding: 12px 14px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .about-logo { font-size: 22px; }

        .about-nav-links {
            order: 3;
            width: 100%;
            justify-content: flex-start;
            overflow-x: auto;
            flex-wrap: nowrap;
            padding-bottom: 3px;
        }

        .about-nav-links a {
            white-space: nowrap;
            font-size: 12px;
            padding: 9px 11px;
        }

        .about-cart { font-size: 12px; padding: 10px 14px; }

        .about-hero {
            width: 90%;
            margin: 35px auto 65px;
            grid-template-columns: 1fr;
            gap: 35px;
        }

        .hero-title {
            font-size: clamp(42px, 11vw, 58px);
            letter-spacing: -1.5px;
        }

        .hero-description { font-size: 15px; }

        .hero-image-wrap { width: 88%; height: 380px; }

        .about-section { width: 90%; margin-bottom: 65px; }

        .story-section {
            grid-template-columns: 1fr;
            gap: 25px;
            padding: 35px 25px;
            border-radius: 23px;
        }

        .story-heading .section-title { font-size: 38px; }
        .story-content p, .section-description { font-size: 14px; }

        .story-signature { font-size: 22px; }

        .philosophy { min-height: 300px; padding: 45px 23px; }
        .philosophy p { font-size: 14px; }

        .parallax-banner { height: 300px; }
        .parallax-caption { left: 25px; right: 20px; }

        .values-grid { grid-template-columns: 1fr; gap: 16px; }
        .value-card { min-height: auto; padding: 28px; }

        .about-final { padding: 55px 22px; }
        .about-final p { font-size: 14px; }

        .scroll-control {
            width: 49px; height: 49px;
            right: 17px; bottom: 18px;
            font-size: 22px;
        }
    }

    /* AKSESIBILITAS */
    @media (prefers-reduced-motion: reduce) {
        html { scroll-behavior: auto !important; }

        *, *::before, *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
        }

        .reveal {
            opacity: 1;
            transform: none;
            will-change: auto;
        }

        .mask-text > span {
            opacity: 1;
            transform: none;
        }
    }
    </style>
</head>

<body>
<div class="scroll-progress" id="scrollProgress"></div>
<div class="page-transition" id="pageTransition" aria-hidden="true"></div>

<div class="about-page">

    <!-- NAVBAR -->
    <header class="about-navbar">
        <a href="../index.php" class="about-logo page-link">BloomCraft<span>.</span></a>

        <nav class="about-nav-links" aria-label="Navigasi utama">
            <a href="../index.php" class="page-link">Beranda</a>
            <a href="katalog.php" class="page-link">Katalog</a>
            <a href="cara_pemesanan.php" class="page-link">Cara Pemesanan</a>
            <a href="tentang_kami.php" class="active" aria-current="page">Tentang Kami</a>
        </nav>

        <a href="keranjang.php" class="about-cart page-link">Keranjang ↗</a>
    </header>

    <!-- HERO -->
    <section class="about-hero" id="top" data-scroll-section>
        <div class="hero-content">
            <span class="hero-label reveal">THE BEAUTY OF EVERY FLOWER</span>

            <h1 class="hero-title">
                <span class="mask-text"><span>Every flower</span></span>
                <span class="mask-text delay-1"><span>has its own</span></span>
                <span class="mask-text delay-2"><span><em>beautiful story.</em></span></span>
            </h1>

            <p class="hero-description reveal">
                Setiap bunga memiliki cerita, setiap buket menyimpan perasaan.
                Melalui BloomCraft, kami ingin membantu menyampaikan kasih sayang,
                kebahagiaan, dan perhatian melalui rangkaian buket yang penuh makna.
            </p>

            <div class="hero-actions reveal">
                <a href="katalog.php" class="btn-primary page-link">Explore Our Bouquets ↗</a>
                <a href="#our-story" class="btn-secondary scroll-link">Our Story ↓</a>
            </div>
        </div>

        <div class="hero-image-wrap reveal from-right">
            <img
                src="https://images.unsplash.com/photo-1490750967868-88aa4486c946?w=1000&auto=format&fit=crop&q=85"
                alt="Rangkaian bunga indah BloomCraft"
                class="hero-image parallax-image"
                loading="eager"
            >
            <div class="hero-image-caption">Little things, big feelings.</div>
            <div class="hero-flower" aria-hidden="true">✿</div>
        </div>
    </section>

    <!-- CERITA KAMI -->
    <section class="about-section story-section reveal" id="our-story" data-scroll-section>
        <div class="story-heading">
            <span class="section-eyebrow">— THE STORY BEHIND US</span>
            <h2 class="section-title">Lebih dari sekadar <em>sebuah buket.</em></h2>
        </div>

        <div class="story-content">
            <p>
                BloomCraft hadir sebagai tempat untuk merangkai berbagai bentuk
                perhatian melalui buket yang indah dan penuh makna. Kami percaya
                bahwa sebuah hadiah tidak harus selalu mewah untuk membuat
                seseorang merasa istimewa.
            </p>
            <p>
                Terkadang, rangkaian bunga sederhana mampu menyampaikan perasaan
                yang sulit diungkapkan dengan kata-kata.
            </p>
            <p>
                Melalui BloomCraft, pelanggan dapat menemukan berbagai pilihan
                buket bunga, buket uang, buket snack, bunga artifisial, hingga
                buket custom yang dapat disesuaikan dengan keinginan.
            </p>
            <p>
                Kami menghadirkan pengalaman pemesanan yang praktis agar setiap
                pelanggan dapat mempersiapkan hadiah spesial dengan lebih mudah.
            </p>
            <span class="story-signature">With love, BloomCraft.</span>
        </div>
    </section>

    <!-- FILOSOFI -->
    <section class="about-section philosophy reveal" id="philosophy" data-scroll-section>
        <span class="section-eyebrow">OUR LITTLE PHILOSOPHY</span>
        <blockquote>"Some feelings are better expressed through <em>flowers.</em>"</blockquote>
        <p>
            Karena sebuah buket bukan hanya tentang bunga, tetapi juga tentang
            perhatian, ketulusan, dan kenangan yang ingin disampaikan.
        </p>
    </section>

    <!-- GAMBAR PARALLAX -->
    <section class="about-section reveal" id="meaning" data-scroll-section>
        <div class="parallax-banner">
            <img
                src="https://images.unsplash.com/photo-1525310072745-f49212b5ac6d?w=1400&auto=format&fit=crop&q=85"
                alt="Keindahan rangkaian bunga"
                class="parallax-image"
                loading="lazy"
            >
            <div class="parallax-caption">
                <span>A LITTLE GIFT, A BIG MEANING</span>
                <h2>Hadiah sederhana, kenangan yang luar biasa.</h2>
            </div>
        </div>
    </section>

    <!-- NILAI BLOOMCRAFT -->
    <section class="about-section" id="our-values" data-scroll-section>
        <div class="values-heading reveal">
            <span class="section-eyebrow">— WHAT MAKES US SPECIAL</span>
            <h2 class="section-title">Keindahan dalam <em>setiap detail.</em></h2>
            <p class="section-description">
                Kami menghadirkan beragam pilihan dan kemudahan agar setiap
                hadiah dapat menjadi sesuatu yang lebih personal dan berkesan.
            </p>
        </div>

        <div class="values-grid">
            <article class="value-card reveal">
                <div class="value-number">01</div>
                <div class="value-icon" aria-hidden="true">✿</div>
                <h3>For Every Moment</h3>
                <p>
                    Hadirkan kebahagiaan melalui rangkaian buket untuk ulang tahun,
                    wisuda, anniversary, hari spesial, dan berbagai momen berharga lainnya.
                </p>
            </article>

            <article class="value-card reveal">
                <div class="value-number">02</div>
                <div class="value-icon" aria-hidden="true">♡</div>
                <h3>Made Just for You</h3>
                <p>
                    Bebaskan kreativitasmu dengan pilihan buket custom. Sesuaikan
                    konsep, warna, isian, dan kartu ucapan agar hadiah terasa lebih personal.
                </p>
            </article>

            <article class="value-card reveal">
                <div class="value-number">03</div>
                <div class="value-icon" aria-hidden="true">❀</div>
                <h3>Easy & Meaningful</h3>
                <p>
                    Temukan buket favorit, lakukan pemesanan secara online, pilih
                    jadwal pengiriman, dan pantau perkembangan pesanan dengan mudah.
                </p>
            </article>
        </div>
    </section>

    <!-- PENUTUP -->
    <section class="about-section about-final reveal" id="contact" data-scroll-section>
        <span class="section-eyebrow">— YOUR STORY STARTS HERE</span>
        <h2>Setiap momen pantas memiliki <em>cerita yang indah.</em></h2>
        <p>
            Temukan buket yang sesuai dengan perasaanmu. Biarkan setiap rangkaian
            bunga menjadi cara sederhana untuk menyampaikan sesuatu yang istimewa.
        </p>

        <div class="final-actions">
            <a href="katalog.php" class="btn-primary page-link">Explore Our Collection ↗</a>
            <a href="cara_pemesanan.php" class="btn-secondary page-link">Cara Pemesanan</a>
            <a
                href="<?= htmlspecialchars($link_wa, ENT_QUOTES, 'UTF-8'); ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="btn-secondary"
            >Hubungi Admin ♡</a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="about-footer" data-scroll-section>
        <strong>BloomCraft.</strong>
        <p>Buket untuk setiap momen.</p>
        <p>&copy; <?= date('Y'); ?> BloomCraft. All Rights Reserved.</p>
    </footer>
</div>

<!-- SATU TOMBOL: SCROLL KE BAGIAN BERIKUTNYA, LALU KEMBALI KE ATAS -->
<button
    type="button"
    class="scroll-control"
    id="scrollControl"
    aria-label="Scroll ke bagian berikutnya"
    title="Scroll ke bagian berikutnya"
>
    <span id="scrollControlIcon" aria-hidden="true">↓</span>
</button>

<script>
(function () {
    'use strict';

    const progress = document.getElementById('scrollProgress');
    const scrollControl = document.getElementById('scrollControl');
    const scrollControlIcon = document.getElementById('scrollControlIcon');
    const transition = document.getElementById('pageTransition');

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const sections = Array.from(document.querySelectorAll('[data-scroll-section]'));

    /* -----------------------------------------------------
       MASKING TEXT
       Judul dibuka dari bawah secara berurutan.
    ----------------------------------------------------- */
    const masks = document.querySelectorAll('.mask-text');

    masks.forEach((mask, index) => {
        window.setTimeout(function () {
            mask.classList.add('revealed');
        }, reducedMotion ? 0 : 250 + (index * 170));
    });

    /* -----------------------------------------------------
       SCROLL REVEAL
       Elemen dianimasikan setiap kali masuk viewport,
       termasuk ketika pengguna scroll naik kembali.
    ----------------------------------------------------- */
    const revealElements = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window && !reducedMotion) {
        const revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                } else {
                    entry.target.classList.remove('visible');
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -35px 0px'
        });

        revealElements.forEach(function (element) {
            revealObserver.observe(element);
        });
    } else {
        revealElements.forEach(function (element) {
            element.classList.add('visible');
        });
    }

    /* -----------------------------------------------------
       SCROLL PROGRESS, PARALLAX, DAN STATUS TOMBOL
    ----------------------------------------------------- */
    let ticking = false;

    function updateScrollEffects() {
        const scrollTop = window.scrollY;
        const scrollable = document.documentElement.scrollHeight - window.innerHeight;
        const percentage = scrollable > 0 ? (scrollTop / scrollable) * 100 : 0;

        progress.style.width = percentage + '%';

        const atBottom = scrollable <= 5 || scrollTop >= scrollable - 8;

        if (atBottom) {
            scrollControlIcon.textContent = '↑';
            scrollControl.setAttribute('aria-label', 'Kembali ke atas');
            scrollControl.title = 'Kembali ke atas';
        } else {
            scrollControlIcon.textContent = '↓';
            scrollControl.setAttribute('aria-label', 'Scroll ke bagian berikutnya');
            scrollControl.title = 'Scroll ke bagian berikutnya';
        }

        /* Efek parallax pada gambar hero dan banner */
        if (!reducedMotion) {
            document.querySelectorAll('.parallax-image').forEach(function (img) {
                const container = img.closest('.hero-image-wrap, .parallax-banner');
                if (!container) return;

                const rect = container.getBoundingClientRect();

                if (rect.bottom > 0 && rect.top < window.innerHeight) {
                    const centerOffset = (window.innerHeight - rect.top) * 0.055;
                    img.style.transform = 'translate3d(0,' + centerOffset + 'px,0) scale(1.05)';
                }
            });
        }

        ticking = false;
    }

    window.addEventListener('scroll', function () {
        if (!ticking) {
            window.requestAnimationFrame(updateScrollEffects);
            ticking = true;
        }
    }, { passive: true });

    window.addEventListener('resize', updateScrollEffects);
    updateScrollEffects();

    /* -----------------------------------------------------
       TOMBOL SCROLL YANG BENAR-BENAR BERFUNGSI
       Klik = menuju bagian berikutnya.
       Jika sudah paling bawah = kembali ke paling atas.
    ----------------------------------------------------- */
    scrollControl.addEventListener('click', function () {
        const currentY = window.scrollY;
        const bottomY = document.documentElement.scrollHeight - window.innerHeight;

        if (currentY >= bottomY - 12) {
            window.scrollTo({
                top: 0,
                behavior: reducedMotion ? 'auto' : 'smooth'
            });
            return;
        }

        const navbar = document.querySelector('.about-navbar');
        const navbarHeight = navbar ? navbar.getBoundingClientRect().height : 0;
        const offset = navbarHeight + 28;

        const nextSection = sections.find(function (section) {
            return section.getBoundingClientRect().top > Math.max(offset + 2, window.innerHeight * 0.35);
        });

        if (nextSection) {
            const destination = window.scrollY + nextSection.getBoundingClientRect().top - offset;

            window.scrollTo({
                top: Math.max(0, destination),
                behavior: reducedMotion ? 'auto' : 'smooth'
            });
        } else {
            window.scrollTo({
                top: bottomY,
                behavior: reducedMotion ? 'auto' : 'smooth'
            });
        }
    });

    /* -----------------------------------------------------
       LINK ANCHOR DI DALAM HALAMAN
       Contoh tombol Our Story menuju bagian cerita.
    ----------------------------------------------------- */
    document.querySelectorAll('a.scroll-link[href^="#"]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            const targetId = this.getAttribute('href');
            const target = document.querySelector(targetId);
            if (!target) return;

            event.preventDefault();

            const navbar = document.querySelector('.about-navbar');
            const offset = (navbar ? navbar.getBoundingClientRect().height : 0) + 25;
            const destination = window.scrollY + target.getBoundingClientRect().top - offset;

            window.scrollTo({
                top: Math.max(0, destination),
                behavior: reducedMotion ? 'auto' : 'smooth'
            });
        });
    });

    /* -----------------------------------------------------
       PAGE TRANSITION UNTUK LINK KE HALAMAN LAIN
       Link eksternal, WhatsApp, tab baru, dan anchor tidak
       dicegat oleh transisi ini.
    ----------------------------------------------------- */
    document.querySelectorAll('a.page-link').forEach(function (link) {
        link.addEventListener('click', function (event) {
            const href = this.getAttribute('href');

            if (
                !href ||
                href.startsWith('#') ||
                this.target === '_blank' ||
                event.ctrlKey ||
                event.metaKey ||
                event.shiftKey ||
                event.altKey
            ) {
                return;
            }

            let destination;

            try {
                destination = new URL(href, window.location.href);
            } catch (error) {
                return;
            }

            if (
                destination.origin !== window.location.origin ||
                destination.href === window.location.href
            ) {
                return;
            }

            event.preventDefault();
            transition.classList.add('active');

            window.setTimeout(function () {
                window.location.href = destination.href;
            }, reducedMotion ? 0 : 480);
        });
    });

    /* Pastikan overlay tidak tertinggal saat halaman dipulihkan browser */
    window.addEventListener('pageshow', function () {
        transition.classList.remove('active');
    });

})();
</script>
</body>
</html>
