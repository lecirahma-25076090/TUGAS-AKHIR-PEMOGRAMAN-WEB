<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/components/novbar.php';
?>

<style>
/* =====================================================
   BLOOMCRAFT BERANDA — SOFT LAVENDER & MULTI-SIDE MOTION
   (Selaras dengan Admin • Tanpa mengubah struktur & logika)
===================================================== */

.bc-home-wrap {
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

    width: 100%;
    min-height: 85vh;
    background-color: var(--lav-bg);
    background-image:
        radial-gradient(circle at 82% 85%, rgba(255, 228, 242, 0.85) 0%, transparent 45%),
        radial-gradient(circle at 18% 15%, rgba(167, 139, 250, 0.55) 0%, transparent 50%),
        var(--lav-bg-grad);
    color: var(--lav-ink);
    font-family: 'Plus Jakarta Sans', 'Poppins', 'Segoe UI', system-ui, sans-serif;
    overflow-x: clip;
}

.bc-home-wrap *,
.bc-home-wrap *::before,
.bc-home-wrap *::after {
    box-sizing: border-box;
}

/* Skeleton Screen (Shimmer Soft Lavender) */
.bc-skeleton-layer {
    max-width: 1240px;
    margin: 0 auto;
    padding: 44px 5.5% 72px;
    display: none;
    flex-direction: column;
    gap: 28px;
}

.bc-skeleton-layer.is-active {
    display: flex;
}

.bc-home-content.is-loading {
    display: none;
}

.bc-shimmer {
    background: linear-gradient(
        90deg,
        rgba(243, 232, 255, 0.75) 0%,
        rgba(216, 180, 254, 0.55) 48%,
        rgba(243, 232, 255, 0.75) 100%
    );
    background-size: 220% 100%;
    animation: bcLavShimmer 1.35s ease-in-out infinite;
}

.bc-skel-hero {
    min-height: 320px;
    border-radius: 28px;
    border: 1.5px solid var(--lav-border-soft);
}

.bc-skel-row {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.bc-skel-card {
    height: 230px;
    border-radius: 22px;
    border: 1.5px solid var(--lav-border-soft);
}

/* HERO SECTION */
.bc-home-wrap .home-hero {
    max-width: 1240px;
    margin: 0 auto;
    padding: 48px 5.5% 64px;
    display: grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.95fr);
    align-items: center;
    gap: 36px;
}

.bc-home-wrap .home-hero-content {
    position: relative;
    overflow: hidden;
    background: var(--lav-banner-grad);
    border: 1.5px solid var(--lav-border-soft);
    border-radius: 28px;
    padding: 42px 38px;
    box-shadow: 0 16px 36px rgba(88, 28, 135, 0.14);
    animation: bcLavFromLeft 0.72s var(--lav-ease) both;
}

.bc-home-wrap .home-hero-content::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #6d28d9, #c026d3, #be185d);
}

.bc-home-wrap .home-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    margin-bottom: 18px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.85);
    border: 1.5px solid var(--lav-border);
    color: var(--lav-primary);
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    animation: bcLavFromTop 0.6s var(--lav-ease) 0.12s both;
}

.bc-home-wrap .home-hero h1 {
    margin: 0 0 16px;
    font-family: Georgia, serif;
    font-size: clamp(34px, 4.4vw, 50px);
    font-weight: 600;
    line-height: 1.16;
    color: var(--lav-ink);
    animation: bcLavFromLeft 0.7s var(--lav-ease) 0.18s both;
}

.bc-home-wrap .home-hero h1 span {
    display: block;
    color: var(--lav-primary);
}

.bc-home-wrap .home-hero-content > p {
    margin: 0 0 26px;
    font-size: 14px;
    line-height: 1.78;
    color: var(--lav-body);
    font-weight: 500;
    max-width: 520px;
    animation: bcLavFromBottom 0.7s var(--lav-ease) 0.24s both;
}

.bc-home-wrap .home-hero-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 24px;
    animation: bcLavFromBottom 0.72s var(--lav-spring) 0.3s both;
}

