
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 750px;">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Detail Data Siswa</h5>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="35%">Nama Lengkap</th>
                    <td>{{ $student->full_name }}</td>
                </tr>
                <tr>
                    <th>NIS</th>
                    <td>{{ $student->nis }}</td>
                </tr>
                <tr>
                    <th>NISN</th>
                    <td>{{ $student->nisn }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $student->email ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Jenis Kelamin</th>
                    <td>
                        {{ $student->gender == 'male' ? 'Laki-laki' : ($student->gender == 'female' ? 'Perempuan' : '-') }}
                    </td>
                </tr>
                <tr>
                    <th>Tempat, Tanggal Lahir</th>
                    <td>{{ $student->birth_place ?? '-' }}, {{ $student->birth_date ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nomor Telepon</th>
                    <td>{{ $student->phone ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{ $student->address ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Kelas</th>
                    <td>{{ $student->class_name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Jurusan</th>
                    <td>{{ $student->major ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Sekolah</th>
                    <td>{{ $student->school_name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tahun Ajaran</th>
                    <td>{{ $student->school_year ?? '-' }}</td>
                </tr>
            </table>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
                <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-warning">
                    Edit Siswa
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
