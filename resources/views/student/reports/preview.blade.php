
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Laporan PKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #eef0f3;
        }

        .paper {
            background: white;
            max-width: 850px;
            margin: 25px auto;
            padding: 60px;
            min-height: 800px;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
        }

        .chapter {
            margin-bottom: 50px;
            padding-bottom: 30px;
            border-bottom: 1px solid #eee;
            overflow-wrap: anywhere;
        }

        .chapter:last-child {
            border-bottom: none;
        }

        .chapter-content img {
            max-width: 100%;
            height: auto;
        }

        .chapter-content table {
            max-width: 100%;
            border-collapse: collapse;
        }

        .chapter-content td,
        .chapter-content th {
            border: 1px solid #777;
            padding: 6px;
        }

        @media (max-width: 576px) {
            .paper {
                padding: 20px;
                margin: 12px;
                min-height: 500px;
            }
        }

        @media print {
            body {
                background: white;
            }

            .no-print {
                display: none !important;
            }

            .paper {
                box-shadow: none;
                margin: 0;
                max-width: none;
                padding: 20mm;
            }

            .chapter {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

<div class="container py-3 no-print">
    <div class="d-flex flex-wrap justify-content-between gap-2">
        <a href="{{ route('student.reports.editor') }}"
           class="btn btn-outline-secondary">
            ← Kembali ke Editor
        </a>

        <button onclick="window.print()"
                class="btn btn-primary">
            Cetak / Simpan PDF
        </button>
    </div>
</div>

<div class="paper">

    <div class="text-center mb-5">
        <h2 class="fw-bold" id="previewTitle">
            LAPORAN PRAKTIK KERJA LAPANGAN
        </h2>
        <p class="text-muted">Pratinjau Dokumen Laporan PKL</p>
    </div>

    <div id="previewContent">
        <p class="text-center text-muted">
            Belum ada draft yang tersimpan.
            Silakan kembali ke editor dan simpan laporan terlebih dahulu.
        </p>
    </div>

</div>

<script>
    const storageKey = 'laporan_pkl_editor_demo';

    const chapters = [
        { id: 'editor_cover', title: 'Cover' },
        { id: 'editor_bab1', title: 'BAB I – Pendahuluan' },
        { id: 'editor_bab2', title: 'BAB II – Gambaran Umum' },
        { id: 'editor_bab3', title: 'BAB III – Pelaksanaan PKL' },
        { id: 'editor_bab4', title: 'BAB IV – Hasil dan Pembahasan' },
        { id: 'editor_bab5', title: 'BAB V – Penutup' },
        { id: 'editor_pustaka', title: 'Daftar Pustaka' },
        { id: 'editor_lampiran', title: 'Lampiran' }
    ];

    let draft = null;

    try {
        draft = JSON.parse(localStorage.getItem(storageKey) || 'null');
    } catch (error) {
        draft = null;
    }

    if (draft) {
        document.getElementById('previewTitle').textContent =
            draft.title || 'Laporan Praktik Kerja Lapangan';

        const container = document.getElementById('previewContent');
        container.innerHTML = '';

        chapters.forEach(chapter => {
            const content = draft.sections?.[chapter.id];

            if (content && content.trim()) {
                const section = document.createElement('section');
                section.className = 'chapter';

                const heading = document.createElement('h4');
                heading.className = 'fw-bold mb-4';
                heading.textContent = chapter.title;

                const body = document.createElement('div');
                body.className = 'chapter-content';
                body.innerHTML = content;

                section.appendChild(heading);
                section.appendChild(body);

                container.appendChild(section);
            }
        });

        if (!container.children.length) {
            container.textContent = 'Belum ada isi laporan.';
        }
    }
</script>

</body>
</html>