.bc-home-wrap .home-btn-primary,
.bc-home-wrap .home-closing-button {
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    gap: 9px;
    min-height: 46px;
    padding: 0 24px;
    border-radius: 999px;
    background: var(--lav-btn);
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 10px 22px -5px rgba(109, 40, 217, 0.42);
    transition: transform 0.3s var(--lav-spring), box-shadow 0.3s var(--lav-ease), filter 0.24s ease;
}

.bc-home-wrap .home-btn-primary::before,
.bc-home-wrap .home-closing-button::before {
    content: "";
    position: absolute;
    top: 0;
    left: -75%;
    width: 50%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.42), transparent);
    transform: skewX(-25deg);
    animation: bcLavShineSweep 4.2s infinite;
}

.bc-home-wrap .home-btn-primary:hover,
.bc-home-wrap .home-closing-button:hover {
    transform: translate3d(0, -3px, 0) scale(1.025);
    box-shadow: 0 16px 28px -6px rgba(192, 38, 211, 0.5);
    filter: brightness(1.03);
}

.bc-home-wrap .home-btn-primary:active,
.bc-home-wrap .home-closing-button:active {
    transform: translate3d(0, 1px, 0) scale(0.95);
}

.bc-home-wrap .home-hero-note {
    font-size: 12px;
    color: var(--lav-muted);
    font-weight: 600;
}

.bc-home-wrap .home-hero-bottom {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    padding-top: 18px;
    border-top: 1.5px solid var(--lav-border);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.4px;
    color: var(--lav-primary);
    animation: bcLavFromBottom 0.72s var(--lav-ease) 0.36s both;
}

/* Visual Hero Kanan */
.bc-home-wrap .home-hero-visual {
    position: relative;
    animation: bcLavFromRight 0.78s var(--lav-ease) 0.14s both;
}

.bc-home-wrap .hero-image-frame {
    position: relative;
    border-radius: 28px;
    padding: 20px 20px 24px;
    background: linear-gradient(155deg, rgba(255, 255, 255, 0.94) 0%, rgba(243, 232, 255, 0.94) 100%);
    border: 1.5px solid var(--lav-border-soft);
    box-shadow: 0 18px 40px rgba(88, 28, 135, 0.14);
    text-align: center;
    transition: transform 0.35s var(--lav-ease), box-shadow 0.35s var(--lav-ease);
}

.bc-home-wrap .hero-image-frame:hover {
    transform: translate3d(0, -4px, 0);
    box-shadow: 0 22px 44px rgba(109, 40, 217, 0.18);
}

.bc-home-wrap .hero-image-decoration {
    position: absolute;
    top: 14px;
    right: 18px;
    z-index: 3;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.92);
    border: 1px solid var(--lav-border);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: Georgia, serif;
    font-size: 18px;
    color: var(--lav-primary);
    box-shadow: 0 6px 14px rgba(88, 28, 135, 0.1);
}

.bc-home-wrap .hero-bouquet-photo {
    display: block;
    width: 100%;
    height: 340px;
    object-fit: cover;
    border-radius: 20px;
    margin-bottom: 16px;
    border: 1.5px solid var(--lav-border);
    box-shadow: 0 12px 24px rgba(88, 28, 135, 0.12);
    transition: transform 0.45s var(--lav-spring);
}

.bc-home-wrap .hero-image-frame:hover .hero-bouquet-photo {
    transform: scale(1.015);
}

.bc-home-wrap .hero-bouquet-art {
    position: relative;
    min-height: 220px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
}

.bc-home-wrap .hero-bouquet-art .flower {
    position: absolute;
    font-size: 32px;
    animation: bcLavFloat 3.8s ease-in-out infinite;
}

.bc-home-wrap .flower-one { top: 6px; left: 22%; animation-delay: 0s; }
.bc-home-wrap .flower-two { top: 24px; right: 20%; animation-delay: 0.4s; }
.bc-home-wrap .flower-three { top: 72px; left: 50%; transform: translateX(-50%); font-size: 40px; animation-delay: 0.8s; }
.bc-home-wrap .flower-four { bottom: 52px; left: 26%; animation-delay: 1.2s; }
.bc-home-wrap .flower-five { bottom: 54px; right: 25%; animation-delay: 1.6s; }

.bc-home-wrap .bouquet-wrap {
    position: relative;
    z-index: 2;
    margin-top: 96px;
    padding: 12px 28px;
    border-radius: 999px;
    background: var(--lav-btn);
    color: #ffffff;
    font-family: Georgia, serif;
    font-size: 16px;
    box-shadow: 0 10px 22px rgba(109, 40, 217, 0.28);
}

