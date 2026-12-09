
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0">Detail Data Siswa</h5>
        </div>

        <div class="card-body p-4">
            <div class="mb-4">
                <h5>{{ $student->full_name }}</h5>
                <span class="text-muted">Informasi lengkap siswa</span>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Nama Lengkap</div>
                <div class="col-md-8">{{ $student->full_name }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">NIS</div>
                <div class="col-md-8">{{ $student->nis }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">NISN</div>
                <div class="col-md-8">{{ $student->nisn }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Email</div>
                <div class="col-md-8">{{ $student->email ?? '-' }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Jenis Kelamin</div>
                <div class="col-md-8">
                    {{ $student->gender == 'male' ? 'Laki-laki' : ($student->gender == 'female' ? 'Perempuan' : '-') }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Tempat, Tanggal Lahir</div>
                <div class="col-md-8">
                    {{ $student->birth_place ?? '-' }},
                    {{ $student->birth_date ?? '-' }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Nomor Telepon</div>
                <div class="col-md-8">{{ $student->phone ?? '-' }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Alamat</div>
                <div class="col-md-8">{{ $student->address ?? '-' }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Kelas</div>
                <div class="col-md-8">{{ $student->class_name }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Jurusan</div>
                <div class="col-md-8">{{ $student->major }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Sekolah</div>
                <div class="col-md-8">{{ $student->school_name ?? '-' }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Tahun Ajaran</div>
                <div class="col-md-8">{{ $student->school_year ?? '-' }}</div>
            </div>

            <a href="{{ route('admin.students.index') }}" class="btn btn-secondary mt-3">
                Kembali
            </a>
        </div>
    </div>
</div>

</body>
</html>
