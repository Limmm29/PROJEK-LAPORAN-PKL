
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Template Laporan</title>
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
                    <h4 class="fw-bold mb-1">Template Laporan PKL</h4>
                    <p class="text-muted mb-0">
                        Kelola format laporan PKL siswa.
                    </p>
                </div>

                <a href="{{ route('admin.templates.create') }}" class="btn btn-primary">
                    + Tambah Template
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <form action="{{ route('admin.templates.index') }}"
                          method="GET" class="mb-4">
                        <div class="input-group">
                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Cari nama atau kode template..."
                                   value="{{ request('search') }}">

                            <button class="btn btn-primary" type="submit">
                                Cari
                            </button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Kode Template</th>
                                    <th>Nama Template</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Pembuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($templates as $template)
                                    <tr>
                                        <td>{{ $templates->firstItem() + $loop->index }}</td>
                                        <td>{{ $template->template_code }}</td>
                                        <td class="fw-semibold">
                                            {{ $template->template_name }}
                                        </td>
                                        <td>{{ $template->category }}</td>
                                        <td>
                                            @if($template->status === 'published')
                                                <span class="badge bg-success">Published</span>
                                            @elseif($template->status === 'draft')
                                                <span class="badge bg-warning text-dark">Draft</span>
                                            @else
                                                <span class="badge bg-secondary">Archived</span>
                                            @endif
                                        </td>
                                        <td>{{ $template->creator->name ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('admin.templates.show', $template->id) }}"
                                            class="btn btn-sm btn-info text-white">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6"
                                            class="text-center text-muted py-4">
                                            Belum ada template laporan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $templates->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
