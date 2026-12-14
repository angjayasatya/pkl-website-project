<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atrem Project - PKL Satya Angjaya</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap"
          rel="stylesheet">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <div class="navbar-inner">
            <a href="#home" class="navbar-brand">
                <img src="assets/images/logo.png" alt="Atrem Project" class="brand-logo">
                <span class="brand-divider"></span>
                <span class="brand-text">SATYA<span class="brand-dot">.</span></span>
            </a>

            <button class="navbar-toggler" type="button" onclick="toggleNavbar()">
                <span class="toggler-line"></span>
                <span class="toggler-line"></span>
                <span class="toggler-line"></span>
            </button>

            <div class="navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li><a href="#home" class="nav-link">Home</a></li>
                    <li><a href="#about" class="nav-link">About</a></li>
                    <li><a href="#showcase" class="nav-link">Showcase</a></li>
                    <li><a href="#timeline" class="nav-link">Timeline</a></li>
                    <li><a href="#contact" class="nav-link">Contact</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<main>
    <section id="home" class="section-hero hero-section">
        <div class="container">
            <div class="hero-justification">
                <span class="hero-kicker">SMK TI BALI GLOBAL DENPASAR - GELOMBANG 1</span>
                <h1 class="hero-title">
                    Praktek Kerja Lapangan<br>
                    Atrem Project<span class="brand-dot">.</span>
                </h1>
                <p class="hero-desc">
                    Satya Angjaya - XI RPL 2 / 35
                </p>
            </div>
        </div>
    </section>

    <section id="about" class="section-spacing about-section">
        <div class="container">
            <img src="assets/images/about-photo.svg" class="about-media" alt="Logo PKL, Atrem Project">

            <div class="about-content">
                <h2 class="about-kicker">
                    <img src="assets/images/element-1.png" alt="" class="kicker-shape" aria-hidden="true">
                    <span>About Perusahaan</span>
                </h2>
                <p class="about-title">
                    Atrem Project -<br>
                    Website, App, UI UX Services
                </p>
                <p class="about-desc">
                    Atrem Project merupakan digital agency yang menyediakan layanan pengembangan website, sistem berbasis web, desain UI/UX, serta mentoring pemrograman dan UI/UX untuk mendukung kebutuhan digital bisnis. Dengan pengalaman lebih dari 7 tahun, 250+ proyek, dan tingkat kepuasan pelanggan 95%, Atrem mengedepankan solusi yang sesuai kebutuhan, terjangkau, cepat, dan berorientasi pada kenyamanan pengguna.                </p>
            </div>

            <div class="about-stats">
                <div class="stat-item">
                    <strong>250+</strong>
                    <span>Project Completed</span>
                </div>
                <div class="stat-item">
                    <strong>20+</strong>
                    <span>Team</span>
                </div>
                <div class="stat-item">
                    <strong>7+ Yrs</strong>
                    <span>Experience</span>
                </div>
                <div class="stat-item">
                    <strong>95%</strong>
                    <span>Clients Found it Helpful</span>
                </div>
            </div>
        </div>
    </section>

    <section id="showcase" class="section-spacing showcase-section">
        <div class="container">
            <div class="showcase-header">
                <h2 class="showcase-title">Showcase</h2>
                <p class="showcase-desc">
                    Kumpulan proyek pilihan selama kegiatan PKL dan eksplorasi desain.
                </p>
            </div>

            <div class="showcase-grid">
                <article class="showcase-card">
                    <img src="assets/images/barber-photo-3.png" alt="Project 1">
                    <div class="showcase-overlay">
                        <div>
                            <h3 class="card-title">Booking Barbershop</h3>
                            <span class="card-meta">Home service barber management through admin dashboard.</span>
                        </div>
                        <span class="card-year">Bulan 1</span>
                    </div>
                </article>

                <article class="showcase-card">
                    <img src="assets/images/ac-photo-1.png" alt="Project 2">
                    <div class="showcase-overlay">
                        <div>
                            <h3 class="card-title">AC Booking</h3>
                            <span class="card-meta">System included dashboard for customer and admin.</span>
                        </div>
                        <span class="card-year">Bulan 2</span>
                    </div>
                </article>

                <article class="showcase-card">
                    <img src="assets/images/field-photo-1.png" alt="Project 3">
                    <div class="showcase-overlay">
                        <div>
                            <h3 class="card-title">Field Booking</h3>
                            <span class="card-meta">Sport Field Booking management system.</span>
                        </div>
                        <span class="card-year">Bulan 2</span>
                    </div>
                </article>

                <article class="showcase-card">
                    <img src="assets/images/cms-photo-2.png" alt="Project 4">
                    <div class="showcase-overlay">
                        <div>
                            <h3 class="card-title">CMS</h3>
                            <span class="card-meta">Credit: Alif Dean Adinata, for the UI UX design.</span>
                        </div>
                        <span class="card-year">Bulan 3</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section id="timeline" class="section-spacing timeline-section">
        <div class="container">
            <div class="timeline-header">
                <span class="timeline-kicker">PKL JOURNEY</span>
                <h2 class="timeline-title">Juli sampai<br> Dengan Desember</h2>
            </div>

            <div class="timeline-track">
                <article class="timeline-step">
                    <div class="step-top">
                        <span class="step-time">Bulan 1</span>
                        <span class="step-index">01</span>
                    </div>
                    <h3 class="step-heading">Laravel & SQL Fundamental</h3>
                    <p class="step-desc">
                        Pengenalan lingkungan kerja Atrem Project dan penguatan fundamental.
                    </p>
                </article>

                <article class="timeline-step">
                    <div class="step-top">
                        <span class="step-time">Bulan 2</span>
                        <span class="step-index">02</span>
                    </div>
                    <h3 class="step-heading">Project 1</h3>
                    <p class="step-desc">
                        Pembuatan projek pertama dengan satu role user berupa dashboard dan penerapan bootstrap 5.
                    </p>
                </article>

                <article class="timeline-step">
                    <div class="step-top">
                        <span class="step-time">Bulan 3-5</span>
                        <span class="step-index">03</span>
                    </div>
                    <h3 class="step-heading">Project 2 & Teamplay</h3>
                    <p class="step-desc">
                        Team leading projek home clean dan pembuatan dua projek dengan dua role user dashboard.
                    </p>
                </article>

                <article class="timeline-step">
                    <div class="step-top">
                        <span class="step-time">Bulan 6</span>
                        <span class="step-index">04</span>
                    </div>
                    <h3 class="step-heading">CMS</h3>
                    <p class="step-desc">
                        Pembuatan projek Content Management System dan penguatan soft skill dan hard skill.
                    </p>
                </article>


            </div>
        </div>
    </section>

    <section id="stack" class="section-spacing stack-section">
        <div class="container">
            <div class="stack-header">
                <span class="stack-kicker">TECH STACK</span>
                <h2 class="stack-title">Tools &amp; Technologies</h2>
                <p class="stack-desc">
                    Teknologi utama yang digunakan selama kegiatan PKL di Atrem Project.
                </p>
            </div>

            <div class="stack-grid">
                <article class="stack-item">
                    <div class="stack-top">
                        <span class="stack-role">Markup</span>
                        <span class="stack-icon" aria-hidden="true">
                            <img src="assets/images/html5-light.svg" alt="" class="stack-logo">
                    </span>
                    </div>
                    <h3 class="stack-name">HTML</h3>
                    <p class="stack-note">Struktur halaman dan konten semantik.</p>
                </article>

                <article class="stack-item">
                    <div class="stack-top">
                        <span class="stack-role">Styling</span>
                        <span class="stack-icon" aria-hidden="true">
                            <img src="assets/images/css3-light.svg" alt="" class="stack-logo">
                    </span>
                    </div>
                    <h3 class="stack-name">CSS</h3>
                    <p class="stack-note">Tata letak, tipografi, dan tampilan monokrom.</p>
                </article>

                <article class="stack-item">
                    <div class="stack-top">
                        <span class="stack-role">Interactivity</span>
                        <span class="stack-icon" aria-hidden="true">
                            <img src="assets/images/js-light.svg" alt="" class="stack-logo">
                    </span>
                    </div>
                    <h3 class="stack-name">JavaScript</h3>
                    <p class="stack-note">Interaksi halaman dan navigasi dinamis.</p>
                </article>

                <article class="stack-item">
                    <div class="stack-top">
                        <span class="stack-role">UI Framework</span>
                        <span class="stack-icon" aria-hidden="true">
                            <img src="assets/images/bootstrap5-light.svg" alt="" class="stack-logo">
                    </span>
                    </div>
                    <h3 class="stack-name">Bootstrap 5</h3>
                    <p class="stack-note">Komponen dan grid responsif siap pakai.</p>
                </article>

                <article class="stack-item">
                    <div class="stack-top">
                        <span class="stack-role">Backend</span>
                        <span class="stack-icon" aria-hidden="true">
                            <img src="assets/images/php-light.svg" alt="" class="stack-logo">
                    </span>
                    </div>
                    <h3 class="stack-name">PHP</h3>
                    <p class="stack-note">Logika sisi server dan pemrosesan data.</p>
                </article>

                <article class="stack-item">
                    <div class="stack-top">
                        <span class="stack-role">Web Framework</span>
                        <span class="stack-icon" aria-hidden="true">
                            <img src="assets/images/laravel-light.svg" alt="" class="stack-logo">
                    </span>
                    </div>
                    <h3 class="stack-name">Laravel</h3>
                    <p class="stack-note">Struktur aplikasi MVC, routing, dan CRUD.</p>
                </article>

                <article class="stack-item">
                    <div class="stack-top">
                        <span class="stack-role">Database</span>
                        <span class="stack-icon" aria-hidden="true">
                        <span class="stack-icon" aria-hidden="true">
                        <img src="assets/images/mysql-light.svg" alt="" class="stack-logo">
                    </span>
                    </span>
                    </div>
                    <h3 class="stack-name">MySQL</h3>
                    <p class="stack-note">Penyimpanan data terstruktur untuk aplikasi web.</p>
                </article>
            </div>
        </div>
    </section>
