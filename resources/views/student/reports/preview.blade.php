
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Preview - {{ $report->report_title }}</title>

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
            margin-bottom: 35px;
            overflow-wrap: anywhere;
        }

        .chapter-content {
            line-height: 1.8;
            text-align: justify;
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
            @page {
                size: A4;
                margin: 20mm;
            }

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
                padding: 0;
                min-height: auto;
            }

            .chapter {
                break-inside: auto;
            }

            .chapter-content img,
            .chapter-content table {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

<div class="container py-3 no-print">
    <div class="d-flex flex-wrap justify-content-between gap-2">

        <a href="{{ route('student.reports.editor', $report->id) }}"
           class="btn btn-outline-secondary">
            ← Kembali ke Editor
        </a>
        
        <a href="{{ route('student.reports.download', $report->id) }}"
        class="btn btn-success">
            Download PDF
        </a>

        <button onclick="window.print()" class="btn btn-primary">
            Cetak / Simpan PDF
        </button>

        <a href="{{ route('student.reports.exports', $report->id) }}"
            class="btn btn-info">
                Riwayat Ekspor
        </a>

    </div>
</div>

<div class="paper">

    <!-- Judul laporan -->
    <div class="text-center mb-5">
        <h2 class="fw-bold">
            {{ $report->report_title }}
        </h2>

        <p class="text-muted">
            Pratinjau Dokumen Laporan PKL
        </p>
    </div>

    <hr class="mb-5">

    <!-- Isi laporan dari database -->
    @forelse($sections as $section)

        @include('student.reports.partials.preview-section', [
            'section' => $section
        ])

    @empty

        <p class="text-center text-muted">
            Belum ada struktur laporan yang tersimpan.
        </p>

    @endforelse

</div>

</body>
</html>
