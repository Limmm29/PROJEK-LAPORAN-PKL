<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Field Template</title>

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

        .form-select[multiple] {
            min-height: 130px;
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
        <h4 class="fw-bold mb-1">Edit Field Template</h4>
        <p class="text-muted mb-0">
            Template: {{ $template->template_name }} |
            Versi: {{ $version->version_number }}
        </p>
    </div>

    <div class="card content-card p-3 p-md-4">

        <form action="{{ route('admin.templates.versions.fields.update', [
            $template->id,
            $version->id,
            $field->id
        ]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kode Field</label>
                <input type="text" name="field_key"
                       class="form-control @error('field_key') is-invalid @enderror"
                       value="{{ old('field_key', $field->field_key) }}" required>
                @error('field_key')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Label Field</label>
                <input type="text" name="field_label"
                       class="form-control @error('field_label') is-invalid @enderror"
                       value="{{ old('field_label', $field->field_label) }}" required>
                @error('field_label')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Field</label>
                <select name="field_type"
                        class="form-select @error('field_type') is-invalid @enderror"
                        required>
                    @foreach(['text','textarea','number','date','select','radio','checkbox','file','email'] as $type)
                        <option value="{{ $type }}"
                            {{ old('field_type', $field->field_type) == $type ? 'selected' : '' }}>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
                @error('field_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Pilihan Jawaban (Options)</label>
                <textarea name="options" class="form-control" rows="4"
                          placeholder="Satu pilihan per baris">{{ old('options', is_array($field->options) ? implode("\n", $field->options) : '') }}</textarea>
                <small class="text-muted">
                    Isi satu pilihan per baris. Digunakan untuk Select, Radio, dan Checkbox.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Bagian Laporan</label>
                <select name="sections[]" class="form-select" multiple>
                    @foreach ($sections as $section)
                        <option value="{{ $section->id }}"
                            {{ in_array($section->id, old('sections', $selectedSections)) ? 'selected' : '' }}>
                            {{ $section->section_title }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">
                    Bisa memilih lebih dari satu bagian. Tahan Ctrl saat memilih.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Placeholder</label>
                <input type="text" name="placeholder" class="form-control"
                       value="{{ old('placeholder', $field->placeholder) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Petunjuk Pengisian</label>
                <textarea name="help_text" class="form-control"
                          rows="3">{{ old('help_text', $field->help_text) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Nilai Default</label>
                <input type="text" name="default_value" class="form-control"
                       value="{{ old('default_value', $field->default_value) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Urutan Field</label>
                <input type="number" name="sequence_number"
                       class="form-control @error('sequence_number') is-invalid @enderror"
                       value="{{ old('sequence_number', $field->sequence_number) }}"
                       min="1" required>
                @error('sequence_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="is_required" value="1"
                       class="form-check-input" id="is_required"
                       {{ old('is_required', $field->is_required) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_required">
                    Wajib diisi siswa
                </label>
            </div>

            <div class="form-check mb-4">
                <input type="checkbox" name="is_active" value="1"
                       class="form-check-input" id="is_active"
                       {{ old('is_active', $field->is_active) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">
                    Field aktif
                </label>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.templates.versions.fields.index', [
                    $template->id,
                    $version->id
                ]) }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
