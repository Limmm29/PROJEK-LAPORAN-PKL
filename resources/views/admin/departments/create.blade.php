<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jurusan</title>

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
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(20,45,78,.05);
        }

        .form-label {
            color: var(--navy);
            font-weight: 600;
        }

        .form-control {
            padding: 11px 13px;
            border-radius: 8px;
            border-color: #dce3ec;
        }

        .form-control:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(30,91,153,.1);
        }

        .btn-primary {
            background: var(--blue);
            border-color: var(--blue);
            padding: 10px 20px;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background: var(--navy);
            border-color: var(--navy);
        }

        .btn-secondary {
            background: #e9eef5;
            color: var(--navy);
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
        }

        .btn-secondary:hover {
            background: #dce5ef;
            color: var(--navy);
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

    <div class="topbar">
        <h4 class="fw-bold mb-1">Tambah Jurusan</h4>
        <p class="text-muted mb-0">
            Tambahkan data jurusan baru ke dalam sistem.
        </p>
    </div>

    <div class="card content-card p-3 p-md-4">

        <form action="{{ route('admin.departments.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Jurusan</label>
                <input
                    type="text"
                    name="department_name"
                    class="form-control @error('department_name') is-invalid @enderror"
                    value="{{ old('department_name') }}"
                    placeholder="Contoh: Rekayasa Perangkat Lunak"
                    required
                >
                @error('department_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Kode Jurusan</label>
                <input
                    type="text"
                    name="department_code"
                    class="form-control @error('department_code') is-invalid @enderror"
                    value="{{ old('department_code') }}"
                    placeholder="Contoh: RPL"
                >
                @error('department_code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