</main>

<footer id="contact" class="site-footer">
    <div class="container">
        <div class="footer-top">
            <div class="footer-brand-block">
                <span class="footer-brand">SATYA<span class="brand-dot">.</span></span>
                <p class="footer-desc">
                    Dokumentasi Praktek Kerja Lapangan di Atrem Project — Satya Angjaya (XI RPL 2 / 35).
                </p>
            </div>

            <ul class="footer-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#showcase">Showcase</a></li>
                <li><a href="#timeline">Timeline</a></li>
            </ul>
        </div>

        <div class="footer-bottom">
            <p class="footer-copy">
                &copy; Atrem Project PKL Documentation.
            </p>
            <div class="footer-credit">
                Icons made by <a href="https://www.flaticon.com/authors/murmur" title="murmur" target="_blank" rel="noopener noreferrer">murmur</a> from <a href="https://www.flaticon.com/" title="Flaticon" target="_blank" rel="noopener noreferrer">www.flaticon.com</a>
            </div>
        </div>
    </div>
</footer>
</main>

<script>
    function toggleNavbar() {
        const navLinks = document.querySelectorAll('.nav-link');

        links.forEach((link) => {
            link.addEventListener('click', () => {
                links.forEach((item) => l.classList.remove('active'));
                link.classList.add('active');
            });
        });
    }
</script>

</body>
</html>