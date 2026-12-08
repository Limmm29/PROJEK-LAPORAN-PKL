
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

        .chapter-editor {
            display: none;
        }

        .chapter-editor.active {
            display: block;
        }

        .tox-tinymce {
            border-radius: 8px !important;
        }
    </style>
</head>

<body>

<div class="container-fluid px-3 px-md-4 py-4">

    <!-- Header -->
    <div class="d-flex gap-2 flex-wrap">

        <a href="{{ route('student.reports.index') }}"
        class="btn btn-outline-secondary">
            Kembali
        </a>

        <a href="{{ route('student.reports.preview') }}"
        class="btn btn-outline-primary">
            Preview Laporan
        </a>

        <button type="button" class="btn btn-primary"
                onclick="saveDraft()">
            Simpan Draft
        </button>

    </div>

   

    <!-- Informasi Laporan -->
    <div class="card editor-card shadow-sm mb-4">
        <div class="card-body">
            <label class="form-label fw-semibold">
                Judul Laporan
            </label>

            <input type="text" id="reportTitle"
                   class="form-control"
                   value="Laporan Praktik Kerja Lapangan">
        </div>
    </div>

    <div class="row g-4">

        <!-- Navigasi BAB -->
        <div class="col-lg-3">

            <div class="card editor-card shadow-sm">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Struktur Laporan</h5>

                    <a href="#" class="chapter-link active"
                       onclick="showChapter('cover', this); return false;">
                        <strong>Cover</strong>
                    </a>

                    <a href="#" class="chapter-link"
                       onclick="showChapter('bab1', this); return false;">
                        BAB I – Pendahuluan
                    </a>

                    <a href="#" class="chapter-link"
                       onclick="showChapter('bab2', this); return false;">
                        BAB II – Gambaran Umum
                    </a>

                    <a href="#" class="chapter-link"
                       onclick="showChapter('bab3', this); return false;">
                        BAB III – Pelaksanaan PKL
                    </a>

                    <a href="#" class="chapter-link"
                       onclick="showChapter('bab4', this); return false;">
                        BAB IV – Hasil dan Pembahasan
                    </a>

                    <a href="#" class="chapter-link"
                       onclick="showChapter('bab5', this); return false;">
                        BAB V – Penutup
                    </a>

                    <a href="#" class="chapter-link"
                       onclick="showChapter('pustaka', this); return false;">
                        Daftar Pustaka
                    </a>

                    <a href="#" class="chapter-link"
                       onclick="showChapter('lampiran', this); return false;">
                        Lampiran
                    </a>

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

                    <!-- Cover -->
                    <div id="cover" class="chapter-editor active">
                        <h5 class="fw-bold mb-3">Halaman Cover</h5>

                        <textarea id="editor_cover" class="wysiwyg">
                            <h2 style="text-align:center;">LAPORAN PRAKTIK KERJA LAPANGAN</h2>
                            <p style="text-align:center;">(Judul atau nama instansi tempat PKL)</p>
                            <br>
                            <p style="text-align:center;">Disusun oleh:</p>
                            <p style="text-align:center;"><strong>Nama Siswa</strong></p>
                            <p style="text-align:center;">NISN: ............</p>
                            <br>
                            <p style="text-align:center;">NAMA SEKOLAH</p>
                            <p style="text-align:center;">TAHUN PELAJARAN 2026/2027</p>
                        </textarea>
                    </div>

                    <!-- BAB I -->
                    <div id="bab1" class="chapter-editor">
                        <h5 class="fw-bold mb-3">BAB I – Pendahuluan</h5>

                        <textarea id="editor_bab1" class="wysiwyg">
                            <h2 style="text-align:center;">BAB I</h2>
                            <h3 style="text-align:center;">PENDAHULUAN</h3>
                            <h4>1.1 Latar Belakang</h4>
                            <p>Tuliskan latar belakang pelaksanaan Praktik Kerja Lapangan di sini.</p>
                            <h4>1.2 Tujuan Praktik Kerja Lapangan</h4>
                            <p>Tuliskan tujuan pelaksanaan PKL.</p>
                            <h4>1.3 Manfaat Praktik Kerja Lapangan</h4>
                            <p>Tuliskan manfaat PKL bagi siswa, sekolah, dan instansi.</p>
                        </textarea>
                    </div>

                    <!-- BAB II -->
                    <div id="bab2" class="chapter-editor">
                        <h5 class="fw-bold mb-3">BAB II – Gambaran Umum</h5>

                        <textarea id="editor_bab2" class="wysiwyg">
                            <h2 style="text-align:center;">BAB II</h2>
                            <h3 style="text-align:center;">GAMBARAN UMUM INSTANSI</h3>
                            <h4>2.1 Sejarah Instansi</h4>
                            <p>Tuliskan sejarah singkat instansi tempat PKL.</p>
                            <h4>2.2 Profil Instansi</h4>
                            <p>Tuliskan profil dan identitas instansi.</p>
                            <h4>2.3 Struktur Organisasi</h4>
                            <p>Jelaskan struktur organisasi instansi.</p>
                        </textarea>
                    </div>

                    <!-- BAB III -->
                    <div id="bab3" class="chapter-editor">
                        <h5 class="fw-bold mb-3">BAB III – Pelaksanaan PKL</h5>

                        <textarea id="editor_bab3" class="wysiwyg">
                            <h2 style="text-align:center;">BAB III</h2>
                            <h3 style="text-align:center;">PELAKSANAAN PRAKTIK KERJA LAPANGAN</h3>
                            <h4>3.1 Waktu dan Tempat Pelaksanaan</h4>
                            <p>Jelaskan waktu dan lokasi pelaksanaan PKL.</p>
                            <h4>3.2 Kegiatan Praktik Kerja Lapangan</h4>
                            <p>Jelaskan kegiatan yang dilakukan selama PKL.</p>
                            <h4>3.3 Peralatan dan Bahan</h4>
                            <p>Tuliskan peralatan dan bahan yang digunakan.</p>
                        </textarea>
                    </div>

                    <!-- BAB IV -->
                    <div id="bab4" class="chapter-editor">
                        <h5 class="fw-bold mb-3">BAB IV – Hasil dan Pembahasan</h5>

                        <textarea id="editor_bab4" class="wysiwyg">
                            <h2 style="text-align:center;">BAB IV</h2>
                            <h3 style="text-align:center;">HASIL DAN PEMBAHASAN</h3>
                            <h4>4.1 Hasil Kegiatan</h4>
                            <p>Jelaskan hasil pekerjaan selama melaksanakan PKL.</p>
                            <h4>4.2 Pembahasan</h4>
                            <p>Jelaskan pembahasan kegiatan dan pengalaman yang diperoleh.</p>
                            <h4>4.3 Kendala dan Solusi</h4>
                            <p>Jelaskan kendala yang ditemukan serta solusi yang dilakukan.</p>
                        </textarea>
                    </div>

                    <!-- BAB V -->
                    <div id="bab5" class="chapter-editor">
                        <h5 class="fw-bold mb-3">BAB V – Penutup</h5>

                        <textarea id="editor_bab5" class="wysiwyg">
                            <h2 style="text-align:center;">BAB V</h2>
                            <h3 style="text-align:center;">PENUTUP</h3>
                            <h4>5.1 Kesimpulan</h4>
                            <p>Tuliskan kesimpulan dari pelaksanaan PKL.</p>
                            <h4>5.2 Saran</h4>
                            <p>Tuliskan saran untuk sekolah, instansi, dan peserta PKL berikutnya.</p>
                        </textarea>
                    </div>

                    <!-- Daftar Pustaka -->
                    <div id="pustaka" class="chapter-editor">
                        <h5 class="fw-bold mb-3">Daftar Pustaka</h5>

                        <textarea id="editor_pustaka" class="wysiwyg">
                            <h2 style="text-align:center;">DAFTAR PUSTAKA</h2>
                            <p>Tuliskan sumber referensi yang digunakan dalam penyusunan laporan.</p>
                        </textarea>
                    </div>

                    <!-- Lampiran -->
                    <div id="lampiran" class="chapter-editor">
                        <h5 class="fw-bold mb-3">Lampiran</h5>

                        <textarea id="editor_lampiran" class="wysiwyg">
                            <h2 style="text-align:center;">LAMPIRAN</h2>
                            <p>Tambahkan keterangan lampiran laporan di sini.</p>
                        </textarea>
                    </div>

                    <div class="mt-3 d-flex flex-column flex-md-row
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

