<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persetujuan Laporan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <h3 class="mb-4">Persetujuan Laporan PKL</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            @forelse($approvals as $approval)
                <div class="border rounded p-3 mb-3">

                    <h5>
                        {{ $approval->submission->report->title ?? 'Laporan tanpa judul' }}
                    </h5>

                    <p class="mb-1">
                        <strong>Siswa:</strong>
                        {{ $approval->submission->submitter->name ?? '-' }}
                    </p>

                    <p class="mb-1">
                        <strong>Status:</strong>
                        <span class="badge bg-success">Disetujui</span>
                    </p>

                    <p class="mb-1">
                        <strong>Catatan:</strong>
                        {{ $approval->general_comment ?? '-' }}
                    </p>

                    <small class="text-muted">
                        Disetujui:
                        {{ $approval->reviewed_at?->format('d-m-Y H:i') ?? '-' }}
                    </small>

                </div>
            @empty
                <div class="text-center py-4">
                    <p class="text-muted mb-0">
                        Belum ada laporan yang disetujui.
                    </p>
                </div>
            @endforelse

            <div class="mt-3">
                {{ $approvals->links() }}
            </div>

        </div>
    </div>

</div>

</body>
</html>
