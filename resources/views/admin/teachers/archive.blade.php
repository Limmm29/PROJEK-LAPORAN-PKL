
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Guru - RuangPKL</title>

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

        <div class="col-md-3 col-lg-2 sidebar">
            <h5 class="text-white fw-bold mb-4">🎓 SISTEM PKL</h5>

            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.students.index') }}">Data Siswa</a>
            <a href="{{ route('admin.teachers.index') }}">Data Guru</a>
            <a href="#">Data Sekolah</a>
            <a href="#">Jurusan</a>
            <a href="#">Penugasan Guru</a>
            <a href="#">Template Laporan</a>

            <a data-bs-toggle="collapse"
               href="#menuArsip"
               role="button"
               aria-expanded="true"
               aria-controls="menuArsip"
               class="active">
                Arsip
                <span class="float-end">⌄</span>
            </a>

            <div class="collapse show ps-3" id="menuArsip">
                <a href="{{ route('admin.students.archive') }}">
                    Arsip Siswa
                </a>

                <a href="{{ route('admin.teachers.archive') }}" class="active">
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

        <div class="col-md-9 col-lg-10 main-content">

            <h4 class="fw-bold mb-2">Arsip Guru</h4>
            <p class="text-muted mb-4">
                Daftar guru dengan akun yang sudah dinonaktifkan.
            </p>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card content-card p-3 p-md-4">

                <form action="{{ route('admin.teachers.archive') }}" method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control"
                               placeholder="Cari nama guru atau NIP..."
                               value="{{ request('search') }}">
                        <button class="btn btn-primary" type="submit">Cari</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Nama Guru</th>
                                <th>NIP</th>
                                <th>Email</th>
                                <th>Jenis Kelamin</th>
                                <th>No. HP</th>
                                <th>Jabatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($teachers as $teacher)
                                <tr>
                                    <td>{{ $teachers->firstItem() + $loop->index }}</td>
                                    <td>{{ $teacher->full_name }}</td>
                                    <td>{{ $teacher->nip ?? '-' }}</td>
                                    <td>{{ $teacher->user->email ?? '-' }}</td>
                                    <td>{{ $teacher->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}</td>
                                    <td>{{ $teacher->phone ?? '-' }}</td>
                                    <td>{{ $teacher->position ?? '-' }}</td>
                                    <td>
                                        <form action="{{ route('admin.teachers.restore', $teacher->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Aktifkan kembali akun guru ini?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="btn btn-sm btn-success">
                                                Aktifkan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Belum ada guru di arsip.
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
