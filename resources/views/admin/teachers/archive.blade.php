<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Guru - RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #142d4e;
            --blue: #1e5b99;
            --background: #f4f7fb;
            --text: #263445;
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
            box-shadow: 0 3px 12px rgba(20, 45, 78, 0.05);
            margin-bottom: 25px;
        }

        .content-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(20, 45, 78, 0.05);
        }

        .table thead th {
            background: #f1f5fa;
            color: var(--navy);
            white-space: nowrap;
            font-size: 14px;
        }

        .table tbody td {
            font-size: 14px;
        }

        .btn-search {
            background: var(--blue);
            color: white;
            border: none;
        }

        .btn-search:hover {
            background: var(--navy);
            color: white;
        }

        .btn-restore {
            background: #198754;
            color: white;
            border: none;
        }

        .btn-restore:hover {
            background: #157347;
            color: white;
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

    <div class="topbar">
        <h4 class="fw-bold mb-1">Arsip Guru</h4>
        <p class="text-muted mb-0">
            Daftar guru dengan akun yang sudah dinonaktifkan.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card content-card p-3 p-md-4">

        <form action="{{ route('admin.teachers.archive') }}" method="GET" class="mb-3">
            <div class="input-group">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama guru atau NIP..."
                    value="{{ request('search') }}"
                >
                <button class="btn btn-search" type="submit">Cari</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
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
                            <td>
                                {{ $teacher->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}
                            </td>
                            <td>{{ $teacher->phone ?? '-' }}</td>
                            <td>{{ $teacher->position ?? '-' }}</td>
                            <td>
                                <form
                                    action="{{ route('admin.teachers.restore', $teacher->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Aktifkan kembali akun guru ini?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-sm btn-restore">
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

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
