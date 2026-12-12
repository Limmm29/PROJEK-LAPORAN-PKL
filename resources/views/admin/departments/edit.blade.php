
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jurusan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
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

            <h4 class="fw-bold mb-2">Edit Jurusan</h4>
            <p class="text-muted mb-4">
                Perbarui informasi jurusan.
            </p>

            <div class="card content-card p-3 p-md-4">

                <form action="{{ route('admin.departments.update', $department->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Jurusan</label>
                        <input
                            type="text"
                            name="department_name"
                            class="form-control @error('department_name') is-invalid @enderror"
                            value="{{ old('department_name', $department->department_name) }}"
                            required
                        >
                        @error('department_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Jurusan</label>
                        <input
                            type="text"
                            name="department_code"
                            class="form-control @error('department_code') is-invalid @enderror"
                            value="{{ old('department_code', $department->department_code) }}"
                        >
                        @error('department_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
