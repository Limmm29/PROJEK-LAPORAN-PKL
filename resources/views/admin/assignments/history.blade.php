<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Penugasan</title>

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
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(20,45,78,.05);
        }

        .student-name {
            color: var(--navy);
        }

        .table thead th {
            background: #f1f5fa;
            color: var(--navy);
            font-weight: 600;
            white-space: nowrap;
            padding: 13px;
        }

        .table tbody td {
            padding: 13px;
            color: var(--text);
        }

        .btn-secondary {
            background: #e9eef5;
            color: var(--navy);
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
        }

        .btn-secondary:hover {
            background: #dce5ef;
            color: var(--navy);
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
            <h4 class="fw-bold mb-1">Riwayat Penugasan Guru</h4>
            <p class="text-muted mb-0">
                Riwayat guru pembimbing yang pernah ditugaskan kepada siswa.
            </p>
        </div>

        <a href="{{ route('admin.assignments.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card content-card mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold student-name mb-3">
                {{ $student->full_name }}
            </h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="text-muted small">NIS</div>
                    <div class="fw-semibold">{{ $student->nis }}</div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Kelas</div>
                    <div class="fw-semibold">{{ $student->class_name }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card content-card">
        <div class="card-body p-3 p-md-4">

            <h5 class="fw-bold mb-3">Daftar Riwayat Guru Pembimbing</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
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

                                <td class="fw-semibold">
                                    {{ $assignment->teacher->full_name ?? '-' }}
                                </td>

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

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
