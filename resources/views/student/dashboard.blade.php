
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <!-- Header -->
    <div class="mb-4">
        <h2 class="fw-bold">Dashboard Siswa</h2>
        <p class="text-muted">
            Selamat datang di Sistem Informasi Laporan PKL.
        </p>
    </div>

    <!-- Ringkasan Laporan -->
    <div class="row g-3 mb-4">

        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Laporan</p>
                    <h3 class="fw-bold">{{ $totalReports }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Draft</p>
                    <h3 class="fw-bold text-secondary">
                        {{ $draftReports }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Diajukan</p>
                    <h3 class="fw-bold text-primary">
                        {{ $submittedReports }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Disetujui</p>
                    <h3 class="fw-bold text-success">
                        {{ $approvedReports }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    <!-- Tombol Buat Laporan -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex flex-column flex-md-row
                    justify-content-between align-items-md-center gap-3">

            <div>
                <h5 class="fw-bold mb-1">Mulai Buat Laporan PKL</h5>
                <p class="text-muted mb-0">
                    Buat laporan baru menggunakan template yang tersedia.
                </p>
            </div>

            <a href="{{ route('student.reports.create') }}" class="btn btn-primary">
                + Buat Laporan
            </a>

        </div>
    </div>

    <!-- Laporan Terbaru -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Laporan Terbaru</h5>

            <div class="table-responsive">
                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>Judul Laporan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($recentReports as $report)
                            <tr>
                                <td>{{ $report['title'] }}</td>

                                <td>{{ $report['date'] }}</td>

                                <td>
                                    @if ($report['status'] == 'Draft')
                                        <span class="badge bg-secondary">
                                            Draft
                                        </span>
                                    @elseif ($report['status'] == 'Diajukan')
                                        <span class="badge bg-primary">
                                            Diajukan
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            Disetujui
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    Belum ada laporan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

</body>
</html>
