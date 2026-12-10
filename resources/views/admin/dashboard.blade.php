
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #142d4e;
            color: white;
            padding: 25px 15px;
        }

        .sidebar a {
            display: block;
            color: #dce6f2;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all 0.3s ease;
        }

        .sidebar a:hover {
            background: #285889;
            color: white;
            padding-left: 20px;
        }

        .sidebar a.active {
            background: #285889;
            color: white;
        }

        .sidebar button {
            transition: all 0.3s ease;
        }

        .sidebar button:hover {
            background: white;
            color: #142d4e;
            transform: translateY(-2px);
        }

        .main-content {
            padding: 30px;
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }

        .stat-number {
            font-size: 30px;
            font-weight: bold;
            color: #142d4e;
        }

        .welcome {
            background: #1e5b99;
            color: white;
            padding: 25px;
            border-radius: 12px;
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

        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar">

            <h5 class="fw-bold mb-4">🎓 SISTEM PKL</h5>

            <a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a>
            <a href="{{ route('admin.students.index') }}">Data Siswa</a>
            <a href="{{ route('admin.teachers.pending') }}">Persetujuan Guru</a>
            <a href="#">Data Sekolah</a>
            <a href="#">Jurusan</a>
            <a href="#">Penugasan Guru</a>
            <a href="#">Template Laporan</a>
            <a href="#">Pengaturan</a>

            <hr>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">
                    Logout
                </button>
            </form>

        </div>

        <!-- Konten Utama -->
        <div class="col-md-9 col-lg-10 main-content">

            <div class="mb-4">
                <h4 class="fw-bold mb-1">Dashboard Admin</h4>
                <p class="text-muted mb-0">
                    Ringkasan sistem informasi PKL
                </p>
            </div>

            <!-- Sambutan -->
            <div class="welcome mb-4">
                <h4 class="fw-bold">
                    Selamat Datang, {{ auth()->user()?->name ?? 'Admin' }}!
                </h4>

                <p class="mb-0">
                    Kelola data dan aktivitas Praktik Kerja Lapangan melalui halaman ini.
                </p>
            </div>

            <!-- Statistik -->
            <div class="row g-3 mb-4">

                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card">
                        <p class="text-muted mb-2">Total Siswa</p>
                        <div class="stat-number">{{ $totalStudents }}</div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card">
                        <p class="text-muted mb-2">Total Guru</p>
                        <div class="stat-number">{{ $totalTeachers }}</div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card">
                        <p class="text-muted mb-2">Total Laporan</p>
                        <div class="stat-number">{{ $totalReports }}</div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card">
                        <p class="text-muted mb-2">Guru Menunggu Persetujuan</p>
                        <div class="stat-number">{{ $pendingTeachers }}</div>
                    </div>
                </div>

            </div>

            
        <!-- Aktivitas Terbaru -->
        <div class="card stat-card">
            <h5 class="fw-bold mb-4">Aktivitas Terbaru</h5>

            @forelse ($recentActivities as $activity)
                <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                    <div>
                        <h6 class="fw-bold mb-1">
                            {{ $activity->user_name ?? 'Pengguna tidak tersedia' }}
                        </h6>

                        <p class="text-muted mb-0">
                            {{ $activity->description }}
                        </p>
                    </div>

                    <small class="text-muted">
                        {{ \Carbon\Carbon::parse($activity->created_at)->format('d/m/Y H:i') }}
                    </small>
                </div>
            @empty
                <p class="text-muted text-center py-3 mb-0">
                    Belum ada aktivitas terbaru.
                </p>
            @endforelse
        </div>
    </div>
</div>