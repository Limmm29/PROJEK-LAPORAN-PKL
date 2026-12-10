
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RuangPKL - Dashboard Siswa</title>
    

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f6fb;
            color: #25243a;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #17172f;
            color: white;
            padding: 28px 18px;
            position: fixed;
            height: 100vh;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            margin: 0 10px 42px;
        }

        .brand span {
            color: #a78bfa;
        }

        .menu-title {
            color: #85849f;
            font-size: 11px;
            margin: 24px 12px 12px;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #c4c3d5;
            padding: 13px 14px;
            border-radius: 10px;
            margin-bottom: 7px;
            font-size: 13px;
        }

        .menu a.active,
        .menu a:hover {
            background: #343254;
            color: white;
        }

        .main {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 30px 38px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
        }

        .topbar p {
            color: #88879b;
            font-size: 13px;
            margin-top: 7px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            font-weight: 600;
        }

        .avatar {
            background: #e8e1ff;
            color: #7651d5;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        h1 {
            font-size: 25px;
        }

        .welcome {
            background: linear-gradient(120deg, #6250d9, #8872ed);
            color: white;
            padding: 30px;
            border-radius: 18px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 21px;
            margin-bottom: 10px;
        }

        .welcome p {
            font-size: 13px;
            opacity: .9;
            line-height: 1.7;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }

        .stat-card, .panel {
            background: white;
            padding: 23px;
            border-radius: 15px;
            border: 1px solid #eeedf4;
        }

        .stat-card small {
            color: #89889b;
            font-size: 12px;
        }

        .stat-card h2 {
            font-size: 27px;
            margin-top: 12px;
        }

        .stat-icon {
            font-size: 22px;
            margin-bottom: 15px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
        }

        .panel h3 {
            font-size: 16px;
            margin-bottom: 20px;
        }

        .report {
            padding: 16px 0;
            border-top: 1px solid #f0eff5;
        }

        .report strong {
            font-size: 13px;
        }

        .report p {
            color: #9291a2;
            font-size: 12px;
            margin-top: 7px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            margin-top: 10px;
            background: #fff2d9;
            color: #a66c00;
        }

        .status.done {
            background: #dcfce7;
            color: #168044;
        }

        .progress {
            height: 9px;
            background: #eeeaf8;
            border-radius: 20px;
            margin: 14px 0;
            overflow: hidden;
        }

        .progress div {
            height: 100%;
            width: 65%;
            background: #8068e8;
            border-radius: 20px;
        }

        .teacher {
            background: #f7f5ff;
            border-radius: 12px;
            padding: 16px;
            line-height: 1.8;
            font-size: 12px;
        }

        .teacher strong {
            display: block;
            font-size: 14px;
        }

        .button {
            display: inline-block;
            text-decoration: none;
            background: white;
            color: #6854d7;
            padding: 12px 17px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            margin-top: 17px;
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                width: calc(100% - 190px);
                padding: 25px 20px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                width: 100%;
                padding: 22px 16px;
            }

            .topbar {
                align-items: flex-start;
            }

            .topbar h1 {
                font-size: 19px;
            }

            .profile span {
                display: none;
            }

            .welcome {
                padding: 23px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">
        <div class="brand">Ruang<span>PKL.</span></div>

        <div class="menu-title">MENU UTAMA</div>

        <nav class="menu">
            <a href="/" class="active">▦ &nbsp; Dashboard</a>
            <a href="#laporan">▤ &nbsp; Laporan Saya</a>
            <a href="#progres">◷ &nbsp; Progres Laporan</a>
            <a href="#pembimbing">♙ &nbsp; Guru Pembimbing</a>
        </nav>

        <div class="menu-title">LAINNYA</div>

        <nav class="menu">
            <a href="/" class="active">▦ &nbsp; Dashboard</a>
            <a href="/template">▤ &nbsp; Template Laporan</a>
            <a href="/laporan">▤ &nbsp; Laporan Saya</a>
            <a href="/editor">✍ &nbsp; Editor Laporan</a>
            <a href="/preview">◷ &nbsp; Preview Laporan</a>
            <a href="/pembimbing">♙ &nbsp; Guru Pembimbing</a>
            <a href="/guru">♙ &nbsp; Dashboard Guru</a>
            <a href="/admin">⚙ &nbsp; Dashboard Admin</a>
        </nav>
    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang di ruang penyusunan laporan PKL.</p>
            </div>

            <div class="profile">
                <div class="avatar">H</div>
                <span>Halimah</span>
            </div>
        </header>

        <section class="welcome">
            <h2>Halo, Halimah! 👋</h2>
            <p>
                Selamat datang kembali. Yuk, lanjutkan penyusunan
                laporan PKL-mu dan selesaikan setiap bagiannya.
            </p>
            <a href="#laporan" class="button">Lihat Laporan Saya →</a>
        </section>

        <section class="stats">
            <div class="stat-card">
                <div class="stat-icon">📄</div>
                <small>Total Laporan</small>
                <h2>1</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">✍️</div>
                <small>Sedang Dikerjakan</small>
                <h2>1</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <small>Laporan Disetujui</small>
                <h2>0</h2>
            </div>
        </section>

        <section class="content-grid">

            <div class="panel" id="laporan">
                <h3>Laporan Terbaru</h3>

                <div class="report">
                    <strong>Laporan Praktik Kerja Lapangan</strong>
                    <p>PKL · Tahun Pelajaran 2026/2027</p>
                    <span class="status">Sedang Dikerjakan</span>
                </div>

                <div class="report">
                    <strong>Progres Penyusunan Laporan</strong>
                    <p>65% bagian laporan telah diselesaikan.</p>

                    <div class="progress" id="progres">
                        <div></div>
                    </div>

                    <small>65% selesai</small>
                </div>
            </div>

            <div class="panel" id="pembimbing">
                <h3>Guru Pembimbing</h3>

                <div class="teacher">
                    <strong>👩‍🏫 Ibu Siti Rahmawati</strong>
                    Guru Pembimbing PKL
                    <br>
                    Status: Aktif
                </div>

                <br>

                <h3>Informasi</h3>
                <p style="font-size:12px; color:#88879b; line-height:1.8;">
                    Pastikan laporan PKL disusun sesuai template
                    yang telah ditentukan sekolah.
                </p>
            </div>

        </section>

        <footer style="text-align:center; color:#aaa; font-size:11px; margin-top:35px;">
            © 2026 RuangPKL. Sistem Pengelolaan Laporan PKL.
        </footer>

    </main>
</div>

</body>
</html>
