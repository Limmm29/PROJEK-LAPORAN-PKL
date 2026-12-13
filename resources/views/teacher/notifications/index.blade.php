<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi | RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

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

        .main {
            margin-left: 250px;
            min-height: 100vh;
            padding: 30px;
        }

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

        .mark-all {
            border: none;
            padding: 9px 14px;
            border-radius: 8px;
            background: #285889;
            color: white;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .mark-all:hover {
            background: var(--navy);
        }

        .table-responsive {
            border-radius: 8px;
        }

        .table {
            width: 100%;
            min-width: 650px;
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

        .notification-title {
            color: var(--navy);
            font-weight: bold;
            margin-bottom: 5px;
        }

        .notification-message {
            color: var(--muted);
            line-height: 1.6;
            max-width: 350px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
        }

        .unread {
            background: #fff3d9;
            color: #a36b00;
        }

        .read {
            background: #e1f7eb;
            color: #23834c;
        }

        .read-button {
            border: none;
            background: none;
            color: #285889;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .read-button:hover {
            color: var(--navy);
            text-decoration: underline;
        }

        .empty {
            text-align: center;
            padding: 40px 15px !important;
            color: #9aa5b3 !important;
            line-height: 1.8;
        }

        .success {
            background: #e1f7eb;
            color: #23834c;
            padding: 12px 15px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
        }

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

        @media(max-width: 700px) {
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
        <a href="{{ route('teacher.comments.index') }}">Komentar</a>
        <a href="{{ route('teacher.revisions.index') }}">Revisi</a>
        <a href="{{ route('teacher.approvals.index') }}">Persetujuan</a>
        <a href="{{ route('teacher.notifications.index') }}" class="active">Notifikasi</a>
    </nav>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout">Logout</button>
    </form>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Notifikasi</h1>
            <p>Informasi dan pemberitahuan terkait aktivitas PKL siswa.</p>
        </div>

        <div class="profile">
            {{ $teacher->full_name }}
        </div>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <section class="summary">
        <p>Total notifikasi belum dibaca</p>
        <h2>{{ $unreadCount }} Notifikasi</h2>
    </section>

    <section class="content-card">

        <div class="card-header">
            <h2>Daftar Notifikasi</h2>

            <form action="{{ route('teacher.notifications.read-all') }}" method="POST">
                @csrf
                @method('PATCH')

                <button type="submit" class="mark-all">
                    Tandai Semua Dibaca
                </button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Notifikasi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($notifications as $notification)
                        <tr>
                            <td>
                                {{ $notifications->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="notification-title">
                                    {{ $notification->title }}
                                </div>

                                <div class="notification-message">
                                    {{ $notification->message }}
                                </div>
                            </td>

                            <td>
                                {{ $notification->created_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td>
                                @if($notification->read_at)
                                    <span class="status read">Dibaca</span>
                                @else
                                    <span class="status unread">Belum Dibaca</span>
                                @endif
                            </td>

                            <td>
                                @if(!$notification->read_at)
                                    <form action="{{ route('teacher.notifications.read', $notification->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="read-button">
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada notifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $notifications->links() }}
        </div>

    </section>

    <div class="footer">
        © {{ date('Y') }} RuangPKL - Platform Laporan PKL Digital
    </div>

</main>

</body>
</html>
