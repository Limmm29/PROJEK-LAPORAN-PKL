<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Guru - RuangPKL</title>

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
        <h4 class="fw-bold mb-1">Detail Data Guru</h4>
        <p class="text-muted mb-0">
            Informasi lengkap profil guru.
        </p>
    </div>

    <div class="card content-card p-3 p-md-4">

        <div class="table-responsive">
            <table class="table table-bordered mb-4">
                <tbody>
                    <tr>
                        <th>Nama Lengkap</th>
                        <td>{{ $teacher->full_name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $teacher->user->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>NIP</th>
                        <td>{{ $teacher->nip ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>
                            {{ $teacher->gender == 'male' ? 'Laki-laki' : ($teacher->gender == 'female' ? 'Perempuan' : '-') }}
                        </td>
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
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end gap-2 flex-wrap">
            <a href="{{ route('admin.teachers.index') }}" class="btn btn-back">
                Kembali
            </a>

            <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn btn-edit">
                Edit Guru
            </a>
        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
