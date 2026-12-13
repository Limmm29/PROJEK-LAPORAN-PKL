
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Editor Laporan PKL | RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    
    <style>
    :root {
        --navy: #142d4e;
        --blue: #1e5b99;
        --light-blue: #eaf2fb;
        --background: #f4f7fb;
        --text: #263445;
        --muted: #718096;
        --border: #e1e7ef;
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        background: var(--background);
        color: var(--text);
        font-family: Arial, sans-serif;
    }

    /* NAVBAR */
    .navbar {
        background: rgba(255,255,255,.97);
        padding: 12px 0;
        box-shadow: 0 4px 25px rgba(20,45,78,.07);
        position: sticky;
        top: 0;
        z-index: 1000;
        backdrop-filter: blur(12px);
    }

    .navbar-brand {
        display: flex;
        align-items: center;
        gap: 11px;
        color: var(--navy) !important;
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -.7px;
        text-decoration: none;
    }

    .brand-icon {
        width: 46px;
        height: 46px;
        object-fit: contain;
    }

    .brand-subtitle {
        display: block;
        font-size: 9px;
        letter-spacing: 1.5px;
        color: #8293a8;
        font-weight: 600;
    }

    .btn-logout {
        border: 1px solid #cbd9e9;
        color: var(--navy);
        border-radius: 9px;
        padding: 9px 19px;
        font-size: 12px;
        font-weight: 700;
        background: white;
        text-decoration: none;
    }

    .btn-logout:hover {
        background: var(--light-blue);
        color: var(--blue);
    }

    /* PAGE */
    .page-heading {
        padding: 28px 0 20px;
    }

    .page-heading h4 {
        color: var(--navy);
        font-weight: 800;
        margin-bottom: 6px;
    }

    .page-heading p {
        color: var(--muted);
        font-size: 13px;
        margin: 0;
    }

    /* BUTTON DASAR */
    .btn {
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        padding: 10px 16px;
    }

    .btn-primary {
        background: var(--blue);
        border-color: var(--blue);
    }

    .btn-primary:hover {
        background: var(--navy);
        border-color: var(--navy);
    }

    /* ACTION BAR */
    .top-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin: 20px 0 26px;
    }

    .top-actions-left,
    .top-actions-right {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .top-actions .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        padding: 11px 18px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        text-decoration: none;
        box-shadow: none;
        transition: .2s ease;
    }

    .btn-back,
    .btn-outline-action {
        background: white;
        color: #38516d;
        border: 1px solid #dce4ed;
    }

    .btn-back:hover,
    .btn-outline-action:hover {
        background: var(--light-blue);
        color: var(--blue);
        border-color: var(--blue);
    }

    .btn-save {
        background: var(--blue);
        color: white;
        border: 1px solid var(--blue);
    }

    .btn-save:hover {
        background: var(--navy);
        border-color: var(--navy);
        color: white;
    }

    /* CARD */
    .editor-card {
        background: white;
        border: none;
        border-radius: 13px;
        box-shadow: 0 3px 15px rgba(20,45,78,.055);
    }

    .title-card {
        padding: 20px 22px;
    }

    .form-label {
        color: var(--navy);
        font-size: 13px;
        font-weight: 700;
    }

    .form-control {
        border-color: #dce3ec;
        border-radius: 9px;
        font-size: 14px;
        padding: 11px 13px;
    }

    .form-control:focus {
        border-color: var(--blue);
        box-shadow: 0 0 0 3px rgba(30,91,153,.10);
    }

    /* SIDEBAR */
    .sidebar-card {
        position: sticky;
        top: 85px;
        padding: 20px !important;
    }

    .sidebar-heading {
        color: var(--navy);
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .sidebar-description {
        color: var(--muted);
        font-size: 11px;
        margin-bottom: 17px;
    }

    .chapter-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 11px;
        margin-bottom: 5px;
        border-radius: 8px;
        color: #526174;
        text-decoration: none;
        font-size: 11px;
        line-height: 1.5;
        transition: .2s;
    }

    .chapter-link:hover {
        background: #f1f5fa;
        color: var(--blue);
    }

    .chapter-link.active {
        background: var(--light-blue);
        color: var(--blue);
        font-weight: 700;
        border-left: 3px solid var(--blue);
    }

    .chapter-number {
        min-width: 25px;
        height: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eef1f5;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 700;
    }

    .chapter-link.active .chapter-number {
        background: var(--blue);
        color: white;
    }

    /* WORKSPACE */
    .workspace {
        background: #e7ebf1;
        border: 1px solid var(--border);
        border-radius: 11px;
        padding: 24px;
        min-height: 700px;
    }

    .chapter-content {
        display: none;
    }

    .chapter-content.active {
        display: block;
    }

    .editor-section {
        background: transparent;
        border: 0;
        margin-bottom: 24px !important;
    }

    .editor-section > .d-flex {
        background: white;
        border: 1px solid #dce3ec;
        border-bottom: 0;
        padding: 12px 16px;
        margin-bottom: 0 !important;
        border-radius: 8px 8px 0 0;
    }

    .editor-section h5 {
        color: var(--navy);
        font-size: 13px;
    }

    .editor-section .tox-tinymce {
        border: 1px solid #cbd3df !important;
        border-radius: 0 0 8px 8px !important;
        overflow: hidden;
    }

    .locked-content {
        background: white;
        padding: 30px;
        border: 1px solid var(--border);
        border-radius: 8px;
        min-height: 300px;
        font-family: "Times New Roman", serif;
        font-size: 12pt;
        line-height: 1.5;
    }

    /* SAVE STATUS */
    .save-status {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: var(--muted);
    }

    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #a0aec0;
    }

    .status-dot.saved {
        background: #22a06b;
    }

    .status-dot.saving {
        background: #e6a23c;
    }

    .status-dot.error {
        background: #dc3545;
    }

    /* ALERT */
    .alert {
        border-radius: 9px;
        font-size: 13px;
    }

    /* TABLET */
    @media (max-width: 991px) {
        .sidebar-card {
            position: static;
        }

        .workspace {
            padding: 12px;
        }
    }

    /* MOBILE */
    @media (max-width: 576px) {
        .navbar-brand {
            font-size: 17px;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
        }

        .brand-subtitle {
            font-size: 7px;
        }

        .workspace {
            padding: 8px;
        }

        .editor-section > .d-flex {
            padding: 10px;
        }

        .top-actions {
            align-items: stretch;
        }

        .top-actions-left,
        .top-actions-right {
            width: 100%;
        }

        .top-actions-right .btn {
            flex: 1;
            padding: 10px 8px;
            font-size: 11px;
        }
    }
    </style>

