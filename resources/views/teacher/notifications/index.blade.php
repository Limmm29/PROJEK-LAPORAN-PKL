<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - RuangPKL</title>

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
            background: #142d4e;
            padding: 30px 20px;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            color: white;
            margin-bottom: 45px;
        }

        .brand span {
            color: #69aaf0;
        }

        .menu-title {
            color: #9aafc8;
            font-size: 11px;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .menu a {
            display: block;
            color: #d4dfed;
            text-decoration: none;
            font-size: 13px;
            padding: 13px 14px;
            border-radius: 9px;
            margin-bottom: 5px;
        }

        .menu a:hover,
        .menu a.active {
            background: #285889;
            color: white;
        }

        .logout {
            margin-top: 35px;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 9px;
            background: #285889;
            color: white;
            cursor: pointer;
            font-family: inherit;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        h1 {
            font-size: 25px;
            color: #142d4e;
        }

        .description {
            font-size: 13px;
            color: #8290a3;
            margin-top: 7px;
        }

        .summary {
            background: linear-gradient(110deg, #142d4e, #285889);
            padding: 25px 28px;
            border-radius: 16px;
            color: white;
            margin-bottom: 25px;
        }

        .summary p {
            font-size: 13px;
            opacity: .85;
            margin-bottom: 10px;
        }

        .summary h2 {
            font-size: 27px;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(20, 45, 78, .04);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .card-header h3 {
            font-size: 17px;
            color: #142d4e;
        }

        .mark-all {
            background: #285889;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 14px;
            font-family: inherit;
            font-size: 12px;
            cursor: pointer;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
        }

        th {
            background: #f8fafd;
            color: #718096;
            font-size: 11px;
            text-align: left;
            padding: 15px 12px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf1f5;
            font-size: 12px;
            vertical-align: middle;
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
            font-size: 11px;
            font-weight: 700;
        }

        .unread {
            background: #e8f2ff;
            color: #285889;
        }

        .read {
            background: #edf2f7;
            color: #718096;
        }

        .read-button {
            background: none;
            border: none;
            color: #285889;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #8290a3;
            font-size: 13px;
        }

        .success {
            background: #e8f7ee;
            color: #247344;
            padding: 12px 15px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 20px;
            }

            .brand {
                margin-bottom: 20px;
            }

            .menu {
                display: flex;
                overflow-x: auto;
                gap: 5px;
            }

            .menu a {
                white-space: nowrap;
            }

            .main {
                margin-left: 0;
                padding: 20px 15px;
            }

            .topbar {
                display: block;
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

    <div class="menu-title">MENU UTAMA</div>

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
            <p class="description">Informasi dan pemberitahuan terkait aktivitas PKL siswa.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <section class="summary">
        <p>Total notifikasi belum dibaca</p>
        <h2>{{ $notifications->getCollection()->whereNull('read_at')->count() + ($notifications->total() - $notifications->count()) * 0 }} Notifikasi</h2>
    </section>

    <section class="content-card">
        <div class="card-header">
            <h3>Daftar Notifikasi</h3>

            <form action="{{ route('teacher.notifications.read-all') }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="mark-all">Tandai Semua Dibaca</button>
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
                            <td>{{ $loop->iteration + ($notifications->currentPage() - 1) * $notifications->perPage() }}</td>

                            <td>
                                <div class="notification-title">
                                    {{ $notification->title }}
                                </div>
                                <div class="notification-message">
                                    {{ $notification->message }}
                                </div>
                            </td>

                            <td>
                                {{ $notification->created_at?->format('d M Y, H:i') ?? '-' }}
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
                                        <button type="submit" class="read-button">Tandai Dibaca</button>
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