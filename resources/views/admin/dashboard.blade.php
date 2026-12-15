<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | RuangPKL</title>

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

        .menu .collapse {
            padding-left: 12px;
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

        /* Activity section */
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
            min-width: 600px;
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

        .empty {
            text-align: center;
            padding: 35px !important;
            color: #9aa5b3 !important;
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

            .menu > a {
                white-space: nowrap;
                margin: 0;
                font-size: 11px;
                padding: 10px;
            }

            .menu .collapse {
                padding-left: 0;
            }

            .menu .collapse a {
                white-space: nowrap;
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

    @include('admin.partials.sidebar')

    <main class="main">

        <header class="topbar">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Ringkasan aktivitas pengelolaan sistem RuangPKL.</p>
            </div>

            <div class="profile">
                {{ auth()->user()?->name ?? 'Admin' }}
            </div>
        </header>

        <section class="welcome">
            <h2>Selamat Datang, {{ auth()->user()?->name ?? 'Admin' }}!</h2>
            <p>
                Kelola data siswa, guru, template laporan, dan aktivitas
                Praktik Kerja Lapangan melalui RuangPKL.
            </p>
        </section>

        <section class="stats">

            <div class="stat-card">
                <p>Total Siswa</p>
                <h3>{{ $totalStudents }}</h3>
            </div>

            <div class="stat-card">
                <p>Total Guru</p>
                <h3>{{ $totalTeachers }}</h3>
            </div>

            <div class="stat-card">
                <p>Total Laporan</p>
                <h3>{{ $totalReports }}</h3>
            </div>

            <div class="stat-card">
                <p>Guru Belum Aktif</p>
                <h3>{{ $pendingTeachers }}</h3>
            </div>

        </section>

        <section class="section">

            <h3>Aktivitas Terbaru</h3>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Pengguna</th>
                            <th>Aktivitas</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($recentActivities as $activity)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $activity->user_name }}</td>

                                <td>{{ $activity->description }}</td>

                                <td>
                                    {{ $activity->created_at
                                        ? \Carbon\Carbon::parse($activity->created_at)->format('d/m/Y H:i')
                                        : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty">
                                    Belum ada aktivitas terbaru.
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>