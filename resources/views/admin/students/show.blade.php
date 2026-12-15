<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Siswa - RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #142d4e;
            --blue: #1e5b99;
            --background: #f4f7fb;
            --text: #263445;
        }

        body {
            background: var(--background);
            font-family: Arial, sans-serif;
            color: var(--text);
        }

        .main {
            margin-left: 250px;
            min-height: 100vh;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 18px 24px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(20, 45, 78, 0.05);
            margin-bottom: 25px;
        }

        .content-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(20, 45, 78, 0.05);
        }

        .table th {
            width: 35%;
            background: #f1f5fa;
            color: var(--navy);
            font-weight: 600;
        }

        .table td,
        .table th {
            padding: 13px 15px;
            vertical-align: middle;
        }

        .btn-back {
            background: #e9eef5;
            color: var(--navy);
            border: none;
        }

        .btn-back:hover {
            background: #dce5f0;
            color: var(--navy);
        }

        .btn-edit {
            background: var(--blue);
            color: white;
            border: none;
        }

        .btn-edit:hover {
            background: var(--navy);
            color: white;
        }

        @media (max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 18px 14px;
            }

            .topbar {
                padding: 16px;
            }

            .table th {
                width: 40%;
            }

            .table td,
            .table th {
                padding: 10px;
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <div class="topbar">
        <h4 class="fw-bold mb-1">Detail Data Siswa</h4>
        <p class="text-muted mb-0">
            Informasi lengkap profil siswa.
        </p>
    </div>

    <div class="card content-card p-3 p-md-4">

        <div class="table-responsive">
            <table class="table table-bordered mb-4">
                <tbody>
                    <tr>
                        <th>Nama Lengkap</th>
                        <td>{{ $student->full_name }}</td>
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
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end gap-2 flex-wrap">
            <a href="{{ route('admin.students.index') }}" class="btn btn-back">
                Kembali
            </a>

            <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-edit">
                Edit Siswa
            </a>
        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
