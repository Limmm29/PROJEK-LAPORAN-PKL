
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Field Template</title>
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

            <h4 class="fw-bold mb-1">Edit Field Template</h4>
            <p class="text-muted mb-4">
                Template: {{ $template->template_name }} |
                Versi: {{ $version->version_number }}
            </p>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <form action="{{ route('admin.templates.versions.fields.update', [
                        $template->id,
                        $version->id,
                        $field->id
                    ]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Kode Field</label>
                            <input type="text" name="field_key" class="form-control"
                                   value="{{ old('field_key', $field->field_key) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Label Field</label>
                            <input type="text" name="field_label" class="form-control"
                                   value="{{ old('field_label', $field->field_label) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Field</label>
                            <select name="field_type" class="form-select" required>
                                @foreach(['text','textarea','number','date','select','radio','checkbox','file','email'] as $type)
                                    <option value="{{ $type }}"
                                        {{ old('field_type', $field->field_type) == $type ? 'selected' : '' }}>
                                        {{ ucfirst($type) }}
                                    </option>
                                @endforeach
                            </select>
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
                            <textarea name="help_text" class="form-control" rows="3">{{ old('help_text', $field->help_text) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nilai Default</label>
                            <input type="text" name="default_value" class="form-control"
                                   value="{{ old('default_value', $field->default_value) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Urutan Field</label>
                            <input type="number" name="sequence_number" class="form-control"
                                   value="{{ old('sequence_number', $field->sequence_number) }}" min="1" required>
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

                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('admin.templates.versions.fields.index', [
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
</body>
</html>
