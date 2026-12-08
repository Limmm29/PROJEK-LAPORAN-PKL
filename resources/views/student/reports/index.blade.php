
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Laporan PKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row
                justify-content-between align-items-md-center gap-3 mb-4">

        <div>
            <h2 class="fw-bold mb-1">Daftar Laporan PKL</h2>
            <p class="text-muted mb-0">
                Kelola dan pantau seluruh laporan PKL milikmu.
            </p>
        </div>

        <a href="{{ route('student.dashboard') }}"
           class="btn btn-outline-secondary">
            Kembali ke Dashboard
        </a>

    </div>

    <!-- Tombol Buat Laporan -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex flex-column flex-md-row
                    justify-content-between align-items-md-center gap-3">

            <div>
                <h5 class="fw-bold mb-1">Buat Laporan Baru</h5>
                <p class="text-muted mb-0">
                    Mulai susun laporan PKL menggunakan template yang tersedia.
                </p>
            </div>

            <a href="{{ route('student.reports.create') }}"
               class="btn btn-primary">
                + Buat Laporan
            </a>

        </div>
    </div>

    <!-- Daftar Laporan -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Semua Laporan</h5>

            <div class="table-responsive">
                <table class="table align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Judul Laporan</th>
                            <th>Tanggal Dibuat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($reports as $index => $report)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td class="fw-semibold">
                                    {{ $report['title'] }}
                                </td>

                                <td>{{ $report['date'] }}</td>

                                <td>
                                    @if ($report['status'] === 'Draft')
                                        <span class="badge bg-secondary">
                                            Draft
                                        </span>
                                    @elseif ($report['status'] === 'Diajukan')
                                        <span class="badge bg-primary">
                                            Diajukan
                                        </span>
                                    @elseif ($report['status'] === 'Perlu Revisi')
                                        <span class="badge bg-warning text-dark">
                                            Perlu Revisi
                                        </span>
                                    @elseif ($report['status'] === 'Disetujui')
                                        <span class="badge bg-success">
                                            Disetujui
                                        </span>
                                    @else
                                        <span class="badge bg-dark">
                                            {{ $report['status'] }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="#"
                                       class="btn btn-sm btn-outline-primary">
                                        Lihat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="text-center text-muted py-4">
                                    Belum ada laporan PKL.
                                    Silakan buat laporan pertamamu.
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

