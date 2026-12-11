
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Versi Template</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6fa; font-family: Arial, sans-serif; }
        .sidebar { min-height: 100vh; background: #142d4e; padding: 25px 15px; }
        .sidebar a {
            display: block;
            color: #dce6f2;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 5px;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #285889;
            color: white;
        }
        .main-content { padding: 30px; }
        @media(max-width: 767px) {
            .sidebar { min-height: auto; }
            .main-content { padding: 20px 15px; }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        @include('admin.partials.sidebar')

        <div class="col-md-9 col-lg-10 main-content">

            <div class="mb-4">
                <h4 class="fw-bold">Tambah Versi Template</h4>
                <p class="text-muted">
                    Template: {{ $template->template_name }}
                </p>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <form action="{{ route('admin.templates.versions.store', $template->id) }}"
                          method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor Versi</label>
                            <input type="text" name="version_number"
                                   class="form-control"
                                   value="{{ old('version_number') }}"
                                   placeholder="Contoh: 1.0" required>
                            @error('version_number')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Versi</label>
                            <input type="text" name="version_name"
                                   class="form-control"
                                   value="{{ old('version_name') }}"
                                   placeholder="Contoh: Versi Awal">
                            @error('version_name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catatan Perubahan</label>
                            <textarea name="change_notes" class="form-control"
                                      rows="4"
                                      placeholder="Jelaskan perubahan pada versi ini...">{{ old('change_notes') }}</textarea>
                            @error('change_notes')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                Simpan Versi
                            </button>

                            <a href="{{ route('admin.templates.show', $template->id) }}"
                               class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
