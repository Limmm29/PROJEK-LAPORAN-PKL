
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #142d4e;
            padding: 25px 15px;
        }

        .sidebar a {
            display: block;
            color: #dce6f2;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #285889;
            color: white;
            padding-left: 20px;
        }

        .main-content {
            padding: 30px;
        }

        .content-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 20px 15px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">
        @include('admin.partials.sidebar')

        <div class="col-md-9 col-lg-10 main-content">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h4 class="fw-bold mb-0">Data Sekolah</h4>

                <a href="{{ route('admin.schools.edit') }}" class="btn btn-primary">
                    Edit Data Sekolah
                </a>
            </div>

            <p class="text-muted mb-4">
                Informasi profil sekolah yang digunakan dalam sistem RuangPKL.
            </p>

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
                            style="width: 120px; height: 120px; object-fit: contain;"
                        >
                    @else
                        <div class="text-muted py-3">
                            Logo sekolah belum tersedia.
                        </div>
                    @endif

                    <h5 class="fw-bold mt-3">{{ $school->school_name }}</h5>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <tr>
                            <th width="30%">Kode Sekolah</th>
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
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
