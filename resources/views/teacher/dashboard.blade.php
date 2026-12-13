<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru | RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #142d4e;
            --blue: #1e5b99;
            --background: #f4f7fb;
            --text: #263445;
            --muted: #718096;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            font-family: Arial, sans-serif;
            color: var(--text);
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--navy);
            padding: 25px 18px;
            color: white;
            overflow-y: auto;
            z-index: 1001;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 8px;
            margin-bottom: 38px;
            text-decoration: none;
            color: white;
            font-size: 20px;
            font-weight: 800;
        }

        .brand img {
            width: 43px;
            height: 43px;
            object-fit: contain;
        }

        .brand-subtitle {
            display: block;
            font-size: 8px;
            letter-spacing: 1px;
            color: #a8bad0;
            font-weight: 600;
        }

        .menu-title {
            font-size: 11px;
            color: #a8bad0;
            margin: 20px 12px 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            color: #dce8f5;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 9px;
            margin-bottom: 6px;
            font-size: 13px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #285889;
            color: white;
        }

        .logout {
            margin-top: 30px;
            border: 1px solid #52749a;
            width: 100%;
            padding: 11px;
            border-radius: 9px;
            background: #285889;
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .logout:hover {
            background: #1e5b99;
        }

        /* Main content */
        .main {
            margin-left: 250px;
            min-height: 100vh;
            padding: 30px;
        }

        /* Header */
        .topbar {
            background: rgba(255,255,255,.96);
            padding: 18px 24px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(20,45,78,.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .topbar h1 {
            color: var(--navy);
            font-size: 23px;
            font-weight: bold;
            margin: 0;
        }

        .topbar p {
            color: var(--muted);
            font-size: 13px;
            margin: 6px 0 0;
        }

        .profile {
            background: #f4f7fb;
            border: 1px solid #e5ebf2;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: bold;
            color: var(--navy);
            white-space: nowrap;
        }

        /* Welcome */
        .welcome {
            background: linear-gradient(120deg, var(--navy), var(--blue));
            border-radius: 14px;
            padding: 28px;
            color: white;
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #d9e8f8;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 0;
        }

        /* Statistics */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 15px rgba(20,45,78,.06);
            min-height: 110px;
        }

        .stat-card p {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 12px;
        }

        .stat-card h3 {
            color: var(--navy);
            font-size: 28px;
            font-weight: bold;
            margin: 0;
        }

        /* Table section */
        .section {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(20,45,78,.06);
        }

        .section h3 {
            color: var(--navy);
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .table-responsive {
            border-radius: 8px;
        }

        .table {
            margin-bottom: 0;
            min-width: 650px;
        }

        .table thead th {
            background: #f4f7fb;
            color: #718096;
            font-size: 12px;
            font-weight: bold;
            padding: 14px 12px;
            border-bottom: 1px solid #e5ebf2;
            white-space: nowrap;
        }

        .table tbody td {
            color: #526174;
            font-size: 12px;
            padding: 15px 12px;
            border-bottom: 1px solid #edf1f6;
            vertical-align: middle;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Status */
        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
        }

        .submitted,
        .under_review {
            background: #fff3d9;
            color: #a36b00;
        }

        .revision_requested {
            background: #ffe7e7;
            color: #c34242;
        }

        .approved {
            background: #e1f7eb;
            color: #23834c;
        }

        .empty {
            text-align: center;
            padding: 35px !important;
            color: #9aa5b3 !important;
        }

        .btn-detail {
            display: inline-block;
            padding: 8px 12px;
            background: var(--blue);
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-detail:hover {
            background: var(--navy);
            color: white;
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            margin-top: 25px;
        }

        /* Responsive */
        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 15px;
            }

            .brand {
                margin-bottom: 15px;
            }

            .menu-title {
                display: none;
            }

            .menu {
                display: flex;
                overflow-x: auto;
                gap: 5px;
                padding-bottom: 5px;
            }

            .menu a {
                white-space: nowrap;
                margin: 0;
                font-size: 11px;
                padding: 10px;
            }

            .logout {
                margin-top: 12px;
            }

            .main {
                margin-left: 0;
                padding: 18px 14px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                padding: 17px;
            }

            .topbar h1 {
                font-size: 20px;
            }

            .welcome {
                padding: 22px;
            }

            .welcome h2 {
                font-size: 19px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .stat-card {
                padding: 16px;
                min-height: 95px;
            }

            .stat-card p {
                font-size: 11px;
            }

            .stat-card h3 {
                font-size: 24px;
            }

            .section {
                padding: 17px;
            }
        }

        @media (max-width: 380px) {
            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <a href="{{ route('teacher.dashboard') }}" class="brand">
        <img src="{{ asset('images/logo.png') }}" alt="Logo RuangPKL">
        <span>
            RUANG<span style="color:#69aaf0;">PKL</span>
            <small class="brand-subtitle">PLATFORM LAPORAN DIGITAL</small>
        </span>
    </a>

    <div class="menu-title">Menu Utama</div>

    <nav class="menu">
        <a href="{{ route('teacher.dashboard') }}" class="active">Dashboard</a>
        <a href="{{ route('teacher.students.index') }}">Data Siswa</a>
        <a href="{{ route('teacher.reports.index') }}">Laporan PKL</a>
        <a href="{{ route('teacher.comments.index') }}">Komentar</a>
        <a href="{{ route('teacher.revisions.index') }}">Revisi</a>
        <a href="{{ route('teacher.approvals.index') }}">Persetujuan</a>
        <a href="{{ route('teacher.notifications.index') }}">Notifikasi</a>
    </nav>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout">Logout</button>
    </form>

</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h1>Dashboard Guru</h1>
            <p>Ringkasan aktivitas pembimbingan laporan PKL.</p>
        </div>

        <div class="profile">
            {{ $teacher->full_name }}
        </div>
    </header>

    <section class="welcome">
        <h2>Selamat Datang, {{ $teacher->full_name }}!</h2>
        <p>
            Pantau perkembangan laporan PKL siswa, periksa pengajuan,
            dan berikan bimbingan melalui RuangPKL.
        </p>
    </section>

    <section class="stats">

        <div class="stat-card">
            <p>Siswa Bimbingan</p>
            <h3>{{ $totalStudents }}</h3>
        </div>

        <div class="stat-card">
            <p>Total Pengajuan</p>
            <h3>{{ $totalSubmissions }}</h3>
        </div>

        <div class="stat-card">
            <p>Menunggu Pemeriksaan</p>
            <h3>{{ $pendingReports }}</h3>
        </div>

        <div class="stat-card">
            <p>Laporan Disetujui</p>
            <h3>{{ $approvedReports }}</h3>
        </div>

        <div class="stat-card">
            <p>Perlu Revisi</p>
            <h3>{{ $revisionReports }}</h3>
        </div>

    </section>

    <section class="section">

        <h3>Pengajuan Laporan Terbaru</h3>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pengajuan</th>
                        <th>Siswa</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentSubmissions as $submission)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $submission->submission_number ?? '-' }}
                            </td>

                            <td>
                                {{ optional(optional($submission->submitter)->studentProfile)->full_name ?? '-' }}
                            </td>

                            <td>
                                {{ $submission->submitted_at
                                    ? \Carbon\Carbon::parse($submission->submitted_at)->format('d/m/Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="status {{ $submission->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $submission->status)) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('teacher.reports.show', $submission->id) }}"
                                   class="btn-detail">
                                    Lihat Laporan
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada pengajuan laporan PKL.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

    <footer class="footer">
        RuangPKL — SMK NEGERI 1 SUNGAI PINANG
    </footer>

</main>

</body>
</html>
