<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa | RuangPKL</title>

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
            margin-bottom: 30px;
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

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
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

        .student-name {
            color: #142d4e;
            font-weight: 700;
        }

        .number {
            color: #8a98a9;
            font-weight: 600;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #9aa5b3;
            line-height: 1.8;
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

            .summary {
                padding: 22px;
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
        <a href="{{ route('teacher.students.index') }}" class="active">Data Siswa</a>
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
            <h1>Data Siswa Bimbingan</h1>
            <p>Informasi siswa yang sedang menjadi bimbingan Anda.</p>
        </div>

        <div class="profile">
            {{ $teacher->full_name }}
        </div>
    </div>

    <section class="summary">
        <p>Total siswa yang sedang Anda bimbing</p>
        <h2>{{ $students->count() }} Siswa</h2>
    </section>

    <section class="content-card">

        <div class="card-header">
            <h2>Daftar Siswa</h2>
            <span>Data siswa bimbingan aktif</span>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>NIS</th>
                        <th>NISN</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Sekolah</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td class="number">{{ $loop->iteration }}</td>

                            <td class="student-name">
                                {{ $student->full_name ?? optional($student->user)->name ?? '-' }}
                            </td>

                            <td>{{ $student->nis ?? '-' }}</td>

                            <td>{{ $student->nisn ?? '-' }}</td>

                            <td>{{ $student->class_name ?? '-' }}</td>

                            <td>{{ $student->major ?? '-' }}</td>

                            <td>
                                {{ optional($student->school)->school_name ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada siswa yang ditugaskan kepada Anda.
                                <br>
                                Data siswa akan muncul setelah admin memberikan penugasan.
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
