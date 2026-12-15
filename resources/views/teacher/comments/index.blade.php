<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komentar | RuangPKL</title>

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

        /* SIDEBAR */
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
            background: var(--blue);
        }

        /* MAIN */
        .main {
            margin-left: 250px;
            min-height: 100vh;
            padding: 30px;
        }

        /* HEADER */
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

        /* SUMMARY */
        .summary {
            background: linear-gradient(120deg, var(--navy), var(--blue));
            padding: 25px 28px;
            border-radius: 14px;
            color: white;
            margin-bottom: 25px;
        }

        .summary p {
            font-size: 13px;
            color: #d9e8f8;
            margin-bottom: 10px;
        }

        .summary h2 {
            font-size: 30px;
            font-weight: bold;
            margin: 0;
        }

        /* CONTENT */
        .content-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(20,45,78,.06);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 12px;
        }

        .card-header h2 {
            color: var(--navy);
            font-size: 17px;
            font-weight: bold;
            margin: 0;
        }

        .card-header span {
            color: var(--muted);
            font-size: 12px;
        }

        /* TABLE */
        .table-responsive {
            border-radius: 8px;
        }

        .table {
            width: 100%;
            min-width: 900px;
            margin-bottom: 0;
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

        .student-name {
            color: var(--navy) !important;
            font-weight: bold;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
            background: #fff3d9;
            color: #a36b00;
        }

        .success {
            background: #e1f7eb;
            color: #23834c;
        }

        .reopened {
            background: #fde8e8;
            color: #b42318;
        }

        /* ACTION */
        .action-button {
            border: none;
            background: var(--blue);
            color: white;
            padding: 8px 12px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
            cursor: pointer;
            transition: .2s;
        }

        .action-button:hover {
            background: var(--navy);
        }

        .action-empty {
            color: #9aa5b3;
        }

        .empty {
            text-align: center;
            padding: 40px 15px !important;
            color: #9aa5b3 !important;
            line-height: 1.8;
        }

        /* PAGINATION */
        .pagination-wrapper {
            margin-top: 20px;
            overflow-x: auto;
        }

        .pagination-wrapper nav p {
            font-size: 12px;
            color: var(--muted);
        }

        .pagination-wrapper nav {
            display: flex;
            justify-content: flex-end;
        }

        .pagination-wrapper nav > div {
            max-width: 100%;
        }

        .pagination-wrapper svg {
            width: 18px;
            height: 18px;
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            margin-top: 25px;
        }

        /* RESPONSIVE */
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

            .summary {
                padding: 22px;
            }

            .summary h2 {
                font-size: 26px;
            }

            .content-card {
                padding: 17px;
            }

            .card-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .pagination-wrapper nav {
                justify-content: flex-start;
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
        <a href="{{ route('teacher.dashboard') }}">Dashboard</a>
        <a href="{{ route('teacher.students.index') }}">Data Siswa</a>
        <a href="{{ route('teacher.reports.index') }}">Laporan PKL</a>
        <a href="{{ route('teacher.comments.index') }}" class="active">Komentar</a>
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
            <h1>Komentar Laporan</h1>
            <p>Daftar komentar dan catatan pemeriksaan laporan siswa bimbingan.</p>
        </div>

        <div class="profile">
            {{ $teacher->full_name }}
        </div>
    </header>

    @if(session('success'))
        <div style="background:#e1f7eb;color:#23834c;padding:14px;border-radius:10px;margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#fde8e8;color:#b42318;padding:14px;border-radius:10px;margin-bottom:20px;">
            {{ session('error') }}
        </div>
    @endif

    <section class="summary">
        <p>Total komentar pemeriksaan laporan</p>
        <h2>{{ $comments->total() }} Komentar</h2>
    </section>

    <section class="content-card">

        <div class="card-header">
            <h2>Daftar Komentar</h2>
            <span>10 data per halaman</span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Siswa</th>
                        <th>Judul Laporan</th>
                        <th>Jenis Komentar</th>
                        <th>Isi Komentar</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($comments as $index => $comment)
                        <tr>
                            <td>
                                {{ $comments->firstItem() + $index }}
                            </td>

                            <td class="student-name">
                                {{ $comment->review->submission->report->student->full_name ?? '-' }}
                            </td>

                            <td>
                                {{ $comment->review->submission->report->report_title ?? '-' }}
                            </td>

                            <td>
                                @if($comment->parent_comment_id !== null)
                                    Reply
                                @else
                                    @switch($comment->comment_type)
                                        @case('general')
                                            Umum
                                            @break

                                        @case('correction')
                                            Koreksi
                                            @break

                                        @case('suggestion')
                                            Saran
                                            @break

                                        @default
                                            {{ ucfirst($comment->comment_type) }}
                                    @endswitch
                                @endif
                            </td>

                            <td>
                                {{ $comment->comment_content }}
                            </td>

                            <td>
                                @php
                                    $statusLabels = [
                                        'open' => 'Menunggu Perbaikan',
                                        'student_fixed' => 'Sudah Diperbaiki',
                                        'resolved' => 'Selesai',
                                        'reopened' => 'Perlu Diperbaiki Lagi',
                                    ];
                                @endphp

                                <span class="status
                                    {{ in_array($comment->resolution_status, ['resolved', 'student_fixed']) ? 'success' : '' }}
                                    {{ $comment->resolution_status === 'reopened' ? 'reopened' : '' }}">
                                    {{ $statusLabels[$comment->resolution_status] ?? ucfirst($comment->resolution_status) }}
                                </span>
                            </td>

                            <td>
                                {{ $comment->created_at?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td>
                                @if($comment->resolution_status === 'student_fixed')
                                    <form
                                        action="{{ route('teacher.comments.resolve', $comment->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Konfirmasi bahwa perbaikan komentar ini sudah selesai?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="action-button">
                                            Konfirmasi Selesai
                                        </button>
                                    </form>
                                @else
                                    <span class="action-empty">-</span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                <strong>Belum Ada Komentar</strong>
                                <br>
                                Komentar pemeriksaan laporan siswa akan muncul di halaman ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $comments->links() }}
        </div>

    </section>

    <footer class="footer">
        RuangPKL — SMK NEGERI 1 SUNGAI PINANG
    </footer>

</main>

</body>
</html>