.bc-home-wrap .hero-image-caption span {
    display: block;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
    color: var(--lav-primary);
    margin-bottom: 4px;
}

.bc-home-wrap .hero-image-caption strong {
    font-family: Georgia, serif;
    font-size: 16px;
    color: var(--lav-ink);
}

.bc-home-wrap .hero-floating-card {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin-top: 14px;
    padding: 12px 18px;
    border-radius: 18px;
    background: rgba(255, 255, 255, 0.92);
    border: 1.5px solid var(--lav-border);
    box-shadow: 0 10px 24px rgba(88, 28, 135, 0.1);
    color: var(--lav-ink);
    animation: bcLavFromBottom 0.75s var(--lav-spring) 0.28s both;
}

.bc-home-wrap .hero-floating-card i {
    color: var(--lav-rose);
    font-size: 18px;
}

.bc-home-wrap .hero-floating-card strong {
    display: block;
    font-size: 13px;
}

.bc-home-wrap .hero-floating-card small {
    font-size: 11.5px;
    color: var(--lav-muted);
    font-weight: 600;
}

.bc-home-wrap .hero-decoration-one,
.bc-home-wrap .hero-decoration-two {
    position: absolute;
    font-family: Georgia, serif;
    color: rgba(109, 40, 217, 0.35);
    pointer-events: none;
}

.bc-home-wrap .hero-decoration-one { top: -10px; left: 10px; font-size: 28px; }
.bc-home-wrap .hero-decoration-two { bottom: 6px; right: 14px; font-size: 26px; }

/* SECTION HEADINGS */
.bc-home-wrap .home-collection,
.bc-home-wrap .home-howto,
.bc-home-wrap .home-about,
.bc-home-wrap .home-closing {
    max-width: 1240px;
    margin: 0 auto;
    padding: 36px 5.5% 56px;
}

.bc-home-wrap .home-section-heading {
    text-align: center;
    max-width: 640px;
    margin: 0 auto 32px;
    animation: bcLavFromTop 0.65s var(--lav-ease) both;
}

.bc-home-wrap .home-section-label {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.85);
    border: 1.5px solid var(--lav-border);
    color: var(--lav-primary);
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.bc-home-wrap .home-section-heading h2 {
    margin: 0 0 10px;
    font-family: Georgia, serif;
    font-size: clamp(28px, 3.6vw, 38px);
    font-weight: 600;
    color: var(--lav-ink);
}

.bc-home-wrap .home-section-heading h2 span {
    color: var(--lav-primary);
}

.bc-home-wrap .home-section-heading p {
    margin: 0 0 14px;
    font-size: 13.5px;
    line-height: 1.7;
    color: var(--lav-body);
    font-weight: 500;
}

.bc-home-wrap .home-heading-flower {
    font-family: Georgia, serif;
    font-size: 13px;
    color: var(--lav-primary);
    letter-spacing: 2px;
}

/* COLLECTION CARDS (01 - 03) */
.bc-home-wrap .home-category-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.bc-home-wrap .home-category-card {
    display: flex;
    flex-direction: column;
    text-decoration: none;
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 12px 28px rgba(88, 28, 135, 0.1);
    opacity: 0;
    transform: translate3d(0, 22px, 0);
    transition: transform 0.32s var(--lav-spring), box-shadow 0.32s var(--lav-ease), border-color 0.25s ease;
}

.bc-home-wrap .home-category-card:nth-child(1) { transform: translate3d(-28px, 16px, 0); }
.bc-home-wrap .home-category-card:nth-child(2) { transform: translate3d(0, 26px, 0); }
.bc-home-wrap .home-category-card:nth-child(3) { transform: translate3d(28px, 16px, 0); }

.bc-home-wrap .home-category-card.is-ready {
    animation: bcLavMultiIn 0.62s var(--lav-ease) forwards;
    animation-delay: calc(var(--item-idx, 0) * 95ms);
}

.bc-home-wrap .home-category-card:hover {
    transform: translate3d(0, -6px, 0);
    border-color: var(--lav-primary);
    box-shadow: 0 18px 34px rgba(109, 40, 217, 0.18);
}

