
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generator Laporan PKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            color: #142d4e;
            font-family: "Segoe UI", sans-serif;
        }

        .page-title {
            color: #142d4e;
            font-weight: 800;
        }

        .section-card {
            background: white;
            border: 1px solid #e5ebf3;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(20,45,78,.04);
        }

        .form-label {
            color: #263d59;
            font-size: 13px;
            font-weight: 600;
        }

        .form-control, .form-select {
            border: 1px solid #dce4ee;
            border-radius: 9px;
            padding: 11px 13px;
            font-size: 13px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #1e5b99;
            box-shadow: 0 0 0 3px rgba(30,91,153,.10);
        }

        .report-accordion .accordion-item {
            border: 1px solid #e5ebf3;
            border-radius: 12px !important;
            margin-bottom: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(20,45,78,.04);
        }

        .report-accordion .accordion-button {
            background: white;
            color: #142d4e;
            font-weight: 700;
            padding: 19px 22px;
            box-shadow: none;
        }

        .report-accordion .accordion-button:not(.collapsed) {
            background: #eaf2fb;
            color: #1e5b99;
        }

        .report-accordion .accordion-button:focus {
            box-shadow: none;
        }

        .report-accordion .accordion-body {
            padding: 20px;
            background: white;
        }

        .status-auto {
            background: #e8f5ee;
            color: #198754;
        }

        .status-input {
            background: #eaf2fb;
            color: #1e5b99;
        }

        .status-upload {
            background: #fff3cd;
            color: #856404;
        }

        .info-box {
            background: #f4f7fb;
            border: 1px solid #e5ebf3;
            border-radius: 10px;
            padding: 16px;
        }

        .upload-item {
            border: 1px solid #e5ebf3;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 12px;
        }

        .btn-primary {
            background: #1e5b99;
            border-color: #1e5b99;
        }

        .btn-primary:hover {
            background: #142d4e;
            border-color: #142d4e;
        }

        /* Judul utama halaman */
        .page-title {
            text-transform: uppercase;
        }

        /* Judul bagian formulir */
        .section-card h5,
        .accordion-button,
        .accordion-body > h5,
        .accordion-body > h6 {
            text-transform: uppercase;
        }

        /* Judul BAB dan subbab dari template */
        .report-accordion .accordion-button {
            text-transform: uppercase;
        }

        /* Judul formulir dan informasi AI */
        .ai-info-card strong {
            text-transform: uppercase;
        }
        @media(max-width:576px) {
            .section-card .card-body {
                padding: 18px !important;
            }

            .report-accordion .accordion-button {
                padding: 16px;
                font-size: 14px;
            }

            .report-accordion .accordion-body {
                padding: 15px;
            }
        }

        .ai-info-card {
            background: linear-gradient(135deg, #eaf2fb, #f7faff);
            border: 1px solid #dce8f5;
            border-radius: 14px;
            padding: 22px;
        }

        .method-label {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .ai-label {
            background: #e8f1ff;
            color: #1e5b99;
        }

        .manual-label {
            background: #e8f5ee;
            color: #198754;
        }
    </style>
</head>

<body>

<div class="container py-4">

    <a href="{{ route('student.reports.create') }}"
       class="btn btn-outline-secondary btn-sm mb-3">
        Kembali ke Template
    </a>

    <h2 class="page-title">Penyusunan Laporan PKL</h2>

    @if($method === 'ai')
        <span class="method-label ai-label">
            <i class="bi bi-stars"></i> MODE AI
        </span>

        <p class="text-muted mt-2">
            Masukkan informasi pengalaman PKL kamu sebagai bahan
            penyusunan draf laporan dengan bantuan AI.
        </p>
    @else
        <span class="method-label manual-label">
            MODE MANUAL
        </span>

        <p class="text-muted mt-2">
            Susun laporan PKL secara mandiri menggunakan formulir
            yang mengikuti panduan sekolah.
        </p>
    @endif

    <div class="alert alert-primary border-0 shadow-sm">
        <strong>Template:</strong>
        {{ $templateVersion->template->template_name }}
        <br>
        <strong>Versi:</strong>
        {{ $templateVersion->version_number }}
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang kamu masukkan.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($method === 'manual')

        <div class="card section-card mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Informasi Laporan</h5>

                <form action="{{ route('student.reports.generate.manual', $templateVersion->id) }}"
                    method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Judul Laporan PKL</label>
                        <input type="text" name="report_title" class="form-control"
                            value="{{ old('report_title') }}" required maxlength="200">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Tempat PKL</label>
                        <input type="text" name="company_name" class="form-control"
                            value="{{ old('company_name') }}" required maxlength="200">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Tempat PKL</label>
                        <textarea name="company_address" class="form-control" rows="3">{{ old('company_address') }}</textarea>
                    </div>

                    <input type="hidden" name="school_year" value="2027">

                    <button type="submit" class="btn btn-primary w-100">
                        Mulai Menyusun Laporan
                    </button>
                </form>
            </div>
        </div>

    @else

    <form action="{{ route('student.reports.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <input type="hidden"
            name="template_version_id"
            value="{{ $templateVersion->id }}">

        <input type="hidden"
            name="method"
            value="{{ $method }}">

        {{-- A. IDENTITAS SISWA --}}
        <div class="card section-card mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">A. Identitas Siswa</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input class="form-control"
                               value="{{ $student->full_name }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">NISN</label>
                        <input class="form-control"
                               value="{{ $student->nisn }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kelas</label>
                        <input class="form-control"
                               value="{{ $student->class_name }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Program Keahlian</label>
                        <input class="form-control"
                               value="{{ $student->major }}"
                               readonly>
                    </div>
                </div>

                <div class="mt-3">
                    <span class="badge status-auto">Terisi otomatis</span>
                    <small class="text-muted ms-1">
                        Data diambil dari profil siswa.
                    </small>
                </div>

            </div>
        </div>

        {{-- B. IDENTITAS SEKOLAH --}}
        <div class="card section-card mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">B. Identitas Sekolah</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Sekolah</label>
                        <input class="form-control"
                               value="{{ $school->school_name }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">NPSN</label>
                        <input class="form-control"
                               value="{{ $school->npsn }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kepala Sekolah</label>
                        <input class="form-control"
                               value="{{ $school->principal_name }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Alamat Sekolah</label>
                        <input class="form-control"
                               value="{{ $school->address }}"
                               readonly>
                    </div>
                </div>

                <div class="mt-3">
                    <span class="badge status-auto">Terisi otomatis</span>
                </div>

            </div>
        </div>

        {{-- C. INFORMASI LAPORAN --}}
        <div class="card section-card mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">C. Informasi Laporan</h5>

                <label class="form-label">Judul Laporan PKL</label>

                <input type="text"
                       name="report_title"
                       class="form-control"
                       value="{{ old('report_title') }}"
                       placeholder="Masukkan judul laporan"
                       maxlength="200"
                       required>

                @error('report_title')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror

                <div class="mt-3">
                    <label class="form-label">Nama Tempat PKL</label>
                    <input type="text"
                        name="company_name"
                        id="company_name"
                        class="form-control"
                        value="{{ old('company_name') }}"
                        placeholder="Contoh: PT Maju Bersama"
                        maxlength="200"
                        required>

                    @error('company_name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-3">
                    <label class="form-label">Alamat Tempat PKL</label>
                    <textarea name="company_address"
                            class="form-control"
                            rows="3"
                            placeholder="Masukkan alamat lengkap tempat PKL">{{ old('company_address') }}</textarea>

                    @error('company_address')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-3">
                    <label class="form-label">Tahun Ajaran</label>
                    <input type="text"
                        name="school_year"
                        class="form-control"
                        value="{{ old('school_year', '2027') }}"
                        readonly>
                    <small class="text-muted">
                        Tahun ajaran diatur otomatis oleh sistem.
                    </small>
                </div>

            </div>
        </div>

        {{-- INFORMASI DASAR UNTUK AI --}}
        @if($method === 'ai')

            <div class="card section-card mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-2">
                        Informasi Dasar Penyusunan AI
                    </h5>

                    <p class="text-muted small">
                        Ceritakan pengalaman PKL kamu agar draf laporan
                        sesuai dengan kegiatan yang benar-benar dilakukan.
                    </p>

                    <div class="ai-info-card mb-3">
                        <strong>Petunjuk:</strong>
                        <p class="small mb-0 mt-1">
                            Berikan informasi yang jelas dan sesuai pengalaman.
                            Jangan memasukkan kegiatan yang tidak pernah dilakukan.
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bidang Pekerjaan</label>
                        <input type="text"
                            name="ai_job_field"
                            class="form-control"
                            value="{{ old('ai_job_field') }}"
                            placeholder="Contoh: Administrasi perkantoran">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kegiatan Selama PKL</label>
                        <textarea name="ai_activities"
                                class="form-control"
                                rows="5"
                                placeholder="Ceritakan kegiatan yang kamu lakukan selama PKL...">{{ old('ai_activities') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alat atau Aplikasi yang Digunakan</label>
                        <textarea name="ai_tools"
                                class="form-control"
                                rows="3"
                                placeholder="Contoh: Microsoft Word, Excel, mesin fotokopi...">{{ old('ai_tools') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hasil Pekerjaan</label>
                        <textarea name="ai_results"
                                class="form-control"
                                rows="4"
                                placeholder="Ceritakan hasil pekerjaan yang kamu peroleh...">{{ old('ai_results') }}</textarea>
                    </div>

                    <div>
                        <label class="form-label">Informasi Tambahan</label>
                        <textarea name="ai_additional_info"
                                class="form-control"
                                rows="3"
                                placeholder="Informasi lain yang ingin dimasukkan ke laporan...">{{ old('ai_additional_info') }}</textarea>
                    </div>

                </div>
            </div>

        @endif

        {{-- D. ISI LAPORAN --}}
        <div class="mb-3">
            <h4 class="fw-bold mb-1">D. Formulir Isi Laporan</h4>
            <p class="text-muted small">
                Bagian otomatis hanya menampilkan informasi.
                Bagian lainnya dapat kamu isi atau unggah sesuai panduan.
            </p>
        </div>

        <div class="accordion report-accordion" id="reportAccordion">

            @forelse($sections as $section)

                <div class="accordion-item">

                    <h2 class="accordion-header"
                        id="heading{{ $section->id }}">

                        <button
                            class="accordion-button {{ $loop->first ? '' : 'collapsed' }}"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#section{{ $section->id }}"
                            aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                            aria-controls="section{{ $section->id }}">

                            {{ $section->section_title }}

                        </button>
                    </h2>

                    <div
                        id="section{{ $section->id }}"
                        class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                        aria-labelledby="heading{{ $section->id }}"
                        data-bs-parent="#reportAccordion">

                        <div class="accordion-body">

                            {{-- SAMPUL --}}
                            @if($section->section_code === 'COVER')

                                <span class="badge status-auto mb-3">
                                    Dibuat otomatis
                                </span>

                                <div class="info-box">
                                    <h5 class="fw-bold text-center mb-3">
                                        LAPORAN PRAKTIK KERJA LAPANGAN
                                    </h5>

                                    <p class="text-center mb-2">
                                        DI {{ old('company_name', '[NAMA TEMPAT PKL]') }}
                                    </p>

                                    <p class="text-center text-muted small">
                                        Disusun oleh:
                                    </p>

                                    <h6 class="text-center fw-bold">
                                        {{ $student->full_name }}
                                    </h6>

                                    <p class="text-center mb-1">
                                        NISN: {{ $student->nisn }}
                                    </p>

                                    <p class="text-center mb-1">
                                        Kelas: {{ $student->class_name }}
                                    </p>

                                    <p class="text-center mb-1">
                                        Program Keahlian: {{ $student->major }}
                                    </p>

                                    <p class="text-center mt-3 mb-1">
                                        {{ $school->school_name }}
                                    </p>

                                    <p class="text-center mb-0">
                                        TAHUN AJARAN {{ old('school_year', '2027') }}
                                    </p>
                                </div>

                                <small class="text-muted d-block mt-3">
                                    Sampul akan disusun dari identitas siswa,
                                    judul laporan, dan informasi tempat PKL.
                                    Nama tempat PKL dapat dilengkapi pada
                                    bagian Profil Tempat PKL.
                                </small>

                            {{-- IDENTITAS SISWA --}}
                            @elseif($section->section_code === 'IDENTITAS_SISWA')

                                <span class="badge status-auto mb-3">
                                    Terisi otomatis
                                </span>

                                <div class="info-box">
                                    <p class="mb-2">
                                        <strong>Nama:</strong>
                                        {{ $student->full_name }}
                                    </p>
                                    <p class="mb-2">
                                        <strong>NISN:</strong>
                                        {{ $student->nisn }}
                                    </p>
                                    <p class="mb-2">
                                        <strong>Kelas:</strong>
                                        {{ $student->class_name }}
                                    </p>
                                    <p class="mb-0">
                                        <strong>Program Keahlian:</strong>
                                        {{ $student->major }}
                                    </p>
                                </div>

                            {{-- LEMBAR PENGESAHAN --}}
                            @elseif($section->section_code === 'APPROVAL')

                                <span class="badge status-auto mb-3">
                                    Sebagian otomatis
                                </span>

                                <div class="info-box">
                                    <h6 class="fw-bold">
                                        Lembar Pengesahan
                                    </h6>

                                    <p class="small text-muted mb-2">
                                        Lembar pengesahan akan memuat
                                        identitas siswa dan sekolah secara
                                        otomatis.
                                    </p>

                                    <p class="small text-muted mb-0">
                                        Nama tempat PKL, pembimbing sekolah,
                                        pembimbing instansi, ketua panitia PKL,
                                        dan kepala program keahlian akan
                                        dilengkapi sesuai data dan proses
                                        pengesahan yang tersedia.
                                    </p>
                                </div>

                            {{-- KATA PENGANTAR --}}
                            @elseif($section->section_code === 'PREFACE')

                                <span class="badge status-input mb-3">
                                    Diisi siswa
                                </span>

                                <label class="form-label">
                                    Isi Kata Pengantar
                                </label>

                                <textarea
                                    name="section_contents[{{ $section->id }}]"
                                    class="form-control"
                                    rows="10"
                                    maxlength="50000"
                                    placeholder="Tuliskan kata pengantar laporan PKL di sini...">{{ old('section_contents.'.$section->id) }}</textarea>

                                @error('section_contents.'.$section->id)
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror

                            {{-- DAFTAR ISI --}}
                            @elseif($section->section_code === 'TOC')

                                <span class="badge status-auto mb-3">
                                    Dibuat otomatis
                                </span>

                                <div class="info-box">
                                    <p class="mb-2">
                                        Daftar isi akan dibuat berdasarkan
                                        struktur laporan.
                                    </p>

                                    <p class="small text-muted mb-0">
                                        Nomor halaman akan disesuaikan
                                        secara otomatis ketika laporan
                                        diekspor menjadi PDF.
                                    </p>
                                </div>

                            {{-- BAB I, BAB II, BAB III --}}
                            @elseif(in_array($section->section_code, [
                                'BAB_I',
                                'BAB_II',
                                'BAB_III'
                            ]))

                                <span class="badge status-input mb-3">
                                    Diisi siswa
                                </span>

                                @if(
                                    $section->fields->where('is_active', true)->isNotEmpty()
                                    || $section->children->isNotEmpty()
                                )

                                    @include('student.reports.partials.section-fields', [
                                        'section' => $section,
                                        'depth' => 0
                                    ])

                                @else

                                    <div class="alert alert-warning mb-0">
                                        Bagian ini belum memiliki kolom isian.
                                        Periksa kembali pengaturan field template.
                                    </div>

                                @endif

                            {{-- DAFTAR PUSTAKA --}}
                            @elseif($section->section_code === 'BIBLIOGRAPHY')

                                <span class="badge status-input mb-3">
                                    Opsional
                                </span>

                                <label class="form-label">
                                    Daftar Pustaka
                                </label>

                                <textarea
                                    name="section_contents[{{ $section->id }}]"
                                    class="form-control"
                                    rows="8"
                                    maxlength="50000"
                                    placeholder="Tuliskan sumber buku, jurnal, website, atau referensi lainnya...">{{ old('section_contents.'.$section->id) }}</textarea>

                                @error('section_contents.'.$section->id)
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <small class="text-muted d-block mt-2">
                                    Bagian ini boleh dikosongkan apabila
                                    tidak menggunakan referensi tambahan.
                                </small>

                            {{-- LAMPIRAN --}}
                            @elseif($section->section_code === 'APPENDIX')

                                <span class="badge status-upload mb-3">
                                    Unggah berkas
                                </span>

                                <p class="text-muted small">
                                    Unggah dokumen pendukung kegiatan PKL.
                                    Format JPG, JPEG, PNG, PDF, DOC, dan DOCX.
                                    Maksimal 10 MB per berkas.
                                </p>

                                @php
                                    $attachmentTypes = [
                                        0 => 'Daftar Hadir PKL',
                                        1 => 'Foto Kegiatan PKL',
                                        2 => 'Jurnal Kegiatan PKL',
                                        3 => 'Lembar Monitoring Pembimbing',
                                        4 => 'Lembar Bimbingan Laporan',
                                        5 => 'Sertifikat PKL'
                                    ];
                                @endphp

                                @foreach($attachmentTypes as $index => $type)

                                    <div class="upload-item">

                                        <label class="form-label">
                                            {{ $type }}
                                        </label>

                                        <input
                                            type="hidden"
                                            name="attachment_descriptions[{{ $index }}]"
                                            value="{{ $type }}">

                                        <input
                                            type="file"
                                            name="attachments[{{ $index }}]"
                                            class="form-control"
                                            accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">

                                        @error('attachments.'.$index)
                                            <div class="text-danger small mt-1">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                @endforeach

                            {{-- BAGIAN LAIN --}}
                            @else

                                @if(
                                    $section->fields->where('is_active', true)->isNotEmpty()
                                    || $section->children->isNotEmpty()
                                )

                                    @include('student.reports.partials.section-fields', [
                                        'section' => $section,
                                        'depth' => 0
                                    ])

                                @else

                                    <p class="text-muted small mb-0">
                                        Belum ada kolom isian untuk bagian ini.
                                    </p>

                                @endif

                            @endif

                        </div>
                    </div>
                </div>

            @empty

                <div class="alert alert-warning">
                    Template ini belum memiliki struktur laporan.
                </div>

            @endforelse

        </div>

        {{-- TOMBOL --}}
        <div class="d-flex justify-content-between gap-2 my-4">

            <a href="{{ route('student.reports.create') }}"
               class="btn btn-outline-secondary">
                Kembali
            </a>

            <button type="submit" class="btn btn-primary">
                Simpan dan Buat Laporan 
            </button>

        </div>

    </form>

@endif

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
