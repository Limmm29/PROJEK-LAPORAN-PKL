<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa | RuangPKL</title>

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

        /* Konten utama */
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

        /* Tombol tambah */
        .btn-add {
            background: var(--navy);
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .btn-add:hover {
            background: var(--blue);
            color: white;
        }

        /* Kartu konten */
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

        /* Pencarian */
        .form-control {
            border: 1px solid #dce5ef;
            border-radius: 8px;
            font-size: 13px;
            padding: 11px 13px;
        }

        .btn-search {
            background: var(--navy);
            color: white;
            border: none;
        }

        .btn-search:hover {
            background: var(--blue);
            color: white;
        }

        /* Tabel */
        .table-responsive {
            border-radius: 8px;
        }

        .table {
            margin-bottom: 0;
            min-width: 750px;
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

        .action-buttons {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .action-buttons .btn {
            font-size: 11px;
            border-radius: 6px;
        }

        .empty {
            text-align: center;
            padding: 35px !important;
            color: #9aa5b3 !important;
        }

        /* Pagination */
        .pagination {
            margin-top: 20px;
            margin-bottom: 0;
        }

        .page-link {
            color: var(--navy);
            font-size: 12px;
        }

        .page-item.active .page-link {
            background: var(--navy);
            border-color: var(--navy);
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            margin-top: 25px;
        }

        /* Responsive */
        @media (max-width: 700px) {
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

            .section {
                padding: 17px;
            }

            .btn-add {
                display: inline-block;
            }
        }
    </style>
</head>

<body>

    @include('admin.partials.sidebar')

    <main class="main">

        <header class="topbar">
            <div>
                <h1>Data Siswa</h1>
                <p>Kelola seluruh data siswa yang terdaftar dalam sistem RuangPKL.</p>
            </div>

            <div class="profile">
                {{ auth()->user()?->name ?? 'Admin' }}
            </div>
        </header>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h5 class="fw-bold mb-1" style="color:#142d4e;">
                    Daftar Siswa
                </h5>
                <p class="text-muted mb-0" style="font-size:13px;">
                    Informasi siswa SMK Negeri 1 Sungai Pinang.
                </p>
            </div>

            <a href="{{ route('admin.students.create') }}" class="btn-add">
                + Tambah Siswa
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <section class="section">

            <h3>Data Siswa</h3>

            <form action="{{ route('admin.students.index') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama atau NISN..."
                        value="{{ request('search') }}"
                    >

                    <button class="btn btn-search px-4" type="submit">
                        Cari
                    </button>

                    <a href="{{ route('admin.students.index') }}" class="btn btn-secondary px-3">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Siswa</th>
                            <th>NISN</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Sekolah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($students as $student)
                            <tr>
                                <td>{{ $students->firstItem() + $loop->index }}</td>
                                <td>{{ $student->full_name }}</td>
                                <td>{{ $student->nisn }}</td>
                                <td>{{ $student->class_name }}</td>
                                <td>{{ $student->major }}</td>
                                <td>{{ $student->school_name ?? '-' }}</td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="{{ route('admin.students.show', $student->id) }}"
                                           class="btn btn-sm btn-primary">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.students.edit', $student->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.students.destroy', $student->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menonaktifkan akun siswa ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty">
                                    Data siswa belum tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{ $students->links('pagination::bootstrap-5') }}

        </section>

        <footer class="footer">
            RuangPKL — SMK NEGERI 1 SUNGAI PINANG
        </footer>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
