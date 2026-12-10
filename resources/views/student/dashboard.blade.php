
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #142d4e;
        }

        .hero {
            background: #1e5b99;
            color: white;
            border-radius: 12px;
            padding: 25px;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .stat-number {
            color: #142d4e;
            font-size: 28px;
            font-weight: bold;
        }

        .section-title {
            color: #142d4e;
            font-weight: bold;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-dark">
    <div class="container">
        <span class="navbar-brand fw-bold">
            🎓 SISTEM INFORMASI PKL
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container py-4">

    <!-- Sapaan -->
    <div class="mb-4">
        <h4 class="section-title">
            Selamat Datang, {{ auth()->user()->name }}!
        </h4>
        <p class="text-muted">
            Kelola laporan Praktik Kerja Lapanganmu dengan mudah.
        </p>
    </div>

    <!-- Banner -->
    <div class="hero mb-4">
        <h4 class="fw-bold">Laporan PKL Lebih Mudah dan Terstruktur</h4>
        <p class="mb-3">
            Buat dan pantau perkembangan laporan PKL melalui sistem ini.
        </p>

        <a href="{{ route('student.reports.create') }}"
           class="btn btn-warning fw-bold">
            + Buat Laporan
        </a>
    </div>

    <!-- Statistik -->
    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-3">
            <div class="card shadow-sm p-3">
                <p class="text-muted mb-1">Total Laporan</p>
                <h3 class="stat-number">{{ $totalReports }}</h3>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card shadow-sm p-3">
                <p class="text-muted mb-1">Draft</p>
                <h3 class="stat-number">{{ $draftReports }}</h3>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card shadow-sm p-3">
                <p class="text-muted mb-1">Diajukan</p>
                <h3 class="stat-number">{{ $submittedReports }}</h3>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card shadow-sm p-3">
                <p class="text-muted mb-1">Disetujui</p>
                <h3 class="stat-number">{{ $approvedReports }}</h3>
            </div>
        </div>

    </div>

    <!-- Laporan Terbaru -->
    <div class="card shadow-sm p-3 p-md-4">

        <h5 class="section-title mb-3">Laporan Terbaru</h5>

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
                                    <span class="badge bg-secondary">Draft</span>
                                @elseif ($report['status'] == 'Diajukan')
                                    <span class="badge bg-primary">Diajukan</span>
                                @elseif ($report['status'] == 'Disetujui')
                                    <span class="badge bg-success">Disetujui</span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        {{ $report['status'] }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                Belum ada laporan PKL.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    <!-- Footer -->
    <footer class="text-center text-muted small mt-4">
        Sistem Informasi Laporan PKL
    </footer>

</div>

</body>
</html>
