
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $report->report_title }}</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 2.5cm;
        }

        body {
            font-family: "DejaVu Serif", serif;
            font-size: 12pt;
            line-height: 1.8;
            color: #000;
        }

        .report-section {
            width: 100%;
            page-break-inside: auto;
        }

        /* Setiap bagian utama dimulai di halaman baru */
        .report-section + .report-section {
            page-break-before: always;
        }

        /* Subbab tetap mengikuti bagian BAB */
        .pdf-subsection {
            page-break-before: auto;
            page-break-inside: auto;
        }

        /* Hindari judul tertinggal sendirian di bawah halaman */
        .chapter-content h1,
        .chapter-content h2,
        .chapter-content h3,
        .chapter-content h4,
        .section-title {
            page-break-after: avoid;
        }

        /* Tabel tidak dipotong jika memungkinkan */
        table {
            page-break-inside: avoid;
        }

        /* Setiap bagian utama dimulai di halaman baru */
        .report-section:not(:first-child) {
            page-break-before: always;
        }

        /* Judul bagian */
        .section-title {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 25px;
        }

        .chapter-content {
            text-align: justify;
            overflow-wrap: break-word;
        }

        .chapter-content p {
            text-align: justify;
            margin: 0 0 10px;
        }

        .chapter-content h1,
        .chapter-content h2 {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .chapter-content h3,
        .chapter-content h4,
        .chapter-content h5 {
            text-align: left;
            font-size: 12pt;
            font-weight: bold;
        }

        .chapter-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0;
        }

        .chapter-content td,
        .chapter-content th {
            border: 1px solid #000;
            padding: 6px;
        }

        .chapter-content img {
            max-width: 100%;
            height: auto;
        }

        .attachments {
            page-break-before: always;
        }

        .attachment {
            margin-bottom: 20px;
        }

        .attachment img {
            max-width: 100%;
            max-height: 400px;
        }

        .cover-content,
        .cover-content p,
        .cover-content h1,
        .cover-content h2,
        .cover-content h3,
        .cover-content h4 {
            text-align: center !important;
        }

        .cover-content {
            margin-top: 100px;
        }
    </style>
</head>

<body>

    @forelse($report->sections->whereNull('parent_id')->sortBy('sequence_number') as $section)
        <div class="report-section">

            @if($section->section_code === 'COVER')
                <div class="cover-content">
                    @include('student.reports.partials.pdf-section', [
                        'section' => $section
                    ])
                </div>
            @else
                @include('student.reports.partials.pdf-section', [
                    'section' => $section
                ])
            @endif

        </div>
    @empty
        <p>Belum ada isi laporan.</p>
    @endforelse

    @php
        $attachments = $report->attachments->where('is_active', true);
    @endphp

    @if($attachments->isNotEmpty())
        <div class="attachments">
            <h2 class="section-title">LAMPIRAN</h2>

            @foreach($attachments as $attachment)
                <div class="attachment">
                    <p><strong>{{ $attachment->file_name }}</strong></p>

                    @if(in_array(strtolower($attachment->file_type), ['jpg', 'jpeg', 'png']))
                        @php
                            $imagePath = storage_path('app/public/' . $attachment->file_path);
                        @endphp

                        @if(file_exists($imagePath))
                            <img src="{{ $imagePath }}">
                        @endif
                    @else
                        <p>File: {{ $attachment->file_name }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

</body>
</html>
