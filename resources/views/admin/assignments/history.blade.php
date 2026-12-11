
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Penugasan</title>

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
                <h4 class="fw-bold">Riwayat Penugasan Guru</h4>

                <a href="{{ route('admin.assignments.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h5 class="fw-bold">{{ $student->full_name }}</h5>
                    <p class="text-muted mb-1">NIS: {{ $student->nis }}</p>
                    <p class="text-muted mb-0">Kelas: {{ $student->class_name }}</p>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <h5 class="mb-3">Daftar Riwayat Guru Pembimbing</h5>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Guru</th>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Berakhir</th>
                                    <th>Status</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($assignments as $assignment)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $assignment->teacher->full_name ?? '-' }}</td>
                                        <td>
                                            {{ $assignment->start_date?->format('d-m-Y') ?? '-' }}
                                        </td>
                                        <td>
                                            {{ $assignment->end_date?->format('d-m-Y') ?? '-' }}
                                        </td>
                                        <td>
                                            @if($assignment->is_active)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Tidak Aktif</span>
                                            @endif
                                        </td>
                                        <td>{{ $assignment->notes ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Belum ada riwayat penugasan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
