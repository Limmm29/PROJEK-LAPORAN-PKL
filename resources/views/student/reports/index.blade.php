
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Laporan | RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #142d4e;
            --blue: #1e5b99;
            --light-blue: #eaf2fb;
            --text: #64748b;
            --background: #f4f7fb;
        }

        body {
            background: var(--background);
            color: var(--navy);
            font-family: "Segoe UI", sans-serif;
        }

        .navbar {
            background: rgba(255,255,255,.97);
            padding: 14px 0;
            box-shadow: 0 4px 25px rgba(20,45,78,.07);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--navy);
            font-size: 21px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }

        .brand small {
            display: block;
            color: #8293a8;
            font-size: 9px;
            letter-spacing: 1.5px;
        }

        .page-header {
            background: linear-gradient(120deg, #142d4e, #1e5b99);
            border-radius: 20px;
            padding: 32px;
            color: white;
            margin-top: 30px;
            position: relative;
            overflow: hidden;
        }

        .page-header::after {
            content: "";
            position: absolute;
            width: 210px;
            height: 210px;
            border: 35px solid rgba(255,255,255,.07);
            border-radius: 50%;
            right: -45px;
            top: -90px;
        }

        .page-header p {
            color: #d5e4f5;
            margin: 0;
        }

        .panel {
            background: white;
            border: 1px solid #e7edf5;
            border-radius: 17px;
            padding: 24px;
            box-shadow: 0 5px 20px rgba(20,45,78,.04);
        }

        .create-panel {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .create-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            background: var(--light-blue);
            color: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .btn-primary-custom {
            background: var(--blue);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 11px 20px;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            display: inline-block;
            transition: .2s;
        }

        .btn-primary-custom:hover {
            background: var(--navy);
            color: white;
        }

        .btn-dashboard {
            background: var(--navy);
            color: white;
            border: 1px solid var(--navy);
            border-radius: 10px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .btn-dashboard:hover {
            background: var(--blue);
            border-color: var(--blue);
            color: white;
        }

        .table {
            margin-bottom: 0;
            font-size: 13px;
        }

        .table thead th {
            background: #f5f8fc;
            color: #64748b;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            font-weight: 700;
            padding: 15px 12px;
            border-bottom: 1px solid #e7edf5;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 16px 12px;
            border-color: #edf1f6;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #f9fbfe;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-draft {
            background: #edf0f4;
            color: #64748b;
        }

        .status-submitted {
            background: #eaf2fb;
            color: #1e5b99;
        }

        .status-revision {
            background: #fff2d8;
            color: #946200;
        }

        .status-approved {
            background: #e3f5eb;
            color: #21834e;
        }

        .btn-action {
            border-radius: 8px;
            padding: 6px 11px;
            font-size: 11px;
            font-weight: 600;
        }

        .empty-state {
            text-align: center;
            padding: 45px 15px;
            color: var(--text);
        }

        footer {
            color: #8293a8;
            font-size: 12px;
            text-align: center;
            padding: 30px 0 20px;
        }

        @media (max-width: 576px) {
            .page-header {
                padding: 25px 20px;
            }

            .page-header h2 {
                font-size: 22px;
            }

            .create-panel {
                align-items: flex-start;
                flex-direction: column;
            }

            .panel {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container">
        <a class="brand" href="{{ route('student.dashboard') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Logo RuangPKL">
            <span>
                RUANG<span style="color:#1e5b99;">PKL</span>
                <small>PLATFORM LAPORAN DIGITAL</small>
            </span>
        </a>

        <a href="{{ route('student.dashboard') }}"
            class="btn-dashboard">
            Dashboard
        </a>
    </div>
</nav>

<div class="container pb-4">

    <div class="page-header">
        <div style="position:relative; z-index:1;">
            <span class="badge bg-light text-primary mb-3">
                RUANGPKL STUDENT
            </span>

            <h2 class="fw-bold mb-2">Daftar Laporan PKL</h2>

            <p>
                Kelola dan pantau seluruh laporan Praktik Kerja Lapangan milikmu.
            </p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mt-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="panel create-panel mt-4">
        <div class="d-flex align-items-center gap-3">
            <div class="create-icon">📝</div>

            <div>
                <h5 class="fw-bold mb-1">Buat Laporan Baru</h5>
                <p class="text-muted small mb-0">
                    Mulai susun laporan PKL menggunakan template sekolah.
                </p>
            </div>
        </div>

        <a href="{{ route('student.reports.create') }}"
           class="btn-primary-custom">
            Buat Laporan
        </a>
    </div>

    <div class="panel mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Semua Laporan</h5>
                <p class="text-muted small mb-0">
                    Daftar laporan PKL yang telah kamu buat.
                </p>
            </div>

            <span class="badge rounded-pill text-bg-light px-3 py-2">
                {{ $reports->count() }} Laporan
            </span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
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
                        @php
                            $statuses = [
                                'draft' => ['Draft', 'status-draft'],
                                'submitted' => ['Diajukan', 'status-submitted'],
                                'revision' => ['Perlu Revisi', 'status-revision'],
                                'approved' => ['Disetujui', 'status-approved'],
                            ];

                            $status = $statuses[$report->status] ?? [$report->status, 'status-draft'];
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td class="fw-semibold">
                                {{ $report->report_title }}
                            </td>

                            <td class="text-muted">
                                {{ $report->created_at?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td>
                                <span class="status-badge {{ $status[1] }}">
                                    {{ $status[0] }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('student.reports.show', $report->id) }}"
                                       class="btn btn-sm btn-outline-primary btn-action">
                                        Lihat
                                    </a>

                                    <a href="{{ route('student.reports.editor', $report->id) }}"
                                    class="btn btn-sm btn-success btn-action">
                                        Edit
                                    </a>

                                    @if (in_array($report->status, ['draft', 'revision']))
                                        <form action="{{ route('student.reports.submit', $report->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah kamu yakin ingin mengajukan laporan ini kepada guru pembimbing?')">
                                            @csrf

                                            <button type="submit"
                                                    class="btn btn-sm btn-primary btn-action">
                                                Ajukan Laporan
                                            </button>
                                        </form>
                                    @endif

                                    @if ($report->status === 'draft')
                                        <form action="{{ route('student.reports.destroy', $report->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger btn-action">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <div style="font-size:42px;">📂</div>
                                    <h6 class="fw-bold mt-3">Belum Ada Laporan</h6>
                                    <p class="small mb-0">
                                        Kamu belum memiliki laporan PKL.
                                        Silakan buat laporan pertamamu.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        © {{ date('Y') }} RuangPKL — SMK NEGERI 1 SUNGAI PINANG
    </footer>

</div>

</body>
</html>