<!-- TinyMCE -->
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/7/tinymce.min.js"
        referrerpolicy="origin"></script>

<script>
    const storageKey = 'laporan_pkl_editor_demo';
    let savedData = {};

    try {
        savedData = JSON.parse(localStorage.getItem(storageKey) || '{}');
    } catch (error) {
        savedData = {};
    }

    tinymce.init({
        selector: 'textarea.wysiwyg',
        height: 450,
        menubar: true,
        plugins: 'lists link image table code',
        toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist | table link image | code',
        promotion: false,
        branding: false,

        setup: function(editor) {
            editor.on('init', function() {
                if (savedData.sections && savedData.sections[editor.id]) {
                    editor.setContent(savedData.sections[editor.id]);
                }
            });
        }
    });

    function showChapter(chapterId, link) {
        document.querySelectorAll('.chapter-editor')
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

    function saveDraft(showMessage = true) {
        if (!window.tinymce || tinymce.editors.length === 0) {
            return;
        }

        const draft = {
            title: document.getElementById('reportTitle').value,
            sections: {}
        };

        tinymce.editors.forEach(editor => {
            draft.sections[editor.id] = editor.getContent();
        });

        try {
            localStorage.setItem(storageKey, JSON.stringify(draft));

            document.getElementById('saveStatus').textContent =
                'Terakhir disimpan: ' + new Date().toLocaleTimeString('id-ID');

            if (showMessage) {
                alert('Draft berhasil disimpan sementara di browser.');
            }
        } catch (error) {
            document.getElementById('saveStatus').textContent =
                'Draft gagal disimpan. Periksa penyimpanan browser.';
        }
    }

// Autosave setiap 10 detik
setInterval(function () {
    saveDraft(false);
}, 10000);

    // Pulihkan judul laporan
    const previousDraft = JSON.parse(
        localStorage.getItem(storageKey) || '{}'
    );

    if (previousDraft.title) {
        document.getElementById('reportTitle').value = previousDraft.title;
    }
</script>

</body>
</html>
