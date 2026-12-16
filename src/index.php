
<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/components/novbar.php';
?>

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

        <!-- =================================================
             HERO SECTION
        ================================================== -->
        <section class="home-hero">

            <!-- KOLOM KIRI: TEKS DAN NAVIGASI -->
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

                <!-- RADIAL NAVIGATION TETAP DIPERTAHANKAN -->
                <div class="bc-hero-navigation-prompt">

                    <h2>
                        Yuk, jelajahi
                        <span>BloomCraft!</span>
                    </h2>

                    <p>
                        Temukan lebih banyak hal menarik di sini.
                    </p>

                    <div
                        class="bc-hero-navigation-slot"
                        id="bcHeroNavigationSlot">
                    </div>

                </div>

            </div>
            <!-- AKHIR KOLOM KIRI -->


            <!-- KOLOM KANAN: FOTO BUKET -->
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

                    <div
                        class="hero-bouquet-art"
                        id="bcHeroBouquetFallback"
                        style="display: none;">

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
                   
                </div>

                <span class="hero-decoration-one">❀</span>
                <span class="hero-decoration-two">✿</span>

            </div>
            <!-- AKHIR KOLOM KANAN -->

        </section>
        <!-- AKHIR HERO SECTION -->


        <!-- =================================================
             OUR COLLECTION
             KATEGORI DISESUAIKAN DENGAN KATALOG
        ================================================== -->
        <section class="home-collection" id="koleksi">

            <div class="home-section-heading">

                <span class="home-section-label">OUR COLLECTION</span>

                <h2>
                    Buket untuk
                    <span>Setiap Momen</span>
                </h2>

                <p>
                    Setiap rangkaian memiliki cerita.
                    Temukan kategori buket yang tepat untuk menyampaikan perasaanmu.
                </p>

                <div class="home-heading-flower">✿ ───── ❀ ───── ✿</div>

            </div>


            <div class="home-category-grid">

                <!-- KATEGORI 1: FRESH FLOWERS -->
                <a
                    href="pages/katalog.php?kategori=Fresh%20Flowers"
                    class="home-category-card js-card-item js-nav-feedback category-fresh"
                    style="--item-idx: 0;"
                    data-feedback="Membuka koleksi Fresh Flowers...">

                    <div class="category-art category-art-one">

                        <img
                            src="assets/images/collection-fresh.jpg"
                            alt="Koleksi Fresh Flowers BloomCraft"
                            class="category-photo"
                            loading="lazy"
                            decoding="async"
                        >

                        <small>01</small>

                    </div>

                    <div class="category-card-content">

                        <span class="category-small-label">
                            BEAUTIFUL BLOOMS
                        </span>

                        <h3>Fresh Flowers</h3>

                        <p>
                            Rangkaian bunga segar untuk menyampaikan rasa sayang
                            dan menghiasi momen istimewa.
                        </p>

                        <span class="category-explore">
                            Buat buketmu
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>

                    </div>

                </a>


                <!-- KATEGORI 2: MONEY BOUQUET -->
                <a
                    href="pages/katalog.php?kategori=Money%20Bouquet"
                    class="home-category-card js-card-item js-nav-feedback category-money"
                    style="--item-idx: 1;"
                    data-feedback="Membuka koleksi Money Bouquet...">

                    <div class="category-art category-art-two">

                        <img
                            src="assets/images/collection-money.jpg"
                            alt="Koleksi Money Bouquet BloomCraft"
                            class="category-photo"
                            loading="lazy"
                            decoding="async"
                        >

                        <small>02</small>

                    </div>

                    <div class="category-card-content">

                        <span class="category-small-label">
                            THOUGHTFUL SURPRISE
                        </span>

                        <h3>Money Bouquet</h3>

                        <p>
                            Hadiah unik dan berkesan untuk merayakan
                            pencapaian serta hari spesial.
                        </p>

                        <span class="category-explore">
                            Lihat kategori
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>

                    </div>

                </a>


                <!-- KATEGORI 3: SNACK BOUQUET -->
                <a
                    href="pages/katalog.php?kategori=Snack%20Bouquet"
                    class="home-category-card js-card-item js-nav-feedback category-snack"
                    style="--item-idx: 2;"
                    data-feedback="Membuka koleksi Snack Bouquet...">

                    <div class="category-art category-art-three">

                        <img
                            src="assets/images/collection-snack.jpg"
                            alt="Koleksi Snack Bouquet BloomCraft"
                            class="category-photo"
                            loading="lazy"
                            decoding="async"
                        >

                        <small>03</small>

                    </div>

                    <div class="category-card-content">

                        <span class="category-small-label">
                            SWEET MOMENTS
                        </span>

                        <h3>Snack Bouquet</h3>

                        <p>
                            Perpaduan camilan favorit dalam rangkaian
                            hadiah yang kreatif dan menyenangkan.
                        </p>

                        <span class="category-explore">
                            Lihat kategori
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>

                    </div>

                </a>


                <!-- KATEGORI 4: GIFT BOUQUET -->
                <a
                    href="pages/katalog.php?kategori=Gift%20Bouquet"
                    class="home-category-card js-card-item js-nav-feedback category-gift"
                    style="--item-idx: 3;"
                    data-feedback="Membuka koleksi Gift Bouquet...">

                    <div class="category-art category-art-four">

                        <img
                            src="assets/images/collection-gift.jpg"
                            alt="Koleksi Gift Bouquet BloomCraft"
                            class="category-photo"
                            loading="lazy"
                            decoding="async"
                        >

                        <small>04</small>

                    </div>

                    <div class="category-card-content">

                        <span class="category-small-label">
                            SPECIAL PRESENTS
                        </span>

                        <h3>Gift Bouquet</h3>

                        <p>
                            Pilihan hadiah cantik untuk berbagai perayaan
                            dan orang-orang tersayang.
                        </p>

                        <span class="category-explore">
                            Lihat kategori
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>

                    </div>

                </a>


                <!-- KATEGORI 5: ARTIFICIAL FLOWERS -->
                <a
                    href="pages/katalog.php?kategori=Artificial%20Flowers"
                    class="home-category-card js-card-item js-nav-feedback category-artificial"
                    style="--item-idx: 4;"
                    data-feedback="Membuka koleksi Artificial Flowers...">

                    <div class="category-art category-art-five">

                        <img
                            src="assets/images/collection-artificial.jpg"
                            alt="Koleksi Artificial Flowers BloomCraft"
                            class="category-photo"
                            loading="lazy"
                            decoding="async"
                        >

                        <small>05</small>

                    </div>

                    <div class="category-card-content">

                        <span class="category-small-label">
                            EVERLASTING BEAUTY
                        </span>

                        <h3>Artificial Flowers</h3>

                        <p>
                            Rangkaian bunga cantik yang dapat menjadi
                            kenang-kenangan dalam waktu lama.
                        </p>

                        <span class="category-explore">
                            Lihat kategori
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>

                    </div>

                </a>


                <!-- KATEGORI 6: CUSTOM BOUQUET -->
                <a
                    href="pages/custom_bouquet.php"
                    class="home-category-card js-card-item js-nav-feedback category-custom"
                    style="--item-idx: 5;"
                    data-feedback="Membuka layanan Custom Bouquet...">

                    <div class="category-art category-art-six">

                        <img
                            src="assets/images/collection-custom.jpg"
                            alt="Koleksi Custom Bouquet BloomCraft"
                            class="category-photo"
                            loading="lazy"
                            decoding="async"
                        >

                        <small>06</small>

                    </div>

                    <div class="category-card-content">

                        <span class="category-small-label">
                            MADE FOR YOU
                        </span>

                        <h3>Custom Bouquet</h3>

                        <p>
                            Wujudkan buket sesuai keinginan dengan
                            pilihan desain dan sentuhan personal.
                        </p>

                        <span class="category-explore">
                            Buat buketmu
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>

                    </div>

                </a>

            </div>


            <!-- SATU TOMBOL UNTUK MELIHAT SELURUH PRODUK -->
            <div class="collection-bottom">

                <a
                    href="pages/katalog.php"
                    class="home-text-link js-nav-feedback"
                    data-feedback="Menampilkan seluruh koleksi BloomCraft...">

                </a>

            </div>

        </section>
        <!-- AKHIR OUR COLLECTION -->


        <!-- =================================================
             HOW TO ORDER
        ================================================== -->
        <section class="home-howto">

            <div class="home-section-heading">

                <span class="home-section-label">HOW TO ORDER</span>

                <h2>
                    Semudah Merangkai
                    <span>Kebahagiaan</span>
                </h2>

                <p>
                    Ikuti empat langkah mudah berikut untuk memesan
                    buket favoritmu di BloomCraft.
                </p>

                <div class="home-heading-flower">✿ ───── ❀ ───── ✿</div>

            </div>


            <div class="home-steps">

                <!-- LANGKAH 1 -->
                <div class="home-step js-step-item" style="--step-idx: 0;">

                    <div class="step-number">01</div>

                    <div class="step-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>

                    <h3>Pilih Buket</h3>

                    <p>
                        Buka halaman katalog dan pilih buket sesuai keinginanmu.
                    </p>

                </div>


                <!-- LANGKAH 2 -->
                <div class="home-step js-step-item" style="--step-idx: 1;">

                    <div class="step-number">02</div>

                    <div class="step-icon">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </div>

                    <h3>Masukkan Keranjang</h3>

                    <p>
                        Masukkan buket pilihan ke keranjang untuk melanjutkan pemesanan.
                    </p>

                </div>


                <!-- LANGKAH 3 -->
                <div class="home-step js-step-item" style="--step-idx: 2;">

                    <div class="step-number">03</div>

                    <div class="step-icon">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>

                    <h3>Checkout</h3>

                    <p>
                        Lengkapi data diri dan alamat pengiriman pada halaman checkout.
                    </p>

                </div>


                <!-- LANGKAH 4 -->
                <div class="home-step js-step-item" style="--step-idx: 3;">

                    <div class="step-number">04</div>

                    <div class="step-icon">
                        <i class="fa-solid fa-heart"></i>
                    </div>

                    <h3>Lakukan Pembayaran</h3>

                    <p>
                        Lakukan pembayaran sesuai petunjuk dan tunggu pesanan diproses.
                    </p>

                </div>

            </div>


            <div class="howto-link">

                <a
                    href="pages/cara_pemesanan.php"
                    class="home-text-link js-nav-feedback"
                    data-feedback="Membuka panduan cara pemesanan...">

            
                </a>

            </div>

        </section>
        <!-- AKHIR HOW TO ORDER -->


        <!-- =================================================
             ABOUT BLOOMCRAFT
        ================================================== -->
        <section class="home-about">

            <!-- KOLOM KIRI: FOTO BUNGA -->
            <div class="about-visual">

                <div class="about-photo-frame">

                    <img
                        src="assets/images/bloomcraft-about.webp"
                        alt="Bunga lily merah BloomCraft"
                        class="about-main-photo"
                        loading="lazy"
                    >

                    <span class="about-photo-flower about-photo-flower-top">✿</span>
                    <span class="about-photo-flower about-photo-flower-bottom">❀</span>

                    <div class="about-photo-caption">
                        <span class="about-caption-flower">✿</span>

                        <div>
                            <strong>BloomCraft</strong>
                            <small>FLOWER &amp; GIFT</small>
                        </div>
                    </div>

                    <div class="about-photo-stamp">
                        MADE WITH LOVE
                    </div>

                </div>

            </div>
            <!-- AKHIR KOLOM KIRI -->


            <!-- KOLOM KANAN: TEKS ABOUT BLOOMCRAFT -->
            <div class="about-content">

                <span class="about-kicker">A LITTLE ABOUT US</span>

                <h2 class="about-main-title">
                    Every Bouquet Has
                    <span>A Story to Tell.</span>
                </h2>

                <div class="about-divider">
                    <span>✿</span>
                    <i></i>
                </div>

                <h3 class="about-subtitle">
                    Temukan keindahan dalam setiap rangkaian.
                </h3>

                <p class="about-description">
                    Dari buket bunga hingga hadiah yang dirangkai sesuai keinginan,
                    BloomCraft hadir untuk membantu menjadikan setiap momen
                    terasa lebih istimewa.
                </p>

                <div class="about-highlights">

                    <div class="about-highlight">
                        <span class="about-highlight-icon">
                            <i class="fa-solid fa-spa"></i>
                        </span>

                        <div>
                            <h4>Flowers &amp; Gifts</h4>
                            <p>Pilihan buket untuk berbagai momen.</p>
                        </div>
                    </div>

                    <div class="about-highlight">
                        <span class="about-highlight-icon">
                            <i class="fa-solid fa-heart"></i>
                        </span>

                        <div>
                            <h4>Made with Love</h4>
                            <p>Pilihan yang bisa disesuaikan dengan keinginan.</p>
                        </div>
                    </div>

                </div>

                <a
                    href="pages/tentang_kami.php"
                    class="home-about-link js-nav-feedback"
                    data-feedback="Membuka halaman Tentang Kami">

                    Kenali BloomCraft
                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>
            <!-- AKHIR KOLOM KANAN -->

        </section>
        <!-- AKHIR ABOUT BLOOMCRAFT -->


    </div>

