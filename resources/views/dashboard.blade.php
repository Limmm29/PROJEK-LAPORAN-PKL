
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RuangPKL - Sistem Informasi PKL</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f7fb;
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            overflow: hidden;
        }

        /* ================= NAVBAR ================= */

        .navbar {
            background: #142d4e;
            padding: 17px 0;
            position: relative;
            z-index: 10;
            box-shadow: 0 5px 20px rgba(20, 45, 78, .10);
            animation: fadeIn .8s ease both;
        }

        .navbar::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(
                90deg,
                #8db9e8,
                #1e5b99,
                #8db9e8
            );
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white !important;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -.8px;
            text-decoration: none;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #1e5b99;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 14px;
            font-size: 21px;
            box-shadow: 0 4px 12px rgba(0,0,0,.15);
            transition: .3s;
        }

        .navbar-brand:hover .brand-icon {
            transform: rotate(-8deg);
            background: #2c70b1;
        }

        .brand-name {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .brand-name small {
            font-size: 9px;
            font-weight: 500;
            letter-spacing: 2px;
            color: #b8cce2;
            margin-top: 4px;
        }

        .navbar-links {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-login {
            color: white;
            border: 1px solid rgba(255,255,255,.45);
            border-radius: 10px;
            padding: 11px 23px;
            font-size: 13px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-login:hover {
            background: rgba(255,255,255,.12);
            color: white;
            border-color: white;
        }

        .btn-register {
            background: #eaf2fb;
            color: #142d4e;
            border: 1px solid #eaf2fb;
            border-radius: 10px;
            padding: 11px 23px;
            font-size: 13px;
            font-weight: 800;
            transition: .3s;
        }

        .btn-register:hover {
            background: #ffffff;
            color: #1e5b99;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,.15);
        }

        /* ================= HERO ================= */

        .main-content {
            min-height: calc(100vh - 78px);
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .main-content::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            background: #e3edf9;
            border-radius: 50%;
            top: -230px;
            left: -130px;
            animation: circleMove 7s ease-in-out infinite;
        }

        .main-content::after {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            background: #e6edf7;
            border-radius: 50%;
            bottom: -220px;
            right: -100px;
            animation: circleMove 9s ease-in-out infinite reverse;
        }

        .content-area {
            position: relative;
            z-index: 2;
        }

        .tag {
            display: inline-block;
            background: #dce9f7;
            color: #1e5b99;
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 20px;
            animation: slideUp .7s ease both;
        }

        .small-line {
            width: 55px;
            height: 5px;
            background: #e7b86c;
            border-radius: 10px;
            margin-bottom: 18px;
            animation: slideUp .8s ease both;
        }

        .hero-title {
            color: #142d4e;
            font-size: 45px;
            font-weight: 800;
            letter-spacing: -1.8px;
            line-height: 1.25;
            animation: slideRight .9s ease both;
        }

        .hero-title span {
            color: #1e5b99;
        }

        .hero-text {
            color: #64748b;
            font-size: 15px;
            font-weight: 400;
            line-height: 1.9;
            max-width: 480px;
            animation: slideUp 1s ease both;
        }

        .btn-start {
            display: inline-block;
            background: #1e5b99;
            color: white;
            padding: 14px 25px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 7px 17px rgba(30,91,153,.2);
            transition: all .3s ease;
            animation: slideUp 1.1s ease both;
        }

        .btn-start:hover {
            background: #174675;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(20,45,78,.18);
        }

        .benefits {
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            animation: fadeIn 1.4s ease both;
        }

        .benefits span {
            color: #1e5b99;
            margin-right: 4px;
        }

        /* ================= IMAGE ================= */

        .hero-image-box {
            position: relative;
            max-width: 470px;
            margin: auto;
            padding: 15px;
            animation: imageZoom 1.1s ease both;
        }

        .hero-image-box::before {
            content: "";
            position: absolute;
            width: 85%;
            height: 85%;
            background: #c9dbee;
            border-radius: 25px;
            top: 0;
            right: 0;
            transform: rotate(5deg);
        }

        .hero-image-box::after {
            content: "";
            position: absolute;
            width: 65px;
            height: 65px;
            border: 10px solid #8baed2;
            border-radius: 50%;
            bottom: -5px;
            left: -10px;
        }

        .image-frame {
            position: relative;
            z-index: 1;
            background: white;
            padding: 10px;
            border-radius: 22px;
            box-shadow: 0 15px 35px rgba(20,45,78,.12);
            transition: transform .4s ease;
        }

        .image-frame:hover {
            transform: translateY(-5px);
        }

        .hero-image {
            width: 100%;
            height: 320px;
            object-fit: cover;
            border-radius: 15px;
        }

        .image-placeholder {
            height: 320px;
            display: none;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #1e5b99;
            background: #eaf1f9;
            border-radius: 15px;
            font-weight: 700;
            padding: 20px;
        }

        /* ================= FLOATING CARD ================= */

        .floating-card {
            position: absolute;
            z-index: 3;
            background: white;
            padding: 13px 17px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(20,45,78,.13);
            color: #142d4e;
            font-size: 12px;
            font-weight: 700;
        }

        .card-top {
            top: 45px;
            left: -35px;
            animation: floating 3s ease-in-out infinite;
        }

        .card-bottom {
            bottom: 35px;
            right: -25px;
            animation: floating 3.5s ease-in-out infinite;
            animation-delay: .5s;
        }

        .card-icon {
            display: inline-flex;
            width: 32px;
            height: 32px;
            align-items: center;
            justify-content: center;
            background: #e4eef9;
            border-radius: 9px;
            margin-right: 7px;
        }

        /* ================= DECORATION ================= */

        .decoration-dots {
            position: absolute;
            width: 90px;
            height: 90px;
            right: 7%;
            top: 10%;
            opacity: .45;
            background-image: radial-gradient(#1e5b99 2px, transparent 2px);
            background-size: 15px 15px;
            animation: fadeIn 1.5s ease both;
        }

        /* ================= ANIMATIONS ================= */

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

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

        @keyframes slideRight {
            from {
                opacity: 0;
                transform: translateX(-25px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes imageZoom {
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
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes circleMove {
            0%, 100% {
                transform: translate(0, 0);
            }
            50% {
                transform: translate(15px, 12px);
            }
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 768px) {
            body {
                overflow: auto;
            }

            .main-content {
                padding: 45px 0;
            }

            .hero-title {
                font-size: 34px;
                letter-spacing: -1px;
            }

            .hero-image {
                height: 230px;
            }

            .image-placeholder {
                height: 230px;
            }

            .card-top {
                left: -5px;
            }

            .card-bottom {
                right: -5px;
            }

            .decoration-dots {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .navbar {
                padding: 13px 0;
            }

            .navbar-brand {
                font-size: 16px;
                gap: 8px;
            }

            .brand-icon {
                width: 36px;
                height: 36px;
                font-size: 17px;
            }

            .brand-name small {
                font-size: 7px;
            }

            .navbar-links {
                gap: 7px;
            }

            .btn-login,
            .btn-register {
                padding: 9px 12px;
                font-size: 11px;
            }
        }

        /* Aksesibilitas: kurangi animasi jika diminta perangkat */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="container">

            <a class="navbar-brand" href="/">
                <span class="brand-icon">🎓</span>

                <span class="brand-name">
                    <span>RUANG<span style="color:#8db9e8;">PKL</span></span>
                    <small>SISTEM INFORMASI PKL</small>
                </span>
            </a>

            <div class="navbar-links">
                <a href="{{ url('/login') }}" class="btn btn-login">
                    Masuk
                </a>

                <a href="{{ url('/register') }}" class="btn btn-register">
                    Daftar Sekarang
                </a>
            </div>

        </div>
    </nav>

    <!-- HALAMAN UTAMA -->
    <main class="main-content">

        <div class="decoration-dots"></div>

        <div class="container content-area">
            <div class="row align-items-center g-5">

                <!-- BAGIAN TEKS -->
                <div class="col-md-6">

                    <span class="tag">
                        SISTEM INFORMASI PKL
                    </span>

                    <div class="small-line"></div>

                    <h1 class="hero-title mb-3">
                        Kelola Laporan PKL dengan
                        <span>Lebih Mudah.</span>
                    </h1>

                    <p class="hero-text mb-4">
                        RuangPKL membantu siswa mengelola dan menyusun
                        laporan Praktik Kerja Lapangan secara mudah,
                        rapi, dan terstruktur.
                    </p>

                    <a href="{{ url('/login') }}" class="btn-start">
                        Mulai Sekarang →
                    </a>

                    <p class="benefits mt-4">
                        <span>●</span> Praktis
                        &nbsp;&nbsp;
                        <span>●</span> Terstruktur
                        &nbsp;&nbsp;
                        <span>●</span> Terintegrasi
                    </p>

                </div>

                <!-- BAGIAN GAMBAR -->
                <div class="col-md-6">

                    <div class="hero-image-box">

                        <div class="floating-card card-top">
                            <span class="card-icon">📄</span>
                            Laporan PKL
                        </div>

                        <div class="image-frame">

                            <img
                                src="{{ asset('images/ruangpkl-hero.png') }}"
                                alt="Ilustrasi kegiatan PKL"
                                class="hero-image"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                            <div class="image-placeholder">
                                Tambahkan gambar siswa SMK di sini
                            </div>

                        </div>

                        <div class="floating-card card-bottom">
                            <span class="card-icon">✓</span>
                            Lebih Terorganisir
                        </div>

                    </div>

                </div>

            </div>
        </div>

    </main>

</body>
</html>
