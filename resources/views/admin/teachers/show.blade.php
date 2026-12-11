
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 750px;">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Detail Data Guru</h5>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="35%">Nama Lengkap</th>
                    <td>{{ $teacher->full_name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $teacher->user->email }}</td>
                </tr>
                <tr>
                    <th>NIP</th>
                    <td>{{ $teacher->nip ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Jenis Kelamin</th>
                    <td>{{ $teacher->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}</td>
                </tr>
                <tr>
                    <th>No. HP</th>
                    <td>{{ $teacher->phone ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{ $teacher->address ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Jabatan</th>
                    <td>{{ $teacher->position ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Jurusan</th>
                    <td>{{ $teacher->department ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Sekolah</th>
                    <td>{{ $teacher->school->school_name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status Akun</th>
                    <td>
                        @if($teacher->user->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Nonaktif</span>
                        @endif
                    </td>
                </tr>
            </table>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
                <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn btn-warning">
                    Edit Guru
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
