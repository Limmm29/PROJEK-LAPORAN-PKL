<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi | RuangPKL</title>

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
        }

        .menu a:hover,
        .menu a.active {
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

        .summary h2 {
            font-size: 30px;
        }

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
        }

        .mark-all:hover {
            background: #142d4e;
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

        td {
            color: #526174;
        }

        .notification-title {
            color: #142d4e;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .notification-message {
            color: #718096;
            line-height: 1.6;
            max-width: 350px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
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

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #9aa5b3;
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

            .content-card {
                padding: 17px;
            }

            .card-header {
                align-items: flex-start;
                flex-direction: column;
            }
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
        <a href="{{ route('teacher.reports.index') }}">Laporan PKL</a>
        <a href="{{ route('teacher.comments.index') }}">Komentar</a>
        <a href="{{ route('teacher.revisions.index') }}">Revisi</a>
        <a href="{{ route('teacher.approvals.index') }}">Persetujuan</a>
        <a href="{{ route('teacher.notifications.index') }}" class="active">Notifikasi</a>
    </nav>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout">Keluar</button>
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

        <div class="table-wrapper">
            <table>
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

        <div class="pagination">
            {{ $notifications->links() }}
        </div>

    </section>

</main>

</body>
</html>
