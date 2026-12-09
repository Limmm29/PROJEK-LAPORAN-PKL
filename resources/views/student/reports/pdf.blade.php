
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $report->report_title }}</title>

    <style>
        @page {
            size: A4;
            margin: 2.5cm;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 11pt;
            line-height: 1.6;
            color: #222;
        }

        .cover {
            text-align: center;
            margin-top: 120px;
            page-break-after: always;
        }

        .cover h1 {
            font-size: 20pt;
            text-transform: uppercase;
        }

        .identity {
            margin-top: 60px;
            text-align: center;
        }

        .chapter {
            margin-bottom: 30px;
        }

        .chapter h4 {
            font-size: 13pt;
            margin-bottom: 15px;
        }

        .chapter-content {
            text-align: justify;
        }

        p {
            text-align: justify;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td, th {
            border: 1px solid #333;
            padding: 6px;
        }

        img {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>

<body>

    <div class="cover">
        <h1>{{ $report->report_title }}</h1>

        <div class="identity">
            <p>
                {{ $report->student->full_name ?? '-' }}
            </p>

            <p>
                {{ $report->school_snapshot['school_name'] ?? $report->school->school_name ?? '-' }}
            </p>
        </div>
    </div>

    <div>
        @forelse($report->sections->whereNull('parent_id') as $section)
            @include('student.reports.partials.preview-section', [
                'section' => $section
            ])
        @empty
            <p>Belum ada isi laporan.</p>
        @endforelse
    </div>

</body>
</html>