.bc-home-wrap .home-category-card:active {
    transform: translate3d(0, 1px, 0) scale(0.97);
}

.bc-home-wrap .category-art {
    padding: 24px;
    background: linear-gradient(135deg, rgba(250, 243, 255, 0.95) 0%, rgba(232, 214, 250, 0.95) 100%);
    border-bottom: 1.5px solid var(--lav-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.bc-home-wrap .category-art span {
    font-size: 36px;
    transition: transform 0.35s var(--lav-spring);
}

.bc-home-wrap .home-category-card:hover .category-art span {
    transform: scale(1.14) rotate(-5deg);
}

.bc-home-wrap .category-art small {
    padding: 5px 11px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid var(--lav-border);
    color: var(--lav-primary);
    font-size: 11px;
    font-weight: 800;
}

.bc-home-wrap .category-card-content {
    padding: 22px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.bc-home-wrap .category-small-label {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.8px;
    color: var(--lav-primary);
    margin-bottom: 6px;
}

.bc-home-wrap .category-card-content h3 {
    margin: 0 0 8px;
    font-family: Georgia, serif;
    font-size: 20px;
    color: var(--lav-ink);
}

.bc-home-wrap .category-card-content p {
    margin: 0 0 16px;
    font-size: 13px;
    line-height: 1.65;
    color: var(--lav-body);
    font-weight: 500;
}

.bc-home-wrap .category-explore {
    margin-top: auto;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--lav-primary);
}

.bc-home-wrap .collection-bottom,
.bc-home-wrap .howto-link {
    text-align: center;
    margin-top: 26px;
    animation: bcLavFromBottom 0.6s var(--lav-ease) both;
}

.bc-home-wrap .home-text-link,
.bc-home-wrap .home-about-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.85);
    border: 1.5px solid var(--lav-border);
    color: var(--lav-ink);
    font-size: 12.5px;
    font-weight: 700;
    text-decoration: none;
    transition: transform 0.28s var(--lav-spring), background-color 0.24s ease, color 0.24s ease;
}

.bc-home-wrap .home-text-link:hover,
.bc-home-wrap .home-about-link:hover {
    background: var(--lav-primary);
    color: #ffffff;
    transform: translate3d(0, -2px, 0);
}

/* HOW TO ORDER STEPS (01 - 04) */
.bc-home-wrap .home-steps {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
}

.bc-home-wrap .home-step {
    position: relative;
    padding: 24px 20px;
    border-radius: 22px;
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    box-shadow: 0 10px 24px rgba(88, 28, 135, 0.08);
    opacity: 0;
    transform: translate3d(0, 20px, 0);
    transition: transform 0.3s var(--lav-spring), box-shadow 0.3s var(--lav-ease), border-color 0.25s ease;
}

.bc-home-wrap .home-step:nth-child(odd) {
    transform: translate3d(-20px, 16px, 0);
}

.bc-home-wrap .home-step:nth-child(even) {
    transform: translate3d(20px, 16px, 0);
}

.bc-home-wrap .home-step.is-ready {
    animation: bcLavMultiIn 0.58s var(--lav-ease) forwards;
    animation-delay: calc(var(--step-idx, 0) * 85ms);
}

.bc-home-wrap .home-step:hover {
    transform: translate3d(0, -5px, 0);
    border-color: var(--lav-primary);
    box-shadow: 0 16px 30px rgba(109, 40, 217, 0.16);
}

.bc-home-wrap .step-number {
    display: inline-block;
    padding: 4px 11px;
    border-radius: 999px;
    background: var(--lav-soft-card);
    border: 1px solid var(--lav-border);
    color: var(--lav-primary);
    font-size: 11px;
    font-weight: 800;
    margin-bottom: 12px;
}

.bc-home-wrap .step-icon {
    width: 44px;
    height: 44px;
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid var(--lav-border);
    color: var(--lav-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    margin-bottom: 12px;
}

.bc-home-wrap .home-step h3 {
    margin: 0 0 6px;
    font-family: Georgia, serif;
    font-size: 17px;
    color: var(--lav-ink);
}

.bc-home-wrap .home-step p {
    margin: 0;
    font-size: 12.5px;
    line-height: 1.65;
    color: var(--lav-body);
    font-weight: 500;
}

/* ABOUT SECTION */
.bc-home-wrap .home-about {
    display: grid;
    grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.15fr);
    align-items: center;
    gap: 36px;
}

