
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generator Laporan PKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <!-- Header -->
    <div class="mb-4">
        <a href="{{ route('student.reports.create') }}"
           class="btn btn-outline-secondary btn-sm mb-3">
            ← Kembali ke Template
        </a>

        <h2 class="fw-bold">Generator Laporan PKL</h2>
        <p class="text-muted">
            Lengkapi informasi berikut untuk mempersiapkan laporan PKL.
        </p>
    </div>

    <!-- Template Terpilih -->
    <div class="alert alert-primary border-0">
        <strong>Template terpilih:</strong>
        {{ $templateName }}
    </div>

    <form>

        <!-- Identitas Siswa -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">A. Identitas Siswa</h5>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="student_name"
                               class="form-control"
                               placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">NISN</label>
                        <input type="text" name="nisn"
                               class="form-control"
                               placeholder="Masukkan NISN">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kelas</label>
                        <input type="text" name="class"
                               class="form-control"
                               placeholder="Contoh: XII RPL 1">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Program Keahlian</label>
                        <input type="text" name="department"
                               class="form-control"
                               placeholder="Masukkan program keahlian">
                    </div>

                </div>
            </div>
        </div>

        <!-- Identitas Sekolah -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">B. Identitas Sekolah</h5>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nama Sekolah</label>
                        <input type="text" name="school_name"
                               class="form-control"
                               placeholder="Masukkan nama sekolah">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Alamat Sekolah</label>
                        <input type="text" name="school_address"
                               class="form-control"
                               placeholder="Masukkan alamat sekolah">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nama Kepala Sekolah</label>
                        <input type="text" name="principal_name"
                               class="form-control"
                               placeholder="Masukkan nama kepala sekolah">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tahun Pelajaran</label>
                        <input type="text" name="academic_year"
                               class="form-control"
                               placeholder="Contoh: 2026/2027">
                    </div>

                </div>
            </div>
        </div>

        <!-- Tempat PKL -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">C. Identitas Tempat PKL</h5>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nama Instansi / Perusahaan</label>
                        <input type="text" name="company_name"
                               class="form-control"
                               placeholder="Masukkan nama instansi">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Bidang Usaha</label>
                        <input type="text" name="company_field"
                               class="form-control"
                               placeholder="Contoh: Teknologi Informasi">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Alamat Instansi</label>
                        <textarea name="company_address"
                                  class="form-control" rows="2"
                                  placeholder="Masukkan alamat lengkap instansi"></textarea>
                    </div>

                </div>
            </div>
        </div>

        <!-- Pembimbing -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">D. Identitas Pembimbing</h5>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Guru Pembimbing</label>
                        <input type="text" name="teacher_name"
                               class="form-control"
                               placeholder="Nama guru pembimbing">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pembimbing Industri</label>
                        <input type="text" name="industry_mentor"
                               class="form-control"
                               placeholder="Nama pembimbing industri">
                    </div>

                </div>
            </div>
        </div>

        <!-- Periode PKL -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">E. Periode Pelaksanaan PKL</h5>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="start_date"
                               class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" name="end_date"
                               class="form-control">
                    </div>

                </div>
            </div>
        </div>

        <!-- Judul Laporan -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">F. Informasi Laporan</h5>

                <label class="form-label">Judul Laporan PKL</label>

                <input type="text" name="report_title"
                       class="form-control"
                       placeholder="Contoh: Laporan Praktik Kerja Lapangan di PT ...">

                <div class="form-text">
                    Judul laporan dapat disesuaikan kembali sebelum laporan dikirim.
                </div>

            </div>
        </div>

        <!-- Tombol -->
        <div class="d-flex flex-column flex-md-row
                    justify-content-between gap-2 mb-4">

            <a href="{{ route('student.reports.create') }}"
               class="btn btn-outline-secondary">
                Kembali
            </a>

            <button type="button" class="btn btn-primary"
                    onclick="alert('Tampilan formulir sudah siap. Penyimpanan dan integrasi editor akan kita kerjakan berikutnya.')">
                Simpan dan Lanjut ke Editor →
            </button>

        </div>

    </form>

</div>

</body>
</html>
