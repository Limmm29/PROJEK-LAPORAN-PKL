
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Ekspor PDF | RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #142d4e;
            --blue: #1e5b99;
            --light-blue: #eaf2fb;
            --background: #f4f7fb;
            --text: #263445;
            --muted: #718096;
            --border: #e1e7ef;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: Arial, sans-serif;
        }

        /* Navbar */
        .navbar {
            background: rgba(255,255,255,.97);
            padding: 12px 0;
            box-shadow: 0 4px 25px rgba(20,45,78,.07);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--navy) !important;
            font-size: 21px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            object-fit: contain;
        }

        .brand-subtitle {
            display: block;
            font-size: 9px;
            letter-spacing: 1.5px;
            color: #8293a8;
            font-weight: 600;
        }

        /* Header halaman */
        .page-heading {
            padding: 30px 0 22px;
        }

        .page-heading h4 {
            color: var(--navy);
            font-weight: 800;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
        }

        .report-name {
            color: var(--blue);
            font-size: 14px;
            font-weight: 600;
            margin-top: 8px;
        }

        /* Card */
        .history-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(20,45,78,.055);
            overflow: hidden;
        }

        .history-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
        }

        .history-header h5 {
            color: var(--navy);
            font-size: 15px;
            font-weight: 800;
            margin: 0;
        }

        .history-body {
            padding: 22px;
        }

        /* Item ekspor */
        .export-item {
            padding: 19px;
            border: 1px solid var(--border);
            border-radius: 11px;
            margin-bottom: 14px;
            transition: .2s ease;
        }

        .export-item:last-child {
            margin-bottom: 0;
        }

        .export-item:hover {
            border-color: #b9cde2;
            box-shadow: 0 4px 12px rgba(20,45,78,.05);
        }

        .export-title {
            color: var(--navy);
            font-size: 14px;
            font-weight: 700;
            overflow-wrap: anywhere;
            margin-bottom: 10px;
        }

        .export-info {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
        }

        /* Tombol */
        .btn {
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            padding: 10px 16px;
        }

        .btn-primary {
            background: var(--blue);
            border-color: var(--blue);
        }

        .btn-primary:hover {
            background: var(--navy);
            border-color: var(--navy);
        }

        .btn-outline-action {
            background: white;
            color: #38516d;
            border: 1px solid #dce4ed;
        }

        .btn-outline-action:hover {
            background: var(--light-blue);
            color: var(--blue);
            border-color: var(--blue);
        }

        /* Status */
        .status-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-completed {
            color: #18794e;
            background: #e7f6ed;
        }

        .status-processing {
            color: #946200;
            background: #fff4d6;
        }

        .status-failed {
            color: #b42318;
            background: #feeceb;
        }

        /* Kosong */
        .empty-state {
            padding: 55px 20px;
            text-align: center;
        }

        .empty-state h5 {
            color: var(--navy);
            font-size: 15px;
            font-weight: 700;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 13px;
            margin: 8px 0 0;
        }

        @media (max-width: 576px) {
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

            .history-body {
                padding: 14px;
            }

            .export-item {
                padding: 15px;
            }

            .export-actions {
                width: 100%;
                text-align: left !important;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container-fluid px-3 px-lg-4">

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

        <a href="{{ route('student.dashboard') }}"
           class="btn btn-outline-action">
            Dashboard
        </a>

    </div>
</nav>

<main class="container-fluid px-3 px-lg-4 pb-5">

    <div class="page-heading">

        <h4>Riwayat Ekspor PDF</h4>

        <p>
            Lihat dan unduh kembali dokumen laporan yang pernah diekspor.
        </p>

        <div class="report-name">
            {{ $report->report_title }}
        </div>

    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="history-card">

        <div class="history-header">
            <h5>Daftar Riwayat Ekspor</h5>
        </div>

        <div class="history-body">

            @forelse($exports as $export)

                <div class="export-item">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                        <div class="flex-grow-1">

                            <h6 class="export-title">
                                {{ $export->file_name }}
                            </h6>

                            <div class="export-info">

                                <div>
                                    Diekspor:
                                    {{ $export->created_at?->format('d-m-Y H:i') }}
                                </div>

                                <div>
                                    Ukuran:
                                    {{ number_format($export->file_size / 1024, 2) }} KB
                                </div>

                                <div>
                                    Oleh:
                                    {{ $export->exporter->name ?? '-' }}
                                </div>

                            </div>

                        </div>

                        <div class="export-actions text-end">

                            @if($export->export_status === 'completed')

                                <span class="status-badge status-completed">
                                    Berhasil
                                </span>

                                <div class="mt-3">
                                    <a href="{{ route('student.reports.exports.download', [$report->id, $export->id]) }}"
                                       class="btn btn-primary">
                                        Unduh PDF
                                    </a>
                                </div>

                            @elseif($export->export_status === 'processing')

                                <span class="status-badge status-processing">
                                    Diproses
                                </span>

                            @else

                                <span class="status-badge status-failed">
                                    Gagal
                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <div class="empty-state">

                    <h5>Belum Ada Riwayat Ekspor</h5>

                    <p>
                        PDF yang berhasil kamu ekspor akan muncul di sini.
                    </p>

                </div>

            @endforelse

        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('student.reports.preview', $report->id) }}"
           class="btn btn-outline-action">
            Kembali ke Pratinjau
        </a>
    </div>

</main>

</body>
</html>
