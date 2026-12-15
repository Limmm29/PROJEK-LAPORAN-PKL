<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Sekolah - RuangPKL</title>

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
            box-shadow: 0 3px 12px rgba(20,45,78,.05);
            margin-bottom: 25px;
        }

        .content-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(20,45,78,.05);
        }

        .btn-primary {
            background: var(--navy);
            border-color: var(--navy);
        }

        .btn-primary:hover {
            background: var(--blue);
            border-color: var(--blue);
        }

        .school-logo {
            width: 120px;
            height: 120px;
            object-fit: contain;
        }

        .table th {
            width: 30%;
            color: var(--navy);
            background: #f8fafc;
        }

        .table td,
        .table th {
            padding: 13px 15px;
        }

        @media (max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 18px 14px;
            }

            .topbar {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1">Data Sekolah</h4>
            <small class="text-muted">Informasi profil sekolah RuangPKL</small>
        </div>

        <a href="{{ route('admin.schools.edit') }}" class="btn btn-primary">
            Edit Data Sekolah
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card content-card p-3 p-md-4">

        <div class="text-center mb-4">
            @if ($school->logo)
                <img
                    src="{{ asset('storage/' . $school->logo) }}"
                    alt="Logo Sekolah"
                    class="school-logo"
                >
            @else
                <div class="text-muted py-3">
                    Logo sekolah belum tersedia.
                </div>
            @endif

            <h5 class="fw-bold mt-3">{{ $school->school_name }}</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <tbody>
                    <tr>
                        <th>Kode Sekolah</th>
                        <td>{{ $school->school_code ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>NPSN</th>
                        <td>{{ $school->npsn ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jenjang Sekolah</th>
                        <td>{{ $school->school_level ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $school->address ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nomor Telepon</th>
                        <td>{{ $school->phone ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $school->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Website</th>
                        <td>{{ $school->website ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Kepala Sekolah</th>
                        <td>{{ $school->principal_name ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
