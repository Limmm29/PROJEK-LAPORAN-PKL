
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>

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
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 20px 15px;
            }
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
            <a href="{{ route('admin.students.index') }}" class="active">Data Siswa</a>
            <a href="{{ route('admin.teachers.index') }}">Data Guru</a>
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
                <span>Arsip</span>
                <span class="float-end">⌄</span>
            </a>

            <div class="collapse ps-3" id="menuArsip">
                <a href="{{ route('admin.students.archive') }}">
                    Arsip Siswa
                </a>

                <a href="#">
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
                <h4 class="fw-bold mb-0">Data Siswa</h4>

                <a href="{{ route('admin.students.create') }}" class="btn btn-primary">
                    + Tambah Siswa
                </a>
            </div>

            <p class="text-muted mb-4">
                Daftar seluruh siswa yang terdaftar dalam sistem.
            </p>

            <!-- Pesan Sukses -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card content-card p-3 p-md-4">

                <!-- Pencarian -->
                <form action="{{ route('admin.students.index') }}" method="GET" class="mb-4">
                    <div class="input-group">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama, NIS, atau NISN..."
                            value="{{ request('search') }}"
                        >

                        <button class="btn btn-primary" type="submit">
                            Cari
                        </button>

                        <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </form>

                <!-- Tabel Siswa -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Nama Siswa</th>
                                <th>NIS</th>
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
                                    <td>{{ $student->nis }}</td>
                                    <td>{{ $student->nisn }}</td>
                                    <td>{{ $student->class_name }}</td>
                                    <td>{{ $student->major }}</td>
                                    <td>{{ $student->school_name ?? '-' }}</td>
                                    <td>
                                        <div class="d-flex gap-1">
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
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Data siswa belum tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{ $students->links('pagination::bootstrap-5') }}

            </div>

        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
