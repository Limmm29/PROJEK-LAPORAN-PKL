
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan | RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #142d4e;
            --blue: #1e5b99;
            --background: #f4f7fb;
        }

        body {
            background: var(--background);
            color: var(--navy);
            font-family: "Segoe UI", sans-serif;
        }

        .navbar {
            background: white;
            padding: 14px 0;
            box-shadow: 0 4px 25px rgba(20,45,78,.07);
        }

        .brand {
            color: var(--navy);
            font-size: 21px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand small {
            display: block;
            color: #8293a8;
            font-size: 9px;
            letter-spacing: 1.5px;
        }

        .page-header {
            background: linear-gradient(120deg, #142d4e, #1e5b99);
            border-radius: 18px;
            padding: 30px;
            color: white;
            margin-top: 30px;
        }

        .panel {
            background: white;
            border: 1px solid #e7edf5;
            border-radius: 15px;
            padding: 24px;
            box-shadow: 0 5px 20px rgba(20,45,78,.04);
            margin-bottom: 20px;
        }

        .section-title {
            color: var(--navy);
            font-weight: 800;
            padding-bottom: 12px;
            border-bottom: 1px solid #e7edf5;
            margin-bottom: 18px;
        }

        .info-label {
            color: #8293a8;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .info-value {
            font-weight: 600;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .content-box {
            background: #f8fafd;
            border: 1px solid #e7edf5;
            border-radius: 10px;
            padding: 16px;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            font-size: 14px;
            line-height: 1.8;
        }

        .cover-box {
            background: white;
            border: 1px solid #dce4ee;
            border-radius: 10px;
            padding: 45px 25px;
            text-align: center;
            line-height: 1.9;
        }

        .cover-box h5 {
            font-weight: 800;
            margin-bottom: 25px;
        }

        .status-badge {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 11px;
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

        .btn-primary-custom {
            background: var(--blue);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 10px 18px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .btn-primary-custom:hover {
            background: var(--navy);
            color: white;
        }

        .attachment-item {
            border: 1px solid #e7edf5;
            border-radius: 10px;
            padding: 14px;
            margin-bottom: 10px;
        }

        footer {
            color: #8293a8;
            font-size: 12px;
            text-align: center;
            padding: 25px 0;
        }

        @media(max-width:576px) {
            .panel {
                padding: 17px;
            }

            .cover-box {
                padding: 30px 15px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container">
        <a class="brand" href="{{ route('student.dashboard') }}">
            RUANG<span style="color:#1e5b99;">PKL</span>
            <small>PLATFORM LAPORAN DIGITAL</small>
        </a>

        <a href="{{ route('student.reports.index') }}"
           class="btn btn-sm btn-outline-primary">
            Daftar Laporan
        </a>
    </div>
</nav>

<div class="container pb-4">

    @php
        $statuses = [
            'draft' => ['Draft', 'status-draft'],
            'submitted' => ['Diajukan', 'status-submitted'],
            'revision' => ['Perlu Revisi', 'status-revision'],
            'approved' => ['Disetujui', 'status-approved'],
        ];

        $status = $statuses[$report->status] ?? [$report->status, 'status-draft'];

        $student = $report->student;
        $fieldValues = $report->fieldValues->keyBy('template_field_id');
        $schoolSnapshot = $report->school_snapshot ?? [];
    @endphp

    <div class="page-header">
        <span class="badge bg-light text-primary mb-3">
            DETAIL LAPORAN PKL
        </span>

        <h3 class="fw-bold mb-2">{{ $report->report_title }}</h3>

        <p class="mb-0 text-white-50">
            Kode laporan: {{ $report->report_code }}
        </p>
    </div>

    {{-- INFORMASI LAPORAN --}}
    <div class="panel mt-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h5 class="fw-bold mb-2">Informasi Laporan</h5>
                <p class="text-muted small mb-0">
                    Informasi umum laporan Praktik Kerja Lapangan.
                </p>
            </div>

            <span class="status-badge {{ $status[1] }}">
                {{ $status[0] }}
            </span>
        </div>

        <hr>

        <div class="row g-3">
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

    {{-- ISI LAPORAN --}}
    <div class="panel">
        <h5 class="section-title">Isi Laporan</h5>

        @forelse($report->sections->whereNull('parent_id')->sortBy('sequence_number') as $section)

            <div class="mb-4">

                {{-- SAMPUL --}}
                @if($section->section_code === 'COVER')
                    <h6 class="fw-bold mb-3">{{ $section->section_title }}</h6>

                    <div class="cover-box">
                        <h5>
                            LAPORAN PRAKTIK KERJA LAPANGAN (PKL)
                        </h5>

                        <p class="fw-semibold mb-4">
                            DI {{ $report->company_name ?: '[NAMA TEMPAT PKL]' }}
                        </p>

                        <p class="mb-2">Disusun Oleh:</p>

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

                        <p class="mb-0">
                            TAHUN AJARAN {{ $report->school_year ?? '2027' }}
                        </p>
                    </div>

                {{-- IDENTITAS SISWA --}}
                @elseif($section->section_code === 'IDENTITAS_SISWA')
                    <h6 class="fw-bold mb-3">{{ $section->section_title }}</h6>

                    <div class="content-box">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="info-label">Nama Lengkap</div>
                                <div class="info-value">{{ $student?->full_name ?? '-' }}</div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-label">NISN</div>
                                <div class="info-value">{{ $student?->nisn ?? '-' }}</div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-label">Kelas</div>
                                <div class="info-value">{{ $student?->class_name ?? '-' }}</div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-label">Konsentrasi Keahlian</div>
                                <div class="info-value">{{ $student?->major ?? '-' }}</div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-label">Tahun Ajaran</div>
                                <div class="info-value">{{ $report->school_year ?? '2027' }}</div>
                            </div>
                        </div>
                    </div>

                {{-- LEMBAR PENGESAHAN --}}
                @elseif($section->section_code === 'APPROVAL')
                    <h6 class="fw-bold mb-3">{{ $section->section_title }}</h6>

                    <div class="content-box">
                        <h6 class="fw-bold text-center mb-3">
                            LEMBAR PENGESAHAN
                        </h6>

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

                        <p class="text-muted small mb-0">
                            Kolom tanggal dan tanda tangan para pengesah
                            akan dilengkapi pada proses pengesahan laporan.
                        </p>
                    </div>

                
                
                {{-- BAB I, BAB II, BAB III --}}
                @elseif(in_array($section->section_code, ['BAB_I', 'BAB_II', 'BAB_III']))
                    <h6 class="fw-bold mb-3">{{ $section->section_title }}</h6>

                    @php
                        $children = $report->sections
                            ->where('parent_id', $section->id)
                            ->sortBy('sequence_number');
                    @endphp

                    @foreach($children as $child)
                        <div class="mb-4 ms-md-3">
                            <h6 class="fw-semibold text-primary mb-2">
                                {{ $child->section_title }}
                            </h6>

                            @if(filled($child->content))
                                <div class="content-box">
                                    {!! $child->content !!}
                                </div>
                            @else
                                <p class="text-muted small">Belum ada isi.</p>
                            @endif
                        </div>
                    @endforeach

                {{-- BAGIAN LAIN --}}
                @else
                    <h6 class="fw-bold mb-3">{{ $section->section_title }}</h6>

                    @if(filled($section->content))
                        <div class="content-box">
                            {{ $section->content }}
                        </div>
                    @endif
                @endif
            </div>

            <hr>

        @empty
            <p class="text-muted">Belum ada isi laporan.</p>
        @endforelse
    </div>

    {{-- LAMPIRAN --}}
    <div class="panel">
        <h5 class="section-title">Lampiran</h5>

        @forelse($report->attachments->where('is_active', true) as $attachment)
            <div class="attachment-item d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <div class="fw-semibold">
                        {{ $attachment->description ?? $attachment->file_name }}
                    </div>

                    <small class="text-muted">
                        {{ $attachment->file_name }}
                        · {{ number_format($attachment->file_size / 1024, 1) }} KB
                    </small>
                </div>

                <a href="{{ asset('storage/' . $attachment->file_path) }}"
                   target="_blank"
                   class="btn btn-sm btn-outline-primary">
                    Lihat Berkas
                </a>
            </div>
        @empty
            <p class="text-muted small mb-0">
                Belum ada lampiran yang diunggah.
            </p>
        @endforelse
    </div>

    <div class="d-flex justify-content-between flex-wrap gap-2">
        <a href="{{ route('student.reports.index') }}"
           class="btn btn-outline-secondary">
            ← Kembali
        </a>

        @if($report->status === 'draft')
            <a href="{{ route('student.reports.editor', $report->id) }}"
               class="btn-primary-custom">
                Edit Laporan →
            </a>
        @endif
    </div>

    <footer>
        © {{ date('Y') }} RuangPKL — SMK NEGERI 1 SUNGAI PINANG
    </footer>

</div>

</body>
</html>
