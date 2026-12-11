
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Field Template</title>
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

        .sidebar h5 {
            color: white;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .sidebar a {
            display: block;
            color: #dce6f2;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #285889;
            color: white;
        }

        .main-content {
            padding: 30px;
        }

        @media(max-width: 767px) {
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

            <div class="mb-4">
                <h4 class="fw-bold">Field Form Template</h4>
                <p class="text-muted">
                    Template: {{ $template->template_name }} |
                    Versi: {{ $version->version_number }}
                </p>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Daftar Field</h5>

                        <a href="{{ route('admin.templates.versions.fields.create', [
                            $template->id,
                            $version->id
                        ]) }}" class="btn btn-primary">
                            + Tambah Field
                        </a>
                    </div>

<p class="text-muted mb-3">
    Daftar kolom isian yang akan digunakan dalam laporan siswa.
</p>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Field</th>
                                    <th>Label</th>
                                    <th>Jenis</th>
                                    <th>Wajib</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($fields as $field)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $field->field_key }}</td>
                                        <td>{{ $field->field_label }}</td>
                                        <td>{{ ucfirst($field->field_type) }}</td>
                                        <td>{{ $field->is_required ? 'Ya' : 'Tidak' }}</td>
                                        <td>
                                            {{ $field->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.templates.versions.fields.edit', [
                                                $template->id,
                                                $version->id,
                                                $field->id
                                            ]) }}" class="btn btn-sm btn-warning">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.templates.versions.fields.destroy', [
                                                $template->id,
                                                $version->id,
                                                $field->id
                                            ]) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus field ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Belum ada field template.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <a href="{{ route('admin.templates.show', $template->id) }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
