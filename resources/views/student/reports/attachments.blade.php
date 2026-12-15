
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lampiran Laporan | RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #142d4e;
            --blue: #1e5b99;
            --background: #f4f7fb;
            --border: #e2e8f0;
            --text: #334155;
            --muted: #64748b;
        }

        body {
            background: var(--background);
            color: var(--text);
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        .page-container {
            max-width: 1050px;
            margin: auto;
            padding: 35px 20px;
        }

        .page-header {
            margin-bottom: 28px;
        }

        .btn-back {
            color: var(--navy);
            background: white;
            border: 1px solid var(--border);
            padding: 9px 16px;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 22px;
            transition: .2s;
        }

        .btn-back:hover {
            background: #edf3f9;
            color: var(--blue);
        }

        .page-title {
            color: var(--navy);
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .page-subtitle {
            color: var(--muted);
            margin-bottom: 0;
        }

        .section-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(20, 45, 78, .04);
        }

        .card-header-custom {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
        }

        .card-header-custom h5 {
            color: var(--navy);
            font-size: 17px;
            font-weight: 700;
            margin: 0;
        }

        .card-body-custom {
            padding: 24px;
        }

        .form-label {
            color: var(--navy);
            font-weight: 600;
            font-size: 14px;
        }

        .form-control {
            border: 1px solid #d8e0ea;
            border-radius: 8px;
            padding: 10px 12px;
            color: var(--text);
        }

        .form-control:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(30, 91, 153, .10);
        }

        .form-text {
            color: var(--muted);
            font-size: 12px;
        }

        .btn-primary-custom {
            background: var(--navy);
            border: 1px solid var(--navy);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-primary-custom:hover {
            background: var(--blue);
            border-color: var(--blue);
            color: white;
        }

        .attachment-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 16px;
            border: 1px solid var(--border);
            border-radius: 9px;
            margin-bottom: 12px;
            background: white;
        }

        .attachment-item:last-child {
            margin-bottom: 0;
        }

        .attachment-name {
            color: var(--navy);
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .attachment-description {
            color: var(--muted);
            font-size: 13px;
            margin-top: 4px;
        }

        .btn-delete {
            border: 1px solid #dc3545;
            color: #dc3545;
            background: white;
            border-radius: 7px;
            padding: 7px 13px;
            font-size: 13px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .btn-delete:hover {
            background: #dc3545;
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 35px 15px;
            color: var(--muted);
        }

        .empty-state p {
            margin: 0;
        }

        @media (max-width: 576px) {
            .page-container {
                padding: 22px 14px;
            }

            .page-title {
                font-size: 23px;
            }

            .card-header-custom,
            .card-body-custom {
                padding: 18px;
            }

            .attachment-item {
                align-items: flex-start;
            }

            .btn-delete {
                padding: 6px 10px;
            }
        }
    </style>
</head>

<body>

<div class="page-container">

    <div class="page-header">
        <a href="{{ route('student.reports.editor', $report->id) }}"
           class="btn-back">
            Kembali ke Editor
        </a>

        <h3 class="page-title">Lampiran Laporan</h3>
        <p class="page-subtitle">{{ $report->report_title }}</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 rounded-3">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-3">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="section-card">
        <div class="card-header-custom">
            <h5>Unggah Lampiran</h5>
        </div>

        <div class="card-body-custom">
            <form action="{{ route('student.reports.attachments.store', $report->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih File</label>

                    <input type="file"
                           name="file"
                           class="form-control"
                           accept="{{ collect(explode(',', $allowedTypes))->map(fn($type) => '.' . trim($type))->implode(',') }}"
                           required>

                    <div class="form-text mt-2">
                        Format {{ strtoupper(str_replace(',', ', ', $allowedTypes)) }}.
                        Maksimal {{ $maxSize }} MB.
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Deskripsi Lampiran</label>

                    <input type="text"
                           name="description"
                           class="form-control"
                           value="{{ old('description') }}"
                           placeholder="Contoh: Foto kegiatan PKL">
                </div>

                <button type="submit" class="btn-primary-custom">
                    Unggah Lampiran
                </button>
            </form>
        </div>
    </div>

    <div class="section-card">
        <div class="card-header-custom">
            <h5>Daftar Lampiran</h5>
        </div>

        <div class="card-body-custom">

            @forelse($attachments as $attachment)
                <div class="attachment-item">

                    <div class="flex-grow-1">
                        <div class="attachment-name">
                            {{ $attachment->file_name }}
                        </div>

                        <div class="attachment-description">
                            {{ $attachment->description ?: 'Tidak ada deskripsi' }}
                        </div>
                    </div>

                    <form action="{{ route('student.reports.attachments.destroy', [
                        $report->id,
                        $attachment->id
                    ]) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus lampiran ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn-delete">
                            Hapus
                        </button>
                    </form>

                </div>
            @empty
                <div class="empty-state">
                    <p>Belum ada lampiran yang diunggah.</p>
                </div>
            @endforelse

        </div>
    </div>

</div>

</body>
</html>
