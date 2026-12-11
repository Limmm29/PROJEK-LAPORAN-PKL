
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Susunan Template Laporan</title>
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
                <h4 class="fw-bold">Susunan Bagian Laporan</h4>
                <p class="text-muted">
                    Template: {{ $template->template_name }} |
                    Versi: {{ $version->version_number }}
                </p>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Daftar Bagian</h5>

                        <a href="{{ route('admin.templates.versions.sections.create', [
                            $template->id,
                            $version->id
                        ]) }}" class="btn btn-primary">
                            + Tambah Bagian
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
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
                                            {{ $section->is_required ? 'Ya' : 'Tidak' }}
                                        </td>

                                        <td>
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
                                            ]) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus bagian laporan ini?')">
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
                                            Belum ada bagian laporan.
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
