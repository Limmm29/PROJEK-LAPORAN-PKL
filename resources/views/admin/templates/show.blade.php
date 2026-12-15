<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Template</title>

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

        .section-title {
            color: var(--navy);
        }

        .detail-table th {
            width: 30%;
            color: var(--navy);
            background: #f1f5fa;
            font-weight: 600;
        }

        .detail-table td,
        .detail-table th {
            padding: 13px;
            vertical-align: middle;
        }

        .table thead th {
            background: #f1f5fa;
            color: var(--navy);
            font-weight: 600;
            white-space: nowrap;
            padding: 13px;
        }

        .table tbody td {
            padding: 13px;
            vertical-align: middle;
        }

        .btn-primary {
            background: var(--blue);
            border-color: var(--blue);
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
            border-radius: 8px;
        }

        .btn-secondary:hover {
            background: #dce5ef;
            color: var(--navy);
        }

        .btn-success {
            border-radius: 8px;
        }

        .btn-warning {
            border-radius: 8px;
        }

        @media (max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 18px 14px;
            }

            .topbar {
                padding: 16px;
            }

            .detail-table th {
                width: 40%;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <div class="topbar">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h4 class="fw-bold mb-1">Detail Template</h4>
                <p class="text-muted mb-0">
                    Informasi template laporan PKL.
                </p>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.templates.edit', $template->id) }}"
                   class="btn btn-primary px-3">
                    Edit Template
                </a>

                <a href="{{ route('admin.templates.versions.create', $template->id) }}"
                   class="btn btn-primary px-3">
                    Tambah Versi
                </a>

                <a href="{{ route('admin.templates.index') }}"
                   class="btn btn-secondary px-3">
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="card content-card mb-4">
        <div class="card-body p-3 p-md-4">

            <h5 class="fw-bold section-title mb-3">
                {{ $template->template_name }}
            </h5>

            <div class="table-responsive">
                <table class="table table-bordered detail-table mb-0">
                    <tr>
                        <th>Kode Template</th>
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
    </div>

    <div class="card content-card">
        <div class="card-body p-3 p-md-4">

            <h5 class="fw-bold section-title mb-3">
                Riwayat Versi Template
            </h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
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

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
