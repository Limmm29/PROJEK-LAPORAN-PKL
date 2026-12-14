
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['app_name'] ?? 'RuangPKL' }} - Platform Laporan Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #142d4e;
            --blue: #1e5b99;
            --light-blue: #eaf2fb;
            --text: #64748b;
            --gold: #e7b86c;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--navy);
            background: #fff;
            overflow-x: hidden;
        }

        /* NAVBAR */

        .navbar {
            background: rgba(255,255,255,.96);
            padding: 14px 0;
            box-shadow: 0 4px 25px rgba(20,45,78,.07);
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(12px);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--navy) !important;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .brand-icon {
            width: 50px;
            height: 50px;
            object-fit: contain;
            background: transparent;
            border-radius: 0;
            display: block;
        }

        .brand-subtitle {
            display: block;
            font-size: 9px;
            letter-spacing: 1.7px;
            color: #8293a8;
            font-weight: 600;
        }

        .navbar-nav {
            gap: 8px;
        }

        .nav-link {
            color: #52657c;
            font-size: 13px;
            font-weight: 700;
            padding: 11px 14px !important;
            transition: .3s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--blue);
        }

        .btn-login {
            border: 1px solid #cbd9e9;
            color: var(--navy);
            border-radius: 10px;
            padding: 10px 21px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: .3s;
        }

        .btn-login:hover {
            background: var(--light-blue);
            color: var(--blue);
        }

        .btn-register {
            background: var(--blue);
            color: white;
            border-radius: 10px;
            padding: 11px 21px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: .3s;
            box-shadow: 0 5px 15px rgba(30,91,153,.17);
        }

        .btn-register:hover {
            background: var(--navy);
            color: white;
            transform: translateY(-2px);
        }

        /* HERO */

        .hero {
            position: relative;
            padding: 90px 0 100px;
            overflow: hidden;
            background: linear-gradient(115deg, #f8fbff 0%, #edf4fc 65%, #dceafa 100%);
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: rgba(141,185,232,.16);
            top: -280px;
            right: -80px;
            animation: floatCircle 8s infinite ease-in-out;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(255,255,255,.55);
            bottom: -190px;
            left: -100px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 30px;
            background: #dceafa;
            color: var(--blue);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .7px;
            margin-bottom: 22px;
            animation: slideUp .7s ease both;
        }

        .hero-title {
            font-size: clamp(35px, 4.5vw, 55px);
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -2px;
            color: var(--navy);
            margin-bottom: 22px;
            animation: slideUp .8s ease both;
        }

        .hero-title span {
            color: var(--blue);
        }

        .hero-description {
            color: var(--text);
            font-size: 14px;
            line-height: 1.9;
            max-width: 500px;
            margin-bottom: 28px;
            animation: slideUp .9s ease both;
        }

        .btn-start {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: var(--blue);
            color: white;
            padding: 15px 24px;
            border-radius: 11px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(30,91,153,.2);
            transition: .3s;
        }

        .btn-start:hover {
            background: var(--navy);
            color: white;
            transform: translateY(-3px);
        }

        .hero-points {
            display: flex;
            flex-wrap: wrap;
            gap: 22px;
            margin-top: 27px;
        }

        .hero-points span {
            font-size: 11px;
            color: #52657c;
            font-weight: 700;
        }

        .hero-points i {
            color: var(--blue);
            margin-right: 5px;
        }

        /* HERO IMAGE */

        .hero-image-box {
            position: relative;
            max-width: 500px;
            margin: auto;
            padding: 15px;
            animation: zoomIn 1s ease both;
        }

        .hero-image-box::before {
            content: "";
            position: absolute;
            inset: 0 0 20px 20px;
            background: #c5dbf3;
            border-radius: 30px;
            transform: rotate(4deg);
        }

        .image-frame {
            position: relative;
            z-index: 2;
            background: white;
            padding: 10px;
            border-radius: 25px;
            box-shadow: 0 20px 45px rgba(20,45,78,.15);
        }

        .hero-image {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 18px;
        }

        .image-placeholder {
            height: 350px;
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
            border-radius: 18px;
            background: #eaf2fb;
            color: var(--blue);
            padding: 20px;
        }

        .image-placeholder strong {
            font-size: 19px;
        }

        .floating-card {
            position: absolute;
            z-index: 3;
            background: white;
            padding: 13px 17px;
            border-radius: 13px;
            box-shadow: 0 8px 25px rgba(20,45,78,.12);
            font-size: 11px;
            font-weight: 800;
            animation: floating 3s infinite ease-in-out;
        }

        .floating-top {
            top: 40px;
            left: -25px;
        }

        .floating-bottom {
            bottom: 40px;
            right: -25px;
            animation-delay: .5s;
        }

        .floating-icon {
            display: inline-flex;
            width: 33px;
            height: 33px;
            background: var(--light-blue);
            color: var(--blue);
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            margin-right: 7px;
            font-size: 16px;
        }

        /* SECTION GENERAL */

        .section-padding {
            padding: 85px 0;
        }

        .section-label {
            color: var(--blue);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .section-title {
            color: var(--navy);
            font-size: clamp(25px, 3vw, 34px);
            font-weight: 800;
            letter-spacing: -1px;
            line-height: 1.35;
        }

        .section-description {
            color: var(--text);
            font-size: 13px;
            line-height: 1.9;
        }

        /* FEATURES */

        .features-section {
            background: #fff;
        }

        .feature-card {
            height: 100%;
            padding: 28px 24px;
            border: 1px solid #e3edf8;
            border-radius: 18px;
            background: white;
            transition: .35s;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(20,45,78,.09);
            border-color: #b9d2ef;
        }

        .feature-icon {
            width: 57px;
            height: 57px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            background: #e7f0fc;
            color: var(--blue);
            font-size: 24px;
            margin-bottom: 22px;
        }

        .feature-card h5 {
            color: var(--navy);
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: var(--text);
            font-size: 12px;
            line-height: 1.8;
            margin: 0;
        }

        /* ABOUT */

        .about-section {
            background: #f5f8fc;
        }

        .about-image {
            position: relative;
            padding: 12px;
        }

        .about-image img {
            width: 100%;
            height: 310px;
            object-fit: cover;
            border-radius: 22px;
            box-shadow: 0 12px 30px rgba(20,45,78,.10);
        }

        .about-content {
            padding: 15px;
        }

        .about-list {
            list-style: none;
            padding: 0;
            margin-top: 22px;
        }

        .about-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            color: #52657c;
            font-size: 12px;
            margin-bottom: 16px;
            line-height: 1.7;
        }

        .about-list i {
            color: var(--blue);
            font-size: 17px;
            margin-top: 1px;
        }

        /* WORKFLOW */

        .workflow-section {
            background: white;
        }

        .workflow-card {
            text-align: center;
            padding: 25px 18px;
            position: relative;
        }

        .workflow-number {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            background: var(--light-blue);
            color: var(--blue);
            font-size: 20px;
            font-weight: 800;
            border: 2px solid #d1e2f5;
        }

        .workflow-card h5 {
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .workflow-card p {
            color: var(--text);
            font-size: 12px;
            line-height: 1.8;
        }

        /* CTA */

        .cta-section {
            padding: 65px 0;
            background: linear-gradient(120deg, #142d4e, #1e5b99);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .cta-section::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border: 45px solid rgba(255,255,255,.07);
            border-radius: 50%;
            right: -90px;
            top: -120px;
        }

        .cta-content {
            position: relative;
            z-index: 2;
        }

        .cta-title {
            font-size: 27px;
            font-weight: 800;
            line-height: 1.4;
        }

        .cta-description {
            font-size: 12px;
            color: #d0deee;
            line-height: 1.8;
        }

        .btn-cta {
            display: inline-block;
            background: white;
            color: var(--navy);
            padding: 14px 23px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            transition: .3s;
        }

        .btn-cta:hover {
            background: #eaf2fb;
            color: var(--blue);
            transform: translateY(-3px);
        }

        /* FOOTER */

        .footer {
            background: #102642;
            color: white;
            padding: 45px 0 20px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .footer-brand .brand-icon {
            width: 50px;
            height: 50px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .footer-description {
            color: #a9bdd3;
            font-size: 11px;
            line-height: 1.8;
            max-width: 310px;
        }

        .footer h6 {
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 17px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 11px;
        }

        .footer-links a {
            color: #b5c7da;
            text-decoration: none;
            font-size: 11px;
            transition: .3s;
        }

        .footer-links a:hover {
            color: white;
            padding-left: 4px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.12);
            margin-top: 30px;
            padding-top: 20px;
            color: #9db2c9;
            font-size: 10px;
        }

        /* ANIMATIONS */

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(.94);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-9px); }
        }

        @keyframes floatCircle {
            0%, 100% { transform: translate(0,0); }
            50% { transform: translate(-20px,15px); }
        }

        /* RESPONSIVE */

        @media (max-width: 991px) {
            .navbar-collapse {
                padding-top: 15px;
            }

            .navbar-nav {
                gap: 0;
            }

            .navbar-actions {
                margin-top: 12px;
                display: flex;
                gap: 10px;
            }

            .hero {
                padding: 65px 0 75px;
            }

            .hero-image-box {
                margin-top: 30px;
                max-width: 450px;
            }
        }

        @media (max-width: 576px) {
            .navbar {
                padding: 11px 0;
            }

            .navbar-brand {
                font-size: 17px;
            }

            .brand-icon {
                width: 38px;
                height: 38px;
                font-size: 19px;
            }

            .brand-subtitle {
                font-size: 7px;
            }

            .hero {
                padding: 55px 0 65px;
            }

            .hero-title {
                font-size: 36px;
                letter-spacing: -1.5px;
            }

            .hero-description {
                font-size: 13px;
            }

            .hero-image {
                height: 245px;
            }

            .image-placeholder {
                height: 245px;
            }

            .floating-top {
                left: -3px;
            }

            .floating-bottom {
                right: -3px;
            }

            .section-padding {
                padding: 65px 0;
            }

            .about-image img {
                height: 240px;
            }

            .cta-title {
                font-size: 23px;
            }

            .footer {
                padding-top: 35px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="#beranda">
            <img src="{{ asset('images/logo.png') }}" alt="Logo RuangPKL" class="brand-icon">
            <span>
                {{ $settings['app_name'] ?? 'RuangPKL' }}
                <small class="brand-subtitle">PLATFORM LAPORAN DIGITAL</small>
            </span>
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu"
            aria-controls="navbarMenu" aria-expanded="false"
            aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="#beranda">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#fitur">Fitur</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#tentang">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#alur">Alur Sistem</a>
                </li>
            </ul>

            <div class="navbar-actions">
                <a href="{{ url('/login') }}" class="btn-login">Masuk</a>
                <a href="{{ url('/register') }}" class="btn-register">Daftar Sekarang</a>
            </div>

        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero" id="beranda">
    <div class="container hero-content">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <div class="hero-label">
                    🏫 SISTEM INFORMASI PRAKTIK KERJA LAPANGAN
                </div>

                <h1 class="hero-title">
                    Kelola Laporan PKL dengan
                    <span>Lebih Mudah.</span>
                </h1>

                <p class="hero-description">
                    {{ $settings['app_description'] ?? 'Sistem Pengelolaan Laporan Praktik Kerja Lapangan' }}
                </p>

                <a href="{{ url('/login') }}" class="btn-start">
                    Mulai Sekarang 
                </a>

                <div class="hero-points">
                    <span>✓ Praktis</span>
                    <span>✓ Terstruktur</span>
                    <span>✓ Terintegrasi</span>
                </div>

            </div>

            <div class="col-lg-6">

                <div class="hero-image-box">

                    <div class="floating-card floating-top">
                        <span class="floating-icon">📄</span>
                        Laporan PKL
                    </div>

                    <div class="image-frame">

                        <img
                            src="{{ asset('images/cover.jpeg') }}"
                            alt="Ilustrasi siswa menggunakan RuangPKL"
                            class="hero-image"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                        <div class="image-placeholder">
                            <div style="font-size:45px;margin-bottom:12px;">🎓</div>
                            <strong>RuangPKL</strong>
                            <p class="mt-2 mb-0" style="font-size:12px;">
                                Platform pengelolaan laporan Praktik Kerja Lapangan
                            </p>
                        </div>

                    </div>

                    <div class="floating-card floating-bottom">
                        <span class="floating-icon">✓</span>
                        Lebih Terorganisir
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>

<!-- FITUR -->
<section class="section-padding features-section" id="fitur">
    <div class="container">

        <div class="text-center mb-5">
            <div class="section-label">Fitur Utama</div>
            <h2 class="section-title">
                Solusi Lengkap untuk<br>Laporan PKL Anda
            </h2>
            <p class="section-description mt-3">
                Semua kebutuhan pengelolaan laporan PKL dalam satu sistem.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">📄</div>
                    <h5>Penyusunan Laporan</h5>
                    <p>
                        Susun laporan menggunakan template yang
                        terstruktur agar format laporan lebih rapi.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">👨‍🏫</div>
                    <h5>Bimbingan Guru</h5>
                    <p>
                        Kirim laporan kepada guru pembimbing dan
                        dapatkan catatan perbaikan secara terarah.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h5>Pemantauan Laporan</h5>
                    <p>
                        Pantau status laporan dan lihat riwayat
                        pemeriksaan serta revisi.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">📥</div>
                    <h5>Unduh Laporan PDF</h5>
                    <p>
                        Simpan hasil laporan dalam format PDF
                        dengan susunan yang lebih konsisten.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- TENTANG -->
<section class="section-padding about-section" id="tentang">
    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <div class="about-image">
                    <img
                        src="{{ asset('images/ruangpkl-about.png') }}"
                        alt="Kegiatan pendidikan dan pembelajaran"
                        onerror="this.src='{{ asset('images/ruangpkl-hero.png') }}'; this.onerror=function(){this.style.display='none';};">
                </div>
            </div>

            <div class="col-lg-6">
                <div class="about-content">

                    <div class="section-label">Tentang RuangPKL</div>

                    <h2 class="section-title">
                        Mendukung Proses PKL
                        di Era Digital
                    </h2>

                    <p class="section-description mt-3">
                        RuangPKL merupakan sistem informasi yang
                        dirancang untuk membantu siswa, guru, dan
                        pihak sekolah dalam mengelola laporan
                        Praktik Kerja Lapangan secara digital.
                    </p>

                    <ul class="about-list">
                        <li>
                            <i>✓</i>
                            <span>Membantu siswa menyusun laporan secara lebih mudah dan terarah.</span>
                        </li>
                        <li>
                            <i>✓</i>
                            <span>Memudahkan guru dalam memberikan bimbingan dan pemeriksaan.</span>
                        </li>
                        <li>
                            <i>✓</i>
                            <span>Mendukung pengelolaan laporan yang lebih tertata dan terdokumentasi.</span>
                        </li>
                    </ul>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- ALUR SISTEM -->
<section class="section-padding workflow-section" id="alur">
    <div class="container">

        <div class="text-center mb-5">
            <div class="section-label">Alur Penggunaan</div>
            <h2 class="section-title">Mudah Digunakan, Mudah Dipahami</h2>
            <p class="section-description mt-3">
                Proses pengelolaan laporan PKL melalui beberapa tahapan.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
                <div class="workflow-card">
                    <div class="workflow-number">01</div>
                    <h5>Masuk ke Sistem</h5>
                    <p>
                        Siswa masuk menggunakan akun yang telah
                        terdaftar di RuangPKL.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="workflow-card">
                    <div class="workflow-number">02</div>
                    <h5>Susun Laporan</h5>
                    <p>
                        Pilih template dan lengkapi bagian
                        laporan sesuai kegiatan PKL.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="workflow-card">
                    <div class="workflow-number">03</div>
                    <h5>Proses Bimbingan</h5>
                    <p>
                        Kirim laporan kepada guru untuk
                        diperiksa dan diberikan masukan.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="workflow-card">
                    <div class="workflow-number">04</div>
                    <h5>Unduh Laporan</h5>
                    <p>
                        Setelah disetujui, siswa dapat
                        mengunduh laporan dalam format PDF.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container cta-content">
        <div class="row align-items-center g-4">

            <div class="col-lg-8">
                <h2 class="cta-title">
                    Mulai Kelola Laporan PKL dengan Lebih Terarah.
                </h2>

                <p class="cta-description mt-3 mb-0">
                    Gunakan RuangPKL untuk membantu proses penyusunan,
                    bimbingan, dan pengelolaan laporan PKL.
                </p>
            </div>

            <div class="col-lg-4 text-lg-end">
                <a href="{{ url('/login') }}" class="btn-cta">
                    Masuk ke RuangPKL
                </a>
            </div>

        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer" id="bantuan">
    <div class="container">

        <div class="row g-4">

            <div class="col-lg-5">
                <div class="footer-brand">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo RuangPKL" class="brand-icon">
                    <span>RUANGPKL</span>
                </div>

                <p class="footer-description">
                    {{ $settings['app_description'] ?? 'Sistem Pengelolaan Laporan Praktik Kerja Lapangan' }}
                </p>
            </div>

            <div class="col-6 col-lg-2">
                <h6>Navigasi</h6>
                <ul class="footer-links">
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#fitur">Fitur</a></li>
                    <li><a href="#tentang">Tentang</a></li>
                    <li><a href="#alur">Alur Sistem</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h6>Akun</h6>
                <ul class="footer-links">
                    <li><a href="{{ url('/login') }}">Masuk</a></li>
                    <li><a href="{{ url('/register') }}">Daftar</a></li>
                </ul>
            </div>

            <div class="col-lg-3">
                <h6>Informasi</h6>
                <p class="footer-description">
                    RuangPKL
                    <br>
                    Sistem Informasi Praktik Kerja Lapangan.
                </p>
            </div>

        </div>

        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>© {{ date('Y') }} RuangPKL. Hak cipta dilindungi.</span>
            <span>Dikembangkan untuk mendukung pengelolaan PKL.</span>
        </div>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Menutup navbar mobile setelah menu dipilih
    document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
        link.addEventListener('click', function () {
            const menu = document.getElementById('navbarMenu');
            const bsCollapse = bootstrap.Collapse.getInstance(menu);

            if (bsCollapse) {
                bsCollapse.hide();
            }
        });
    });
</script>

</body>
</html>
