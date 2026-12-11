
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Template Laporan</title>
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
                <h4 class="fw-bold">Edit Template Laporan</h4>
                <p class="text-muted">Ubah informasi template laporan PKL.</p>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <form action="{{ route('admin.templates.update', $template->id) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kode Template</label>
                            <input type="text" name="template_code"
                                   class="form-control"
                                   value="{{ old('template_code', $template->template_code) }}"
                                   required>
                            @error('template_code')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Template</label>
                            <input type="text" name="template_name"
                                   class="form-control"
                                   value="{{ old('template_name', $template->template_name) }}"
                                   required>
                            @error('template_name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kategori</label>
                            <input type="text" name="category"
                                   class="form-control"
                                   value="{{ old('category', $template->category) }}"
                                   required>
                            @error('category')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="description" class="form-control"
                                      rows="4">{{ old('description', $template->description) }}</textarea>
                            @error('description')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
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
