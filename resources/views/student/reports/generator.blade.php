
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generator Laporan PKL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <a href="{{ route('student.reports.create') }}"
       class="btn btn-outline-secondary btn-sm mb-3">
        ← Kembali ke Template
    </a>

    <h2 class="fw-bold">Generator Laporan PKL</h2>
    <p class="text-muted">
        Lengkapi informasi laporan berdasarkan template yang dipilih.
    </p>

    <div class="alert alert-primary">
        <strong>Template:</strong>
        {{ $templateVersion->template->template_name }}
        <br>
        <strong>Versi:</strong>
        {{ $templateVersion->version_number }}
    </div>

    <form action="{{ route('student.reports.store') }}" method="POST">
        @csrf

        <input type="hidden" name="template_version_id"
               value="{{ $templateVersion->id }}">

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">A. Identitas Siswa</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input class="form-control"
                               value="{{ $student->full_name }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">NISN</label>
                        <input class="form-control"
                               value="{{ $student->nisn }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kelas</label>
                        <input class="form-control"
                               value="{{ $student->class_name }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Program Keahlian</label>
                        <input class="form-control"
                               value="{{ $student->major }}" readonly>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">B. Identitas Sekolah</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Sekolah</label>
                        <input class="form-control"
                               value="{{ $school->school_name }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">NPSN</label>
                        <input class="form-control"
                               value="{{ $school->npsn }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kepala Sekolah</label>
                        <input class="form-control"
                               value="{{ $school->principal_name }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Alamat Sekolah</label>
                        <input class="form-control"
                               value="{{ $school->address }}" readonly>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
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
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <h4 class="fw-bold mb-3">D. Formulir Isi Laporan</h4>

        @forelse($sections as $section)
            @include('student.reports.partials.section-fields', [
                'section' => $section,
                'depth' => 0
            ])
        @empty
            <div class="alert alert-warning">
                Template ini belum memiliki struktur BAB.
            </div>
        @endforelse

        <div class="d-flex justify-content-between gap-2 my-4">
            <a href="{{ route('student.reports.create') }}"
               class="btn btn-outline-secondary">
                Kembali
            </a>

            <button type="submit" class="btn btn-primary">
                Simpan dan Buat Laporan →
            </button>
        </div>

    </form>
</div>

</body>
</html>
