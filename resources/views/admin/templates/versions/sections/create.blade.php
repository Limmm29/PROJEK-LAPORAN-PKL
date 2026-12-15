<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Bagian Laporan</title>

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

        .form-label {
            color: var(--navy);
            font-weight: 600;
        }

        .form-control, .form-select {
            padding: 11px 13px;
            border-radius: 8px;
            border-color: #dce3ec;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(30,91,153,.1);
        }

        .form-check-input:checked {
            background-color: var(--blue);
            border-color: var(--blue);
        }

        .btn-primary {
            background: var(--blue);
            border-color: var(--blue);
            padding: 10px 20px;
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
            padding: 10px 20px;
            border-radius: 8px;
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
        <h4 class="fw-bold mb-1">Tambah Bagian Laporan</h4>
        <p class="text-muted mb-0">
            Template: {{ $template->template_name }} |
            Versi: {{ $version->version_number }}
        </p>
    </div>

    <div class="card content-card p-3 p-md-4">

        <form action="{{ route('admin.templates.versions.sections.store', [$template->id, $version->id]) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Kode Bagian</label>
                <input type="text" name="section_code"
                       class="form-control @error('section_code') is-invalid @enderror"
                       value="{{ old('section_code') }}"
                       placeholder="Contoh: BAB_I" required>
                @error('section_code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Bagian</label>
                <input type="text" name="section_title"
                       class="form-control @error('section_title') is-invalid @enderror"
                       value="{{ old('section_title') }}"
                       placeholder="Contoh: Pendahuluan" required>
                @error('section_title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Bagian</label>
                <select name="section_type"
                        class="form-select @error('section_type') is-invalid @enderror"
                        required>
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
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Urutan Bagian</label>
                <input type="number" name="sequence_number"
                       class="form-control @error('sequence_number') is-invalid @enderror"
                       value="{{ old('sequence_number', 1) }}"
                       min="1" required>
                @error('sequence_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control"
                          rows="3">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Default</label>
                <textarea name="default_content"
                        id="default_content"
                        class="form-control"
                        rows="12">{{ old('default_content') }}</textarea>

                <small class="text-muted">
                    Atur isi dan format laporan menggunakan editor di bawah ini.
                </small>

                @error('default_content')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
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

            <div class="d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">
                    Simpan Bagian
                </button>

                <a href="{{ route('admin.templates.versions.sections.index', [$template->id, $version->id]) }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>

<script>
tinymce.init({
    selector: '#default_content',
    license_key: 'gpl',
    height: 650,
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
            color: black;
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            line-height: 1.5;
            box-shadow: 0 2px 12px rgba(0,0,0,.12);
        }

        p {
            text-align: justify;
            margin-bottom: 10px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        td, th {
            border: 1px solid black;
            padding: 5px;
        }

        img {
            max-width: 100%;
            height: auto;
        }
    `
});

document.querySelector('form').addEventListener('submit', function () {
    tinymce.triggerSave();
});
</script>
</body>
</html>
