
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa | RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
            color: #263445;
        }

        .hero {
            background: linear-gradient(120deg, #142d4e, #1e5b99);
            color: white;
            border-radius: 14px;
            padding: 28px;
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

        .profile-label {
            color: #718096;
            font-size: 13px;
        }

        .profile-value {
            color: #142d4e;
            font-weight: 600;
        }


        :root {
            --navy: #142d4e;
            --blue: #1e5b99;
        }

        .navbar {
            background: rgba(255,255,255,.96);
            padding: 14px 0;
            box-shadow: 0 4px 25px rgba(20,45,78,.07);
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(12px);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--navy) !important;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -.7px;
            text-decoration: none;
        }

        .brand-icon {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .brand-subtitle {
            display: block;
            font-size: 9px;
            letter-spacing: 1.7px;
            color: #8293a8;
            font-weight: 600;
        }

        .btn-logout {
            border: 1px solid #cbd9e9;
            color: var(--navy);
            border-radius: 10px;
            padding: 10px 21px;
            font-size: 12px;
            font-weight: 700;
            background: white;
            transition: .3s;
        }

        .btn-logout:hover {
            background: var(--light-blue);
            color: var(--blue);
        }

        @media (max-width: 576px) {
            .navbar {
                padding: 11px 0;
            }

            .navbar-brand {
                font-size: 17px;
            }

            .brand-icon {
                width: 38px;
                height: 38px;
            }

            .brand-subtitle {
                font-size: 7px;
            }
        }

    </style>
</head>

<body>


<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="{{ route('student.dashboard') }}">
            <img src="{{ asset('images/logo.png') }}"
                 alt="Logo RuangPKL"
                 class="brand-icon">

            <span>
                RUANG<span style="color:#1e5b99;">PKL</span>
                <small class="brand-subtitle">
                    PLATFORM LAPORAN DIGITAL
                </small>
            </span>
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">
                Logout
            </button>
        </form>

    </div>
</nav>


<div class="container py-4">

    <!-- Sapaan -->
    <div class="mb-4">
        <h4 class="section-title">
            Selamat Datang, {{ $student->full_name }}!
        </h4>
        <p class="text-muted mb-0">
            Pantau dan kelola perkembangan laporan Praktik Kerja Lapanganmu.
        </p>
    </div>

    <!-- Informasi Siswa -->
    <div class="card shadow-sm p-3 p-md-4 mb-4">
        <h5 class="section-title mb-3">Profil Siswa</h5>

        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="profile-label">Nama Lengkap</div>
                <div class="profile-value">{{ $student->full_name }}</div>
            </div>

            <div class="col-6 col-md-3">
                <div class="profile-label">NISN</div>
                <div class="profile-value">{{ $student->nisn }}</div>
            </div>

            <div class="col-6 col-md-3">
                <div class="profile-label">Kelas</div>
                <div class="profile-value">{{ $student->class_name }}</div>
            </div>

            <div class="col-6 col-md-3">
                <div class="profile-label">Jurusan</div>
                <div class="profile-value">{{ $student->major }}</div>
            </div>
        </div>
    </div>

    <!-- Banner -->
    <div class="hero mb-4">
        <h4 class="fw-bold">Laporan PKL Lebih Mudah dan Terstruktur</h4>

        <p class="mb-3">
            Susun laporan PKL, simpan pekerjaanmu, dan pantau proses pemeriksaannya.
        </p>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('student.reports.create') }}"
            class="btn btn-warning fw-bold">
                Buat Laporan
            </a>

            <a href="{{ route('student.reports.index') }}"
            class="btn btn-light fw-bold"
            style="color: #142d4e;">
                Daftar Laporan
            </a>
        </div>
    </div>

    <!-- Statistik -->
    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-3">
            <div class="card shadow-sm p-3 h-100">
                <p class="text-muted mb-1">Total Laporan</p>
                <h3 class="stat-number">{{ $totalReports }}</h3>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card shadow-sm p-3 h-100">
                <p class="text-muted mb-1">Draft</p>
                <h3 class="stat-number">{{ $draftReports }}</h3>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card shadow-sm p-3 h-100">
                <p class="text-muted mb-1">Diajukan</p>
                <h3 class="stat-number">{{ $submittedReports }}</h3>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card shadow-sm p-3 h-100">
                <p class="text-muted mb-1">Perlu Revisi</p>
                <h3 class="stat-number">{{ $revisionReports }}</h3>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card shadow-sm p-3 h-100">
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
                        <th>Tanggal Dibuat</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentReports as $report)
                        <tr>
                            <td>{{ $report->report_title }}</td>

                            <td>
                                {{ $report->created_at?->format('d M Y') ?? '-' }}
                            </td>

                            <td>
                                @if ($report->status === 'draft')
                                    <span class="badge bg-secondary">Draft</span>
                                @elseif ($report->status === 'submitted')
                                    <span class="badge bg-primary">Diajukan</span>
                                @elseif ($report->status === 'revision')
                                    <span class="badge bg-warning text-dark">Perlu Revisi</span>
                                @elseif ($report->status === 'approved')
                                    <span class="badge bg-success">Disetujui</span>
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

    <footer class="text-center text-muted small mt-4">
        RuangPKL — SMK NEGERI 1 SUNGAI PINANG
    </footer>

</div>

</body>
</html>
