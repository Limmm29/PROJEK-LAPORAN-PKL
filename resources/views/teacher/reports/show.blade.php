<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan PKL | RuangPKL</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f4f7fb;
            color: #26364a;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #142d4e;
            padding: 25px 20px;
            color: white;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 45px;
            padding: 5px;
        }

        .brand img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .brand-name {
            font-size: 21px;
            font-weight: 800;
        }

        .brand-name span {
            color: #69aaf0;
        }

        .brand-subtitle {
            display: block;
            font-size: 9px;
            color: #a8bad0;
            letter-spacing: 1px;
            margin-top: 3px;
        }

        .menu-title {
            font-size: 11px;
            color: #a8bad0;
            margin: 25px 12px 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            color: #dce8f5;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 9px;
            margin-bottom: 7px;
            font-size: 13px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #285889;
            color: white;
        }

        .logout {
            margin-top: 35px;
            border: none;
            width: 100%;
            padding: 12px;
            border-radius: 9px;
            background: #285889;
            color: white;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 25px 30px;
            border-radius: 17px;
            margin-bottom: 28px;
            gap: 15px;
            box-shadow: 0 4px 18px #142d4e08;
        }

        .topbar h1 {
            font-size: 25px;
            color: #142d4e;
        }

        .topbar p {
            color: #7b899b;
            font-size: 13px;
            margin-top: 7px;
        }

        .profile {
            background: #f4f7fb;
            padding: 12px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            color: #142d4e;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 18px #142d4e08;
            margin-bottom: 23px;
        }

        .card-header {
            color: #142d4e;
            font-size: 17px;
            font-weight: 700;
            padding-bottom: 17px;
            margin-bottom: 20px;
            border-bottom: 1px solid #edf1f6;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 23px;
        }

        .label {
            color: #8290a2;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .value {
            font-weight: 600;
            color: #26364a;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .field-item {
            margin-bottom: 16px;
            padding: 13px 15px;
            background: #f8fafd;
            border-radius: 9px;
        }

        .field-label {
            color: #8290a2;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .field-value {
            color: #26364a;
            font-size: 13px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .btn-back,
        .btn-primary {
            display: inline-block;
            background: #285889;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 17px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn-back:hover,
        .btn-primary:hover {
            background: #142d4e;
            color: white;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #26364a;
            margin-bottom: 9px;
        }

        .form-control,
        .form-select {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #dce4ee;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
            color: #26364a;
            background: white;
            outline: none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #285889;
            box-shadow: 0 0 0 3px #28588918;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .review-item {
            border-left: 3px solid #285889;
            padding: 17px 20px;
            margin-bottom: 18px;
            background: #f8fafd;
            border-radius: 8px;
        }

        .review-item h6 {
            color: #142d4e;
            font-size: 14px;
            margin-bottom: 13px;
        }

        .review-item p {
            font-size: 12px;
            color: #526174;
            line-height: 1.8;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #e1f7eb;
            color: #23834c;
        }

        .alert-danger {
            background: #ffe7e7;
            color: #c34242;
        }

        .alert-info {
            background: #e7f2ff;
            color: #285889;
        }

        .empty {
            color: #9aa5b3;
            font-size: 13px;
        }

        /* DOKUMEN A4 */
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
            overflow-wrap: anywhere;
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

        .cover-box {
            min-height: 245mm;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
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

        .document-page .section-content img {
            max-width: 100%;
            height: auto;
        }

        .document-page .section-content table {
            width: 100%;
            border-collapse: collapse;
        }

        .document-page .section-content td,
        .document-page .section-content th {
            border: 1px solid #222;
            padding: 7px;
        }

        .section-content {
            line-height: 1.8;
            font-size: 13px;
            color: #526174;
            overflow-wrap: anywhere;
        }

        .section-content img {
            max-width: 100%;
            height: auto;
        }

        .section-content table {
            max-width: 100%;
            border-collapse: collapse;
        }

        .section-content td,
        .section-content th {
            border: 1px solid #dce4ee;
            padding: 8px;
        }

        .section-content p {
            margin-bottom: 10px;
        }

        .attachment-item {
            padding: 13px 15px;
            background: #f8fafd;
            border-radius: 9px;
            margin-bottom: 10px;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        footer {
            text-align: center;
            color: #9aa5b3;
            font-size: 11px;
            margin: 25px 0;
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 18px;
            }

            .brand {
                margin-bottom: 15px;
            }

            .menu-title {
                display: none;
            }

            .menu {
                display: flex;
                overflow-x: auto;
                gap: 5px;
            }

            .menu a {
                white-space: nowrap;
                font-size: 11px;
                margin: 0;
            }

            .main {
                margin-left: 0;
                padding: 20px 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                padding: 20px;
            }

            .topbar h1 {
                font-size: 21px;
            }

            .content-card {
                padding: 18px;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 17px;
            }

            .document-page {
                width: 100%;
                min-height: auto;
                padding: 25px 20px;
                margin: 15px auto;
            }

            .cover-box {
                min-height: 600px;
            }
        }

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

            .sidebar,
            .topbar,
            .btn-back,
            .info-panel,
            .attachment-panel,
            .action-buttons,
            footer,
            .report-heading,
            .review-panel,
            .review-form-panel,
            .comment-form-panel,
            .history-panel,
            .field-panel,
            .alert {
                display: none !important;
            }

            .main {
                margin: 0 !important;
                padding: 0 !important;
            }

            .content-card.report-panel {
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

@php
    $snapshot = $submission->reportVersion?->snapshot_data ?? [];

    $sections = collect($snapshot['sections'] ?? [])
        ->sortBy('sequence_number')
        ->values();

    $parentSections = $sections->whereNull('parent_id');

    $fieldValues = collect($snapshot['field_values'] ?? []);

    $student = $submission->report->student;

    $schoolSnapshot = $snapshot['school_snapshot']
        ?? $submission->report->school_snapshot
        ?? [];

    $orderedSections = collect();

    foreach ($parentSections as $parentSection) {
        $orderedSections->push($parentSection);

        foreach ($sections as $childSection) {
            if (($childSection['parent_id'] ?? null) == ($parentSection['id'] ?? null)) {
                $orderedSections->push($childSection);
            }
        }
    }
@endphp

<aside class="sidebar">

    <div class="brand">
        <img src="{{ asset('images/logo.png') }}" alt="Logo RuangPKL">

        <div>
            <div class="brand-name">RUANG<span>PKL</span></div>
            <small class="brand-subtitle">PLATFORM LAPORAN DIGITAL</small>
        </div>
    </div>

    <div class="menu-title">Menu Utama</div>

    <nav class="menu">
        <a href="{{ route('teacher.dashboard') }}">Dashboard</a>
        <a href="{{ route('teacher.students.index') }}">Data Siswa</a>
        <a href="{{ route('teacher.reports.index') }}" class="active">Laporan PKL</a>
        <a href="{{ route('teacher.comments.index') }}">Komentar</a>
        <a href="{{ route('teacher.revisions.index') }}">Revisi</a>
        <a href="{{ route('teacher.approvals.index') }}">Persetujuan</a>
        <a href="{{ route('teacher.notifications.index') }}">Notifikasi</a>
    </nav>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout">Logout</button>
    </form>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Detail Laporan PKL</h1>
            <p>Periksa informasi dan isi laporan siswa bimbingan Anda.</p>
        </div>

        <div class="profile">
            {{ $teacher->full_name }}
        </div>
    </div>

    <div style="margin-bottom: 22px;">
        <a href="{{ route('teacher.reports.index') }}" class="btn-back">
            Kembali ke Laporan
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="padding-left: 20px; margin: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI LAPORAN --}}
    <section class="content-card info-panel">

        <div class="card-header">Informasi Laporan</div>

        <div class="info-grid">

            <div>
                <div class="label">Judul Laporan</div>
                <div class="value">
                    {{ $snapshot['report_title'] ?? '-' }}
                </div>
            </div>

            <div>
                <div class="label">Kode Laporan</div>
                <div class="value">
                    {{ $snapshot['report_code'] ?? '-' }}
                </div>
            </div>

            <div>
                <div class="label">Nama Perusahaan</div>
                <div class="value">
                    {{ $snapshot['company_name'] ?? '-' }}
                </div>
            </div>

            <div>
                <div class="label">Alamat Perusahaan</div>
                <div class="value">
                    {{ $snapshot['company_address'] ?? '-' }}
                </div>
            </div>

            <div>
                <div class="label">Tahun Ajaran</div>
                <div class="value">
                    {{ $snapshot['school_year'] ?? '-' }}
                </div>
            </div>

            <div>
                <div class="label">Nomor Pengiriman</div>
                <div class="value">
                    {{ $submission->submission_number }}
                </div>
            </div>

            <div>
                <div class="label">Nama Siswa</div>
                <div class="value">
                    {{ $student->full_name ?? '-' }}
                </div>
            </div>

            <div>
                <div class="label">Tanggal Pengiriman</div>
                <div class="value">
                    {{ $submission->submitted_at?->format('d M Y H:i') ?? '-' }}
                </div>
            </div>

            <div>
                <div class="label">Status Laporan</div>
                <div class="value">
                    {{ ucfirst(str_replace('_', ' ', $submission->status)) }}
                </div>
            </div>

        </div>

    </section>

    {{-- ISI LAPORAN FORMAT KERTAS --}}
    <section class="content-card report-panel">

        <div class="card-header">
            Isi Laporan
        </div>

        @forelse ($parentSections as $section)

            <div class="document-page">

                {{-- SAMPUL --}}
                @if (($section['section_code'] ?? '') === 'COVER')

                    <div class="cover-box">

                        <h5>
                            LAPORAN PRAKTIK KERJA LAPANGAN (PKL)
                        </h5>

                        <p class="fw-bold mb-4">
                            DI {{ $snapshot['company_name'] ?? '[NAMA TEMPAT PKL]' }}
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
                            TAHUN AJARAN {{ $snapshot['school_year'] ?? '-' }}
                        </p>

                    </div>

                {{-- IDENTITAS SISWA --}}
                @elseif (($section['section_code'] ?? '') === 'IDENTITAS_SISWA')

                    <h6 class="document-title">
                        {{ $section['section_title'] ?? '-' }}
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
                                <td>{{ $snapshot['school_year'] ?? '-' }}</td>
                            </tr>
                        </table>

                    </div>

                {{-- LEMBAR PENGESAHAN --}}
                @elseif (($section['section_code'] ?? '') === 'APPROVAL')

                    <h6 class="document-title">
                        LEMBAR PENGESAHAN
                    </h6>

                    <div class="document-content">

                        <p>
                            Laporan Praktik Kerja Lapangan ini telah dilaksanakan
                            di {{ $snapshot['company_name'] ?? '[NAMA TEMPAT PKL]' }}.
                        </p>

                        <p>
                            Nama Siswa: {{ $student?->full_name ?? '-' }}<br>
                            NISN: {{ $student?->nisn ?? '-' }}<br>
                            Kelas: {{ $student?->class_name ?? '-' }}<br>
                            Konsentrasi Keahlian: {{ $student?->major ?? '-' }}
                        </p>

                        <p>
                            Sekolah:
                            {{ $schoolSnapshot['school_name'] ?? 'SMK NEGERI 1 SUNGAI PINANG' }}
                        </p>

                        <p>
                            Alamat Instansi:
                            {{ $snapshot['company_address'] ?? '-' }}
                        </p>

                        <p>
                            Kolom tanggal dan tanda tangan para pengesah
                            akan dilengkapi pada proses pengesahan laporan.
                        </p>

                        <div style="display:flex; margin-top:60px; text-align:center;">

                            <div style="width:50%;">
                                Mengetahui,<br>
                                Pembimbing Sekolah
                                <br><br><br><br>
                                (................................)
                            </div>

                            <div style="width:50%;">
                                Pembimbing Instansi
                                <br><br><br><br>
                                (................................)
                            </div>

                        </div>

                    </div>

                {{-- BAB I, BAB II, BAB III --}}
                @elseif (in_array($section['section_code'] ?? '', ['BAB_I', 'BAB_II', 'BAB_III']))

                    <h6 class="document-title">
                        {{ $section['section_title'] ?? '-' }}
                    </h6>

                    @php
                        $children = $sections
                            ->where('parent_id', $section['id'] ?? null)
                            ->sortBy('sequence_number');
                    @endphp

                    @foreach ($children as $child)

                        <div style="margin-bottom: 20px;">

                            <h6 style="
                                font-family: 'Times New Roman', serif;
                                color: #111;
                                font-weight: bold;
                                font-size: 12pt;
                                margin-bottom: 10px;
                            ">
                                {{ $child['section_title'] ?? '-' }}
                            </h6>

                            @if (filled($child['content'] ?? null))

                                <div class="document-content">
                                    {!! $child['content'] !!}
                                </div>

                            @else

                                <p style="color:#999;">
                                    Belum ada isi.
                                </p>

                            @endif

                        </div>

                    @endforeach

                {{-- BAGIAN LAIN --}}
                @else

                    <h6 class="document-title">
                        {{ $section['section_title'] ?? '-' }}
                    </h6>

                    @if (filled($section['content'] ?? null))

                        <div class="document-content">
                            {!! $section['content'] !!}
                        </div>

                    @else

                        <p style="color:#999;">
                            Belum ada isi.
                        </p>

                    @endif

                @endif

            </div>

        @empty

            <p class="empty">
                Isi snapshot laporan belum tersedia.
            </p>

        @endforelse

    </section>

    {{-- DATA ISIAN LAPORAN --}}
    <section class="content-card field-panel">

        <div class="card-header">Data Isian Laporan</div>

        @forelse ($fieldValues as $field)

            <div class="field-item">

                <div class="field-label">
                    ID Field: {{ $field['template_field_id'] ?? '-' }}
                </div>

                <div class="field-value">
                    {{ $field['field_value'] ?? '-' }}
                </div>

            </div>

        @empty

            <p class="empty">Belum ada data isian formulir.</p>

        @endforelse

    </section>

    {{-- LAMPIRAN --}}
    @if (!empty($snapshot['attachments']))

        <section class="content-card attachment-panel">

            <div class="card-header">Lampiran Laporan</div>

            @foreach ($snapshot['attachments'] as $attachment)

                <div class="attachment-item">
                    {{ $attachment['file_name'] ?? $attachment['original_name'] ?? 'Lampiran' }}
                </div>

            @endforeach

        </section>

    @endif

    {{-- CATATAN PENGIRIMAN --}}
    <section class="content-card">

        <div class="card-header">Catatan dari Siswa</div>

        <div class="section-content">
            {{ $submission->submission_note ?: 'Tidak ada catatan.' }}
        </div>

    </section>

    {{-- FORM PEMERIKSAAN --}}
    <section class="content-card review-form-panel">

        <div class="card-header">Pemeriksaan Laporan</div>

        @if (in_array($submission->status, ['approved', 'rejected']))

            <div class="alert alert-info" style="margin-bottom: 0;">
                Laporan ini sudah mendapatkan keputusan akhir.
            </div>

        @else

            <form action="{{ route('teacher.reports.review', $submission->id) }}"
                  method="POST">

                @csrf

                <div class="form-group">

                    <label class="form-label">
                        Keputusan Pemeriksaan
                    </label>

                    <select name="decision" class="form-select" required>
                        <option value="">-- Pilih Keputusan --</option>
                        <option value="revision_requested">Meminta Revisi</option>
                        <option value="approved">Menyetujui Laporan</option>
                        <option value="rejected">Menolak Laporan</option>
                    </select>

                </div>

                <div class="form-group">

                    <label class="form-label">Catatan Umum Guru</label>

                    <textarea name="general_comment"
                              class="form-control"
                              rows="4"
                              placeholder="Tuliskan catatan pemeriksaan laporan..."></textarea>

                </div>

                <button type="submit" class="btn-primary">
                    Simpan Hasil Pemeriksaan
                </button>

            </form>

        @endif

    </section>

    {{-- FORM KOMENTAR --}}
    <section class="content-card comment-form-panel">

        <div class="card-header">Komentar Guru</div>

        @if (in_array($submission->status, ['approved', 'rejected']))

            <div class="alert alert-info" style="margin-bottom: 0;">
                Komentar tidak dapat ditambahkan karena laporan sudah mendapatkan keputusan akhir.
            </div>

        @else

            <form action="{{ route('teacher.reports.review.comments', $submission->id) }}"
                  method="POST">

                @csrf

                <div class="form-group">

                    <label class="form-label">Bagian Laporan</label>

                    <select name="report_section_id" class="form-select">

                        <option value="">Komentar Umum</option>

                        @foreach ($orderedSections as $section)

                            <option value="{{ $section['id'] }}"
                                {{ old('report_section_id') == $section['id'] ? 'selected' : '' }}>

                                {{ !empty($section['parent_id']) ? '— ' : '' }}
                                {{ $section['section_title'] ?? 'Bagian tanpa judul' }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="form-group">

                    <label class="form-label">Jenis Komentar</label>

                    <select name="comment_type" class="form-select" required>
                        <option value="">-- Pilih Jenis Komentar --</option>
                        <option value="general">Komentar Umum</option>
                        <option value="correction">Koreksi</option>
                        <option value="suggestion">Saran Perbaikan</option>
                    </select>

                </div>

                <div class="form-group">

                    <label class="form-label">Isi Komentar</label>

                    <textarea name="comment_content"
                              class="form-control"
                              rows="4"
                              placeholder="Tuliskan komentar untuk siswa..."
                              required>{{ old('comment_content') }}</textarea>

                </div>

                <button type="submit" class="btn-primary">
                    Kirim Komentar
                </button>

            </form>

        @endif

    </section>

    {{-- RIWAYAT PEMERIKSAAN --}}
    <section class="content-card history-panel">

        <div class="card-header">Riwayat Pemeriksaan</div>

        @forelse ($submission->reviews()->with(['reviewer', 'comments.commenter'])->orderBy('review_number')->get() as $review)

            <div class="review-item">

                <h6>
                    Pemeriksaan ke-{{ $review->review_number }}
                </h6>

                <p>
                    <strong>Guru:</strong>
                    {{ $review->reviewer->name ?? '-' }}
                </p>

                <p>
                    <strong>Keputusan:</strong>
                    {{ ucfirst(str_replace('_', ' ', $review->decision ?? 'Belum ada')) }}
                </p>

                <p>
                    <strong>Tanggal:</strong>
                    {{ $review->reviewed_at?->format('d M Y H:i') ?? '-' }}
                </p>

                <p>
                    <strong>Catatan:</strong>
                    {{ $review->general_comment ?: 'Tidak ada catatan.' }}
                </p>

                @foreach ($review->comments as $comment)

                    <div style="border-top: 1px solid #e3eaf2; padding-top: 12px; margin-top: 12px;">

                        <strong style="font-size: 12px;">
                            {{ $comment->commenter->name ?? 'Pengguna' }}
                        </strong>

                        <small style="color: #8290a2;">
                            ({{ $comment->comment_type }})
                        </small>

                        <p style="margin-top: 7px;">
                            {{ $comment->comment_content }}
                        </p>

                    </div>

                @endforeach

            </div>

        @empty

            <p class="empty">Belum ada riwayat pemeriksaan.</p>

        @endforelse

    </section>

    <footer>
        RuangPKL — SMK NEGERI 1 SUNGAI PINANG
    </footer>

</main>

</body>
</html>
