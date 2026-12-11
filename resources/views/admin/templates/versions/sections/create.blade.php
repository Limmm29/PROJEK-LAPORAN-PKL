<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Bagian Laporan</title>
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

            <h4 class="fw-bold mb-1">Tambah Bagian Laporan</h4>
            <p class="text-muted mb-4">
                Template: {{ $template->template_name }} |
                Versi: {{ $version->version_number }}
            </p>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <form action="{{ route('admin.templates.versions.sections.store', [$template->id, $version->id]) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kode Bagian</label>
                            <input type="text" name="section_code" class="form-control"
                                   value="{{ old('section_code') }}"
                                   placeholder="Contoh: BAB_I" required>
                            @error('section_code')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Bagian</label>
                            <input type="text" name="section_title" class="form-control"
                                   value="{{ old('section_title') }}"
                                   placeholder="Contoh: Pendahuluan" required>
                            @error('section_title')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Bagian</label>
                            <select name="section_type" class="form-select" required>
                                <option value="">-- Pilih Jenis --</option>
                                @foreach([
                                    'cover' => 'Cover',
                                    'approval' => 'Lembar Pengesahan',
                                    'preface' => 'Kata Pengantar',
                                    'toc' => 'Daftar Isi',
                                    'chapter' => 'Bab',
                                    'subchapter' => 'Subbab',
                                    'content' => 'Isi',
                                    'bibliography' => 'Daftar Pustaka',
                                    'appendix' => 'Lampiran'
                                ] as $value => $label)
                                    <option value="{{ $value }}" {{ old('section_type') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('section_type')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Urutan Bagian</label>
                            <input type="number" name="sequence_number" class="form-control"
                                   value="{{ old('sequence_number', 1) }}" min="1" required>
                            @error('sequence_number')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Isi Default</label>
                            <textarea name="default_content" class="form-control" rows="4">{{ old('default_content') }}</textarea>
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" name="is_required" value="1"
                                   class="form-check-input" id="is_required"
                                   {{ old('is_required', '1') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_required">
                                Bagian wajib diisi siswa
                            </label>
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" name="is_editable" value="1"
                                   class="form-check-input" id="is_editable"
                                   {{ old('is_editable', '1') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_editable">
                                Siswa boleh mengedit bagian ini
                            </label>
                        </div>

                        <div class="form-check mb-4">
                            <input type="checkbox" name="page_break_before" value="1"
                                   class="form-check-input" id="page_break_before"
                                   {{ old('page_break_before') ? 'checked' : '' }}>
                            <label class="form-check-label" for="page_break_before">
                                Mulai bagian ini di halaman baru
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Simpan Bagian
                        </button>

                        <a href="{{ route('admin.templates.versions.sections.index', [$template->id, $version->id]) }}"
                           class="btn btn-secondary">
                            Kembali
                        </a>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>