</head>

<body>

<!-- HEADER -->

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-3 px-lg-4">

        <a class="navbar-brand" href="{{ route('student.dashboard') }}">
            <img src="{{ asset('images/logo.png') }}"
                 alt="Logo RuangPKL"
                 class="brand-icon">

            <span>
                RUANG<span style="color:#1e5b99;">PKL</span>
                <small class="brand-subtitle">
                    PLATFORM LAPORAN DIGITAL
                </small>
            </span>
        </a>

        <a href="{{ route('student.dashboard') }}"
           class="btn-logout text-decoration-none">
            Dashboard
        </a>

    </div>
</nav>



<main class="container-fluid px-3 px-lg-4 pb-5">

    <div class="top-actions">

        <div class="top-actions-left">
            <a href="{{ route('student.reports.index') }}"
                class="btn btn-back">
                Kembali
            </a>
        </div>

        <div class="top-actions-right">

            <a href="{{ url('/student/reports/' . $report->id . '/attachments') }}"
                class="btn btn-outline-action">
                <i class="bi bi-paperclip"></i>
                Kelola Lampiran
            </a>

            <a href="{{ route('student.reports.preview', $report->id) }}"
                class="btn btn-outline-action">
                <i class="bi bi-eye"></i>
                Pratinjau
            </a>

            <button type="button" class="btn btn-save" onclick="saveDraft()">
                <i class="bi bi-save"></i>
                Simpan Draf
            </button>

        </div>
    </div>



    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Laporan belum dapat disimpan.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <!-- JUDUL LAPORAN -->
    <div class="editor-card title-card mb-4">

        <label for="reportTitle" class="form-label">
            Judul Laporan
        </label>

        <input type="text"
               id="reportTitle"
               class="form-control"
               value="{{ $report->report_title }}"
               maxlength="200"
               placeholder="Masukkan judul laporan PKL">

        <small class="text-muted mt-2 d-block">
            Judul laporan dapat diubah dan akan tersimpan otomatis.
        </small>

    </div>


    <div class="row g-4">

        <!-- SIDEBAR STRUKTUR LAPORAN -->
        <div class="col-lg-3">

            <div class="editor-card sidebar-card p-3">

                <h5 class="sidebar-heading">
                    Struktur Laporan
                </h5>

                <p class="sidebar-description">
                    Pilih bagian laporan yang ingin disunting.
                </p>

                @forelse($sections as $section)

                    <a href="#"
                       class="chapter-link {{ $loop->first ? 'active' : '' }}"
                       onclick="showChapter('chapter_{{ $section->id }}', this); return false;">

                        <span class="chapter-number">
                            {{ $loop->iteration }}
                        </span>

                        <span class="text-uppercase">
                            {{ $section->section_title }}
                        </span>

                    </a>

                @empty

                    <p class="text-muted small">
                        Belum ada struktur laporan.
                    </p>

                @endforelse

                <hr>

                <div class="small text-muted">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="status-dot saved"></span>
                        Bagian dapat disunting
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <span class="status-dot"></span>
                        Bagian terkunci
                    </div>
                </div>

            </div>

        </div>


        <!-- AREA PENYUNTINGAN -->
        <div class="col-lg-9">

            <div class="editor-card p-3 p-md-4">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                    <div>
                        <h5 class="fw-bold mb-1" style="color: var(--navy);">
                            Area Penyuntingan
                        </h5>

                        <small class="text-muted">
                            Gunakan toolbar untuk mengatur isi laporan.
                        </small>
                    </div>

                    <span class="badge rounded-pill text-bg-light border">
                        Format A4
                    </span>

                </div>


                <div class="workspace">

                    @foreach($sections as $section)

                        <div id="chapter_{{ $section->id }}"
                             class="chapter-content {{ $loop->first ? 'active' : '' }}">

                            @include('student.reports.partials.editor-section', [
                                'section' => $section
                            ])

                        </div>

                    @endforeach

                </div>


                <!-- STATUS SIMPAN -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

                    <div class="save-status">
                        <span id="statusDot" class="status-dot"></span>
                        <span id="saveStatus">
                            Belum ada perubahan yang disimpan.
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>