</div>

<!-- TOMBOL SCROLL KE BAGIAN BERIKUTNYA -->
<button
    type="button"
    class="bc-scroll-down"
    id="bcScrollDown"
    aria-label="Gulir ke bagian berikutnya"
    title="Gulir ke bagian berikutnya"
>
    <i class="fa-solid fa-arrow-down"></i>
</button>

<!-- TOAST NOTIFIKASI BERANDA -->
<div class="bc-home-toast" id="bcHomeToast" role="status" aria-live="polite">
    <span>♡</span>
</div>


<!-- SCRIPT BERANDA -->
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


    // =================================================
    // TOMBOL SCROLL KE BAGIAN BERIKUTNYA SAMPAI FOOTER
    // =================================================

    const scrollDownButton = document.getElementById('bcScrollDown');

    if (scrollDownButton) {

        function getHomeSections() {

            return [
                document.querySelector('.home-hero'),
                document.querySelector('.home-collection'),
                document.querySelector('.home-howto'),
                document.querySelector('.home-about'),
                document.querySelector('.bc-footer')
            ].filter(Boolean);

        }


        function updateScrollDownButton() {

            const scrollPosition = window.scrollY + window.innerHeight;
            const pageHeight = document.documentElement.scrollHeight;

            scrollDownButton.classList.toggle(
                'is-hidden',
                scrollPosition >= pageHeight - 150
            );

        }


        scrollDownButton.addEventListener('click', function () {

            const currentPosition = window.scrollY + 100;
            const homeSections = getHomeSections();

            const nextSection = homeSections.find((section) => {

                const sectionPosition =
                    section.getBoundingClientRect().top + window.scrollY;

                return sectionPosition > currentPosition;

            });


            if (nextSection) {

                nextSection.scrollIntoView({
                    behavior: window.matchMedia(
                        '(prefers-reduced-motion: reduce)'
                    ).matches ? 'auto' : 'smooth',
                    block: 'start'
                });

            }

        });


        window.addEventListener('scroll', updateScrollDownButton, {
            passive: true
        });

        window.addEventListener('resize', updateScrollDownButton);

        window.addEventListener('load', updateScrollDownButton);

        updateScrollDownButton();

    }


    // =================================================
    // ANIMASI ELEMEN KETIKA MASUK KE AREA LAYAR
    // =================================================

    const revealElements = document.querySelectorAll(
        '.home-section-heading, ' +
        '.home-category-card, ' +
        '.home-step, ' +
        '.home-about .about-visual, ' +
        '.home-about .about-content'
    );

    if ('IntersectionObserver' in window) {

        const revealObserver = new IntersectionObserver((entries, observer) => {

            entries.forEach((entry) => {

                if (entry.isIntersecting) {
                    entry.target.classList.add('bc-is-visible');
                    observer.unobserve(entry.target);
                }

            });

        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -35px 0px'
        });

        revealElements.forEach((element) => {
            element.classList.add('bc-scroll-reveal');
            revealObserver.observe(element);
        });

    } else {

        revealElements.forEach((element) => {
            element.classList.add('bc-is-visible');
        });

    }

})();

</script>


<?php
require_once __DIR__ . '/components/footer.php';
?>
