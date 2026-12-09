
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

        .identity p {
            text-align: center;
        }

        .chapter {
            margin-bottom: 30px;
        }

        .chapter h4 {
            font-size: 13pt;
            margin-bottom: 15px;
        }

        .chapter-content,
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
            max-height: 500px;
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
    </style>
</head>

<body>

    <div class="cover">
        <h1>{{ $report->report_title }}</h1>

        <div class="identity">
            <p><strong>{{ $report->student->full_name ?? '-' }}</strong></p>
            <p>NISN: {{ $report->student->nisn ?? '-' }}</p>
            <p>Kelas: {{ $report->student->class_name ?? '-' }}</p>
            <p>Jurusan: {{ $report->student->major ?? '-' }}</p>

            <br>

            <p>
                <strong>
                    {{ $report->school_snapshot['school_name'] ?? $report->school->school_name ?? '-' }}
                </strong>
            </p>

            <p>
                {{ $report->school_snapshot['address'] ?? $report->school->address ?? '-' }}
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

    @php
        $attachments = $report->attachments->where('is_active', true);
    @endphp

    @if($attachments->isNotEmpty())
        <div class="attachments">
            <h3>Lampiran</h3>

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
                        <p>
                            File PDF:
                            {{ $attachment->file_name }}
                        </p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

</body>
</html>
