
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Laporan | RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #142d4e;
            --blue: #1e5b99;
            --light-blue: #eaf2fb;
            --background: #f4f7fb;
            --muted: #8293a8;
            --border: #e7edf5;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--background);
            color: #334155;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        /* NAVBAR - MENGIKUTI DASHBOARD */
        .navbar {
            background: rgba(255,255,255,.97);
            padding: 13px 0;
            box-shadow: 0 4px 25px rgba(20,45,78,.06);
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
            text-decoration: none;
            letter-spacing: -.5px;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            object-fit: contain;
        }

        .brand-subtitle {
            display: block;
            font-size: 9px;
            letter-spacing: 1.6px;
            color: var(--muted);
            font-weight: 600;
        }

        .btn-navbar {
            border: 1px solid #d7e1ed;
            color: var(--navy);
            background: white;
            border-radius: 9px;
            padding: 9px 17px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
        }

        .btn-navbar:hover {
            background: var(--light-blue);
            color: var(--blue);
            border-color: #c7d9ed;
        }

        /* HALAMAN */
        .main-container {
            max-width: 1200px;
        }

        .page-header {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #142d4e, #1e5b99);
            border-radius: 17px;
            padding: 30px;
            color: white;
            margin-top: 28px;
            box-shadow: 0 8px 25px rgba(20,45,78,.10);
        }

        .page-header::before {
            content: "";
            position: absolute;
            width: 210px;
            height: 210px;
            border: 32px solid rgba(255,255,255,.06);
            border-radius: 50%;
            right: -45px;
            top: -90px;
        }

        .header-content {
            position: relative;
            z-index: 1;
        }

        .header-label {
            display: inline-block;
            background: rgba(255,255,255,.13);
            border: 1px solid rgba(255,255,255,.2);
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 13px;
        }

        .page-header h3 {
            font-size: 23px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .page-header p {
            color: rgba(255,255,255,.75);
            font-size: 12px;
        }

        /* PANEL */
        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 24px;
            box-shadow: 0 4px 18px rgba(20,45,78,.035);
            margin-bottom: 20px;
        }

        .section-title {
            color: var(--navy);
            font-size: 17px;
            font-weight: 800;
        }

        .section-subtitle {
            color: var(--muted);
            font-size: 12px;
        }

        .info-label {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 5px;
        }

        .info-value {
            color: var(--navy);
            font-weight: 700;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .info-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--light-blue);
            color: var(--blue);
            border-radius: 11px;
            font-size: 19px;
        }

        /* STATUS */
        .status-badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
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

        /* TOMBOL */
        .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: var(--blue);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 10px 18px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-primary-custom:hover {
            background: var(--navy);
            color: white;
        }

        .btn-outline-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: white;
            color: var(--blue);
            border: 1px solid #cbd9e9;
            border-radius: 9px;
            padding: 9px 16px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-outline-custom:hover {
            background: var(--light-blue);
            color: var(--navy);
        }

        /* LAMPIRAN */
        .attachment-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 14px;
            margin-bottom: 10px;
        }

        .attachment-name {
            color: var(--navy);
            font-size: 13px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        /* DOKUMEN A4 - TETAP FORMAT LAPORAN */
        .document-page {
            width: 210mm;
            min-height: 297mm;
            padding: 25mm 25mm 25mm 30mm;
            margin: 25px auto;
            background: #fff;
            color: #222;
            border: 1px solid #e1e5eb;
            box-shadow: 0 5px 25px rgba(20,45,78,.08);
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            line-height: 1.5;
        }

        .document-title {
            color: #111;
            font-family: "Times New Roman", serif;
            font-size: 14pt;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
            text-transform: uppercase;
        }

        .document-content {
            color: #222;
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            line-height: 1.5;
            text-align: justify;
            overflow-wrap: anywhere;
        }

        .document-content p {
            text-align: justify;
            text-indent: 1.25cm;
            margin-bottom: 8pt;
        }

        .document-content h1,
        .document-content h2,
        .document-content h3,
        .document-content h4,
        .document-content h5,
        .document-content h6 {
            color: #111;
            font-family: "Times New Roman", serif;
            font-weight: bold;
            text-align: left;
            margin-top: 14pt;
            margin-bottom: 8pt;
        }

        .document-content ul,
        .document-content ol {
            padding-left: 1.2cm;
        }

        .document-content li {
            margin-bottom: 5pt;
        }

        .document-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0;
        }

        .document-content th,
        .document-content td {
            border: 1px solid #222;
            padding: 7px;
        }

        .document-content img {
            max-width: 100%;
            height: auto;
        }

        /* SAMPUL */
        .cover-box {
            min-height: 245mm;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
            border: none;
            padding: 20px;
            text-align: center;
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            line-height: 1.8;
        }

        .cover-box h5 {
            font-size: 16pt;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .cover-box p {
            margin-bottom: 8px;
        }

        footer {
            color: var(--muted);
            font-size: 11px;
            text-align: center;
            padding: 25px 0;
        }

        /* HASIL PEMERIKSAAN GURU */
        .review-item {
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 16px;
            margin-bottom: 12px;
        }

        .review-comment {
            background: #f8fafc;
            border-left: 3px solid var(--blue);
            border-radius: 8px;
            padding: 13px;
            margin-top: 12px;
        }

        .review-comment p {
            font-size: 13px;
            margin-bottom: 6px;
            overflow-wrap: anywhere;
        }

        .review-meta {
            color: var(--muted);
            font-size: 11px;
        }

        .review-reply {
            background: #eef4fb;
            border-radius: 9px;
            padding: 12px;
            margin: 12px 0 0 20px;
            border-left: 3px solid #9bb8d8;
        }

        .review-reply-form {
            margin: 12px 0 0 20px;
        }

        .review-reply-form textarea {
            font-size: 12px;
            border-color: #dce5ef;
        }

        .btn-review {
            background: var(--blue);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 13px;
            font-size: 11px;
            font-weight: 700;
        }

        .btn-review:hover {
            background: var(--navy);
            color: white;
        }

        .btn-fixed {
            background: #e3f5eb;
            color: #21834e;
            border: 1px solid #c8e9d5;
            border-radius: 8px;
            padding: 8px 13px;
            font-size: 11px;
            font-weight: 700;
        }

        @media(max-width: 768px) {
            .navbar {
                padding: 10px 0;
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

            .btn-navbar {
                padding: 8px 11px;
                font-size: 10px;
            }

            .page-header {
                padding: 23px 20px;
            }

            .page-header h3 {
                font-size: 19px;
            }

            .panel {
                padding: 18px;
            }

            .document-page {
                width: 100%;
                min-height: auto;
                padding: 25px 20px;
                margin: 15px auto;
            }
        }

        /* CETAK LAPORAN */
        @media print {
            @page {
                size: A4;
                margin: 0;
            }

            body {
                background: white !important;
                margin: 0;
                padding: 0;
            }

            .navbar,
            .page-header,
            .info-panel,
            .attachment-panel,
            .action-buttons,
            footer,
            .report-heading {
                display: none !important;
            }

            .container {
                width: 100% !important;
                max-width: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .report-panel {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .document-page {
                width: 210mm;
                min-height: 297mm;
                margin: 0;
                padding: 25mm 25mm 25mm 30mm;
                border: none;
                box-shadow: none;
                break-after: page;
                page-break-after: always;
            }

            .document-page:last-child {
                break-after: auto;
                page-break-after: auto;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container main-container d-flex justify-content-between align-items-center">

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

        <a href="{{ route('student.reports.index') }}" class="btn-navbar">
            Daftar Laporan
        </a>

    </div>
</nav>

<div class="container main-container pb-4">

    @php
        $statuses = [
            'draft' => ['Draft', 'status-draft'],
            'submitted' => ['Diajukan', 'status-submitted'],
            'revision' => ['Perlu Revisi', 'status-revision'],
            'approved' => ['Disetujui', 'status-approved'],
        ];

        $status = $statuses[$report->status] ?? [$report->status, 'status-draft'];

        $student = $report->student;
        $schoolSnapshot = $report->school_snapshot ?? [];
    @endphp

    {{-- HEADER LAPORAN --}}
    <div class="page-header">
        <div class="header-content">
            <span class="header-label">
                <i class="bi bi-file-earmark-text me-1"></i>
                DETAIL LAPORAN PKL
            </span>

            <h3 class="mb-2">{{ $report->report_title }}</h3>

            <p class="mb-0">
                Kode laporan: {{ $report->report_code }}
            </p>
        </div>
    </div>

    {{-- INFORMASI LAPORAN --}}
    <div class="panel info-panel mt-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">

            <div class="d-flex align-items-center gap-3">
                <div class="info-icon">
                    <i class="bi bi-info-circle"></i>
                </div>

                <div>
                    <h5 class="section-title mb-1">Informasi Laporan</h5>
                    <p class="section-subtitle mb-0">
                        Informasi umum laporan Praktik Kerja Lapangan.
                    </p>
                </div>
            </div>

            <span class="status-badge {{ $status[1] }}">
                {{ $status[0] }}
            </span>

        </div>

        <hr style="border-color:var(--border);">

        <div class="row g-4">
            <div class="col-md-6">
                <div class="info-label">Judul Laporan</div>
                <div class="info-value">{{ $report->report_title }}</div>
            </div>

            <div class="col-md-6">
                <div class="info-label">Kode Laporan</div>
                <div class="info-value">{{ $report->report_code }}</div>
            </div>

            <div class="col-md-6">
                <div class="info-label">Tempat PKL</div>
                <div class="info-value">{{ $report->company_name ?? '-' }}</div>
            </div>

            <div class="col-md-6">
                <div class="info-label">Tahun Ajaran</div>
                <div class="info-value">{{ $report->school_year ?? '2027' }}</div>
            </div>

            <div class="col-md-12">
                <div class="info-label">Alamat Tempat PKL</div>
                <div class="info-value">{{ $report->company_address ?: '-' }}</div>
            </div>

            <div class="col-md-6">
                <div class="info-label">Tanggal Dibuat</div>
                <div class="info-value">
                    {{ $report->created_at?->format('d-m-Y H:i') ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-label">Terakhir Disimpan</div>
                <div class="info-value">
                    {{ $report->last_saved_at?->format('d-m-Y H:i') ?? '-' }}
                </div>
            </div>
        </div>

    </div>

    {{-- HASIL PEMERIKSAAN GURU --}}
    <div class="panel">

        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="info-icon">
                <i class="bi bi-clipboard-check"></i>
            </div>

            <div>
                <h5 class="section-title mb-1">Hasil Pemeriksaan Guru</h5>
                <p class="section-subtitle mb-0">
                    Keputusan dan catatan pemeriksaan laporan PKL.
                </p>
            </div>
        </div>

        @if($latestSubmission && $latestSubmission->reviews->isNotEmpty())

            @php
                $decisionLabels = [
                    'revision_requested' => 'Perlu Revisi',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                ];

                $latestReview = $latestSubmission->reviews
                    ->sortByDesc('review_number')
                    ->first();
            @endphp

            <div class="review-item">

                <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
                    <strong class="info-value">
                        Keputusan Guru
                    </strong>

                    <span class="status-badge
                        {{ $latestReview->decision === 'approved'
                            ? 'status-approved'
                            : 'status-revision' }}">
                        {{ $decisionLabels[$latestReview->decision] ?? $latestReview->decision }}
                    </span>
                </div>

                <div class="review-meta mb-3">
                    Pemeriksa:
                    {{ $latestReview->reviewer->name ?? 'Guru' }}

                    ·
                    {{ $latestReview->reviewed_at?->format('d-m-Y H:i') ?? '-' }}
                </div>

                <div class="info-label">Catatan Umum Guru</div>

                <p class="info-value mb-0" style="font-weight: 500;">
                    {{ $latestReview->general_comment ?: 'Tidak ada catatan umum.' }}
                </p>

            </div>

 
            <h6 class="section-title mt-4 mb-3">
                Catatan Per Bagian
            </h6>

            @php
                $comments = $latestSubmission->reviews
                    ->sortBy('review_number')
                    ->flatMap(fn($review) => $review->comments)
                    ->whereNull('parent_comment_id')
                    ->sortBy('created_at');
            @endphp

            @forelse($comments as $comment)

                <div class="review-comment">

                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <strong class="info-value">
                            {{ $comment->reportSection->section_title ?? 'Komentar Umum' }}
                        </strong>

                        <span class="review-meta">
                            {{ $comment->commenter->name ?? 'Guru' }}
                        </span>
                    </div>

                    <p class="mt-2">
                        {{ $comment->comment_content }}
                    </p>

                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <span class="review-meta">
                            Jenis: {{ ucfirst($comment->comment_type) }}
                        </span>

                        <span class="review-meta">
                            Status:
                            @switch($comment->resolution_status)
                                @case('open')
                                    Belum diperbaiki
                                    @break
                                @case('student_fixed')
                                    Sudah diperbaiki
                                    @break
                                @case('resolved')
                                    Sudah diperiksa guru
                                    @break
                                @case('reopened')
                                    Perlu diperbaiki kembali
                                    @break
                                @default
                                    {{ $comment->resolution_status }}
                            @endswitch
                        </span>
                    </div>

                    {{-- BALASAN --}}
                    @foreach($comment->replies->sortBy('created_at') as $reply)

                        <div class="review-reply">
                            <strong class="info-value">
                                {{ $reply->commenter->name ?? 'Siswa' }}
                            </strong>

                            <p class="mt-2 mb-1">
                                {{ $reply->comment_content }}
                            </p>

                            <span class="review-meta">
                                {{ $reply->created_at?->format('d-m-Y H:i') }}
                            </span>
                        </div>

                    @endforeach

                    {{-- AKSI SISWA --}}
                    @if(in_array($comment->resolution_status, ['open', 'reopened']))

                        <div class="review-reply-form">

                            <form method="POST"
                                action="{{ route('student.reports.comments.reply', [$report->id, $comment->id]) }}">

                                @csrf

                                <textarea name="comment_content"
                                        class="form-control mb-2"
                                        rows="2"
                                        placeholder="Tulis balasan untuk guru..."
                                        required></textarea>

                                <button type="submit" class="btn-review">
                                    Kirim Balasan
                                </button>

                            </form>

                            <form method="POST"
                                action="{{ route('student.reports.comments.fixed', [$report->id, $comment->id]) }}"
                                class="mt-2">

                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn-fixed">
                                    Tandai Sudah Diperbaiki
                                </button>

                            </form>

                        </div>

                    @elseif($comment->resolution_status === 'student_fixed')

                        <div class="review-reply-form">
                            <span class="review-meta">
                                Kamu sudah menandai komentar ini sebagai diperbaiki.
                                Menunggu pemeriksaan guru.
                            </span>
                        </div>

                    @endif

                </div>

            @empty

                <p class="section-subtitle mb-0">
                    Belum ada komentar dari guru.
                </p>

            @endforelse

        @else

            <p class="section-subtitle mb-0">
                Belum ada hasil pemeriksaan dari guru.
            </p>

        @endif

    </div>

    {{-- ISI LAPORAN --}}
    <div class="panel report-panel">

        <div class="report-heading d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="section-title mb-1">Isi Laporan</h5>
                <p class="section-subtitle mb-0">
                    Tampilan dokumen laporan Praktik Kerja Lapangan.
                </p>
            </div>

            <button type="button"
                    onclick="window.print()"
                    class="btn-outline-custom">
                <i class="bi bi-printer"></i>
                Cetak Laporan
            </button>
        </div>

        @forelse($report->sections->whereNull('parent_id')->sortBy('sequence_number') as $section)

            <div class="document-page">

                {{-- SAMPUL --}}
                @if($section->section_code === 'COVER')

                    <div class="cover-box">
                        <h5>
                            LAPORAN PRAKTIK KERJA LAPANGAN (PKL)
                        </h5>

                        <p class="fw-bold mb-4">
                            DI {{ $report->company_name ?: '[NAMA TEMPAT PKL]' }}
                        </p>

                        <p>Disusun Oleh:</p>

                        <p class="fw-bold mb-1">
                            {{ $student?->full_name ?? '-' }}
                        </p>

                        <p class="mb-1">
                            NISN: {{ $student?->nisn ?? '-' }}
                        </p>

                        <p class="mb-1">
                            Kelas: {{ $student?->class_name ?? '-' }}
                        </p>

                        <p class="mb-4">
                            Konsentrasi Keahlian:
                            {{ $student?->major ?? '-' }}
                        </p>

                        <p class="fw-bold mb-1">
                            {{ $schoolSnapshot['school_name'] ?? 'SMK NEGERI 1 SUNGAI PINANG' }}
                        </p>

                        <p>
                            TAHUN AJARAN {{ $report->school_year ?? '2027' }}
                        </p>
                    </div>

                {{-- IDENTITAS SISWA --}}
                @elseif($section->section_code === 'IDENTITAS_SISWA')

                    <h6 class="document-title">
                        {{ $section->section_title }}
                    </h6>

                    <div class="document-content">
                        <table>
                            <tr>
                                <td width="38%">Nama Lengkap</td>
                                <td>{{ $student?->full_name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>NISN</td>
                                <td>{{ $student?->nisn ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>Kelas</td>
                                <td>{{ $student?->class_name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>Konsentrasi Keahlian</td>
                                <td>{{ $student?->major ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>Tahun Ajaran</td>
                                <td>{{ $report->school_year ?? '2027' }}</td>
                            </tr>
                        </table>
                    </div>

                {{-- LEMBAR PENGESAHAN --}}
                @elseif($section->section_code === 'APPROVAL')

                    <h6 class="document-title">
                        LEMBAR PENGESAHAN
                    </h6>

                    <div class="document-content">
                        <p>
                            Laporan Praktik Kerja Lapangan ini telah dilaksanakan
                            di {{ $report->company_name ?: '[NAMA TEMPAT PKL]' }}.
                        </p>

                        <p>
                            Nama Siswa: {{ $student?->full_name ?? '-' }}<br>
                            NISN: {{ $student?->nisn ?? '-' }}<br>
                            Kelas: {{ $student?->class_name ?? '-' }}<br>
                            Konsentrasi Keahlian: {{ $student?->major ?? '-' }}
                        </p>

                        <p>
                            Sekolah: {{ $schoolSnapshot['school_name'] ?? '-' }}
                        </p>

                        <p>
                            Alamat Instansi: {{ $report->company_address ?: '-' }}
                        </p>

                        <p>
                            Kolom tanggal dan tanda tangan para pengesah
                            akan dilengkapi pada proses pengesahan laporan.
                        </p>

                        <div class="row mt-5 text-center">
                            <div class="col-6">
                                Mengetahui,<br>
                                Pembimbing Sekolah
                                <br><br><br><br>
                                (................................)
                            </div>

                            <div class="col-6">
                                Pembimbing Instansi
                                <br><br><br><br><br>
                                (................................)
                            </div>
                        </div>
                    </div>

                {{-- BAB I, BAB II, BAB III --}}
                @elseif(in_array($section->section_code, ['BAB_I', 'BAB_II', 'BAB_III']))

                    <h6 class="document-title">
                        {{ $section->section_title }}
                    </h6>

                    @php
                        $children = $report->sections
                            ->where('parent_id', $section->id)
                            ->sortBy('sequence_number');
                    @endphp

                    @foreach($children as $child)
                        <div class="mb-4">

                            <h6 class="fw-bold mb-2"
                                style="font-family:'Times New Roman',serif; color:#111;">
                                {{ $child->section_title }}
                            </h6>

                            @if(filled($child->content))
                                <div class="document-content">
                                    {!! $child->content !!}
                                </div>
                            @else
                                <p class="text-muted">
                                    Belum ada isi.
                                </p>
                            @endif

                        </div>
                    @endforeach

                {{-- BAGIAN LAIN --}}
                @else

                    <h6 class="document-title">
                        {{ $section->section_title }}
                    </h6>

                    @if(filled($section->content))
                        <div class="document-content">
                            {!! $section->content !!}
                        </div>
                    @else
                        <p class="text-muted">Belum ada isi.</p>
                    @endif

                @endif

            </div>

        @empty
            <p class="text-muted">Belum ada isi laporan.</p>
        @endforelse

    </div>

    {{-- LAMPIRAN --}}
    <div class="panel attachment-panel">

        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="info-icon">
                <i class="bi bi-paperclip"></i>
            </div>

            <div>
                <h5 class="section-title mb-1">Lampiran</h5>
                <p class="section-subtitle mb-0">
                    Berkas pendukung laporan PKL.
                </p>
            </div>
        </div>

        @forelse($report->attachments->where('is_active', true) as $attachment)

            <div class="attachment-item">
                <div>
                    <div class="attachment-name">
                        {{ $attachment->description ?? $attachment->file_name }}
                    </div>

                    <small class="text-muted">
                        {{ $attachment->file_name }}
                        · {{ number_format($attachment->file_size / 1024, 1) }} KB
                    </small>
                </div>

                <a href="{{ asset('storage/' . $attachment->file_path) }}"
                   target="_blank"
                   class="btn-outline-custom">
                    <i class="bi bi-eye"></i>
                    Lihat Berkas
                </a>
            </div>

        @empty
            <p class="section-subtitle mb-0">
                Belum ada lampiran yang diunggah.
            </p>
        @endforelse

    </div>

    {{-- TOMBOL AKSI --}}
    <div class="action-buttons d-flex justify-content-between flex-wrap gap-2">

        <a href="{{ route('student.reports.index') }}"
           class="btn-outline-custom">
            Kembali
        </a>

        @if(in_array($report->status, ['draft', 'revision']))
            <a href="{{ route('student.reports.editor', $report->id) }}"
               class="btn-primary-custom">
                <i class="bi bi-pencil-square"></i>
                Edit Laporan
            </a>
        @endif

    </div>

    <footer>
        © {{ date('Y') }} RuangPKL — SMK NEGERI 1 SUNGAI PINANG
        <br>
        Platform Laporan Praktik Kerja Lapangan Digital
    </footer>

</div>

</body>
</html>