.bc-home-wrap .about-visual {
    animation: bcLavFromLeft 0.72s var(--lav-ease) both;
}

.bc-home-wrap .about-decorative-frame {
    position: relative;
    padding: 36px 26px;
    border-radius: 26px;
    background: var(--lav-banner-grad);
    border: 1.5px solid var(--lav-border-soft);
    text-align: center;
    box-shadow: 0 14px 32px rgba(88, 28, 135, 0.12);
}

.bc-home-wrap .about-flower-top,
.bc-home-wrap .about-flower-bottom {
    display: block;
    font-family: Georgia, serif;
    font-size: 22px;
    color: var(--lav-primary);
}

.bc-home-wrap .about-center-art {
    margin: 14px 0;
}

.bc-home-wrap .about-center-art i {
    display: block;
    font-size: 30px;
    color: var(--lav-primary);
    margin-bottom: 8px;
}

.bc-home-wrap .about-center-art span {
    display: block;
    font-family: Georgia, serif;
    font-size: 24px;
    color: var(--lav-ink);
}

.bc-home-wrap .about-center-art small {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
    color: var(--lav-primary);
}

.bc-home-wrap .about-stamp {
    margin-top: 12px;
    text-align: center;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
    color: var(--lav-primary);
}

.bc-home-wrap .about-content {
    animation: bcLavFromRight 0.72s var(--lav-ease) 0.1s both;
}

.bc-home-wrap .about-content h2 {
    margin: 6px 0 10px;
    font-family: Georgia, serif;
    font-size: clamp(28px, 3.6vw, 38px);
    font-weight: 600;
    color: var(--lav-ink);
}

.bc-home-wrap .about-content h2 span {
    color: var(--lav-primary);
}

.bc-home-wrap .about-divider {
    font-family: Georgia, serif;
    color: var(--lav-primary);
    margin-bottom: 14px;
}

.bc-home-wrap .about-content p {
    margin: 0 0 14px;
    font-size: 13.5px;
    line-height: 1.78;
    color: var(--lav-body);
    font-weight: 500;
}

/* CLOSING BANNER */
.bc-home-wrap .home-closing {
    position: relative;
    overflow: hidden;
    text-align: center;
    border-radius: 28px;
    background: var(--lav-banner-grad);
    border: 1.5px solid var(--lav-border-soft);
    box-shadow: 0 16px 36px rgba(88, 28, 135, 0.14);
    margin-bottom: 36px;
    animation: bcLavFromBottom 0.72s var(--lav-ease) both;
}

.bc-home-wrap .home-closing::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #6d28d9, #c026d3, #be185d);
}

.bc-home-wrap .home-closing > span {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.88);
    border: 1.5px solid var(--lav-border);
    color: var(--lav-primary);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 12px;
}

.bc-home-wrap .home-closing h2 {
    margin: 0 0 10px;
    font-family: Georgia, serif;
    font-size: clamp(28px, 3.8vw, 40px);
    font-weight: 600;
    color: var(--lav-ink);
}

.bc-home-wrap .home-closing h2 em {
    font-style: italic;
    color: var(--lav-primary);
}

.bc-home-wrap .home-closing p {
    margin: 0 0 22px;
    font-size: 13.5px;
    color: var(--lav-body);
    font-weight: 500;
}

.bc-home-wrap .closing-decoration {
    margin-top: 20px;
    font-family: Georgia, serif;
    letter-spacing: 4px;
    color: var(--lav-primary);
}

/* Visual Feedback Toast */
.bc-home-toast {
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
    display: flex;
    align-items: center;
    gap: 8px;
    opacity: 0;
    transform: translate3d(0, 14px, 0);
    pointer-events: none;
    transition: opacity 0.28s var(--lav-ease), transform 0.28s var(--lav-ease);
}

.bc-home-toast.show {
    opacity: 1;
    transform: translate3d(0, 0, 0);
}

