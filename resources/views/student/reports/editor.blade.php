
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Editor Laporan PKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        .editor-card {
            border: 0;
            border-radius: 12px;
        }

        .chapter-link {
            display: block;
            padding: 10px 12px;
            margin-bottom: 5px;
            border-radius: 7px;
            color: #495057;
            text-decoration: none;
        }

        .chapter-link:hover,
        .chapter-link.active {
            background: #e7f0ff;
            color: #0d6efd;
        }

        .tox-tinymce {
            border-radius: 8px !important;
        }

        .chapter-content {
            display: none;
        }

        .chapter-content.active {
            display: block;
        }
    </style>
</head>

<body>

<div class="container-fluid px-3 px-md-4 py-4">
    <div class="d-flex gap-2 flex-wrap mb-4">

        <a href="{{ route('student.reports.index') }}"
        class="btn btn-outline-secondary">
            Kembali
        </a>

        <a href="{{ route('student.reports.preview', $report->id) }}"
        class="btn btn-outline-primary">
            Preview Laporan
        </a>

        <a href="{{ route('student.reports.attachments.index', $report->id) }}"
        class="btn btn-outline-success">
            Kelola Lampiran
        </a>

        <button type="button"
                class="btn btn-primary"
                onclick="saveDraft()">
            Simpan Draft
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card editor-card shadow-sm mb-4">
        <div class="card-body">
            <label class="form-label fw-semibold">
                Judul Laporan
            </label>

            <input type="text"
                   id="reportTitle"
                   class="form-control"
                   value="{{ $report->report_title }}">
        </div>
    </div>

    <div class="row g-4">

        <!-- Navigasi BAB -->
        <div class="col-lg-3">
            <div class="card editor-card shadow-sm">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Struktur Laporan</h5>

                    @forelse($sections as $section)
                        <a href="#"
                           class="chapter-link {{ $loop->first ? 'active' : '' }}"
                           onclick="showChapter('chapter_{{ $section->id }}', this); return false;">
                            {{ $section->section_code }}
                            {{ $section->section_title }}
                        </a>
                    @empty
                        <p class="text-muted small">
                            Belum ada struktur BAB pada laporan ini.
                        </p>
                    @endforelse

                    <hr>

                    <p class="small text-muted mb-0">
                        Pilih bagian laporan untuk mulai menyunting.
                    </p>

                </div>
            </div>
        </div>

        <!-- Area Editor -->
        <div class="col-lg-9">
            <div class="card editor-card shadow-sm">
                <div class="card-body p-3 p-md-4">

                    @foreach($sections as $section)
                        <div id="chapter_{{ $section->id }}"
                             class="chapter-content {{ $loop->first ? 'active' : '' }}">

                            @include('student.reports.partials.editor-section', [
                                'section' => $section
                            ])

                        </div>
                    @endforeach

                    <div class="mt-4 d-flex flex-column flex-md-row
                                justify-content-between gap-2">

                        <span id="saveStatus" class="text-muted small">
                            Belum ada perubahan yang disimpan.
                        </span>

                        <button type="button"
                                class="btn btn-primary"
                                onclick="saveDraft()">
                            Simpan Draft
                        </button>

                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/7/tinymce.min.js"
        referrerpolicy="origin"></script>

<script>
    const updateUrl = @json(route('student.reports.editor.update', $report->id));
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    let saving = false;
    let saveTimer;

    tinymce.init({
        selector: 'textarea.wysiwyg',
        height: 400,
        menubar: true,
        plugins: 'lists link image table code',
        toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist | table link image | code',
        promotion: false,
        branding: false,

        setup: function(editor) {
            editor.on('input change undo redo', function() {
                document.getElementById('saveStatus').textContent =
                    'Ada perubahan yang belum disimpan.';

                clearTimeout(saveTimer);

                saveTimer = setTimeout(function() {
                    saveDraft(false);
                }, 10000);
            });
        }
    });

    function showChapter(chapterId, link) {
        document.querySelectorAll('.chapter-content')
            .forEach(element => element.classList.remove('active'));

        document.querySelectorAll('.chapter-link')
            .forEach(element => element.classList.remove('active'));

        document.getElementById(chapterId).classList.add('active');
        link.classList.add('active');

        if (window.innerWidth < 992) {
            document.getElementById(chapterId)
                .scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    async function saveDraft(showMessage = true) {
        if (saving) return;

        saving = true;

        const sections = {};

        tinymce.editors.forEach(editor => {
            const sectionId = editor.id.replace('editor_section_', '');
            sections[sectionId] = editor.getContent();
        });

        const data = {
            report_title: document.getElementById('reportTitle').value,
            sections: sections
        };

        const status = document.getElementById('saveStatus');
        status.textContent = 'Menyimpan...';

        try {
            const response = await fetch(updateUrl, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Gagal menyimpan laporan.');
            }

            status.textContent =
                'Terakhir disimpan: ' +
                new Date().toLocaleTimeString('id-ID');

            if (showMessage) {
                alert('Laporan berhasil disimpan.');
            }

        } catch (error) {
            status.textContent = 'Gagal menyimpan: ' + error.message;

        } finally {
            saving = false;
        }
    }
</script>

</body>
</html>
