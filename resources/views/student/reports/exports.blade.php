
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Ekspor PDF</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Riwayat Ekspor PDF</h3>
            <p class="text-muted mb-0">
                {{ $report->report_title }}
            </p>
        </div>

        <a href="{{ route('student.reports.preview', $report->id) }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            @forelse($exports as $export)

                <div class="border rounded p-3 mb-3">

                    <div class="d-flex justify-content-between flex-wrap gap-2">

                        <div>
                            <h6 class="fw-bold mb-1">
                                {{ $export->file_name }}
                            </h6>

                            <small class="text-muted">
                                Diekspor:
                                {{ $export->created_at?->format('d-m-Y H:i') }}
                            </small>

                            <br>

                            <small class="text-muted">
                                Ukuran:
                                {{ number_format($export->file_size / 1024, 2) }} KB
                            </small>

                            <br>

                            <small class="text-muted">
                                Oleh:
                                {{ $export->exporter->name ?? '-' }}
                            </small>
                        </div>

                        <div class="text-end">
                            @if($export->export_status === 'completed')
                                <span class="badge bg-success">Berhasil</span>
                            @elseif($export->export_status === 'processing')
                                <span class="badge bg-warning text-dark">Diproses</span>
                            @else
                                <span class="badge bg-danger">Gagal</span>
                            @endif

                            @if($export->export_status === 'completed')
                                <div class="mt-2">
                                    <a href="{{ asset('storage/' . $export->file_path) }}"
                                       class="btn btn-sm btn-primary"
                                       target="_blank">
                                        Unduh PDF
                                    </a>
                                </div>
                            @endif
                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center py-5">
                    <h5 class="text-muted">Belum Ada Riwayat Ekspor</h5>
                    <p class="text-muted">
                        PDF yang berhasil kamu ekspor akan muncul di sini.
                    </p>
                </div>

            @endforelse

        </div>
    </div>

</div>

</body>
</html>