@keyframes bcLavFromTop {
    from { opacity: 0; transform: translate3d(0, -24px, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcLavFromBottom {
    from { opacity: 0; transform: translate3d(0, 24px, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcLavFromLeft {
    from { opacity: 0; transform: translate3d(-32px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcLavFromRight {
    from { opacity: 0; transform: translate3d(32px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcLavMultiIn {
    from { opacity: 0; }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcLavFloat {
    0%, 100% { transform: translate3d(0, 0, 0); }
    50% { transform: translate3d(0, -6px, 0); }
}

@keyframes bcLavShineSweep {
    0%, 65% { left: -75%; }
    100% { left: 135%; }
}

@keyframes bcLavShimmer {
    0% { background-position: 100% 0; }
    100% { background-position: -100% 0; }
}

@media (prefers-reduced-motion: reduce) {
    .bc-home-wrap *,
    .bc-home-wrap *::before,
    .bc-home-wrap *::after {
        animation: none !important;
        transition: none !important;
    }
    .bc-home-wrap .home-category-card,
    .bc-home-wrap .home-step {
        opacity: 1;
        transform: none;
    }
}

@media (max-width: 960px) {
    .bc-home-wrap .home-hero,
    .bc-home-wrap .home-about {
        grid-template-columns: minmax(0, 1fr);
    }
    .bc-home-wrap .home-category-grid,
    .bc-skel-row {
        grid-template-columns: minmax(0, 1fr);
    }
    .bc-home-wrap .home-steps {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .bc-home-wrap .home-hero-content {
        padding: 28px 20px;
        border-radius: 22px;
    }
    .bc-home-wrap .home-bouquet-photo {
        height: 260px;
    }
    .bc-home-wrap .home-steps {
        grid-template-columns: minmax(0, 1fr);
    }
}
</style>

<div class="bc-home-wrap">

    <!-- SKELETON SCREEN SAAT BERANDA DIMUAT -->
    <div class="bc-skeleton-layer is-active" id="bcHomeSkeleton" aria-hidden="true">
        <div class="bc-skel-hero bc-shimmer"></div>
        <div class="bc-skel-row">
            <div class="bc-skel-card bc-shimmer"></div>
            <div class="bc-skel-card bc-shimmer"></div>
            <div class="bc-skel-card bc-shimmer"></div>
        </div>
    </div>

    <div class="bc-home-content is-loading" id="bcHomeContent">

        <!-- HERO SECTION -->
        <section class="home-hero">
            <div class="home-hero-content">
                <span class="home-eyebrow">
                    <i class="fa-solid fa-spa"></i>
                    BLOOMCRAFT FLOWER & GIFT
                </span>

                <h1>
                    Rangkai Momen,
                    <span>Berikan Kebahagiaan.</span>
                </h1>

                <p>
                    Temukan buket cantik yang dirangkai dengan penuh cinta
                    untuk setiap momen istimewa orang tersayang.
                </p>

                <div class="home-hero-actions">
                    <a href="pages/katalog.php" class="home-btn-primary js-nav-feedback" data-feedback="Membuka Katalog Buket...">
                        Lihat Koleksi Buket
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <span class="home-hero-note">Made with love, wrapped with care</span>
                </div>

                <div class="home-hero-bottom">
                    <span>✿ HANDMADE WITH LOVE</span>
                    <span>✿ SPECIAL FOR YOU</span>
                </div>
            </div>

            <div class="home-hero-visual">
                <div class="hero-image-frame">
                    <span class="hero-image-decoration">✿</span>

                    <img
                        src="assets/images/buket-lavender.jpg"
                        alt="Buket Lavender BloomCraft"
                        class="hero-bouquet-photo"
                        id="bcHeroBouquetImg"
                        onerror="this.style.display='none'; document.getElementById('bcHeroBouquetFallback').style.display='flex';"
                    >

                    <div class="hero-bouquet-art" id="bcHeroBouquetFallback" style="display: none;">
                        <span class="flower flower-one">🌷</span>
                        <span class="flower flower-two">🌸</span>
                        <span class="flower flower-three">🌹</span>
                        <span class="flower flower-four">🌼</span>
                        <span class="flower flower-five">🌷</span>

                        <div class="bouquet-wrap">
                            <span>BloomCraft</span>
                        </div>
                    </div>

                    <div class="hero-image-caption">
                        <span>FLOWERS FOR YOUR MOMENTS</span>
                        <strong>Every bouquet tells a story.</strong>
                    </div>
                </div>

                <div class="hero-floating-card">
                    <i class="fa-solid fa-heart"></i>
                    <div>
                        <strong>Made with Love</strong>
                        <small>Specially for you</small>
                    </div>
                </div>

                <span class="hero-decoration-one">❀</span>
                <span class="hero-decoration-two">✿</span>
            </div>
        </section>

        <!-- COLLECTION SECTION -->
        <section class="home-collection">
            <div class="home-section-heading">
                <span class="home-section-label">OUR COLLECTION</span>

                <h2>
                    Buket untuk
                    <span>Setiap Momen</span>
                </h2>

                <p>
                    Setiap rangkaian memiliki cerita.
                    Temukan buket yang tepat untuk menyampaikan perasaanmu.
                </p>

                <div class="home-heading-flower">✿ ───── ❀ ───── ✿</div>
            </div>

            <div class="home-category-grid">
                <a href="pages/katalog.php" class="home-category-card js-card-item js-nav-feedback" style="--item-idx: 0;" data-feedback="Membuka koleksi Buket Bunga...">
                    <div class="category-art category-art-one">
                        <span>🌷</span>
                        <small>01</small>
                    </div>
                    <div class="category-card-content">
                        <span class="category-small-label">BEAUTIFUL BLOOMS</span>
                        <h3>Buket Bunga</h3>
                        <p>Rangkaian bunga cantik untuk orang tersayang.</p>
                        <span class="category-explore">
                            Jelajahi koleksi <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </div>
                </a>

                <a href="pages/katalog.php" class="home-category-card js-card-item js-nav-feedback" style="--item-idx: 1;" data-feedback="Membuka koleksi Buket Hadiah...">
                    <div class="category-art category-art-two">
                        <span>🎁</span>
                        <small>02</small>
                    </div>
                    <div class="category-card-content">
                        <span class="category-small-label">THOUGHTFUL PRESENTS</span>
                        <h3>Buket Hadiah</h3>
                        <p>Hadiah kreatif untuk berbagai perayaan.</p>
                        <span class="category-explore">
                            Jelajahi koleksi <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </div>
                </a>

                <a href="pages/katalog.php" class="home-category-card js-card-item js-nav-feedback" style="--item-idx: 2;" data-feedback="Membuka koleksi Buket Custom...">
                    <div class="category-art category-art-three">
                        <span>💐</span>
                        <small>03</small>
                    </div>
                    <div class="category-card-content">
                        <span class="category-small-label">MADE FOR YOU</span>
                        <h3>Buket Custom</h3>
                        <p>Buket yang dapat disesuaikan dengan keinginan.</p>
                        <span class="category-explore">
                            Jelajahi koleksi <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </div>
                </a>
            </div>

            <div class="collection-bottom">
                <a href="pages/katalog.php" class="home-text-link js-nav-feedback" data-feedback="Menampilkan semua koleksi...">
                    Lihat semua koleksi
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </section>

        <!-- HOW TO ORDER -->
        <section class="home-howto">
            <div class="home-section-heading">
                <span class="home-section-label">HOW TO ORDER</span>

                <h2>
                    Semudah Merangkai
                    <span>Kebahagiaan</span>
                </h2>

                <p>
                    Ikuti langkah mudah berikut untuk memesan buket
                    favoritmu di BloomCraft.
                </p>

                <div class="home-heading-flower">✿ ───── ❀ ───── ✿</div>
            </div>

            <div class="home-steps">
                <div class="home-step js-step-item" style="--step-idx: 0;">
                    <div class="step-number">01</div>
                    <div class="step-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                    <h3>Pilih Buket</h3>
                    <p>Buka halaman katalog dan pilih buket sesuai keinginanmu.</p>
                </div>

                <div class="home-step js-step-item" style="--step-idx: 1;">
                    <div class="step-number">02</div>
                    <div class="step-icon"><i class="fa-solid fa-bag-shopping"></i></div>
                    <h3>Masukkan Keranjang</h3>
                    <p>Masukkan buket pilihan ke keranjang untuk melanjutkan pemesanan.</p>
                </div>

                <div class="home-step js-step-item" style="--step-idx: 2;">
                    <div class="step-number">03</div>
                    <div class="step-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                    <h3>Checkout</h3>
                    <p>Lengkapi data diri dan alamat pengiriman pada halaman checkout.</p>
                </div>

                <div class="home-step js-step-item" style="--step-idx: 3;">
                    <div class="step-number">04</div>
                    <div class="step-icon"><i class="fa-solid fa-heart"></i></div>
                    <h3>Lakukan Pembayaran</h3>
                    <p>Lakukan pembayaran sesuai petunjuk dan tunggu pesanan diproses.</p>
                </div>
            </div>

            <div class="howto-link">
                <a href="pages/cara_pemesanan.php" class="home-text-link js-nav-feedback" data-feedback="Membuka panduan cara pemesanan...">
                    Pelajari cara pemesanan
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </section>

        <!-- ABOUT SECTION -->
        <section class="home-about">
            <div class="about-visual">
                <div class="about-decorative-frame">
                    <span class="about-flower-top">❀</span>

                    <div class="about-center-art">
                        <i class="fa-solid fa-spa"></i>
                        <span>BloomCraft</span>
                        <small>FLOWER & GIFT</small>
                    </div>

                    <span class="about-flower-bottom">✿</span>
                </div>

                <div class="about-stamp">MADE WITH LOVE</div>
            </div>

            <div class="about-content">
                <span class="home-section-label">ABOUT BLOOMCRAFT</span>

                <h2>
                    Lebih dari Sekadar
                    <span>Sebuah Buket.</span>
                </h2>

                <div class="about-divider">✿</div>

                <p>
                    BloomCraft merupakan website pemesanan buket yang menyediakan
                    berbagai pilihan buket untuk menemani momen spesial.
                    Kami menyediakan buket bunga, buket hadiah, dan buket custom
                    yang dapat disesuaikan dengan keinginan pelanggan.
                </p>

                <p>
                    Melalui BloomCraft, pelanggan dapat melihat koleksi buket,
                    memilih produk, melakukan pemesanan, dan menikmati
                    kemudahan berbelanja secara online.
                </p>

                <a href="pages/tentang_kami.php" class="home-about-link js-nav-feedback" data-feedback="Membuka halaman Tentang Kami...">
                    Kenali BloomCraft
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </section>

        <!-- CLOSING BANNER -->
        <section class="home-closing">
            <span>A LITTLE FLOWER, A LOT OF HAPPINESS</span>

            <h2>
                Make Someone's Day
                <em>Bloom Beautifully.</em>
            </h2>

            <p>Berikan kejutan sederhana yang akan selalu dikenang.</p>

            <a href="pages/katalog.php" class="home-closing-button js-nav-feedback" data-feedback="Menuju katalog buket favoritmu...">
                Temukan Buket Favoritmu
                <i class="fa-solid fa-arrow-right"></i>
            </a>

            <div class="closing-decoration">✿ ❀ ✿</div>
        </section>

    </div>

</div>

<div class="bc-home-toast" id="bcHomeToast" role="status" aria-live="polite">
    <span>♡</span>
    <span id="bcHomeToastText">Memuat halaman...</span>
</div>

<script>
(function () {
    const skeleton = document.getElementById('bcHomeSkeleton');
    const content = document.getElementById('bcHomeContent');
    const toast = document.getElementById('bcHomeToast');
    const toastText = document.getElementById('bcHomeToastText');

    function showToast(msg) {
        if (!toast || !toastText) return;
        toastText.textContent = msg;
        toast.classList.add('show');
        clearTimeout(showToast._timer);
        showToast._timer = setTimeout(() => {
            toast.classList.remove('show');
        }, 2000);
    }

    function revealHome() {
        if (skeleton && content) {
            skeleton.classList.remove('is-active');
            content.classList.remove('is-loading');
        }
        document.querySelectorAll('.js-card-item, .js-step-item').forEach((el) => {
            el.classList.add('is-ready');
        });
    }

    requestAnimationFrame(() => {
        setTimeout(revealHome, 220);
    });

    document.querySelectorAll('.js-nav-feedback').forEach((link) => {
        link.addEventListener('click', function () {
            const msg = this.getAttribute('data-feedback') || 'Membuka halaman...';
            showToast(msg);
        });
    });
})();
</script>

<?php
require_once __DIR__ . '/components/footer.php';
?>