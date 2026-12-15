<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penugasan Guru - RuangPKL</title>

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
            box-shadow: 0 3px 12px rgba(20,45,78,.05);
            margin-bottom: 25px;
        }

        .content-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(20,45,78,.05);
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
            <h4 class="fw-bold mb-1">Penugasan Guru Pembimbing</h4>
            <small class="text-muted">Pengelolaan guru pembimbing siswa PKL</small>
        </div>

        <a href="{{ route('admin.assignments.create') }}" class="btn btn-primary">
            + Tambah Penugasan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card content-card p-3 p-md-4">

        <form action="{{ route('admin.assignments.index') }}" method="GET" class="mb-4">
            <div class="input-group">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama siswa, NIS, atau NISN..."
                    value="{{ request('search') }}"
                >

                <button class="btn btn-primary" type="submit">Cari</button>

                <a href="{{ route('admin.assignments.index') }}" class="btn btn-secondary">
                    Reset
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Guru Pembimbing</th>
                        <th>Status Penugasan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($students as $student)
                        @php
                            $assignment = $student->teacherAssignments->first();
                        @endphp

                        <tr>
                            <td>{{ $students->firstItem() + $loop->index }}</td>
                            <td>{{ $student->full_name }}</td>
                            <td>{{ $student->nis }}</td>
                            <td>{{ $student->class_name }}</td>
                            <td>
                                {{ $assignment?->teacher?->full_name ?? 'Belum ditugaskan' }}
                            </td>
                            <td>
                                @if($assignment)
                                    <span class="badge bg-success">Sudah Ditugaskan</span>
                                @else
                                    <span class="badge bg-warning text-dark">Belum Ditugaskan</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.assignments.history', $student->id) }}"
                                   class="btn btn-sm btn-info text-white">
                                    Riwayat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Data siswa belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{ $students->links('pagination::bootstrap-5') }}

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
