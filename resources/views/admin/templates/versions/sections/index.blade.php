<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Susunan Template Laporan</title>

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

        .table thead th {
            background: #f1f5fa;
            color: var(--navy);
            white-space: nowrap;
        }

        .table td {
            color: var(--text);
        }

        .btn-primary {
            background: var(--blue);
            border-color: var(--blue);
            border-radius: 8px;
            padding: 9px 16px;
        }

        .btn-primary:hover {
            background: var(--navy);
            border-color: var(--navy);
        }

        .btn-warning, .btn-danger {
            border-radius: 7px;
        }

        .btn-secondary {
            background: #e9eef5;
            color: var(--navy);
            border: none;
            border-radius: 8px;
            padding: 9px 18px;
        }

        .btn-secondary:hover {
            background: #dce5ef;
            color: var(--navy);
        }

        @media(max-width: 700px) {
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
        <h4 class="fw-bold mb-1">Susunan Bagian Laporan</h4>
        <p class="text-muted mb-0">
            Template: {{ $template->template_name }} |
            Versi: {{ $version->version_number }}
        </p>
    </div>

    <div class="card content-card p-3 p-md-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h5 class="fw-bold mb-1">Daftar Bagian</h5>
                <p class="text-muted small mb-0">
                    Kelola susunan bagian dalam template laporan.
                </p>
            </div>

            <a href="{{ route('admin.templates.versions.sections.create', [
                $template->id,
                $version->id
            ]) }}" class="btn btn-primary">
                Tambah Bagian
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Bagian</th>
                        <th>Nama Bagian</th>
                        <th>Jenis</th>
                        <th>Wajib</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($sections as $section)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $section->section_code }}</td>
                            <td>{{ $section->section_title }}</td>

                            <td>
                                @switch($section->section_type)
                                    @case('cover')
                                        Sampul
                                        @break
                                    @case('approval')
                                        Pengesahan
                                        @break
                                    @case('preface')
                                        Kata Pengantar
                                        @break
                                    @case('toc')
                                        Daftar Isi
                                        @break
                                    @case('chapter')
                                        Bab
                                        @break
                                    @case('subchapter')
                                        Subbab
                                        @break
                                    @case('content')
                                        Isi
                                        @break
                                    @case('bibliography')
                                        Daftar Pustaka
                                        @break
                                    @case('appendix')
                                        Lampiran
                                        @break
                                    @default
                                        {{ $section->section_type }}
                                @endswitch
                            </td>

                            <td>
                                @if($section->is_required)
                                    <span class="badge bg-success">Ya</span>
                                @else
                                    <span class="badge bg-secondary">Tidak</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.templates.versions.sections.edit', [
                                        $template->id,
                                        $version->id,
                                        $section->id
                                    ]) }}" class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.templates.versions.sections.destroy', [
                                        $template->id,
                                        $version->id,
                                        $section->id
                                    ]) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus bagian laporan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada bagian laporan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <a href="{{ route('admin.templates.show', $template->id) }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
