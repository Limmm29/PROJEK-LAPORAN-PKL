
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penugasan Guru</title>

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

        .sidebar a:hover {
            background: #285889;
            color: white;
            padding-left: 20px;
        }

        .main-content {
            padding: 30px;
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

        @include('admin.partials.sidebar')

        <div class="col-md-9 col-lg-10 main-content">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold">Penugasan Guru Pembimbing</h4>

                <a href="{{ route('admin.assignments.create') }}" class="btn btn-primary">
                    + Tambah Penugasan
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card shadow-sm border-0 p-3">

                <form action="{{ route('admin.assignments.index') }}" method="GET" class="mb-4">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari nama siswa, NIS, atau NISN..."
                            value="{{ request('search') }}">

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
                                    <td colspan="6" class="text-center text-muted py-4">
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
