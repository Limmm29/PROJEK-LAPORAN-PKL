
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Template</title>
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

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Detail Template</h4>
                    <p class="text-muted mb-0">Informasi template laporan PKL.</p>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('admin.templates.edit', $template->id) }}"
                       class="btn btn-primary">
                        Edit Template
                    </a>

                    <a href="{{ route('admin.templates.versions.create', $template->id) }}"
                       class="btn btn-primary">
                        + Tambah Versi
                    </a>

                    <a href="{{ route('admin.templates.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">{{ $template->template_name }}</h5>

                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Kode Template</th>
                            <td>{{ $template->template_code }}</td>
                        </tr>
                        <tr>
                            <th>Nama Template</th>
                            <td>{{ $template->template_name }}</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $template->category }}</td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $template->description ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if($template->status === 'published')
                                    <span class="badge bg-success">Published</span>
                                @elseif($template->status === 'draft')
                                    <span class="badge bg-warning text-dark">Draft</span>
                                @else
                                    <span class="badge bg-secondary">Archived</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Pembuat</th>
                            <td>{{ $template->creator->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Dibuat Pada</th>
                            <td>{{ $template->created_at?->format('d-m-Y H:i') }}</td>
                        </tr>
                    </table>

                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Riwayat Versi Template</h5>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Versi</th>
                                    <th>Nama Versi</th>
                                    <th>Status</th>
                                    <th>Pembuat</th>
                                    <th>Tanggal Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($template->versions as $version)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $version->version_number }}</td>
                                        <td>{{ $version->version_name ?? '-' }}</td>
                                        <td>
                                            @if($version->status === 'published')
                                                <span class="badge bg-success">Published</span>
                                            @elseif($version->status === 'draft')
                                                <span class="badge bg-warning text-dark">Draft</span>
                                            @else
                                                <span class="badge bg-secondary">Archived</span>
                                            @endif
                                        </td>
                                        <td>{{ $version->creator->name ?? '-' }}</td>
                                        <td>{{ $version->created_at?->format('d-m-Y') }}</td>
                                        <td>
                                            <div class="d-flex gap-2 flex-wrap">

                                                @if($version->status === 'draft')

                                                    <a href="{{ route('admin.templates.versions.sections.index', [
                                                        $template->id,
                                                        $version->id
                                                    ]) }}" class="btn btn-sm btn-primary">
                                                        Kelola Bagian
                                                    </a>

                                                    <a href="{{ route('admin.templates.versions.fields.index', [
                                                        $template->id,
                                                        $version->id
                                                    ]) }}" class="btn btn-sm btn-success">
                                                        Kelola Field
                                                    </a>

                                                    <form action="{{ route('admin.templates.versions.publish', [
                                                        $template->id,
                                                        $version->id
                                                    ]) }}" method="POST"
                                                        onsubmit="return confirm('Yakin ingin mempublikasikan versi template ini?')">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-warning">
                                                            Publikasikan
                                                        </button>
                                                    </form>

                                                @elseif($version->status === 'published')

                                                    <span class="badge bg-success p-2">
                                                        Published (Terkunci)
                                                    </span>

                                                @else

                                                    <span class="badge bg-secondary p-2">
                                                        Archived
                                                    </span>

                                                @endif

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            Belum ada versi template.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
