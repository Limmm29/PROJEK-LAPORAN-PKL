
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pratinjau Laporan | RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

        /* Navbar */
        .navbar {
            background: rgba(255,255,255,.97);
            padding: 12px 0;
            box-shadow: 0 4px 25px rgba(20,45,78,.07);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--navy) !important;
            font-size: 21px;
            font-weight: 800;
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

        /* Judul halaman */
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

        /* Tombol aksi */
        .action-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 16px;
            box-shadow: 0 3px 15px rgba(20,45,78,.055);
        }

        .btn {
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            padding: 11px 17px;
        }

        .btn-primary {
            background: var(--blue);
            border-color: var(--blue);
        }

        .btn-primary:hover {
            background: var(--navy);
            border-color: var(--navy);
        }

        .btn-outline-action {
            background: white;
            color: #38516d;
            border: 1px solid #dce4ed;
        }

        .btn-outline-action:hover {
            background: var(--light-blue);
            color: var(--blue);
            border-color: var(--blue);
        }

        /* Susunan halaman */
        .document-pages {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 28px;
            padding-bottom: 40px;
        }

        /* Kertas A4 */
        .paper-page {
            width: 210mm;
            min-height: 297mm;
            padding: 25mm;
            background: white;
            border: 1px solid var(--border);
            box-shadow: 0 5px 22px rgba(20,45,78,.10);
            color: #000;
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            line-height: 1.8;
        }

        /* Bagian laporan */
        .report-section {
            margin: 0;
            font-family: "Times New Roman", serif;
            color: #000;
        }

        .section-title {
            font-family: "Times New Roman", serif;
            font-size: 14pt;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            margin-bottom: 30px;
        }

        .chapter-content {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            line-height: 1.8;
            text-align: justify;
            overflow-wrap: anywhere;
            color: #000;
        }

        /* Judul dalam isi laporan */
        .chapter-content h1,
        .chapter-content h2 {
            font-family: "Times New Roman", serif;
            font-size: 14pt;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            color: #000;
        }

        .chapter-content h3,
        .chapter-content h4,
        .chapter-content h5 {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            font-weight: bold;
            color: #000;
        }

        .chapter-content h3 {
            text-align: left;
        }

        .chapter-content p {
            font-family: "Times New Roman", serif;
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

        .subsection {
            margin-top: 20px;
        }

        /* Sampul: seluruh isi rata tengah */
        .paper-page:first-child .chapter-content,
        .paper-page:first-child .chapter-content p,
        .paper-page:first-child .chapter-content h1,
        .paper-page:first-child .chapter-content h2,
        .paper-page:first-child .chapter-content h3,
        .paper-page:first-child .chapter-content h4 {
            text-align: center !important;
        }

        /* Tampilan HP */
        @media (max-width: 768px) {
            .paper-page {
                width: 100%;
                min-height: 0;
                padding: 35px 25px;
            }

            .document-pages {
                gap: 18px;
            }
        }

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

            .action-card .btn {
                flex: 1;
            }
        }

        /* Pengaturan cetak dan PDF */
        @media print {
            @page {
                size: A4;
                margin: 0;
            }

            body {
                background: white !important;
            }

            .no-print {
                display: none !important;
            }

            .document-pages {
                display: block;
                padding: 0;
            }

            .paper-page {
                width: 210mm;
                min-height: 297mm;
                padding: 25mm;
                margin: 0;
                border: none;
                box-shadow: none;
                break-after: page;
                page-break-after: always;
            }

            .paper-page:last-child {
                break-after: auto;
                page-break-after: auto;
            }

            .chapter-content img,
            .chapter-content table {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg no-print">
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
           class="btn btn-outline-action">
            Dashboard
        </a>

    </div>
</nav>

<main class="container-fluid px-3 px-lg-4 pb-5">

    <div class="page-heading no-print">
        <h4>Pratinjau Laporan PKL</h4>
        <p>
            Periksa kembali isi laporan sebelum mencetak atau mengunduh PDF.
        </p>
    </div>

    <div class="action-card no-print mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <a href="{{ route('student.reports.editor', $report->id) }}"
               class="btn btn-outline-action">
                Kembali ke Editor
            </a>

            <div class="d-flex flex-wrap gap-2">

                <a href="{{ route('student.reports.download', $report->id) }}"
                   class="btn btn-primary">
                    Download PDF
                </a>

                <button onclick="window.print()"
                        class="btn btn-outline-action">
                    Cetak / Simpan PDF
                </button>

                <a href="{{ route('student.reports.exports', $report->id) }}"
                   class="btn btn-outline-action">
                    Riwayat Ekspor
                </a>

            </div>
        </div>
    </div>

    <div class="document-pages">

        @forelse($sections as $section)
            <div class="paper-page">

                @include('student.reports.partials.preview-section', [
                    'section' => $section
                ])

            </div>
        @empty
            <div class="paper-page">
                <p class="text-center text-muted">
                    Belum ada struktur laporan yang tersimpan.
                </p>
            </div>
        @endforelse

    </div>

</main>

</body>
</html>
