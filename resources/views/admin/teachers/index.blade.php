<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #142d4e;
            --blue: #1e5b99;
            --background: #f4f7fb;
            --text: #263445;
            --muted: #718096;
        }

        body {
            background: var(--background);
            font-family: Arial, sans-serif;
            color: var(--text);
        }

        .main {
            margin-left: 250px;
            min-height: 100vh;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 18px 24px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(20,45,78,.05);
            margin-bottom: 25px;
        }

        .content-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(20,45,78,.05);
        }

        .page-title {
            color: var(--navy);
            font-weight: 700;
        }

        .btn-primary {
            background: var(--navy);
            border-color: var(--navy);
        }

        .btn-primary:hover {
            background: var(--blue);
            border-color: var(--blue);
        }

        .table th {
            font-size: 13px;
            color: var(--navy);
            white-space: nowrap;
        }

        .table td {
            font-size: 13px;
            vertical-align: middle;
        }

        @media (max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 18px 14px;
            }

            .topbar {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1">Data Guru</h4>
            <small class="text-muted">Pengelolaan data guru RuangPKL</small>
        </div>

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
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.teachers.show', $teacher->id) }}"
                                       class="btn btn-info btn-sm">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.teachers.edit', $teacher->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.teachers.destroy', $teacher->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menonaktifkan akun guru ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Nonaktifkan
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                Data guru belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{ $teachers->links('pagination::bootstrap-5') }}

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
