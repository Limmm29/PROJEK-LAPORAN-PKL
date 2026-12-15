<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Template Laporan</title>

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
        <h4 class="fw-bold mb-1">Tambah Template Laporan</h4>
        <p class="text-muted mb-0">
            Masukkan informasi template laporan PKL.
        </p>
    </div>

    <div class="card content-card p-3 p-md-4">

        <form action="{{ route('admin.templates.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Kode Template</label>
                <input
                    type="text"
                    name="template_code"
                    class="form-control @error('template_code') is-invalid @enderror"
                    value="{{ old('template_code') }}"
                    placeholder="Contoh: PKL-2026"
                    required
                >
                @error('template_code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Template</label>
                <input
                    type="text"
                    name="template_name"
                    class="form-control @error('template_name') is-invalid @enderror"
                    value="{{ old('template_name') }}"
                    placeholder="Contoh: Format Laporan PKL"
                    required
                >
                @error('template_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input
                    type="text"
                    name="category"
                    class="form-control @error('category') is-invalid @enderror"
                    value="{{ old('category') }}"
                    placeholder="Contoh: Laporan PKL"
                    required
                >
                @error('category')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Deskripsi</label>
                <textarea
                    name="description"
                    class="form-control @error('description') is-invalid @enderror"
                    rows="4"
                    placeholder="Deskripsi template laporan..."
                >{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">
                    Simpan Template
                </button>

                <a href="{{ route('admin.templates.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
