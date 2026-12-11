<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan PKL | RuangPKL</title>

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

        .brand span { color: #69aaf0; }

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
        }

        .menu a:hover, .menu a.active {
            background: #285889;
            color: white;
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

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        h1 {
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
        }

        .summary {
            background: linear-gradient(120deg, #142d4e, #285889);
            padding: 25px 28px;
            border-radius: 16px;
            color: white;
            margin-bottom: 25px;
        }

        .summary p {
            font-size: 13px;
            color: #d9e8f8;
            margin-bottom: 10px;
        }

        .summary h2 { font-size: 30px; }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 18px #142d4e08;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 12px;
        }

        .card-header h2 {
            color: #142d4e;
            font-size: 17px;
        }

        .card-header span {
            color: #8794a5;
            font-size: 12px;
        }

        .table-wrapper { 
            overflow-x: auto; 
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            text-align: left;
            padding: 15px 12px;
            border-bottom: 1px solid #edf1f6;
            font-size: 12px;
        }

        th {
            color: #8290a2;
            background: #f8fafd;
        }

        td { color: #526174; }

        .student-name {
            color: #142d4e;
            font-weight: 700;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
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

        .draft {
            background: #edf0f5;
            color: #68778a;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #9aa5b3;
            line-height: 1.8;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav p {
            font-size: 12px;
            color: #8290a2;
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 18px;
            }

            .brand { margin-bottom: 15px; }
            .menu-title { display: none; }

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

            .content-card { padding: 17px; }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">Ruang<span>PKL</span></div>

    <div class="menu-title">Menu Utama</div>

    <nav class="menu">
        <a href="{{ route('teacher.dashboard') }}">Dashboard</a>
        <a href="{{ route('teacher.students.index') }}">Data Siswa</a>
        <a href="{{ route('teacher.reports.index') }}" class="active">Laporan PKL</a>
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
            <h1>Laporan PKL</h1>
            <p>Daftar pengajuan laporan dari siswa bimbingan Anda.</p>
        </div>

        <div class="profile">{{ $teacher->full_name }}</div>
    </div>

    <section class="summary">
        <p>Total pengajuan laporan yang diterima</p>
        <h2>{{ $submissions->total() }} Pengajuan</h2>
    </section>

    <section class="content-card">

        <div class="card-header">
            <h2>Daftar Pengajuan</h2>
            <span>10 data per halaman</span>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Siswa</th>
                        <th>Nomor Pengajuan</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($submissions as $submission)
                        <tr>
                            <td>{{ $submissions->firstItem() + $loop->index }}</td>

                            <td class="student-name">
                                {{ $submission->submitter->name ?? '-' }}
                            </td>

                            <td>
                                {{ $submission->submission_number ?? '-' }}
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
                                Belum ada pengajuan laporan PKL dari siswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $submissions->links() }}
        </div>

    </section>

</main>

</body>
</html>