<script>
    const updateUrl = @json(route('student.reports.editor.update', $report->id));
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    let saving = false;
    let saveAgain = false;
    let saveTimer = null;

    const statusElement = document.getElementById('saveStatus');
    const statusDot = document.getElementById('statusDot');


    function setSaveStatus(message, type = '') {
        statusElement.textContent = message;
        statusDot.className = 'status-dot';

        if (type) {
            statusDot.classList.add(type);
        }
    }


    function scheduleSave() {
        setSaveStatus('Ada perubahan yang belum disimpan.');

        clearTimeout(saveTimer);

        saveTimer = setTimeout(function () {
            saveDraft(false);
        }, 3000);
    }

    // TINYMCE
    tinymce.init({
        selector: 'textarea.wysiwyg',
        license_key: 'gpl',

        height: 650,
        menubar: true,
        resize: true,
        elementpath: false,

        plugins: 'lists link image table code',
        toolbar: [
            'undo redo | blocks | fontfamily fontsize',
            'bold italic underline | alignleft aligncenter alignright alignjustify',
            'bullist numlist | outdent indent',
            'table link image | removeformat | code'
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
                padding: 151px 113px 113px 151px;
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

            img {
                max-width: 100%;
                height: auto;
            }

            table {
                border-collapse: collapse;
                max-width: 100%;
            }

            td, th {
                border: 1px solid #000;
                padding: 5px;
            }
        `,

        setup: function (editor) {
            editor.on('input change undo redo', function () {
                scheduleSave();
            });

            editor.on('init', function () {
                editor.execCommand('mceAutoResize');
            });
        }
    });



    // SIMPAN JUDUL OTOMATIS
    document.getElementById('reportTitle').addEventListener('input', function () {
        scheduleSave();
    });


    // PINDAH BAB
    function showChapter(chapterId, link) {

        document.querySelectorAll('.chapter-content')
            .forEach(function (element) {
                element.classList.remove('active');
            });

        document.querySelectorAll('.chapter-link')
            .forEach(function (element) {
                element.classList.remove('active');
            });

        const chapter = document.getElementById(chapterId);

        if (!chapter) return;

        chapter.classList.add('active');
        link.classList.add('active');

        // Memperbarui ukuran editor setelah bagian ditampilkan.
        setTimeout(function () {
            chapter.querySelectorAll('textarea.wysiwyg').forEach(function (textarea) {
                const editor = tinymce.get(textarea.id);

                if (editor) {
                    editor.fire('ResizeEditor');
                }
            });
        }, 100);

        if (window.innerWidth < 992) {
            chapter.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }


    // SIMPAN DRAFT
    async function saveDraft(showMessage = true) {

        clearTimeout(saveTimer);

        if (saving) {
            saveAgain = true;
            return;
        }

        saving = true;

        setSaveStatus('Sedang menyimpan...', 'saving');

        const sections = {};
        const chapters = {};

        document.querySelectorAll('textarea.wysiwyg').forEach(function (textarea) {

            const editor = tinymce.get(textarea.id);

            if (!editor) return;

            if (textarea.id.startsWith('editor_chapter_')) {
                const chapterId = textarea.id.replace('editor_chapter_', '');
                chapters[chapterId] = editor.getContent();
            } else if (textarea.id.startsWith('editor_section_')) {
                const sectionId = textarea.id.replace('editor_section_', '');
                sections[sectionId] = editor.getContent();
            }

        });

        const data = {
            report_title: document.getElementById('reportTitle').value,
            sections: sections,
            chapters: chapters
        };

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

                let message = result.message || 'Gagal menyimpan laporan.';

                if (result.errors) {
                    message = Object.values(result.errors).flat().join(' ');
                }

                throw new Error(message);
            }

            setSaveStatus(
                'Terakhir disimpan pukul ' +
                new Date().toLocaleTimeString('id-ID'),
                'saved'
            );

            if (showMessage) {
                alert('Laporan berhasil disimpan.');
            }

        } catch (error) {

            setSaveStatus('Gagal menyimpan: ' + error.message, 'error');

        } finally {

            saving = false;

            if (saveAgain) {
                saveAgain = false;
                saveDraft(false);
            }

        }
    }


    // PERINGATAN SEBELUM MENINGGALKAN HALAMAN
    window.addEventListener('beforeunload', function (event) {

        if (
            statusDot.classList.contains('saving') ||
            statusElement.textContent.includes('belum disimpan')
        ) {
            event.preventDefault();
            event.returnValue = '';
        }

    });

</script>

</body>
</html>
