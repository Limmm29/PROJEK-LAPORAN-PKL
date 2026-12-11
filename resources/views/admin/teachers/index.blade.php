
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #142d4e;
            padding: 25px 15px;
        }

        .sidebar a {
            display: block;
            color: #dce6f2;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #285889;
            color: white;
            padding-left: 20px;
        }

        .main-content {
            padding: 30px;
        }

        .content-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        @media (max-width: 767px) {
            .sidebar { min-height: auto; }
            .main-content { padding: 20px 15px; }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar">

            <h5 class="text-white fw-bold mb-4">🎓 SISTEM PKL</h5>

            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.students.index') }}">Data Siswa</a>
            <a href="{{ route('admin.teachers.index') }}" class="active">Data Guru</a>
            <a href="#">Data Sekolah</a>
            <a href="#">Jurusan</a>
            <a href="#">Penugasan Guru</a>
            <a href="#">Template Laporan</a>

            <!-- Menu Arsip -->
            <a data-bs-toggle="collapse"
               href="#menuArsip"
               role="button"
               aria-expanded="false"
               aria-controls="menuArsip">
                Arsip
                <span class="float-end">⌄</span>
            </a>

            <div class="collapse ps-3" id="menuArsip">
                <a href="{{ route('admin.students.archive') }}">Arsip Siswa</a>
                <a href="{{ route('admin.teachers.archive') }}">
                    Arsip Guru
                </a>
            </div>

            <a href="#">Pengaturan</a>

            <hr class="text-white">

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">
                    Logout
                </button>
            </form>

        </div>

        <!-- Konten -->
        <div class="col-md-9 col-lg-10 main-content">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h4 class="fw-bold mb-0">Data Guru</h4>

                <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary">
                    + Tambah Guru
                </a>
            </div>

            <p class="text-muted mb-4">
                Daftar seluruh guru yang terdaftar dalam sistem.
            </p>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card content-card p-3 p-md-4">

                <!-- Pencarian -->
                <form action="{{ route('admin.teachers.index') }}" method="GET" class="mb-4">
                    <div class="input-group">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama atau NIP guru..."
                            value="{{ request('search') }}"
                        >

                        <button class="btn btn-primary" type="submit">Cari</button>

                        <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </form>

                <!-- Tabel Guru -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Nama Guru</th>
                                <th>NIP</th>
                                <th>Jenis Kelamin</th>
                                <th>No. HP</th>
                                <th>Jabatan</th>
                                <th>Jurusan</th>
                                <th>Sekolah</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($teachers as $teacher)
                                <tr>
                                    <td>{{ $teachers->firstItem() + $loop->index }}</td>
                                    <td>{{ $teacher->full_name }}</td>
                                    <td>{{ $teacher->nip ?? '-' }}</td>
                                    <td>
                                        {{ $teacher->gender === 'male' ? 'Laki-laki' : 'Perempuan' }}
                                    </td>
                                    <td>{{ $teacher->phone ?? '-' }}</td>
                                    <td>{{ $teacher->position ?? '-' }}</td>
                                    <td>{{ $teacher->department ?? '-' }}</td>
                                    <td>{{ $teacher->school->school_name ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('admin.teachers.show', $teacher->id) }}"
                                        class="btn btn-info btn-sm">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.teachers.edit', $teacher->id) }}"
                                        class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.teachers.destroy', $teacher->id) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menonaktifkan akun guru ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Nonaktifkan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Data guru belum tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{ $teachers->links('pagination::bootstrap-5') }}

            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
