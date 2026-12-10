<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru | RuangPKL</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f4f7fb;
            color: #26364a;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #142d4e;
            padding: 30px 20px;
            color: white;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 45px;
        }

        .brand span {
            color: #69aaf0;
        }

        .menu-title {
            font-size: 11px;
            color: #a8bad0;
            margin: 25px 12px 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            color: #dce8f5;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 9px;
            margin-bottom: 7px;
            font-size: 13px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #285889;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 25px;
            color: #142d4e;
        }

        .topbar p {
            color: #7b899b;
            font-size: 13px;
            margin-top: 7px;
        }

        .profile {
            background: white;
            padding: 12px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 3px 15px #142d4e0b;
        }

        .welcome {
            background: linear-gradient(120deg, #142d4e, #285889);
            border-radius: 18px;
            padding: 30px;
            color: white;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
        }

        .welcome h2 {
            font-size: 23px;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #d9e8f8;
            font-size: 13px;
            line-height: 1.7;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 15px;
            box-shadow: 0 4px 18px #142d4e08;
        }

        .stat-card p {
            color: #8491a2;
            font-size: 12px;
            margin-bottom: 13px;
        }

        .stat-card h3 {
            font-size: 29px;
            color: #142d4e;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 18px #142d4e08;
        }

        .section h3 {
            color: #142d4e;
            font-size: 17px;
            margin-bottom: 20px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th, td {
            text-align: left;
            padding: 15px 12px;
            border-bottom: 1px solid #edf1f6;
            font-size: 12px;
        }

        th {
            color: #8290a2;
            font-weight: 700;
            background: #f8fafd;
        }

        td {
            color: #526174;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .submitted, .under_review {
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
            padding: 35px;
            color: #9aa5b3;
        }

        .logout {
            margin-top: 35px;
            border: none;
            width: 100%;
            padding: 12px;
            border-radius: 9px;
            background: #285889;
            color: white;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 18px;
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
            }

            .menu a {
                white-space: nowrap;
                font-size: 11px;
                margin: 0;
            }

            .main {
                margin-left: 0;
                padding: 20px 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .stat-card {
                padding: 17px;
            }

            .stat-card h3 {
                font-size: 24px;
            }

            .welcome {
                padding: 23px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">Ruang<span>PKL</span></div>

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
        <button type="submit" class="logout">Keluar</button>
    </form>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Dashboard Guru</h1>
            <p>Ringkasan aktivitas pembimbingan laporan PKL.</p>
        </div>

        <div class="profile">
            {{ $teacher->full_name }}
        </div>
    </div>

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
    </section>

    <section class="section">
        <h3>Pengajuan Laporan Terbaru</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pengajuan</th>
                        <th>Siswa</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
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
                                {{ optional($submission->submitter)->name ?? '-' }}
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada pengajuan laporan PKL.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</main>

</body>
</html>
