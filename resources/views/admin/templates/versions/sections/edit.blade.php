<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bagian Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        background: #f4f7fb;
        font-family: Arial, sans-serif;
        margin: 0;
    }

    .main-content {
        margin-left: 250px;
        padding: 30px;
        width: calc(100% - 250px);
        min-height: 100vh;
        box-sizing: border-box;
    }

    .card {
        border-radius: 12px;
    }

    @media (max-width: 767px) {
        .main-content {
            margin-left: 0;
            width: 100%;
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

            <h4 class="fw-bold mb-1">Edit Bagian Laporan</h4>
            <p class="text-muted mb-4">
                Template: {{ $template->template_name }} |
                Versi: {{ $version->version_number }}
            </p>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <form action="{{ route('admin.templates.versions.sections.update', [
                        $template->id,
                        $version->id,
                        $section->id
                    ]) }}" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kode Bagian</label>
                            <input type="text" name="section_code" class="form-control"
                                   value="{{ old('section_code', $section->section_code) }}" required>
                            @error('section_code')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Bagian</label>
                            <input type="text" name="section_title" class="form-control"
                                   value="{{ old('section_title', $section->section_title) }}" required>
                            @error('section_title')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Bagian</label>
                            <select name="section_type" class="form-select" required>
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
                                    <option value="{{ $value }}"
                                        {{ old('section_type', $section->section_type) == $value ? 'selected' : '' }}>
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
                                   value="{{ old('sequence_number', $section->sequence_number) }}"
                                   min="1" required>
                            @error('sequence_number')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $section->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="default_content" class="form-label">
                                Isi Default
                            </label>

                            <textarea
                                name="default_content"
                                id="default_content"
                                class="form-control wysiwyg"
                                rows="12"
                            >{{ old('default_content', $section->default_content) }}</textarea>

                            <small class="text-muted">
                                Isi ini akan menjadi konten awal ketika siswa menyusun laporan.
                                Admin dapat mengatur format tulisan menggunakan toolbar.
                            </small>

                            @error('default_content')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" name="is_required" value="1"
                                   class="form-check-input" id="is_required"
                                   {{ old('is_required', $section->is_required) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_required">
                                Bagian wajib diisi siswa
                            </label>
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" name="is_editable" value="1"
                                   class="form-check-input" id="is_editable"
                                   {{ old('is_editable', $section->is_editable) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_editable">
                                Siswa boleh mengedit bagian ini
                            </label>
                        </div>

                        <div class="form-check mb-4">
                            <input type="checkbox" name="page_break_before" value="1"
                                   class="form-check-input" id="page_break_before"
                                   {{ old('page_break_before', $section->page_break_before) ? 'checked' : '' }}>
                            <label class="form-check-label" for="page_break_before">
                                Mulai bagian ini di halaman baru
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('admin.templates.versions.sections.index', [
                            $template->id,
                            $version->id
                        ]) }}" class="btn btn-secondary">
                            Kembali
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>

<script>
    tinymce.init({
        selector: '#default_content',
        license_key: 'gpl',

        height: 500,
        menubar: true,
        resize: true,
        elementpath: false,

        plugins: 'lists link table code',

        toolbar: [
            'undo redo | blocks | fontfamily fontsize',
            'bold italic underline | alignleft aligncenter alignright alignjustify',
            'bullist numlist | outdent indent',
            'table link | removeformat | code'
        ].join(' | '),

        font_family_formats:
            'Times New Roman=Times New Roman,Times,serif;' +
            'Arial=Arial,Helvetica,sans-serif;' +
            'Calibri=Calibri,sans-serif',

        fontsize_formats: '10pt 11pt 12pt 14pt 16pt 18pt 20pt 24pt',

        promotion: false,
        branding: false,

        content_style: `
            html {
                background: #e7ebf1;
            }

            body {
                width: 794px;
                min-height: 1123px;
                box-sizing: border-box;
                margin: 20px auto;
                padding: 113px 113px 113px 151px;
                background: white;
                color: #000;
                font-family: "Times New Roman", serif;
                font-size: 12pt;
                line-height: 1.5;
                box-shadow: 0 2px 12px rgba(0,0,0,.12);
            }

            p {
                margin-top: 0;
                margin-bottom: 10px;
                text-align: justify;
            }

            h1, h2, h3, h4, h5 {
                font-family: "Times New Roman", serif;
                color: #000;
            }

            table {
                border-collapse: collapse;
                width: 100%;
            }

            td, th {
                border: 1px solid #000;
                padding: 5px;
            }

            img {
                max-width: 100%;
                height: auto;
            }
        `,
            });

    document.querySelector('form').addEventListener('submit', function () {
        tinymce.triggerSave();
    });
</script>
</body>
</html>
